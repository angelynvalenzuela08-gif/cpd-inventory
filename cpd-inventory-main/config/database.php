<?php
/**
 * Database Configuration
 * CPD Inventory System
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'cpd_inventory_system';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    public $conn;
    
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch(PDOException $exception) {
            // Return null instead of echoing error to prevent header issues
            error_log("Connection error: " . $exception->getMessage());
            $this->conn = null;
        }
        
        return $this->conn;
    }
    
    // Test database connection
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            if ($conn) {
                return true;
            }
        } catch(Exception $e) {
            return false;
        }
        return false;
    }
    
    // Initialize database with schema
    public function initializeDatabase() {
        try {
            $conn = $this->getConnection();
            
            // Read and execute schema file
            $schema_file = __DIR__ . '/../database/schema.sql';
            if (file_exists($schema_file)) {
                $schema = file_get_contents($schema_file);
                $conn->exec($schema);
                return true;
            } else {
                throw new Exception("Schema file not found");
            }
        } catch(Exception $e) {
            throw new Exception("Database initialization failed: " . $e->getMessage());
        }
    }
}
?>
