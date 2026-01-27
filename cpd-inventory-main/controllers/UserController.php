<?php
/**
 * User Controller
 * CPD Inventory System
 */

require_once __DIR__ . '/../models/User.php';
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

class UserController {
    private $user;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) {
            throw new Exception('Database connection failed');
        }
        
        $this->user = new User($db);
    }
    
    // Get all users
    public function getAllUsers() {
        header('Content-Type: application/json');
        
        try {
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            
            $users = $this->user->readAll($limit, $offset);
            $total = $this->user->countAll();
            
            echo json_encode([
                'success' => true,
                'data' => $users,
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching users: ' . $e->getMessage()
            ]);
        }
    }
    
    // Get single user
    public function getUser($id) {
        header('Content-Type: application/json');
        
        try {
            $this->user->user_id = $id;
            $user = $this->user->readOne();
            
            if ($user) {
                echo json_encode([
                    'success' => true,
                    'data' => $user
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching user: ' . $e->getMessage()
            ]);
        }
    }
    
    // Create new user
    public function createUser() {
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
            $errors = $this->user->validate($data);
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Set user properties
            $this->user->username = $data['username'];
            $this->user->password_hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $this->user->email = $data['email'];
            $this->user->full_name = $data['full_name'];
            $this->user->role_id = $data['role_id'];
            $this->user->department_id = $data['department_id'];
            $this->user->is_active = isset($data['is_active']) ? $data['is_active'] : 1;
            
            // Create user
            if ($this->user->create()) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'User created successfully',
                    'user_id' => $this->user->user_id
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create user'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error creating user: ' . $e->getMessage()
            ]);
        }
    }
    
    // Update user
    public function updateUser($id) {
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
            
            // Check if user exists
            $this->user->user_id = $id;
            $existing_user = $this->user->readOne();
            
            if (!$existing_user) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'User not found'
                ]);
                return;
            }
            
            // Validate data (update mode)
            $errors = $this->user->validate($data, true);
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Set user properties
            $this->user->username = $data['username'];
            $this->user->email = $data['email'];
            $this->user->full_name = $data['full_name'];
            $this->user->role_id = $data['role_id'];
            $this->user->department_id = $data['department_id'];
            $this->user->is_active = isset($data['is_active']) ? $data['is_active'] : 1;
            
            // Update user
            if ($this->user->update()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'User updated successfully'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update user'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error updating user: ' . $e->getMessage()
            ]);
        }
    }
    
    // Delete user
    public function deleteUser($id) {
        header('Content-Type: application/json');
        
        try {
            // Check if user exists
            $this->user->user_id = $id;
            $existing_user = $this->user->readOne();
            
            if (!$existing_user) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'User not found'
                ]);
                return;
            }
            
            // Delete user
            if ($this->user->delete()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'User deleted successfully'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to delete user'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting user: ' . $e->getMessage()
            ]);
        }
    }
    
    // Toggle user status
    public function toggleUserStatus($id) {
        header('Content-Type: application/json');
        
        try {
            // Check if user exists
            $this->user->user_id = $id;
            $existing_user = $this->user->readOne();
            
            if (!$existing_user) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'User not found'
                ]);
                return;
            }
            
            // Toggle status
            $new_status = $existing_user['is_active'] == 1 ? 0 : 1;
            $this->user->is_active = $new_status;
            
            if ($this->user->update()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'User status updated successfully',
                    'new_status' => $new_status
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update user status'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error updating user status: ' . $e->getMessage()
            ]);
        }
    }
    
    // Get user statistics
    public function getUserStats() {
        header('Content-Type: application/json');
        
        try {
            $stats = $this->user->getStatistics();
            $active_users = $this->user->countActive();
            $inactive_users = $stats['total_users'] - $active_users;
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'totalUsers' => (int)$stats['total_users'],
                    'activeUsers' => (int)$active_users,
                    'inactiveUsers' => (int)$inactive_users,
                    'rolesCount' => (int)$stats['roles_count'],
                    'departmentsCount' => (int)$stats['departments_count']
                ]
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching user statistics: ' . $e->getMessage()
            ]);
        }
    }
    
    // Search users
    public function searchUsers() {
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
            
            $users = $this->user->search($keyword, $limit, $offset);
            
            echo json_encode([
                'success' => true,
                'data' => $users,
                'keyword' => $keyword,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error searching users: ' . $e->getMessage()
            ]);
        }
    }
}

// Handle API requests
if (isset($_GET['action'])) {
    $controller = new UserController();
    
    switch ($_GET['action']) {
        case 'getAll':
            $controller->getAllUsers();
            break;
        case 'get':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->getUser($id);
            break;
        case 'create':
            $controller->createUser();
            break;
        case 'update':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->updateUser($id);
            break;
        case 'delete':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->deleteUser($id);
            break;
        case 'toggleStatus':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->toggleUserStatus($id);
            break;
        case 'stats':
            $controller->getUserStats();
            break;
        case 'search':
            $controller->searchUsers();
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
