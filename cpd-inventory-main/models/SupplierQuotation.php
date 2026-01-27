<?php
/**
 * Supplier Quotation Model
 * CPD Inventory System
 */

class SupplierQuotation {
    private $conn;
    private $table_name = "supplier_quotations";
    
    public $quotation_id;
    public $rfq_id;
    public $supplier_id;
    public $quotation_date;
    public $quotation_reference;
    public $total_amount;
    public $is_responsive;
    public $remarks;
    public $status;
    public $submitted_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new supplier quotation
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (rfq_id, supplier_id, quotation_date, quotation_reference, total_amount, 
                   is_responsive, remarks, status) 
                  VALUES (:rfq_id, :supplier_id, :quotation_date, :quotation_reference, :total_amount, 
                          :is_responsive, :remarks, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->rfq_id = htmlspecialchars(strip_tags($this->rfq_id));
        $this->supplier_id = htmlspecialchars(strip_tags($this->supplier_id));
        $this->quotation_date = htmlspecialchars(strip_tags($this->quotation_date));
        $this->quotation_reference = htmlspecialchars(strip_tags($this->quotation_reference));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->is_responsive = htmlspecialchars(strip_tags($this->is_responsive));
        $this->remarks = htmlspecialchars(strip_tags($this->remarks));
        $this->status = htmlspecialchars(strip_tags($this->status));
        
        // Bind values
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->bindParam(":supplier_id", $this->supplier_id);
        $stmt->bindParam(":quotation_date", $this->quotation_date);
        $stmt->bindParam(":quotation_reference", $this->quotation_reference);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":is_responsive", $this->is_responsive);
        $stmt->bindParam(":remarks", $this->remarks);
        $stmt->bindParam(":status", $this->status);
        
        if ($stmt->execute()) {
            $this->quotation_id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    // Read all supplier quotations
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT sq.*, r.rfq_number, r.rfq_date, s.supplier_name, s.contact_person, 
                  s.contact_number, s.email
                  FROM " . $this->table_name . " sq
                  LEFT JOIN rfqs r ON sq.rfq_id = r.rfq_id
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  ORDER BY sq.submitted_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single supplier quotation
    public function readOne() {
        $query = "SELECT sq.*, r.rfq_number, r.rfq_date, r.bid_opening_date, r.bid_opening_time,
                  s.supplier_name, s.business_address, s.contact_person, s.contact_number, s.email, s.tin,
                  s.philgeps_registration, s.business_permit_number, s.dti_registration_number
                  FROM " . $this->table_name . " sq
                  LEFT JOIN rfqs r ON sq.rfq_id = r.rfq_id
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  WHERE sq.quotation_id = :quotation_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->rfq_id = $row['rfq_id'];
            $this->supplier_id = $row['supplier_id'];
            $this->quotation_date = $row['quotation_date'];
            $this->quotation_reference = $row['quotation_reference'];
            $this->total_amount = $row['total_amount'];
            $this->is_responsive = $row['is_responsive'];
            $this->remarks = $row['remarks'];
            $this->status = $row['status'];
            $this->submitted_at = $row['submitted_at'];
            
            return $row;
        }
        
        return false;
    }
    
    // Update supplier quotation
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET quotation_date = :quotation_date, quotation_reference = :quotation_reference,
                      total_amount = :total_amount, is_responsive = :is_responsive, 
                      remarks = :remarks, status = :status
                  WHERE quotation_id = :quotation_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->quotation_date = htmlspecialchars(strip_tags($this->quotation_date));
        $this->quotation_reference = htmlspecialchars(strip_tags($this->quotation_reference));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->is_responsive = htmlspecialchars(strip_tags($this->is_responsive));
        $this->remarks = htmlspecialchars(strip_tags($this->remarks));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->quotation_id = htmlspecialchars(strip_tags($this->quotation_id));
        
