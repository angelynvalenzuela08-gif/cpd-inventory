<?php
/**
 * Inventory Controller
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Inventory.php';
require_once __DIR__ . '/../models/InventoryTransaction.php';

class InventoryController {
    public $db;
    private $inventory;
    private $transaction;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->inventory = new Inventory($this->db);
        $this->transaction = new InventoryTransaction($this->db);
    }
    
    public function handleRequest() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (isset($_POST['action'])) {
                    error_log("Handling action: " . $_POST['action']);
                    
                    switch ($_POST['action']) {
                        case 'add_product':
                            return $this->addProduct();
                        case 'stock_in':
                            return $this->stockIn();
                        case 'stock_out':
                            return $this->stockOut();
                        case 'adjustment':
                            return $this->adjustStock();
                        case 'adjust_quantity':
                            return $this->adjustQuantity();
                        case 'edit_product':
                            return $this->editProduct();
                        case 'delete_product':
                            return $this->deleteProduct();
                        case 'add_category':
                            return $this->addCategory();
                        case 'edit_category':
                            return $this->editCategory();
                        case 'delete_category':
                            return $this->deleteCategory();
                        case 'bulk_add_items':
                            return $this->bulkAddItems();
                        case 'export_report':
                            return $this->exportReport();
                        default:
                            error_log("Invalid action: " . $_POST['action']);
                            return ['status' => 'error', 'message' => 'Invalid action: ' . $_POST['action']];
                    }
                } else {
                    error_log("No action specified in POST request");
                    return ['status' => 'error', 'message' => 'No action specified'];
                }
            } else {
                error_log("Not a POST request");
                return ['status' => 'error', 'message' => 'Invalid request method'];
            }
        } catch (Exception $e) {
            error_log("Exception in handleRequest: " . $e->getMessage());
            return ['status' => 'error', 'message' => 'System error: ' . $e->getMessage()];
        }
    }
    
    private function addProduct() {
        try {
            error_log("addProduct called with POST data: " . print_r($_POST, true));
            
            // Generate item code automatically
            $category_code = 'GEN';
            if (!empty($_POST['category_id'])) {
                $query = "SELECT category_code FROM item_categories WHERE category_id = :category_id";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":category_id", $_POST['category_id']);
                $stmt->execute();
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $category_code = $row['category_code'] ?? 'GEN';
            }
            
            $this->inventory->item_code = $this->inventory->generateItemCode($category_code);
            $this->inventory->item_description = $_POST['item_description'];
            $this->inventory->category_id = $_POST['category_id'];
            $this->inventory->unit_of_measure = $_POST['unit'];
            $this->inventory->item_type = 'Consumable'; // Default to consumable for office supplies
            
            error_log("Inventory object set with code: " . $this->inventory->item_code);
            
            // Validate inputs
            $validation_data = [
                'item_code' => $this->inventory->item_code,
                'item_description' => $this->inventory->item_description,
                'category_id' => $this->inventory->category_id,
                'unit_of_measure' => $this->inventory->unit_of_measure,
                'item_type' => $this->inventory->item_type
            ];
            
            $errors = $this->inventory->validate($validation_data);
            if (!empty($errors)) {
                error_log("Validation errors: " . print_r($errors, true));
                return ['status' => 'error', 'message' => implode(', ', $errors)];
            }
            
            // Handle specifications
            $specs = $_POST['specifications'] ?? '';
            $specs = htmlspecialchars(strip_tags($specs));
            $this->inventory->specifications = json_encode(['details' => $specs]);
            
            // Set reorder level based on unit type
            $reorder_levels = [
                'box' => 2,
                'pack' => 3,
                'pieces' => 10,
                'rolls' => 4,
                'units' => 5
            ];
            $this->inventory->reorder_level = $reorder_levels[$_POST['unit']] ?? 5;
            
            $this->inventory->acquisition_cost = $_POST['acquisition_cost'] ?? 0;
            $this->inventory->is_active = 1;
            
            error_log("About to create inventory item");
            
            if ($this->inventory->create()) {
                error_log("Inventory item created successfully with ID: " . $this->inventory->item_id);
                
                // If initial quantity provided, create stock-in transaction
                $initial_quantity = intval($_POST['initial_quantity'] ?? 0);
                if ($initial_quantity > 0) {
                    error_log("Creating initial stock transaction for quantity: " . $initial_quantity);
                    
                    $data = [
                        'date' => date('Y-m-d'),
                        'type' => 'Receipt',
                        'ref_type' => 'Initial Stock',
                        'ref_number' => 'INIT-' . date('Ymd'),
                        'item_id' => $this->inventory->item_id,
                        'quantity' => $initial_quantity,
                        'unit_cost' => $this->inventory->acquisition_cost,
                        'total_cost' => $initial_quantity * $this->inventory->acquisition_cost,
                        'from_location' => 'Initial Setup',
                        'to_location' => 'Warehouse',
                        'requested_by' => $_SESSION['user_id'] ?? 1,
                        'received_by' => $_SESSION['user_id'] ?? 1,
                        'remarks' => 'Initial stock entry'
                    ];
                    
                    $this->transaction->create($data);
                }
                
                return ['status' => 'success', 'message' => 'Product added successfully'];
            } else {
                error_log("Failed to create inventory item");
                return ['status' => 'error', 'message' => 'Failed to add product - database error'];
            }
        } catch (Exception $e) {
            error_log("Exception in addProduct: " . $e->getMessage());
            return ['status' => 'error', 'message' => 'Error adding product: ' . $e->getMessage()];
        }
    }
    
    private function stockIn() {
        $quantity = floatval($_POST['quantity']);
        $unit_cost = floatval($_POST['unit_cost'] ?? 0);
        
        $data = [
            'date' => $_POST['date'],
            'type' => 'Receipt',
            'ref_type' => 'PO', // Default or from input
            'ref_number' => $_POST['reference_no'] ?? '',
            'item_id' => $_POST['item_id'],
            'quantity' => $quantity,
            'unit_cost' => $unit_cost,
            'total_cost' => ($quantity * $unit_cost),
            'from_location' => $_POST['supplier'] ?? 'External Supplier',
            'to_location' => 'Warehouse',
            'requested_by' => $_SESSION['user_id'] ?? 1, // Fallback for dev
            'received_by' => $_SESSION['user_id'] ?? 1,
            'remarks' => $_POST['remarks'] ?? 'Stock In'
        ];
        
        $result = $this->transaction->create($data);
        if ($result === true) {
            return ['status' => 'success', 'message' => 'Stock In recorded successfully'];
        } else {
            return ['status' => 'error', 'message' => $result];
        }
    }
    
    private function stockOut() {
        $quantity = floatval($_POST['quantity']);
        
        $data = [
            'date' => $_POST['date'],
            'type' => 'Issuance',
            'ref_type' => 'Others',
            'ref_number' => $_POST['reference_no'] ?? '',
            'item_id' => $_POST['item_id'],
            'quantity' => $quantity,
            'unit_cost' => 0, // Usually FIFO/Avg cost, simplifying for now
            'total_cost' => 0,
            'from_location' => 'Warehouse',
            'to_location' => $_POST['recipient'] ?? 'Department',
            'requested_by' => $_SESSION['user_id'] ?? 1,
            'received_by' => $_SESSION['user_id'] ?? 1,
            'remarks' => $_POST['reason'] ?? 'Stock Out'
        ];
        
        $result = $this->transaction->create($data);
        if ($result === true) {
            return ['status' => 'success', 'message' => 'Stock Out recorded successfully'];
        } else {
            return ['status' => 'error', 'message' => $result];
        }
    }
    
    private function adjustStock() {
        // Logic: Input is usually "New Quantity". We need to calculate diff.
        // For now, let's assume the user inputs the DIFFERENCE (e.g., +5 or -2)
        // Or simpler: User inputs "Actual Count", we calculate diff.
        // Let's go with "Adjustment Qty" (+/-) as per simple requirement "adjust inventory quantities".
        
        $quantity = floatval($_POST['quantity']);
        
        $data = [
            'date' => date('Y-m-d'),
            'type' => 'Adjustment',
            'ref_type' => 'Others',
            'ref_number' => 'ADJ-' . date('Ymd'),
            'item_id' => $_POST['item_id'],
            'quantity' => $quantity, // Can be negative
            'unit_cost' => 0,
            'total_cost' => 0,
            'from_location' => 'N/A',
            'to_location' => 'N/A',
            'requested_by' => $_SESSION['user_id'] ?? 1,
            'received_by' => $_SESSION['user_id'] ?? 1,
            'remarks' => $_POST['reason'] ?? 'Inventory Adjustment'
        ];
        
        $result = $this->transaction->create($data);
        if ($result === true) {
            return ['status' => 'success', 'message' => 'Stock Adjustment recorded successfully'];
        } else {
            return ['status' => 'error', 'message' => $result];
        }
    }
    
    public function getDashboardData() {
        return [
            'stats' => $this->inventory->getDashboardStats(),
            'recent_transactions' => $this->transaction->getRecent(5),
            'low_stock_items' => $this->inventory->getLowStockItems(5)
        ];
    }
    
    public function getProducts($search = '', $sort_by = 'item_description', $order = 'ASC', $type = null) {
        return $this->inventory->search($search, $sort_by, $order, $type);
    }
    
    public function getItem($item_id) {
        $this->inventory->item_id = $item_id;
        return $this->inventory->readOne();
    }
    
    public function getCategory($category_id) {
        $query = "SELECT category_id, category_code, category_name, description 
                  FROM item_categories 
                  WHERE category_id = :category_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":category_id", $category_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getReportData($type, $start_date = null, $end_date = null) {
        if ($type === 'issuance') {
            return $this->transaction->getReport($start_date, $end_date, 'Issuance');
        } elseif ($type === 'balance') {
            return $this->inventory->getInventoryBalanceReport();
        } elseif ($type === 'property') {
            return $this->inventory->getPropertyAccountabilityReport();
        }
        return [];
    }


    private function editProduct() {
        // Map POST data to Inventory model properties
        $this->inventory->item_id = $_POST['item_id'];
        $this->inventory->item_description = $_POST['item_description'];
        $this->inventory->category_id = $_POST['category_id'];
        $this->inventory->unit_of_measure = $_POST['unit'];
        $this->inventory->item_type = $_POST['item_type'];
        
        // Extended properties
        $this->inventory->reorder_level = $_POST['reorder_level'] ?? 10;
        $this->inventory->property_number = $_POST['property_number'] ?? '';
        $this->inventory->current_condition = $_POST['current_condition'] ?? 'Serviceable';
        $this->inventory->serial_number = $_POST['serial_number'] ?? '';
        $this->inventory->acquisition_date = !empty($_POST['acquisition_date']) ? $_POST['acquisition_date'] : null;
        $this->inventory->acquisition_cost = $_POST['acquisition_cost'] ?? 0;
        $this->inventory->assigned_to = $_POST['assigned_to'] ?? '';

        $specs = $_POST['specifications'] ?? '';
        $specs = htmlspecialchars(strip_tags($specs)); // Sanitize content before JSON encoding
        $this->inventory->specifications = json_encode(['details' => $specs]);
        
        // Note: Code, Barcode, QR usually shouldn't change or need separate validation
        
        // Validate inputs (skip item_code check for update if not changing)
        // But we need item_code to validate? validate() checks if code exists if it's not update.
        // For update, we usually pass true as second arg to validate.
        // However, we didn't map item_code from POST in editProduct (it might be disabled in form).
        // Let's assume item_code is not editable or we fetch it first.
        
        if ($this->inventory->update()) {
            return ['status' => 'success', 'message' => 'Product updated successfully'];
        } else {
            return ['status' => 'error', 'message' => 'Failed to update product'];
        }
    }

    private function deleteProduct() {
        $this->inventory->item_id = $_POST['item_id'];
        
        if ($this->inventory->delete()) {
            return ['status' => 'success', 'message' => 'Product deleted successfully'];
        } else {
            return ['status' => 'error', 'message' => 'Failed to delete product'];
        }
    }
    
    private function addCategory() {
        $category_code = $_POST['category_code'] ?? '';
        $category_name = $_POST['category_name'] ?? '';
        $description = $_POST['description'] ?? '';
        
        // Validate inputs
        if (empty($category_code) || empty($category_name)) {
            return ['status' => 'error', 'message' => 'Category code and name are required'];
        }
        
        // Check if category code already exists
        $query = "SELECT COUNT(*) as count FROM item_categories WHERE category_code = :category_code";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":category_code", $category_code);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row['count'] > 0) {
            return ['status' => 'error', 'message' => 'Category code already exists'];
        }
        
        // Insert new category
        $query = "INSERT INTO item_categories (category_code, category_name, description) 
                  VALUES (:category_code, :category_name, :description)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":category_code", $category_code);
        $stmt->bindParam(":category_name", $category_name);
        $stmt->bindParam(":description", $description);
        
        if ($stmt->execute()) {
            return ['status' => 'success', 'message' => 'Category added successfully'];
        } else {
            return ['status' => 'error', 'message' => 'Failed to add category'];
        }
    }
    
    private function editCategory() {
        $category_id = $_POST['category_id'] ?? 0;
        $category_code = $_POST['category_code'] ?? '';
        $category_name = $_POST['category_name'] ?? '';
        $description = $_POST['description'] ?? '';
        
        // Validate inputs
        if (empty($category_id) || empty($category_code) || empty($category_name)) {
            return ['status' => 'error', 'message' => 'Category ID, code, and name are required'];
        }
        
        // Check if category code already exists (excluding current category)
        $query = "SELECT COUNT(*) as count FROM item_categories WHERE category_code = :category_code AND category_id != :category_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":category_code", $category_code);
        $stmt->bindParam(":category_id", $category_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row['count'] > 0) {
            return ['status' => 'error', 'message' => 'Category code already exists'];
        }
        
        // Update category
        $query = "UPDATE item_categories 
                  SET category_code = :category_code, 
                      category_name = :category_name, 
                      description = :description 
                  WHERE category_id = :category_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":category_id", $category_id);
        $stmt->bindParam(":category_code", $category_code);
        $stmt->bindParam(":category_name", $category_name);
        $stmt->bindParam(":description", $description);
        
        if ($stmt->execute()) {
            return ['status' => 'success', 'message' => 'Category updated successfully'];
        } else {
            return ['status' => 'error', 'message' => 'Failed to update category'];
        }
    }
    
    private function deleteCategory() {
        $category_id = $_POST['category_id'] ?? 0;
        
        if (empty($category_id)) {
            return ['status' => 'error', 'message' => 'Invalid category ID'];
        }
        
        try {
            // Check if category has items
            $query = "SELECT COUNT(*) as count FROM inventory_items WHERE category_id = :category_id AND is_active = 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":category_id", $category_id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row['count'] > 0) {
                // Update items to uncategorized (category_id = NULL)
                $query = "UPDATE inventory_items SET category_id = NULL WHERE category_id = :category_id";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(":category_id", $category_id);
                
                if (!$stmt->execute()) {
                    return ['status' => 'error', 'message' => 'Failed to uncategorize items in this category'];
                }
            }
            
            // Delete the category
            $query = "DELETE FROM item_categories WHERE category_id = :category_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":category_id", $category_id);
            
            if ($stmt->execute()) {
                return ['status' => 'success', 'message' => 'Category deleted successfully'];
            } else {
                return ['status' => 'error', 'message' => 'Failed to delete category'];
            }
        } catch (Exception $e) {
            error_log("Exception in deleteCategory: " . $e->getMessage());
            return ['status' => 'error', 'message' => 'Error deleting category: ' . $e->getMessage()];
        }
    }
    
    private function bulkAddItems() {
        error_log("bulkAddItems method called");
        error_log("POST data: " . print_r($_POST, true));
        
        try {
            $items = $_POST['items'] ?? [];
            error_log("Items array: " . print_r($items, true));
            
            if (empty($items)) {
                error_log("No items provided");
                return ['status' => 'error', 'message' => 'No items provided'];
            }
            
            $success_count = 0;
            $error_count = 0;
            $errors = [];
            
            // Begin transaction for bulk operation
            $this->db->beginTransaction();
            error_log("Database transaction started");
            
            foreach ($items as $index => $item_data) {
                error_log("Processing item $index: " . print_r($item_data, true));
                
                // Validate required fields
                if (empty($item_data['item_description']) || empty($item_data['unit_of_measure']) || empty($item_data['category_id'])) {
                    $errors[] = "Row " . ($index + 1) . ": Missing required fields";
                    $error_count++;
                    continue;
                }
                
                // Generate item code
                $category_code = 'GEN';
                if (!empty($item_data['category_id'])) {
                    $query = "SELECT category_code FROM item_categories WHERE category_id = :category_id";
                    $stmt = $this->db->prepare($query);
                    $stmt->bindParam(":category_id", $item_data['category_id']);
                    $stmt->execute();
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    $category_code = $row['category_code'] ?? 'GEN';
                }
                
                // Set inventory properties
                $this->inventory->item_code = $this->inventory->generateItemCode($category_code);
                $this->inventory->item_description = $item_data['item_description'];
                $this->inventory->category_id = $item_data['category_id'];
                $this->inventory->unit_of_measure = $item_data['unit_of_measure'];
                $this->inventory->item_type = 'Consumable';
                
                // Handle specifications
                $specs = $item_data['specifications'] ?? '';
                $specs = htmlspecialchars(strip_tags($specs));
                $this->inventory->specifications = json_encode(['details' => $specs]);
                
                // Set reorder level based on unit type
                $reorder_levels = [
                    'box' => 2,
                    'pack' => 3,
                    'pieces' => 10,
                    'rolls' => 4,
                    'units' => 5
                ];
                $this->inventory->reorder_level = $reorder_levels[$item_data['unit_of_measure']] ?? 5;
                
                $this->inventory->acquisition_cost = floatval($item_data['acquisition_cost'] ?? 0);
                $this->inventory->is_active = 1;
                
                error_log("Creating inventory item: " . $this->inventory->item_description);
                
                // Create inventory item
                if ($this->inventory->create()) {
                    error_log("Inventory item created successfully");
                    
                    // Create initial stock transaction if quantity > 0
                    $initial_quantity = intval($item_data['initial_quantity'] ?? 0);
                    if ($initial_quantity > 0) {
                        error_log("Creating stock transaction for quantity: $initial_quantity");
                        
                        $transaction_data = [
                            'date' => date('Y-m-d'),
                            'type' => 'Receipt',
                            'ref_type' => 'Initial Stock',
                            'ref_number' => 'BULK-' . date('YmdHis'),
                            'item_id' => $this->inventory->item_id,
                            'quantity' => $initial_quantity,
                            'unit_cost' => $this->inventory->acquisition_cost,
                            'total_cost' => $initial_quantity * $this->inventory->acquisition_cost,
                            'from_location' => 'Bulk Import',
                            'to_location' => 'Warehouse',
                            'requested_by' => $_SESSION['user_id'] ?? 1,
                            'received_by' => $_SESSION['user_id'] ?? 1,
                            'remarks' => 'Bulk import - Initial stock entry'
                        ];
                        
                        $this->transaction->create($transaction_data);
                        error_log("Stock transaction created");
                    }
                    
                    $success_count++;
                } else {
                    error_log("Failed to create inventory item");
                    $errors[] = "Row " . ($index + 1) . ": Failed to create item";
                    $error_count++;
                }
            }
            
            if ($error_count > 0) {
                error_log("Errors occurred: " . print_r($errors, true));
                $this->db->rollBack();
                return ['status' => 'error', 'message' => "Bulk add failed. Errors: " . implode('; ', $errors)];
            } else {
                error_log("All items created successfully, committing transaction");
                $this->db->commit();
                return ['status' => 'success', 'message' => "Successfully added {$success_count} items to inventory"];
            }
            
        } catch (Exception $e) {
            error_log("Exception in bulkAddItems: " . $e->getMessage());
            $this->db->rollBack();
            return ['status' => 'error', 'message' => 'Error adding items: ' . $e->getMessage()];
        }
    }
    
    private function adjustQuantity() {
        $item_id = $_POST['item_id'] ?? 0;
        $quantity_change = intval($_POST['quantity_change'] ?? 0);
        
        if (empty($item_id) || $quantity_change == 0) {
            return ['status' => 'error', 'message' => 'Invalid item ID or quantity change'];
        }
        
        try {
            // Create transaction record
            $data = [
                'date' => date('Y-m-d'),
                'type' => 'Adjustment',
                'ref_type' => 'Quick Adjust',
                'ref_number' => 'QA-' . date('YmdHis'),
                'item_id' => $item_id,
                'quantity' => $quantity_change,
                'unit_cost' => 0,
                'total_cost' => 0,
                'from_location' => 'Quick Adjust',
                'to_location' => 'Quick Adjust',
                'requested_by' => $_SESSION['user_id'] ?? 1,
                'received_by' => $_SESSION['user_id'] ?? 1,
                'remarks' => 'Quick quantity adjustment: ' . ($quantity_change > 0 ? '+' : '') . $quantity_change
            ];
            
            $result = $this->transaction->create($data);
            if ($result === true) {
                return ['status' => 'success', 'message' => 'Quantity adjusted successfully'];
            } else {
                return ['status' => 'error', 'message' => $result];
            }
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => 'Failed to adjust quantity: ' . $e->getMessage()];
        }
    }

    private function exportReport() {
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $type = $_POST['report_type'];
        
        $data = $this->getReportData($type, $start_date, $end_date);
        
        // Clean output buffer to prevent corruption
        if (ob_get_level()) ob_end_clean();
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="inventory_' . $type . '_report_' . date('Ymd') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        if ($type === 'balance') {
            // Balance Report Headers
            fputcsv($output, ['Item Code', 'Description', 'Category', 'Unit', 'Quantity', 'Unit Cost', 'Total Value']);
            
            foreach ($data as $row) {
                fputcsv($output, [
                    $row['item_code'],
                    $row['item_description'],
                    $row['category_name'],
                    $row['unit_of_measure'],
                    $row['quantity'],
                    $row['unit_cost'],
                    $row['total_value']
                ]);
            }
        } elseif ($type === 'property') {
            // Property Report Headers
            fputcsv($output, ['Property No', 'Description', 'Category', 'Serial No', 'Acquisition Date', 'Cost', 'Condition', 'Assigned To']);
            
            foreach ($data as $row) {
                fputcsv($output, [
                    $row['property_number'],
                    $row['item_description'],
                    $row['category_name'],
                    $row['serial_number'] ?? '',
                    $row['acquisition_date'] ?? '',
                    $row['acquisition_cost'] ?? 0,
                    $row['current_condition'],
                    $row['assigned_to'] ?? $row['assigned_to_name'] ?? ''
                ]);
            }
        } else {
            // Transaction/Issuance Report Headers
            fputcsv($output, ['Date', 'Transaction No', 'Type', 'Item', 'Quantity', 'Operator', 'Remarks']);
            
            foreach ($data as $row) {
                fputcsv($output, [
                    $row['transaction_date'],
                    $row['transaction_number'],
                    $row['transaction_type'],
                    $row['item_description'],
                    $row['quantity'],
                    $row['operator'],
                    $row['remarks']
                ]);
            }
        }
        
        fclose($output);
        exit();
    }
}
?>
