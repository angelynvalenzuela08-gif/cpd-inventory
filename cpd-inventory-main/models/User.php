<?php
/**
 * User Model
 * CPD Inventory System
 */

class User {
    private $conn;
    private $table_name = "users";
    
    public $user_id;
    public $username;
    public $password_hash;
    public $email;
    public $full_name;
    public $role_id;
    public $department_id;
    public $is_active;
    public $last_login;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new user
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (username, password_hash, email, full_name, role_id, department_id, is_active) 
                  VALUES (:username, :password_hash, :email, :full_name, :role_id, :department_id, :is_active)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->password_hash = htmlspecialchars(strip_tags($this->password_hash));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->role_id = htmlspecialchars(strip_tags($this->role_id));
        $this->department_id = htmlspecialchars(strip_tags($this->department_id));
        $this->is_active = htmlspecialchars(strip_tags($this->is_active));
        
        // Bind values
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":password_hash", $this->password_hash);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":role_id", $this->role_id);
        $stmt->bindParam(":department_id", $this->department_id);
        $stmt->bindParam(":is_active", $this->is_active);
        
        if ($stmt->execute()) {
            $this->user_id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    // Read all users
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT u.*, r.role_name, d.department_name 
                  FROM " . $this->table_name . " u
                  LEFT JOIN user_roles r ON u.role_id = r.role_id
                  LEFT JOIN departments d ON u.department_id = d.department_id
                  ORDER BY u.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single user
    public function readOne() {
        $query = "SELECT u.*, r.role_name, r.permissions, d.department_name 
                  FROM " . $this->table_name . " u
                  LEFT JOIN user_roles r ON u.role_id = r.role_id
                  LEFT JOIN departments d ON u.department_id = d.department_id
                  WHERE u.user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->username = $row['username'];
            $this->password_hash = $row['password_hash'];
            $this->email = $row['email'];
            $this->full_name = $row['full_name'];
            $this->role_id = $row['role_id'];
            $this->department_id = $row['department_id'];
            $this->is_active = $row['is_active'];
            $this->last_login = $row['last_login'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return $row;
        }
        
        return false;
    }
    
    // Update user
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET username = :username, email = :email, full_name = :full_name, 
                      role_id = :role_id, department_id = :department_id, is_active = :is_active,
                      updated_at = CURRENT_TIMESTAMP
                  WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->role_id = htmlspecialchars(strip_tags($this->role_id));
        $this->department_id = htmlspecialchars(strip_tags($this->department_id));
        $this->is_active = htmlspecialchars(strip_tags($this->is_active));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        
        // Bind values
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":role_id", $this->role_id);
        $stmt->bindParam(":department_id", $this->department_id);
        $stmt->bindParam(":is_active", $this->is_active);
        $stmt->bindParam(":user_id", $this->user_id);
        
        return $stmt->execute();
    }
    
    // Update password
    public function updatePassword($new_password) {
        $query = "UPDATE " . $this->table_name . " 
                  SET password_hash = :password_hash, updated_at = CURRENT_TIMESTAMP
                  WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(":password_hash", $password_hash);
        $stmt->bindParam(":user_id", $this->user_id);
        
        return $stmt->execute();
    }
    
    // Delete user
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $this->user_id);
        
        return $stmt->execute();
    }
    
    // Authenticate user
    public function authenticate($username, $password) {
        $query = "SELECT u.*, r.role_name, r.permissions, d.department_name 
                  FROM " . $this->table_name . " u
                  LEFT JOIN user_roles r ON u.role_id = r.role_id
                  LEFT JOIN departments d ON u.department_id = d.department_id
                  WHERE u.username = :username AND u.is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row && password_verify($password, $row['password_hash'])) {
            // Update last login
            $this->updateLastLogin($row['user_id']);
            return $row;
        }
        
        return false;
    }
    
    // Update last login
    public function updateLastLogin($user_id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET last_login = CURRENT_TIMESTAMP 
                  WHERE user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        
        return $stmt->execute();
    }
    
    // Check if username exists
    public function usernameExists($username) {
        $query = "SELECT user_id FROM " . $this->table_name . " WHERE username = :username";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Check if email exists
    public function emailExists($email) {
        $query = "SELECT user_id FROM " . $this->table_name . " WHERE email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Get users by role
    public function getUsersByRole($role_id) {
        $query = "SELECT u.*, r.role_name, d.department_name 
                  FROM " . $this->table_name . " u
                  LEFT JOIN user_roles r ON u.role_id = r.role_id
                  LEFT JOIN departments d ON u.department_id = d.department_id
                  WHERE u.role_id = :role_id AND u.is_active = 1
                  ORDER BY u.full_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":role_id", $role_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get users by department
    public function getUsersByDepartment($department_id) {
        $query = "SELECT u.*, r.role_name, d.department_name 
                  FROM " . $this->table_name . " u
                  LEFT JOIN user_roles r ON u.role_id = r.role_id
                  LEFT JOIN departments d ON u.department_id = d.department_id
                  WHERE u.department_id = :department_id AND u.is_active = 1
                  ORDER BY u.full_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":department_id", $department_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Search users
    public function search($keyword, $limit = 20, $offset = 0) {
        $query = "SELECT u.*, r.role_name, d.department_name 
                  FROM " . $this->table_name . " u
                  LEFT JOIN user_roles r ON u.role_id = r.role_id
                  LEFT JOIN departments d ON u.department_id = d.department_id
                  WHERE (u.username LIKE :keyword OR u.full_name LIKE :keyword OR u.email LIKE :keyword)
                  ORDER BY u.full_name
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total users
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Count active users
    public function countActive() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get user statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_users,
                    COUNT(DISTINCT role_id) as roles_count,
                    COUNT(DISTINCT department_id) as departments_count
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Validate user data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // Username validation
        if (empty($data['username'])) {
            $errors['username'] = 'Username is required';
        } elseif (strlen($data['username']) < 3) {
            $errors['username'] = 'Username must be at least 3 characters';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            $errors['username'] = 'Username can only contain letters, numbers, and underscores';
        } elseif (!$is_update && $this->usernameExists($data['username'])) {
            $errors['username'] = 'Username already exists';
        }
        
        // Email validation
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } elseif (!$is_update && $this->emailExists($data['email'])) {
            $errors['email'] = 'Email already exists';
        }
        
        // Full name validation
        if (empty($data['full_name'])) {
            $errors['full_name'] = 'Full name is required';
        } elseif (strlen($data['full_name']) < 2) {
            $errors['full_name'] = 'Full name must be at least 2 characters';
        }
        
        // Role validation
        if (empty($data['role_id'])) {
            $errors['role_id'] = 'Role is required';
        }
        
        // Password validation (for new users or password change)
        if (!$is_update || !empty($data['password'])) {
            if (empty($data['password'])) {
                $errors['password'] = 'Password is required';
            } elseif (strlen($data['password']) < 8) {
                $errors['password'] = 'Password must be at least 8 characters';
            } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $data['password'])) {
                $errors['password'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
            }
            
            if (empty($data['confirm_password'])) {
                $errors['confirm_password'] = 'Please confirm your password';
            } elseif ($data['password'] !== $data['confirm_password']) {
                $errors['confirm_password'] = 'Passwords do not match';
            }
        }
        
        return $errors;
    }
}
?>
