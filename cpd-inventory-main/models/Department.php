<?php
/**
 * Department Model
 * CPD Inventory System
 */

class Department {
    private $conn;
    private $table_name = "departments";
    
    public $department_id;
    public $department_code;
    public $department_name;
    public $department_head;
    public $contact_number;
    public $email;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new department
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (department_code, department_name, department_head, contact_number, email) 
                  VALUES (:department_code, :department_name, :department_head, :contact_number, :email)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->department_code = htmlspecialchars(strip_tags($this->department_code));
        $this->department_name = htmlspecialchars(strip_tags($this->department_name));
        $this->department_head = htmlspecialchars(strip_tags($this->department_head));
        $this->contact_number = htmlspecialchars(strip_tags($this->contact_number));
        $this->email = htmlspecialchars(strip_tags($this->email));
        
        // Bind values
        $stmt->bindParam(":department_code", $this->department_code);
        $stmt->bindParam(":department_name", $this->department_name);
        $stmt->bindParam(":department_head", $this->department_head);
        $stmt->bindParam(":contact_number", $this->contact_number);
        $stmt->bindParam(":email", $this->email);
        
        if ($stmt->execute()) {
            $this->department_id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    // Read all departments
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  ORDER BY department_name ASC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single department
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE department_id = :department_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":department_id", $this->department_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->department_code = $row['department_code'];
            $this->department_name = $row['department_name'];
            $this->department_head = $row['department_head'];
            $this->contact_number = $row['contact_number'];
            $this->email = $row['email'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return $row;
        }
        
        return false;
    }
    
    // Update department
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET department_code = :department_code, department_name = :department_name, 
                      department_head = :department_head, contact_number = :contact_number, 
                      email = :email, updated_at = CURRENT_TIMESTAMP
                  WHERE department_id = :department_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->department_code = htmlspecialchars(strip_tags($this->department_code));
        $this->department_name = htmlspecialchars(strip_tags($this->department_name));
        $this->department_head = htmlspecialchars(strip_tags($this->department_head));
        $this->contact_number = htmlspecialchars(strip_tags($this->contact_number));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->department_id = htmlspecialchars(strip_tags($this->department_id));
        
        // Bind values
        $stmt->bindParam(":department_code", $this->department_code);
        $stmt->bindParam(":department_name", $this->department_name);
        $stmt->bindParam(":department_head", $this->department_head);
        $stmt->bindParam(":contact_number", $this->contact_number);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":department_id", $this->department_id);
        
        return $stmt->execute();
    }
    
    // Delete department
    public function delete() {
        // Check if department is being used by users
        $check_query = "SELECT COUNT(*) as user_count FROM users WHERE department_id = :department_id";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bindParam(":department_id", $this->department_id);
        $check_stmt->execute();
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['user_count'] > 0) {
            return false; // Cannot delete department if it's being used
        }
        
        $query = "DELETE FROM " . $this->table_name . " WHERE department_id = :department_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":department_id", $this->department_id);
        
        return $stmt->execute();
    }
    
    // Check if department code exists
    public function departmentCodeExists($department_code) {
        $query = "SELECT department_id FROM " . $this->table_name . " WHERE department_code = :department_code";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":department_code", $department_code);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Check if department name exists
    public function departmentNameExists($department_name) {
        $query = "SELECT department_id FROM " . $this->table_name . " WHERE department_name = :department_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":department_name", $department_name);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Search departments
    public function search($keyword, $limit = 20, $offset = 0) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE (department_code LIKE :keyword OR department_name LIKE :keyword OR 
                         department_head LIKE :keyword OR email LIKE :keyword)
                  ORDER BY department_name ASC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total departments
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get department statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_departments,
                    COUNT(CASE WHEN department_head IS NOT NULL AND department_head != '' THEN 1 END) as departments_with_head,
                    COUNT(CASE WHEN email IS NOT NULL AND email != '' THEN 1 END) as departments_with_email
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Validate department data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // Department code validation
        if (empty($data['department_code'])) {
            $errors['department_code'] = 'Department code is required';
        } elseif (strlen($data['department_code']) < 2) {
            $errors['department_code'] = 'Department code must be at least 2 characters';
        } elseif (!preg_match('/^[A-Z0-9_]+$/', $data['department_code'])) {
            $errors['department_code'] = 'Department code can only contain uppercase letters, numbers, and underscores';
        } elseif (!$is_update && $this->departmentCodeExists($data['department_code'])) {
            $errors['department_code'] = 'Department code already exists';
        }
        
        // Department name validation
        if (empty($data['department_name'])) {
            $errors['department_name'] = 'Department name is required';
        } elseif (strlen($data['department_name']) < 3) {
            $errors['department_name'] = 'Department name must be at least 3 characters';
        } elseif (!$is_update && $this->departmentNameExists($data['department_name'])) {
            $errors['department_name'] = 'Department name already exists';
        }
        
        // Email validation (optional)
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        // Contact number validation (optional)
        if (!empty($data['contact_number']) && !preg_match('/^[\d\s\-\+\(\)]+$/', $data['contact_number'])) {
            $errors['contact_number'] = 'Invalid contact number format';
        }
        
        return $errors;
    }
}
?>
