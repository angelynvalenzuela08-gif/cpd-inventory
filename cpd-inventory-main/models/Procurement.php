<?php
/**
 * Procurement Model
 * CPD Inventory System
 */

class Procurement {
    private $conn;
    
    // Table Names
    private $table_suppliers = "suppliers";
    private $table_po = "purchase_orders";
    private $table_po_items = "purchase_order_items";
    private $table_pr = "purchase_requests";
    private $table_pr_items = "purchase_request_items";
    private $table_catalog = "procurement_catalog";
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // ==========================================
    // 1. Supplier Management
    // ==========================================
    
    public function createSupplier($data) {
        $query = "INSERT INTO " . $this->table_suppliers . " 
                  (supplier_name, contact_person, contact_number, email, business_address, tin) 
                  VALUES (:name, :contact_person, :contact_number, :email, :address, :tin)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $name = htmlspecialchars(strip_tags($data['supplier_name']));
        $contact_person = htmlspecialchars(strip_tags($data['contact_person'] ?? ''));
        $contact_number = htmlspecialchars(strip_tags($data['contact_number'] ?? ''));
        $email = htmlspecialchars(strip_tags($data['email'] ?? ''));
        $address = htmlspecialchars(strip_tags($data['address'] ?? ''));
        $tin = htmlspecialchars(strip_tags($data['tin_number'] ?? ''));
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':contact_person', $contact_person);
        $stmt->bindParam(':contact_number', $contact_number);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':tin', $tin);
        
        return $stmt->execute();
    }
    
    public function getSuppliers($include_inactive = false) {
        $query = "SELECT *, business_address as address, tin as tin_number FROM " . $this->table_suppliers;
        
        if (!$include_inactive) {
            $query .= " WHERE is_active = 1";
        }
        
        $query .= " ORDER BY supplier_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toggleSupplierStatus($id) {
        $query = "UPDATE " . $this->table_suppliers . " SET is_active = NOT is_active WHERE supplier_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    public function updateSupplier($id, $data) {
        $query = "UPDATE " . $this->table_suppliers . " 
                  SET supplier_name = :name, contact_person = :contact_person, 
                      contact_number = :contact_number, email = :email, 
                      business_address = :address, tin = :tin 
                  WHERE supplier_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $name = htmlspecialchars(strip_tags($data['supplier_name']));
        $contact_person = htmlspecialchars(strip_tags($data['contact_person'] ?? ''));
        $contact_number = htmlspecialchars(strip_tags($data['contact_number'] ?? ''));
        $email = htmlspecialchars(strip_tags($data['email'] ?? ''));
        $address = htmlspecialchars(strip_tags($data['address'] ?? ''));
        $tin = htmlspecialchars(strip_tags($data['tin_number'] ?? ''));
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':contact_person', $contact_person);
        $stmt->bindParam(':contact_number', $contact_number);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':tin', $tin);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
    
    public function deleteSupplier($id) {
        // Soft delete
        $query = "UPDATE " . $this->table_suppliers . " SET is_active = 0 WHERE supplier_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getSupplierTransactionHistory($supplier_id) {
        $query = "SELECT po.*, 
                  (SELECT COUNT(*) FROM " . $this->table_po_items . " WHERE po_id = po.po_id) as item_count
                  FROM " . $this->table_po . " po
                  WHERE po.supplier_id = :supplier_id
                  ORDER BY po.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':supplier_id', $supplier_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // 2. Purchase Order Management
    // ==========================================

    public function createPO($data) {
        try {
            $this->conn->beginTransaction();
            
            // Insert PO Header
            $query = "INSERT INTO " . $this->table_po . " 
                      (po_number, supplier_id, order_date, expected_delivery_date, total_amount, status, created_by) 
                      VALUES (:po_number, :supplier_id, :order_date, :delivery_date, :total, 'Pending', :created_by)";
            
            $stmt = $this->conn->prepare($query);
            
            $po_number = $this->generatePONumber();
            
            $stmt->bindParam(':po_number', $po_number);
            $stmt->bindParam(':supplier_id', $data['supplier_id']);
            $stmt->bindParam(':order_date', $data['order_date']);
            $stmt->bindParam(':delivery_date', $data['expected_delivery_date']);
            $stmt->bindParam(':total', $data['total_amount']);
            $stmt->bindParam(':created_by', $data['created_by']);
            
            $stmt->execute();
            $po_id = $this->conn->lastInsertId();
            
            // Insert PO Items
            if (!empty($data['items'])) {
                $query_items = "INSERT INTO " . $this->table_po_items . " 
                                (po_id, item_description, quantity, unit_cost, total_cost, unit_of_measure, item_id) 
                                VALUES (:po_id, :desc, :qty, :cost, :total, :uom, :item_id)";
                $stmt_items = $this->conn->prepare($query_items);
                
                foreach ($data['items'] as $item) {
                    $total_cost = $item['quantity'] * $item['unit_cost'];
                    $item_id = !empty($item['item_id']) ? $item['item_id'] : null;
                    
                    $stmt_items->bindParam(':po_id', $po_id);
                    $stmt_items->bindParam(':desc', $item['item_description']);
                    $stmt_items->bindParam(':qty', $item['quantity']);
                    $stmt_items->bindParam(':cost', $item['unit_cost']);
                    $stmt_items->bindParam(':total', $total_cost);
                    $stmt_items->bindParam(':uom', $item['unit_of_measure']);
                    $stmt_items->bindParam(':item_id', $item_id);
                    $stmt_items->execute();
                }
            }
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
    
    public function getPOs($status = null) {
        $query = "SELECT po.*, s.supplier_name 
                  FROM " . $this->table_po . " po 
                  LEFT JOIN " . $this->table_suppliers . " s ON po.supplier_id = s.supplier_id 
                  WHERE 1=1";
        
        if ($status) {
            $query .= " AND po.status = :status";
        }
        
        $query .= " ORDER BY po.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        if ($status) {
            $stmt->bindParam(':status', $status);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updatePOStatus($id, $status, $received_by = null) {
        $allowed_statuses = ['Pending', 'Approved', 'Ordered', 'Received', 'Completed', 'Cancelled'];
        if (!in_array($status, $allowed_statuses)) {
            return false;
        }
        
        try {
            $this->conn->beginTransaction();

            $query = "UPDATE " . $this->table_po . " SET status = :status WHERE po_id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':id', $id);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to update PO status");
            }
            
            // Auto-update inventory if Received
            if ($status === 'Received') {
                require_once __DIR__ . '/InventoryTransaction.php';
                $trx = new InventoryTransaction($this->conn);
                
                // Get PO Number
                $po_query = "SELECT po_number FROM " . $this->table_po . " WHERE po_id = :id";
                $po_stmt = $this->conn->prepare($po_query);
                $po_stmt->bindParam(':id', $id);
                $po_stmt->execute();
                $po_row = $po_stmt->fetch(PDO::FETCH_ASSOC);
                $po_number = $po_row['po_number'] ?? 'PO-'.$id;
                
                $items = $this->getPOItems($id);
                foreach ($items as $item) {
                    if (!empty($item['item_id'])) {
                        $trxData = [
                            'date' => date('Y-m-d'),
                            'type' => 'Receipt',
                            'ref_type' => 'PO',
                            'ref_number' => $po_number,
                            'item_id' => $item['item_id'],
                            'quantity' => $item['quantity'],
                            'unit_cost' => $item['unit_cost'],
                            'total_cost' => $item['quantity'] * $item['unit_cost'],
                            'from_location' => 'Supplier',
                            'to_location' => 'Store',
                            'requested_by' => null,
                            'received_by' => $received_by,
                            'remarks' => 'Auto-received from PO ' . $po_number
                        ];
                        
                        $result = $trx->create($trxData);
                        if ($result !== true) {
                            throw new Exception("Inventory update failed: " . $result);
                        }
                    }
                }
            }
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    private function generatePONumber() {
        $year = date('Y');
        $month = date('m');
        $query = "SELECT COUNT(*) as count FROM " . $this->table_po . " WHERE YEAR(created_at) = :year AND MONTH(created_at) = :month";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':month', $month);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $count = $row['count'] + 1;
        return "PO-" . $year . $month . "-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // ==========================================
    // 3. Purchase Request Workflow
    // ==========================================
    
    public function createPR($data) {
        // Similar to createPO but for PR
        try {
            $this->conn->beginTransaction();
            
            $pr_number = "PR-" . date('Ymd') . "-" . rand(1000, 9999);
            
            $query = "INSERT INTO " . $this->table_pr . " 
                      (pr_number, requestor_id, department, request_date, purpose, status) 
                      VALUES (:pr_number, :requestor_id, :dept, NOW(), :purpose, 'Pending')";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':pr_number', $pr_number);
            $stmt->bindParam(':requestor_id', $data['user_id']);
            $stmt->bindParam(':dept', $data['department']);
            $stmt->bindParam(':purpose', $data['purpose']);
            $stmt->execute();
            
            $pr_id = $this->conn->lastInsertId();
            
            // Items... (simplified for brevity, similar logic to PO)
             if (!empty($data['items'])) {
                $query_items = "INSERT INTO " . $this->table_pr_items . " 
                                (pr_id, item_description, quantity, unit_cost, total_cost, unit_of_measure) 
                                VALUES (:pr_id, :desc, :qty, :cost, :total, :uom)";
                $stmt_items = $this->conn->prepare($query_items);
                
                foreach ($data['items'] as $item) {
                    $total_cost = $item['quantity'] * ($item['unit_cost'] ?? 0);
                    
                    $stmt_items->bindParam(':pr_id', $pr_id);
                    $stmt_items->bindParam(':desc', $item['item_description']);
                    $stmt_items->bindParam(':qty', $item['quantity']);
                    $stmt_items->bindParam(':cost', $item['unit_cost']);
                    $stmt_items->bindParam(':total', $total_cost);
                    $stmt_items->bindParam(':uom', $item['unit_of_measure']);
                    $stmt_items->execute();
                }
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
    
    public function getPRs() {
        $query = "SELECT pr.*, 
                  u_dh.full_name as dept_head_name,
                  u_so.full_name as supply_officer_name
                  FROM " . $this->table_pr . " pr
                  LEFT JOIN users u_dh ON pr.dept_head_id = u_dh.user_id
                  LEFT JOIN users u_so ON pr.supply_officer_id = u_so.user_id
                  ORDER BY pr.request_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function approvePR($id, $role_type, $user_id, $action = 'Approve') {
        $is_approved = ($action === 'Approve') ? 1 : 2; // 1=Approved, 2=Rejected
        
        if ($role_type === 'dept_head') {
            $query = "UPDATE " . $this->table_pr . " 
                      SET dept_head_approval = :approval, dept_head_id = :user_id 
                      WHERE pr_id = :id";
        } elseif ($role_type === 'supply_officer') {
            $query = "UPDATE " . $this->table_pr . " 
                      SET supply_officer_approval = :approval, supply_officer_id = :user_id 
                      WHERE pr_id = :id";
        } else {
            return false;
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':approval', $is_approved);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            $this->checkPRStatus($id);
            return true;
        }
        return false;
    }
    
    private function checkPRStatus($id) {
        $query = "SELECT dept_head_approval, supply_officer_approval FROM " . $this->table_pr . " WHERE pr_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $status = 'Pending';
            // If any rejection, status is Rejected
            if ($row['dept_head_approval'] == 2 || $row['supply_officer_approval'] == 2) {
                $status = 'Rejected';
            } 
            // If both approved, status is Approved
            elseif ($row['dept_head_approval'] == 1 && $row['supply_officer_approval'] == 1) {
                $status = 'Approved';
            }
            
            // Only update if status is definitive (Approved or Rejected)
            if ($status !== 'Pending') {
                $this->updatePRStatus($id, $status);
            }
        }
    }
    
    private function updatePRStatus($id, $status) {
        $query = "UPDATE " . $this->table_pr . " SET status = :status WHERE pr_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getPRItems($pr_id) {
        $query = "SELECT * FROM " . $this->table_pr_items . " WHERE pr_id = :pr_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':pr_id', $pr_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPOItems($po_id) {
        $query = "SELECT * FROM " . $this->table_po_items . " WHERE po_id = :po_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':po_id', $po_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // 4. Product Catalog
    // ==========================================
    
    public function getCatalog() {
        $query = "SELECT c.*, s.supplier_name, i.item_description as linked_inventory_item 
                  FROM " . $this->table_catalog . " c 
                  LEFT JOIN " . $this->table_suppliers . " s ON c.supplier_id = s.supplier_id 
                  LEFT JOIN inventory_items i ON c.inventory_item_id = i.item_id
                  ORDER BY c.item_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function addToCatalog($data) {
        $query = "INSERT INTO " . $this->table_catalog . " 
                  (item_name, description, unit_of_measure, suggested_price, supplier_id, inventory_item_id) 
                  VALUES (:name, :desc, :uom, :price, :supplier_id, :inventory_item_id)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['item_name']);
        $stmt->bindParam(':desc', $data['description']);
        $stmt->bindParam(':uom', $data['unit_of_measure']);
        $stmt->bindParam(':price', $data['suggested_price']);
        
        // Handle optional supplier_id
        $supplier_id = !empty($data['supplier_id']) ? $data['supplier_id'] : null;
        $stmt->bindParam(':supplier_id', $supplier_id);

        // Handle optional inventory_item_id
        $inventory_item_id = !empty($data['inventory_item_id']) ? $data['inventory_item_id'] : null;
        $stmt->bindParam(':inventory_item_id', $inventory_item_id);
        
        return $stmt->execute();
    }

    // ==========================================
    // 5. Analytics & Reports
    // ==========================================
    
    public function getMonthlyExpenses() {
        $year = date('Y');
        $query = "SELECT MONTH(order_date) as month, SUM(total_amount) as total 
                  FROM " . $this->table_po . " 
                  WHERE status != 'Cancelled' AND YEAR(order_date) = :year 
                  GROUP BY MONTH(order_date) 
                  ORDER BY month ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getSupplierPerformance() {
        // Example metric: Number of completed orders per supplier
        // Changed to include all non-cancelled orders to match Monthly Expenses report
        $query = "SELECT s.supplier_name, COUNT(po.po_id) as completed_orders, IFNULL(SUM(po.total_amount), 0) as total_spend 
                  FROM " . $this->table_suppliers . " s 
                  LEFT JOIN " . $this->table_po . " po ON s.supplier_id = po.supplier_id AND po.status != 'Cancelled' 
                  GROUP BY s.supplier_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
