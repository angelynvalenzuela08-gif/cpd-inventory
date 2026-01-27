<?php
/**
 * Role Controller
 * CPD Inventory System
 */

require_once __DIR__ . '/../models/Role.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/helpers.php';

// Add missing sanitizeInput function if not in helpers
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}

class RoleController {
    private $role;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) {
            throw new Exception('Database connection failed');
        }
        
        $this->role = new Role($db);
    }
    
    // Get all roles
    public function getAllRoles() {
        header('Content-Type: application/json');
        
        try {
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            
            $roles = $this->role->readAll($limit, $offset);
            $total = $this->role->countAll();
            
            echo json_encode([
                'success' => true,
                'data' => $roles,
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching roles: ' . $e->getMessage()
            ]);
        }
    }
    
    // Get single role
    public function getRole($id) {
        header('Content-Type: application/json');
        
        try {
            $this->role->role_id = $id;
            $role = $this->role->readOne();
            
            if ($role) {
                echo json_encode([
                    'success' => true,
                    'data' => $role
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Role not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching role: ' . $e->getMessage()
            ]);
        }
    }
    
    // Create new role
    public function createRole() {
        header('Content-Type: application/json');
        
        try {
            // Get POST data
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ]);
                return;
            }
            
            // Validate data
            $errors = $this->role->validate($data);
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Validate permissions JSON if provided
            if (isset($data['permissions']) && $data['permissions'] !== null && $data['permissions'] !== '') {
                json_decode($data['permissions']);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid JSON format in permissions field: ' . json_last_error_msg()
                    ]);
                    return;
                }
            }
            
            // Set role properties
            $this->role->role_name = $data['role_name'];
            $this->role->role_description = $data['role_description'];
            $this->role->permissions = isset($data['permissions']) && $data['permissions'] !== '' ? $data['permissions'] : null;
            
            // Create role
            if ($this->role->create()) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Role created successfully',
                    'role_id' => $this->role->role_id
                ]);
            } else {
                // Get detailed error information
                $errorInfo = $this->role->getLastError();
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create role',
                    'error_details' => $errorInfo
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error creating role: ' . $e->getMessage()
            ]);
        }
    }
    
    // Update role
    public function updateRole($id) {
        header('Content-Type: application/json');
        
        try {
            // Get POST data
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!$data) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ]);
                return;
            }
            
            // Check if role exists
            $this->role->role_id = $id;
            $existing_role = $this->role->readOne();
            
            if (!$existing_role) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Role not found'
                ]);
                return;
            }
            
            // Validate data (update mode)
            $errors = $this->role->validate($data, true);
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Validate permissions JSON if provided
            if (isset($data['permissions']) && $data['permissions'] !== null && $data['permissions'] !== '') {
                json_decode($data['permissions']);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Invalid JSON format in permissions field: ' . json_last_error_msg()
                    ]);
                    return;
                }
            }
            
            // Set role properties
            $this->role->role_name = $data['role_name'];
            $this->role->role_description = $data['role_description'];
            $this->role->permissions = isset($data['permissions']) && $data['permissions'] !== '' ? $data['permissions'] : null;
            
            // Update role
            if ($this->role->update()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Role updated successfully'
                ]);
            } else {
                // Get detailed error information
                $errorInfo = $this->role->getLastError();
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update role',
                    'error_details' => $errorInfo
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error updating role: ' . $e->getMessage()
            ]);
        }
    }
    
    // Delete role
    public function deleteRole($id) {
        header('Content-Type: application/json');
        
        try {
            // Check if role exists
            $this->role->role_id = $id;
            $existing_role = $this->role->readOne();
            
            if (!$existing_role) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Role not found'
                ]);
                return;
            }
            
            // Delete role
            if ($this->role->delete()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Role deleted successfully'
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Cannot delete role. It is being used by users.'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting role: ' . $e->getMessage()
            ]);
        }
    }
    
    // Get role statistics
    public function getRoleStats() {
        header('Content-Type: application/json');
        
        try {
            $stats = $this->role->getStatistics();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'totalRoles' => (int)$stats['total_roles'],
                    'rolesWithPermissions' => (int)$stats['roles_with_permissions']
                ]
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching role statistics: ' . $e->getMessage()
            ]);
        }
    }
    
    // Search roles
    public function searchRoles() {
        header('Content-Type: application/json');
        
        try {
            $keyword = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            
            if (empty($keyword)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Search keyword is required'
                ]);
                return;
            }
            
            $roles = $this->role->search($keyword, $limit, $offset);
            
            echo json_encode([
                'success' => true,
                'data' => $roles,
                'keyword' => $keyword,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error searching roles: ' . $e->getMessage()
            ]);
        }
    }
}

// Handle API requests
if (isset($_GET['action'])) {
    $controller = new RoleController();
    
    switch ($_GET['action']) {
        case 'getAll':
            $controller->getAllRoles();
            break;
        case 'get':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->getRole($id);
            break;
        case 'create':
            $controller->createRole();
            break;
        case 'update':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->updateRole($id);
            break;
        case 'delete':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->deleteRole($id);
            break;
        case 'stats':
            $controller->getRoleStats();
            break;
        case 'search':
            $controller->searchRoles();
            break;
        default:
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Action not found'
            ]);
    }
}
?>
