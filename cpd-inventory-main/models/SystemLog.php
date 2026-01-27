<?php
class SystemLog {
    private $conn;
    private $table_name = "system_logs";
    private $maintenance_table = "maintenance_logs";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getSystemLogs($filter_type = '', $filter_level = '', $filter_category = '', $filter_date_from = '', $filter_date_to = '') {
        // Combine audit trail data with system logs
        $query = "SELECT 
                    at.action_date as created_at,
                    'audit' as log_type,
                    CASE 
                        WHEN at.action = 'DELETE' THEN 'error'
                        WHEN at.action = 'UPDATE' THEN 'warning'
                        WHEN at.action = 'INSERT' THEN 'info'
                        ELSE 'info'
                     END as level,
                    CONCAT('database_', at.table_name) as category,
                    CONCAT(at.action, ' on ', at.table_name) as event,
                    COALESCE(at.new_values, at.old_values) as details,
                    COALESCE(at.new_values, at.old_values) as data,
                    u.username,
                    at.action,
                    at.table_name,
                    at.record_id,
                    at.old_values,
                    at.new_values
                  FROM audit_trail at
                  LEFT JOIN users u ON at.user_id = u.user_id
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filter_type) && $filter_type !== 'audit') {
            // If filtering for non-audit types, return empty result
            return $this->conn->prepare("SELECT * FROM audit_trail WHERE 1=0 LIMIT 0");
        }
        
        if (!empty($filter_level)) {
            $query .= " AND CASE 
                            WHEN at.action = 'DELETE' THEN 'error'
                            WHEN at.action = 'UPDATE' THEN 'warning'
                            WHEN at.action = 'INSERT' THEN 'info'
                            ELSE 'info'
                         END = :level";
            $params[':level'] = $filter_level;
        }
        
        if (!empty($filter_category)) {
            $query .= " AND CONCAT('database_', at.table_name) = :category";
            $params[':category'] = $filter_category;
        }
        
        if (!empty($filter_date_from)) {
            $query .= " AND DATE(at.action_date) >= :date_from";
            $params[':date_from'] = $filter_date_from;
        }
        
        if (!empty($filter_date_to)) {
            $query .= " AND DATE(at.action_date) <= :date_to";
            $params[':date_to'] = $filter_date_to;
        }
        
        $query .= " ORDER BY at.action_date DESC LIMIT 100";
        
        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt;
    }

    public function getMaintenanceLogs() {
        $query = "SELECT ml.*, ed.device_name
                  FROM " . $this->maintenance_table . " ml
                  LEFT JOIN electronic_devices ed ON ml.device_id = ed.device_id
                  ORDER BY ml.maintenance_date DESC
                  LIMIT 20";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getLogLevels() {
        // Return static levels since we're mapping from audit_trail
        return [
            ['level' => 'error'],
            ['level' => 'warning'],
            ['level' => 'info'],
            ['level' => 'success'],
            ['level' => 'debug']
        ];
    }

    public function getLogCategories() {
        $query = "SELECT DISTINCT CONCAT('database_', table_name) as category
                  FROM audit_trail
                  ORDER BY category";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getTotalLogs() {
        $query = "SELECT COUNT(*) as total FROM audit_trail";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getLevelCount($level) {
        $query = "SELECT COUNT(*) as total 
                  FROM audit_trail
                  WHERE CASE 
                        WHEN action = 'DELETE' THEN 'error'
                        WHEN action = 'UPDATE' THEN 'warning'
                        WHEN action = 'INSERT' THEN 'info'
                        ELSE 'info'
                      END = :level";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':level', $level);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getMaintenanceCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->maintenance_table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function addSystemLog($level, $category, $event, $details, $user_id = null, $data = null) {
        // This would insert into a system_logs table if it existed
        // For now, we can add to audit_trail or create a separate logging mechanism
        return true;
    }

    public function addMaintenanceLog($device_id, $maintenance_date, $type, $description, $cost = 0, $technician = '') {
        $query = "INSERT INTO " . $this->maintenance_table . " 
                  (device_id, maintenance_date, maintenance_type, description, cost, technician)
                  VALUES (:device_id, :maintenance_date, :maintenance_type, :description, :cost, :technician)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':device_id', $device_id);
        $stmt->bindParam(':maintenance_date', $maintenance_date);
        $stmt->bindParam(':maintenance_type', $type);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':cost', $cost);
        $stmt->bindParam(':technician', $technician);
        
        return $stmt->execute();
    }
}
?>
