<?php
/**
 * Database Fix for Role Permissions
 * CPD Inventory System
 */

require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "Database connection failed\n";
        exit;
    }
    
    echo "Checking user_roles table structure...\n";
    
    // Get table structure
    $stmt = $db->prepare("DESCRIBE user_roles");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Current table structure:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']}: {$column['Type']} (Null: {$column['Null']}, Default: {$column['Default']})\n";
    }
    
    // Check if permissions column exists and its type
    $permissionsColumn = null;
    foreach ($columns as $column) {
        if ($column['Field'] === 'permissions') {
            $permissionsColumn = $column;
            break;
        }
    }
    
    if (!$permissionsColumn) {
        echo "\n❌ ERROR: permissions column not found!\n";
        exit;
    }
    
    echo "\nPermissions column details:\n";
    echo "- Type: {$permissionsColumn['Type']}\n";
    echo "- Null: {$permissionsColumn['Null']}\n";
    echo "- Default: {$permissionsColumn['Default']}\n";
    
    // Check for constraints
    echo "\nChecking for constraints...\n";
    $stmt = $db->prepare("
        SELECT CONSTRAINT_NAME, CHECK_CLAUSE 
        FROM INFORMATION_SCHEMA.CHECK_CONSTRAINTS 
        WHERE CONSTRAINT_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'user_roles'
    ");
    $stmt->execute();
    $constraints = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($constraints)) {
        echo "No CHECK constraints found on user_roles table\n";
    } else {
        echo "Found constraints:\n";
        foreach ($constraints as $constraint) {
            echo "- {$constraint['CONSTRAINT_NAME']}: {$constraint['CHECK_CLAUSE']}\n";
        }
    }
    
    // Try to fix the permissions column if needed
    if (strpos($permissionsColumn['Type'], 'json') === false) {
        echo "\n⚠️  WARNING: permissions column is not JSON type. Attempting to fix...\n";
        
        try {
            // First, backup existing data
            $stmt = $db->prepare("SELECT role_id, permissions FROM user_roles");
            $stmt->execute();
            $existingData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "Backing up existing permissions data...\n";
            
            // Modify column to JSON type
            $db->exec("ALTER TABLE user_roles MODIFY COLUMN permissions JSON NULL");
            
            echo "✅ SUCCESS: Changed permissions column to JSON type\n";
            
            // Restore data
            $stmt = $db->prepare("UPDATE user_roles SET permissions = :permissions WHERE role_id = :role_id");
            foreach ($existingData as $row) {
                $stmt->execute([
                    ':permissions' => $row['permissions'],
                    ':role_id' => $row['role_id']
                ]);
            }
            
            echo "✅ SUCCESS: Restored existing data\n";
            
        } catch (Exception $e) {
            echo "❌ ERROR: Failed to modify column: " . $e->getMessage() . "\n";
        }
    } else {
        echo "\n✅ Permissions column is already JSON type\n";
    }
    
    // Test inserting a role with null permissions
    echo "\nTesting role creation with null permissions...\n";
    try {
        $testRoleName = 'TEST_ROLE_' . date('His');
        $stmt = $db->prepare("INSERT INTO user_roles (role_name, role_description, permissions) VALUES (?, ?, ?)");
        $result = $stmt->execute([$testRoleName, 'Test role for null permissions', null]);
        
        if ($result) {
            echo "✅ SUCCESS: Role created with null permissions\n";
            
            // Clean up test role
            $stmt = $db->prepare("DELETE FROM user_roles WHERE role_name = ?");
            $stmt->execute([$testRoleName]);
            echo "✅ SUCCESS: Test role cleaned up\n";
        } else {
            echo "❌ FAILED: Could not create role with null permissions\n";
            print_r($stmt->errorInfo());
        }
    } catch (Exception $e) {
        echo "❌ ERROR: " . $e->getMessage() . "\n";
    }
    
    echo "\n🎉 Database fix completed!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