        // Bind values
        $stmt->bindParam(":quotation_date", $this->quotation_date);
        $stmt->bindParam(":quotation_reference", $this->quotation_reference);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":is_responsive", $this->is_responsive);
        $stmt->bindParam(":remarks", $this->remarks);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        
        return $stmt->execute();
    }
    
    // Delete supplier quotation
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE quotation_id = :quotation_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        
        return $stmt->execute();
    }
    
    // Get quotation items
    public function getItems() {
        $query = "SELECT qi.*, ri.item_description, ri.quantity, ri.unit_of_measure, ri.budget_cost
                  FROM quotation_items qi
                  LEFT JOIN rfq_items ri ON qi.rfq_item_id = ri.rfq_item_id
                  WHERE qi.quotation_id = :quotation_id
                  ORDER BY qi.quotation_item_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Add quotation item
    public function addItem($item_data) {
        $query = "INSERT INTO quotation_items 
                  (quotation_id, rfq_item_id, unit_price, total_price, brand, model, 
                   specifications, warranty_period, delivery_terms) 
                  VALUES (:quotation_id, :rfq_item_id, :unit_price, :total_price, :brand, :model, 
                          :specifications, :warranty_period, :delivery_terms)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        $stmt->bindParam(":rfq_item_id", $item_data['rfq_item_id']);
        $stmt->bindParam(":unit_price", $item_data['unit_price']);
        $stmt->bindParam(":total_price", $item_data['total_price']);
        $stmt->bindParam(":brand", $item_data['brand']);
        $stmt->bindParam(":model", $item_data['model']);
        $stmt->bindParam(":specifications", $item_data['specifications']);
        $stmt->bindParam(":warranty_period", $item_data['warranty_period']);
        $stmt->bindParam(":delivery_terms", $item_data['delivery_terms']);
        
        return $stmt->execute();
    }
    
    // Get quotations by RFQ
    public function getByRFQ($rfq_id) {
        $query = "SELECT sq.*, s.supplier_name, s.contact_person, s.contact_number,
                  (SELECT COUNT(*) FROM quotation_items qi WHERE qi.quotation_id = sq.quotation_id) as item_count
                  FROM " . $this->table_name . " sq
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  WHERE sq.rfq_id = :rfq_id
                  ORDER BY sq.total_amount ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $rfq_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get quotations by supplier
    public function getBySupplier($supplier_id, $limit = 20, $offset = 0) {
        $query = "SELECT sq.*, r.rfq_number, r.rfq_date
                  FROM " . $this->table_name . " sq
                  LEFT JOIN rfqs r ON sq.rfq_id = r.rfq_id
                  WHERE sq.supplier_id = :supplier_id
                  ORDER BY sq.submitted_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":supplier_id", $supplier_id);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Search quotations
    public function search($keyword, $limit = 20, $offset = 0) {
        $query = "SELECT sq.*, r.rfq_number, s.supplier_name
                  FROM " . $this->table_name . " sq
                  LEFT JOIN rfqs r ON sq.rfq_id = r.rfq_id
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  WHERE (sq.quotation_reference LIKE :keyword OR s.supplier_name LIKE :keyword OR r.rfq_number LIKE :keyword)
                  ORDER BY sq.submitted_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total quotations
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Count quotations by status
    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get quotation statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_quotations,
                    SUM(CASE WHEN status = 'Submitted' THEN 1 ELSE 0 END) as submitted_quotations,
                    SUM(CASE WHEN status = 'Under Evaluation' THEN 1 ELSE 0 END) as under_evaluation_quotations,
                    SUM(CASE WHEN status = 'Accepted' THEN 1 ELSE 0 END) as accepted_quotations,
                    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected_quotations,
                    SUM(total_amount) as total_quotation_value
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get lowest quotation for RFQ
    public function getLowestQuotation($rfq_id) {
        $query = "SELECT sq.*, s.supplier_name
                  FROM " . $this->table_name . " sq
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  WHERE sq.rfq_id = :rfq_id AND sq.is_responsive = 1
                  ORDER BY sq.total_amount ASC
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $rfq_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Check if supplier already submitted quotation for RFQ
    public function hasSubmittedQuotation($rfq_id, $supplier_id) {
        $query = "SELECT quotation_id FROM " . $this->table_name . " 
                  WHERE rfq_id = :rfq_id AND supplier_id = :supplier_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $rfq_id);
        $stmt->bindParam(":supplier_id", $supplier_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Validate quotation data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // RFQ validation
        if (empty($data['rfq_id'])) {
            $errors['rfq_id'] = 'RFQ is required';
        }
        
        // Supplier validation
        if (empty($data['supplier_id'])) {
            $errors['supplier_id'] = 'Supplier is required';
        }
        
        // Quotation date validation
        if (empty($data['quotation_date'])) {
            $errors['quotation_date'] = 'Quotation date is required';
        } elseif (!validateDate($data['quotation_date'])) {
            $errors['quotation_date'] = 'Invalid quotation date format';
        }
        
        // Total amount validation
        if (empty($data['total_amount'])) {
            $errors['total_amount'] = 'Total amount is required';
        } elseif (!is_numeric($data['total_amount']) || $data['total_amount'] <= 0) {
            $errors['total_amount'] = 'Total amount must be a positive number';
        }
        
        // Status validation
        if (empty($data['status'])) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($data['status'], ['Submitted', 'Under Evaluation', 'Accepted', 'Rejected'])) {
            $errors['status'] = 'Invalid status value';
        }
        
        // Check if supplier already submitted quotation for this RFQ
        if (!$is_update && !empty($data['rfq_id']) && !empty($data['supplier_id'])) {
            if ($this->hasSubmittedQuotation($data['rfq_id'], $data['supplier_id'])) {
                $errors['supplier_id'] = 'Supplier has already submitted a quotation for this RFQ';
            }
        }
        
        return $errors;
    }
    
    // Update quotation status
    public function updateStatus($status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status
                  WHERE quotation_id = :quotation_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        
        return $stmt->execute();
    }
    
    // Mark quotation as responsive/non-responsive
    public function updateResponsiveness($is_responsive) {
        $query = "UPDATE " . $this->table_name . " 
                  SET is_responsive = :is_responsive
                  WHERE quotation_id = :quotation_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":is_responsive", $is_responsive);
        $stmt->bindParam(":quotation_id", $this->quotation_id);
        
        return $stmt->execute();
    }
    
    // Get quotations for evaluation
    public function getForEvaluation($rfq_id) {
        $query = "SELECT sq.*, s.supplier_name, s.contact_person, s.contact_number, s.email,
                  (SELECT COUNT(*) FROM quotation_items qi WHERE qi.quotation_id = sq.quotation_id) as item_count
                  FROM " . $this->table_name . " sq
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  WHERE sq.rfq_id = :rfq_id AND sq.status = 'Submitted'
                  ORDER BY sq.total_amount ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $rfq_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Calculate quotation score for evaluation
    public function calculateScore($quotation_id) {
        // This would implement the BAC scoring criteria
        // For now, return a simple score based on price (lower is better)
        $query = "SELECT sq.total_amount, r.total_amount as budget_amount
                  FROM " . $this->table_name . " sq
                  LEFT JOIN rfqs r ON sq.rfq_id = r.rfq_id
                  WHERE sq.quotation_id = :quotation_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quotation_id", $quotation_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            // Simple scoring: 100 - (percentage over budget)
            $budget_amount = $result['budget_amount'];
            $quotation_amount = $result['total_amount'];
            
            if ($quotation_amount <= $budget_amount) {
                return 100; // Perfect score if within budget
            } else {
                $over_budget_percentage = (($quotation_amount - $budget_amount) / $budget_amount) * 100;
                return max(0, 100 - $over_budget_percentage);
            }
        }
        
        return 0;
    }
}
?>
