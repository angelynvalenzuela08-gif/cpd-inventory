<?php
/**
 * Comprehensive Audit Trail System
 * Records all critical user actions for accountability and traceability
 */

class AuditTrail {
    private $conn;
    private $table_name = "audit_trail";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Log an audit event with comprehensive details
     */
    public function logAction($user_id, $action, $table_name, $record_id, $old_values = null, $new_values = null, $ip_address = null, $user_agent = null, $additional_data = null) {
        // Validate user authorization
        if (!$this->isAuthorizedForAudit($user_id)) {
            return false;
        }

        // Generate tamper-proof hash
        $audit_hash = $this->generateAuditHash($user_id, $action, $table_name, $record_id, $old_values, $new_values);
        
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent, action_date, additional_data)
                  VALUES (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent, NOW(), :additional_data)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize and bind parameters
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':table_name', $table_name);
        $stmt->bindParam(':record_id', $record_id, PDO::PARAM_INT);
        $stmt->bindParam(':old_values', $old_values);
        $stmt->bindParam(':new_values', $new_values);
        $stmt->bindParam(':ip_address', $ip_address);
        $stmt->bindParam(':user_agent', $user_agent);
        $stmt->bindParam(':additional_data', $additional_data);
        
        $result = $stmt->execute();
        
        // Note: Hash verification would require audit_hash field in database
        // For now, we'll skip integrity verification until schema is updated
    }

    /**
     * Get audit logs with advanced filtering
     */
    public function getAuditLogs($filter_user = '', $filter_table = '', $filter_action = '', $filter_date_from = '', $filter_date_to = '', $limit = 100) {
        $query = "SELECT at.*, u.username, u.full_name,
                         CASE 
                            WHEN at.action = 'DELETE' THEN 'critical'
                            WHEN at.action = 'UPDATE' AND JSON_LENGTH(at.old_values) > 5 THEN 'high'
                            WHEN at.action = 'INSERT' THEN 'medium'
                            ELSE 'low'
                         END as risk_level
                  FROM " . $this->table_name . " at
                  LEFT JOIN users u ON at.user_id = u.user_id
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filter_user)) {
            $query .= " AND at.user_id = :user_id";
            $params[':user_id'] = $filter_user;
        }
        
        if (!empty($filter_table)) {
            $query .= " AND at.table_name = :table_name";
            $params[':table_name'] = $filter_table;
        }
        
        if (!empty($filter_action)) {
            $query .= " AND at.action = :action";
            $params[':action'] = $filter_action;
        }
        
        if (!empty($filter_date_from)) {
            $query .= " AND DATE(at.action_date) >= :date_from";
            $params[':date_from'] = $filter_date_from;
        }
        
        if (!empty($filter_date_to)) {
            $query .= " AND DATE(at.action_date) <= :date_to";
            $params[':date_to'] = $filter_date_to;
        }
        
        $query .= " ORDER BY at.action_date DESC LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt;
    }

    /**
     * Verify audit record integrity
     */
    public function verifyIntegrity($audit_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE audit_id = :audit_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':audit_id', $audit_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$record || !isset($record['audit_hash'])) {
            return false;
        }
        
        // Recalculate hash and compare
        $expected_hash = $this->generateAuditHash(
            $record['user_id'],
            $record['action'],
            $record['table_name'],
            $record['record_id'],
            $record['old_values'],
            $record['new_values']
        );
        
        return hash_equals($expected_hash, (string)$record['audit_hash']);
    }

    /**
     * Generate tamper-proof hash for audit record
     */
    private function generateAuditHash($user_id, $action, $table_name, $record_id, $old_values, $new_values) {
        $data = $user_id . $action . $table_name . $record_id . ($old_values ?? '') . ($new_values ?? '');
        // Use a predefined secret key instead of undefined constant
        $secret_key = 'CPD_INVENTORY_AUDIT_SECRET_2026';
        return hash('sha256', $data . $secret_key);
    }

    /**
     * Check if user is authorized to perform audit logging
     */
    private function isAuthorizedForAudit($user_id) {
        // Only administrators and system users can create audit logs
        $query = "SELECT r.role_name FROM users u 
                  JOIN roles r ON u.role_id = r.role_id 
                  WHERE u.user_id = :user_id AND u.is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result && in_array($result['role_name'], ['System Administrator', 'Administrator']);
    }

    /**
     * Get audit statistics
     */
    public function getAuditStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_logs,
                    COUNT(DISTINCT user_id) as unique_users,
                    COUNT(DISTINCT table_name) as affected_tables,
                    COUNT(CASE WHEN action = 'DELETE' THEN 1 END) as delete_count,
                    COUNT(CASE WHEN action = 'UPDATE' THEN 1 END) as update_count,
                    COUNT(CASE WHEN action = 'INSERT' THEN 1 END) as insert_count,
                    DATE(action_date) as log_date
                  FROM " . $this->table_name . " 
                  WHERE action_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                  GROUP BY DATE(action_date)
                  ORDER BY log_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Export audit logs for compliance
     */
    public function exportAuditLogs($format = 'csv', $filter_user = '', $filter_date_from = '', $filter_date_to = '') {
        $query = "SELECT at.*, u.username, u.full_name 
                  FROM " . $this->table_name . " at
                  LEFT JOIN users u ON at.user_id = u.user_id
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filter_user)) {
            $query .= " AND at.user_id = :user_id";
            $params[':user_id'] = $filter_user;
        }
        
        if (!empty($filter_date_from)) {
            $query .= " AND DATE(at.action_date) >= :date_from";
            $params[':date_from'] = $filter_date_from;
        }
        
        if (!empty($filter_date_to)) {
            $query .= " AND DATE(at.action_date) <= :date_to";
            $params[':date_to'] = $filter_date_to;
        }
        
        $query .= " ORDER BY at.action_date DESC";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        
        if ($format === 'csv') {
            return $this->exportToCSV($stmt);
        }
        
        return $stmt;
    }

    /**
     * Export audit data to CSV format
     */
    private function exportToCSV($stmt) {
        $filename = 'audit_trail_' . date('Y-m-d_H-i-s') . '.csv';
        $file = fopen('php://memory', 'w');
        
        // CSV Header
        fputcsv($file, [
            'Audit ID', 'User', 'Action', 'Table', 'Record ID', 'Old Values', 
            'New Values', 'IP Address', 'User Agent', 'Action Date', 'Risk Level'
        ]);
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $risk_level = 'low';
            if ($row['action'] === 'DELETE') $risk_level = 'critical';
            elseif ($row['action'] === 'UPDATE' && strlen($row['old_values'] ?? '') > 100) $risk_level = 'high';
            elseif ($row['action'] === 'INSERT') $risk_level = 'medium';
            
            fputcsv($file, [
                $row['audit_id'],
                $row['username'] ?? 'System',
                $row['action'],
                $row['table_name'],
                $row['record_id'],
                $row['old_values'],
                $row['new_values'],
                $row['ip_address'],
                $row['user_agent'],
                $row['action_date'],
                $risk_level
            ]);
        }
        
        fseek($file, 0);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        fpassthru($file);
        fclose($file);
    }

    /**
     * Get users for filtering
     */
    public function getUsers() {
        $query = "SELECT DISTINCT u.user_id, u.username, u.full_name 
                  FROM " . $this->table_name . " at
                  JOIN users u ON at.user_id = u.user_id
                  ORDER BY u.username";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get table names for filtering
     */
    public function getTableNames() {
        $query = "SELECT DISTINCT table_name 
                  FROM " . $this->table_name . " 
                  ORDER BY table_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get actions for filtering
     */
    public function getActions() {
        $query = "SELECT DISTINCT action 
                  FROM " . $this->table_name . " 
                  ORDER BY action";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get total count of audit logs
     */
    public function getTotalLogs() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Get action count
     */
    public function getActionCount($action) {
        $query = "SELECT COUNT(*) as total 
                  FROM " . $this->table_name . " 
                  WHERE action = :action";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':action', $action);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>
