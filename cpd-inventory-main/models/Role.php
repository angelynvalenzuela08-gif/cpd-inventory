<?php
/**
 * Role Model
 * CPD Inventory System
 */

class Role {
    private $conn;
    private $table_name = "user_roles";
    
    public $role_id;
    public $role_name;
    public $role_description;
    public $permissions;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new role
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (role_name, role_description, permissions) 
                  VALUES (:role_name, :role_description, :permissions)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->role_name = htmlspecialchars(strip_tags($this->role_name));
        $this->role_description = htmlspecialchars(strip_tags($this->role_description));
        // Don't sanitize permissions field as it should contain valid JSON
        
        // Bind values
        $stmt->bindParam(":role_name", $this->role_name);
        $stmt->bindParam(":role_description", $this->role_description);
        $stmt->bindParam(":permissions", $this->permissions);
        
        if ($stmt->execute()) {
            $this->role_id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    // Read all roles
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  ORDER BY role_name ASC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single role
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE role_id = :role_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":role_id", $this->role_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->role_name = $row['role_name'];
            $this->role_description = $row['role_description'];
            $this->permissions = $row['permissions'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return $row;
        }
        
        return false;
    }
    
    // Update role
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET role_name = :role_name, role_description = :role_description, 
                      permissions = :permissions, updated_at = CURRENT_TIMESTAMP
                  WHERE role_id = :role_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->role_name = htmlspecialchars(strip_tags($this->role_name));
        $this->role_description = htmlspecialchars(strip_tags($this->role_description));
        // Don't sanitize permissions field as it should contain valid JSON
        $this->role_id = htmlspecialchars(strip_tags($this->role_id));
        
        // Bind values
        $stmt->bindParam(":role_name", $this->role_name);
        $stmt->bindParam(":role_description", $this->role_description);
        $stmt->bindParam(":permissions", $this->permissions);
        $stmt->bindParam(":role_id", $this->role_id);
        
        return $stmt->execute();
    }
    
    // Delete role
    public function delete() {
        // Check if role is being used by users
        $check_query = "SELECT COUNT(*) as user_count FROM users WHERE role_id = :role_id";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bindParam(":role_id", $this->role_id);
        $check_stmt->execute();
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['user_count'] > 0) {
            return false; // Cannot delete role if it's being used
        }
        
        $query = "DELETE FROM " . $this->table_name . " WHERE role_id = :role_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":role_id", $this->role_id);
        
        return $stmt->execute();
    }
    
    // Check if role name exists
    public function roleNameExists($role_name) {
        $query = "SELECT role_id FROM " . $this->table_name . " WHERE role_name = :role_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":role_name", $role_name);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Search roles
    public function search($keyword, $limit = 20, $offset = 0) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE (role_name LIKE :keyword OR role_description LIKE :keyword)
                  ORDER BY role_name ASC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total roles
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get role statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_roles,
                    COUNT(CASE WHEN permissions IS NOT NULL AND permissions != '' THEN 1 END) as roles_with_permissions
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Validate role data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // Role name validation
        if (empty($data['role_name'])) {
            $errors['role_name'] = 'Role name is required';
        } elseif (strlen($data['role_name']) < 2) {
            $errors['role_name'] = 'Role name must be at least 2 characters';
        } elseif (!preg_match('/^[a-zA-Z\s]+$/', $data['role_name'])) {
            $errors['role_name'] = 'Role name can only contain letters and spaces';
        } elseif (!$is_update && $this->roleNameExists($data['role_name'])) {
            $errors['role_name'] = 'Role name already exists';
        }
        
        // Role description validation
        if (empty($data['role_description'])) {
            $errors['role_description'] = 'Role description is required';
        } elseif (strlen($data['role_description']) < 10) {
            $errors['role_description'] = 'Role description must be at least 10 characters';
        }
        
        return $errors;
    }
    
    // Get last database error for debugging
    public function getLastError() {
        if ($this->conn) {
            $errorInfo = $this->conn->errorInfo();
            return [
                'sqlstate' => $errorInfo[0] ?? null,
                'code' => $errorInfo[1] ?? null,
                'message' => $errorInfo[2] ?? 'Unknown error'
            ];
        }
        return ['message' => 'No database connection'];
    }
}
?>
