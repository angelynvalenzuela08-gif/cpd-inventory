<?php
/**
 * Procurement Controller
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Procurement.php';
require_once __DIR__ . '/../models/Inventory.php';

class ProcurementController {
    private $db;
    private $procurement;
    private $inventory;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->procurement = new Procurement($this->db);
        $this->inventory = new Inventory($this->db);
    }
    
    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                // Supplier Actions
                case 'add_supplier':
                    return $this->addSupplier();
                case 'update_supplier':
                    return $this->updateSupplier();
                case 'delete_supplier':
                    return $this->deleteSupplier();
                case 'toggle_supplier_status':
                    return $this->toggleSupplierStatus();
                
                // PO Actions
                case 'create_po':
                    return $this->createPO();
                case 'update_po_status':
                    return $this->updatePOStatus();
                
                // PR Actions
                case 'create_pr':
                    return $this->createPR();
                case 'update_pr_status':
                    return $this->updatePRStatus();
                
                // Catalog Actions
                case 'add_catalog_item':
                    return $this->addToCatalog();
                
                // History
                case 'get_supplier_history':
                    return $this->getSupplierHistory();

                // Approval
                case 'approve_pr':
                    return $this->approvePR();
            }
        }
        return null;
    }
    
    // ==========================================
    // Data Retrieval Methods
    // ==========================================
    
    public function getDashboardData() {
        $prs = $this->procurement->getPRs();
        
        // Attach items to each PR
        foreach ($prs as &$pr) {
            $pr['items'] = $this->procurement->getPRItems($pr['pr_id']);
        }
        
        return [
            'suppliers' => $this->procurement->getSuppliers(true), // Include inactive
            'purchase_orders' => $this->procurement->getPOs(),
            'purchase_requests' => $prs,
            'catalog' => $this->procurement->getCatalog(),
            'monthly_expenses' => $this->procurement->getMonthlyExpenses(),
            'supplier_performance' => $this->procurement->getSupplierPerformance(),
            'inventory_items' => $this->inventory->readAll(1000) // Get all items for dropdown
        ];
    }
    
    // ==========================================
    // Action Handlers
    // ==========================================
    
    private function addSupplier() {
        if ($this->procurement->createSupplier($_POST)) {
            return ['status' => 'success', 'message' => 'Supplier added successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to add supplier'];
    }
    
    private function updateSupplier() {
        $id = $_POST['supplier_id'];
        if ($this->procurement->updateSupplier($id, $_POST)) {
            return ['status' => 'success', 'message' => 'Supplier updated successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to update supplier'];
    }
    
    private function deleteSupplier() {
        $id = $_POST['supplier_id'];
        if ($this->procurement->deleteSupplier($id)) {
            return ['status' => 'success', 'message' => 'Supplier deleted successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to delete supplier'];
    }

    private function toggleSupplierStatus() {
        $id = $_POST['supplier_id'];
        if ($this->procurement->toggleSupplierStatus($id)) {
            return ['status' => 'success', 'message' => 'Supplier status updated successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to update supplier status'];
    }
    
    private function createPO() {
        // Prepare items array from POST data
        // Assuming items are passed as arrays: item_desc[], quantity[], unit_cost[]
        $items = [];
        if (isset($_POST['item_desc'])) {
            for ($i = 0; $i < count($_POST['item_desc']); $i++) {
                if (!empty($_POST['item_desc'][$i])) {
                    $items[] = [
                        'item_description' => $_POST['item_desc'][$i],
                        'quantity' => $_POST['quantity'][$i],
                        'unit_cost' => $_POST['unit_cost'][$i],
                        'unit_of_measure' => $_POST['uom'][$i] ?? 'pcs',
                        'item_id' => $_POST['item_id'][$i] ?? null
                    ];
                }
            }
        }
        
        $data = [
            'supplier_id' => $_POST['supplier_id'],
            'order_date' => $_POST['order_date'],
            'expected_delivery_date' => $_POST['expected_delivery_date'],
            'total_amount' => $_POST['total_amount'], // Should calculate this server-side ideally
            'created_by' => $_SESSION['user_id'] ?? 1, // Fallback to 1 if no session
            'items' => $items
        ];
        
        if ($this->procurement->createPO($data)) {
            return ['status' => 'success', 'message' => 'Purchase Order created successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to create Purchase Order'];
    }
    
    private function updatePOStatus() {
        $userId = $_SESSION['user_id'] ?? 1;
        if ($this->procurement->updatePOStatus($_POST['po_id'], $_POST['status'], $userId)) {
            return ['status' => 'success', 'message' => 'PO Status updated successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to update PO Status'];
    }
    
    private function createPR() {
        // Similar item handling
        $items = [];
        if (isset($_POST['pr_item_desc'])) {
            for ($i = 0; $i < count($_POST['pr_item_desc']); $i++) {
                if (!empty($_POST['pr_item_desc'][$i])) {
                    $items[] = [
                        'item_description' => $_POST['pr_item_desc'][$i],
                        'quantity' => $_POST['pr_quantity'][$i],
                        'unit_cost' => $_POST['pr_unit_cost'][$i] ?? 0,
                        'unit_of_measure' => $_POST['pr_uom'][$i] ?? 'pcs'
                    ];
                }
            }
        }

        $data = [
            'user_id' => $_SESSION['user_id'] ?? 1,
            'department' => $_POST['department'],
            'purpose' => $_POST['purpose'],
            'items' => $items
        ];

        if ($this->procurement->createPR($data)) {
            return ['status' => 'success', 'message' => 'Purchase Request submitted successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to submit Purchase Request'];
    }
    
    private function updatePRStatus() {
        if ($this->procurement->updatePRStatus($_POST['pr_id'], $_POST['status'])) {
            return ['status' => 'success', 'message' => 'PR Status updated successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to update PR Status'];
    }

    private function approvePR() {
        $pr_id = $_POST['pr_id'];
        $action = $_POST['action_type']; // Approve or Reject
        
        $role_name = $_SESSION['role_name'] ?? '';
        $role_type = '';
        
        // Determine role type based on session or input
        if (isset($_POST['role_type']) && in_array($_POST['role_type'], ['dept_head', 'supply_officer'])) {
            $role_type = $_POST['role_type'];
        } else {
            // Auto-detect
            if (strpos($role_name, 'Department Head') !== false) {
                $role_type = 'dept_head';
            } elseif (strpos($role_name, 'Supply Officer') !== false) {
                $role_type = 'supply_officer';
            } elseif ($role_name === 'System Administrator') {
                // Admin defaults to dept_head if not specified, or could be handled in UI
                $role_type = 'dept_head'; 
            }
        }
        
        if (empty($role_type)) {
            return ['status' => 'error', 'message' => 'Unauthorized role for approval'];
        }
        
        $user_id = $_SESSION['user_id'] ?? 1;
        
        if ($this->procurement->approvePR($pr_id, $role_type, $user_id, $action)) {
             return ['status' => 'success', 'message' => 'PR ' . $action . 'ed successfully'];
        }
        return ['status' => 'error', 'message' => 'Failed to update PR Approval'];
    }
    
    private function addToCatalog() {
        if ($this->procurement->addToCatalog($_POST)) {
            return ['status' => 'success', 'message' => 'Item added to catalog'];
        }
        return ['status' => 'error', 'message' => 'Failed to add item to catalog'];
    }

    private function getSupplierHistory() {
        $supplier_id = $_POST['supplier_id'];
        $history = $this->procurement->getSupplierTransactionHistory($supplier_id);
        // Format dates and currency for display
        foreach ($history as &$record) {
            $record['formatted_date'] = date('M d, Y', strtotime($record['order_date']));
            $record['formatted_amount'] = number_format($record['total_amount'], 2);
        }
        return ['status' => 'success', 'data' => $history];
    }
}
?>
