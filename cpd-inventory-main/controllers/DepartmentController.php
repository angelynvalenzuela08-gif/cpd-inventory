<?php
/**
 * Department Controller
 * CPD Inventory System
 */

require_once __DIR__ . '/../models/Department.php';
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

class DepartmentController {
    private $department;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) {
            throw new Exception('Database connection failed');
        }
        
        $this->department = new Department($db);
    }
    
    // Get all departments
    public function getAllDepartments() {
        header('Content-Type: application/json');
        
        try {
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            
            $departments = $this->department->readAll($limit, $offset);
            $total = $this->department->countAll();
            
            echo json_encode([
                'success' => true,
                'data' => $departments,
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching departments: ' . $e->getMessage()
            ]);
        }
    }
    
    // Get single department
    public function getDepartment($id) {
        header('Content-Type: application/json');
        
        try {
            $this->department->department_id = $id;
            $department = $this->department->readOne();
            
            if ($department) {
                echo json_encode([
                    'success' => true,
                    'data' => $department
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Department not found'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching department: ' . $e->getMessage()
            ]);
        }
    }
    
    // Create new department
    public function createDepartment() {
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
            $errors = $this->department->validate($data);
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Set department properties
            $this->department->department_code = $data['department_code'];
            $this->department->department_name = $data['department_name'];
            $this->department->department_head = isset($data['department_head']) ? $data['department_head'] : '';
            $this->department->contact_number = isset($data['contact_number']) ? $data['contact_number'] : '';
            $this->department->email = isset($data['email']) ? $data['email'] : '';
            
            // Create department
            if ($this->department->create()) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Department created successfully',
                    'department_id' => $this->department->department_id
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create department'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error creating department: ' . $e->getMessage()
            ]);
        }
    }
    
    // Update department
    public function updateDepartment($id) {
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
            
            // Check if department exists
            $this->department->department_id = $id;
            $existing_department = $this->department->readOne();
            
            if (!$existing_department) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Department not found'
                ]);
                return;
            }
            
            // Validate data (update mode)
            $errors = $this->department->validate($data, true);
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Set department properties
            $this->department->department_code = $data['department_code'];
            $this->department->department_name = $data['department_name'];
            $this->department->department_head = isset($data['department_head']) ? $data['department_head'] : '';
            $this->department->contact_number = isset($data['contact_number']) ? $data['contact_number'] : '';
            $this->department->email = isset($data['email']) ? $data['email'] : '';
            
            // Update department
            if ($this->department->update()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Department updated successfully'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update department'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error updating department: ' . $e->getMessage()
            ]);
        }
    }
    
    // Delete department
    public function deleteDepartment($id) {
        header('Content-Type: application/json');
        
        try {
            // Check if department exists
            $this->department->department_id = $id;
            $existing_department = $this->department->readOne();
            
            if (!$existing_department) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Department not found'
                ]);
                return;
            }
            
            // Delete department
            if ($this->department->delete()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Department deleted successfully'
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Cannot delete department. It is being used by users.'
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting department: ' . $e->getMessage()
            ]);
        }
    }
    
    // Get department statistics
    public function getDepartmentStats() {
        header('Content-Type: application/json');
        
        try {
            $stats = $this->department->getStatistics();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'totalDepartments' => (int)$stats['total_departments'],
                    'departmentsWithHead' => (int)$stats['departments_with_head'],
                    'departmentsWithEmail' => (int)$stats['departments_with_email']
                ]
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error fetching department statistics: ' . $e->getMessage()
            ]);
        }
    }
    
    // Search departments
    public function searchDepartments() {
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
            
            $departments = $this->department->search($keyword, $limit, $offset);
            
            echo json_encode([
                'success' => true,
                'data' => $departments,
                'keyword' => $keyword,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error searching departments: ' . $e->getMessage()
            ]);
        }
    }
}

// Handle API requests
if (isset($_GET['action'])) {
    $controller = new DepartmentController();
    
    switch ($_GET['action']) {
        case 'getAll':
            $controller->getAllDepartments();
            break;
        case 'get':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->getDepartment($id);
            break;
        case 'create':
            $controller->createDepartment();
            break;
        case 'update':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->updateDepartment($id);
            break;
        case 'delete':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $controller->deleteDepartment($id);
            break;
        case 'stats':
            $controller->getDepartmentStats();
            break;
        case 'search':
            $controller->searchDepartments();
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
