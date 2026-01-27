<?php
// Database initialization script
require_once 'config/database.php';

echo "Initializing Database...\n";

$database = new Database();

if ($database->testConnection()) {
    echo "✓ Database connection successful\n";
    
    try {
        $database->initializeDatabase();
        echo "✓ Database schema initialized successfully\n";
    } catch (Exception $e) {
        echo "Schema initialization: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ Database connection failed - please check MySQL configuration\n";
    echo "Make sure:\n";
    echo "1. MySQL server is running\n";
    echo "2. Database 'cpd_inventory_system' exists\n";
    echo "3. User 'root' has proper permissions\n";
}
?>
