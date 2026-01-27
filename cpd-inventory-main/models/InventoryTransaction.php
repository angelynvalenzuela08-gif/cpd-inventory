<?php
/**
 * Inventory Transaction Model
 * CPD Inventory System
 */

class InventoryTransaction {
    private $conn;
    private $table_name = "inventory_transactions";
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new transaction (Stock In/Out/Adjust)
    public function create($data) {
        $inTransaction = $this->conn->inTransaction();
        try {
            if (!$inTransaction) {
                $this->conn->beginTransaction();
            }
            
            // 1. Insert Transaction Record
            $query = "INSERT INTO " . $this->table_name . " 
                      (transaction_number, transaction_date, transaction_type, 
                       reference_type, reference_number, item_id, quantity, 
                       unit_cost, total_cost, from_location, to_location, 
                       requested_by, received_by, remarks) 
                      VALUES (:transaction_number, :transaction_date, :transaction_type, 
                              :reference_type, :reference_number, :item_id, :quantity, 
                              :unit_cost, :total_cost, :from_location, :to_location, 
                              :requested_by, :received_by, :remarks)";
            
            $stmt = $this->conn->prepare($query);
            
            // Generate Transaction Number (TRX-YYYYMMDD-XXXX)
            $trx_num = 'TRX-' . date('Ymd') . '-' . rand(1000, 9999);
            
            $stmt->bindParam(":transaction_number", $trx_num);
            $stmt->bindParam(":transaction_date", $data['date']);
            $stmt->bindParam(":transaction_type", $data['type']);
            $stmt->bindParam(":reference_type", $data['ref_type']);
            $stmt->bindParam(":reference_number", $data['ref_number']);
            $stmt->bindParam(":item_id", $data['item_id']);
            $stmt->bindParam(":quantity", $data['quantity']);
            $stmt->bindParam(":unit_cost", $data['unit_cost']);
            $stmt->bindParam(":total_cost", $data['total_cost']);
            $stmt->bindParam(":from_location", $data['from_location']);
            $stmt->bindParam(":to_location", $data['to_location']);
            $stmt->bindParam(":requested_by", $data['requested_by']);
            $stmt->bindParam(":received_by", $data['received_by']);
            $stmt->bindParam(":remarks", $data['remarks']);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to insert transaction record.");
            }
            
            // 2. Update Stock Card
            // First get current stock
            $stock_query = "SELECT current_quantity FROM stock_cards WHERE item_id = :item_id FOR UPDATE";
            $stock_stmt = $this->conn->prepare($stock_query);
            $stock_stmt->bindParam(":item_id", $data['item_id']);
            $stock_stmt->execute();
            $stock_row = $stock_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stock_row) {
                $current_qty = $stock_row['current_quantity'];
                $new_qty = $current_qty;
                
                // Calculate new quantity based on type
                if ($data['type'] == 'Receipt') { // Stock In
                    $new_qty += $data['quantity'];
                } elseif ($data['type'] == 'Issuance') { // Stock Out
                    $new_qty -= $data['quantity'];
                } elseif ($data['type'] == 'Adjustment') {
                    // For adjustment, we might be setting the value or adding/subtracting difference
                    // Assuming 'quantity' in input is the ADJUSTMENT AMOUNT (positive or negative)
                    // If the user inputs the "New Actual Quantity", logic needs to change.
                    // Let's assume input is the difference for now, or handle it in controller.
                    $new_qty += $data['quantity']; 
                }
                
                if ($new_qty < 0) {
                    throw new Exception("Insufficient stock level.");
                }
                
                $update_query = "UPDATE stock_cards SET current_quantity = :qty, last_updated = NOW() WHERE item_id = :id";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(":qty", $new_qty);
                $update_stmt->bindParam(":id", $data['item_id']);
                
                if (!$update_stmt->execute()) {
                    throw new Exception("Failed to update stock card.");
                }
            } else {
                // If no stock card exists, create one first
                $stock_number = 'STOCK-' . date('Ymd') . '-' . str_pad(1, 4, '0', STR_PAD_LEFT);
                $create_stock_query = "INSERT INTO stock_cards (item_id, stock_number, current_quantity, reorder_level, maximum_level) 
                                      VALUES (:item_id, :stock_number, 0, 5, 0)";
                
                $create_stock_stmt = $this->conn->prepare($create_stock_query);
                $create_stock_stmt->bindParam(":item_id", $data['item_id']);
                $create_stock_stmt->bindParam(":stock_number", $stock_number);
                
                if (!$create_stock_stmt->execute()) {
                    throw new Exception("Failed to create stock card for this item.");
                }
                
                // Now set current quantity for the transaction
                $current_qty = 0;
                $new_qty = $data['type'] == 'Receipt' ? $data['quantity'] : 
                          ($data['type'] == 'Issuance' ? -$data['quantity'] : 
                           $data['quantity']); // Adjustment
                
                if ($new_qty < 0) {
                    throw new Exception("Insufficient stock level.");
                }
                
                $update_query = "UPDATE stock_cards SET current_quantity = :qty, last_updated = NOW() WHERE item_id = :id";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(":qty", $new_qty);
                $update_stmt->bindParam(":id", $data['item_id']);
                
                if (!$update_stmt->execute()) {
                    throw new Exception("Failed to update stock card.");
                }
            }
            
            if (!$inTransaction) {
                $this->conn->commit();
            }
            return true;
            
        } catch (Exception $e) {
            if (!$inTransaction) {
                $this->conn->rollBack();
                return $e->getMessage();
            }
            // If inside another transaction, re-throw so caller can rollback
            throw $e;
        }
    }
    
    // Get Recent Transactions
    public function getRecent($limit = 10) {
        $query = "SELECT t.*, i.item_description, u.full_name as operator 
                  FROM " . $this->table_name . " t
                  JOIN inventory_items i ON t.item_id = i.item_id
                  LEFT JOIN users u ON t.received_by = u.user_id
                  ORDER BY t.transaction_date DESC, t.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get Transactions for Report
    public function getReport($start_date, $end_date, $type = null) {
        $query = "SELECT t.*, i.item_description, u.full_name as operator 
                  FROM " . $this->table_name . " t
                  JOIN inventory_items i ON t.item_id = i.item_id
                  LEFT JOIN users u ON t.received_by = u.user_id
                  WHERE t.transaction_date BETWEEN :start_date AND :end_date";
        
        if ($type && $type !== 'All') {
            $query .= " AND t.transaction_type = :type";
        }
        
        $query .= " ORDER BY t.transaction_date ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":start_date", $start_date);
        $stmt->bindParam(":end_date", $end_date);
        
        if ($type && $type !== 'All') {
            $stmt->bindParam(":type", $type);
        }
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
