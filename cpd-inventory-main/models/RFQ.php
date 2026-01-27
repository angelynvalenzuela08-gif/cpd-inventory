<?php
/**
 * RFQ Model
 * CPD Inventory System
 */

class RFQ {
    private $conn;
    private $table_name = "rfqs";
    
    public $rfq_id;
    public $rfq_number;
    public $rfq_date;
    public $pr_id;
    public $bid_opening_date;
    public $bid_opening_time;
    public $pre_bid_conference_date;
    public $pre_bid_conference_time;
    public $terms_conditions;
    public $status;
    public $created_by;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new RFQ
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (rfq_number, rfq_date, pr_id, bid_opening_date, bid_opening_time, 
                   pre_bid_conference_date, pre_bid_conference_time, terms_conditions, status, created_by) 
                  VALUES (:rfq_number, :rfq_date, :pr_id, :bid_opening_date, :bid_opening_time, 
                          :pre_bid_conference_date, :pre_bid_conference_time, :terms_conditions, :status, :created_by)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->rfq_number = htmlspecialchars(strip_tags($this->rfq_number));
        $this->rfq_date = htmlspecialchars(strip_tags($this->rfq_date));
        $this->pr_id = htmlspecialchars(strip_tags($this->pr_id));
        $this->bid_opening_date = htmlspecialchars(strip_tags($this->bid_opening_date));
        $this->bid_opening_time = htmlspecialchars(strip_tags($this->bid_opening_time));
        $this->pre_bid_conference_date = htmlspecialchars(strip_tags($this->pre_bid_conference_date));
        $this->pre_bid_conference_time = htmlspecialchars(strip_tags($this->pre_bid_conference_time));
        $this->terms_conditions = htmlspecialchars(strip_tags($this->terms_conditions));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->created_by = htmlspecialchars(strip_tags($this->created_by));
        
        // Bind values
        $stmt->bindParam(":rfq_number", $this->rfq_number);
        $stmt->bindParam(":rfq_date", $this->rfq_date);
        $stmt->bindParam(":pr_id", $this->pr_id);
        $stmt->bindParam(":bid_opening_date", $this->bid_opening_date);
        $stmt->bindParam(":bid_opening_time", $this->bid_opening_time);
        $stmt->bindParam(":pre_bid_conference_date", $this->pre_bid_conference_date);
        $stmt->bindParam(":pre_bid_conference_time", $this->pre_bid_conference_time);
        $stmt->bindParam(":terms_conditions", $this->terms_conditions);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":created_by", $this->created_by);
        
        if ($stmt->execute()) {
            $this->rfq_id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    // Read all RFQs
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT r.*, pr.pr_number, pr.purpose, u.full_name as created_by_name,
                  (SELECT COUNT(*) FROM supplier_quotations sq WHERE sq.rfq_id = r.rfq_id) as quotation_count
                  FROM " . $this->table_name . " r
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN users u ON r.created_by = u.user_id
                  ORDER BY r.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single RFQ
    public function readOne() {
        $query = "SELECT r.*, pr.pr_number, pr.purpose, pr.total_amount as pr_amount,
                  u.full_name as created_by_name, d.department_name, f.fund_name
                  FROM " . $this->table_name . " r
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN users u ON r.created_by = u.user_id
                  LEFT JOIN departments d ON pr.department_id = d.department_id
                  LEFT JOIN fund_clusters f ON pr.fund_id = f.fund_id
                  WHERE r.rfq_id = :rfq_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->rfq_number = $row['rfq_number'];
            $this->rfq_date = $row['rfq_date'];
            $this->pr_id = $row['pr_id'];
            $this->bid_opening_date = $row['bid_opening_date'];
            $this->bid_opening_time = $row['bid_opening_time'];
            $this->pre_bid_conference_date = $row['pre_bid_conference_date'];
            $this->pre_bid_conference_time = $row['pre_bid_conference_time'];
            $this->terms_conditions = $row['terms_conditions'];
            $this->status = $row['status'];
            $this->created_by = $row['created_by'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return $row;
        }
        
        return false;
    }
    
    // Update RFQ
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET rfq_date = :rfq_date, bid_opening_date = :bid_opening_date, 
                      bid_opening_time = :bid_opening_time, pre_bid_conference_date = :pre_bid_conference_date,
                      pre_bid_conference_time = :pre_bid_conference_time, terms_conditions = :terms_conditions,
                      status = :status, updated_at = CURRENT_TIMESTAMP
                  WHERE rfq_id = :rfq_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->rfq_date = htmlspecialchars(strip_tags($this->rfq_date));
        $this->bid_opening_date = htmlspecialchars(strip_tags($this->bid_opening_date));
        $this->bid_opening_time = htmlspecialchars(strip_tags($this->bid_opening_time));
        $this->pre_bid_conference_date = htmlspecialchars(strip_tags($this->pre_bid_conference_date));
        $this->pre_bid_conference_time = htmlspecialchars(strip_tags($this->pre_bid_conference_time));
        $this->terms_conditions = htmlspecialchars(strip_tags($this->terms_conditions));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->rfq_id = htmlspecialchars(strip_tags($this->rfq_id));
        
        // Bind values
        $stmt->bindParam(":rfq_date", $this->rfq_date);
        $stmt->bindParam(":bid_opening_date", $this->bid_opening_date);
        $stmt->bindParam(":bid_opening_time", $this->bid_opening_time);
        $stmt->bindParam(":pre_bid_conference_date", $this->pre_bid_conference_date);
        $stmt->bindParam(":pre_bid_conference_time", $this->pre_bid_conference_time);
        $stmt->bindParam(":terms_conditions", $this->terms_conditions);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        
        return $stmt->execute();
    }
    
    // Delete RFQ
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE rfq_id = :rfq_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        
        return $stmt->execute();
    }
    
    // Get RFQ items
    public function getItems() {
        $query = "SELECT ri.*, ii.item_description, ii.unit_of_measure, ii.specifications
                  FROM rfq_items ri
                  LEFT JOIN inventory_items ii ON ri.item_id = ii.item_id
                  WHERE ri.rfq_id = :rfq_id
                  ORDER BY ri.created_at";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Add RFQ item
    public function addItem($item_data) {
        $query = "INSERT INTO rfq_items 
                  (rfq_id, pr_item_id, item_description, quantity, unit_of_measure, 
                   budget_cost, technical_specifications, delivery_period) 
                  VALUES (:rfq_id, :pr_item_id, :item_description, :quantity, :unit_of_measure, 
                          :budget_cost, :technical_specifications, :delivery_period)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->bindParam(":pr_item_id", $item_data['pr_item_id']);
        $stmt->bindParam(":item_description", $item_data['item_description']);
        $stmt->bindParam(":quantity", $item_data['quantity']);
        $stmt->bindParam(":unit_of_measure", $item_data['unit_of_measure']);
        $stmt->bindParam(":budget_cost", $item_data['budget_cost']);
        $stmt->bindParam(":technical_specifications", $item_data['technical_specifications']);
        $stmt->bindParam(":delivery_period", $item_data['delivery_period']);
        
        return $stmt->execute();
    }
    
    // Get supplier quotations for this RFQ
    public function getQuotations() {
        $query = "SELECT sq.*, s.supplier_name, s.contact_person, s.contact_number
                  FROM supplier_quotations sq
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  WHERE sq.rfq_id = :rfq_id
                  ORDER BY sq.total_amount ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get RFQs by status
    public function getByStatus($status, $limit = 20, $offset = 0) {
        $query = "SELECT r.*, pr.pr_number, pr.purpose, u.full_name as created_by_name
                  FROM " . $this->table_name . " r
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN users u ON r.created_by = u.user_id
                  WHERE r.status = :status
                  ORDER BY r.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Search RFQs
    public function search($keyword, $limit = 20, $offset = 0) {
        $query = "SELECT r.*, pr.pr_number, pr.purpose, u.full_name as created_by_name
                  FROM " . $this->table_name . " r
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN users u ON r.created_by = u.user_id
                  WHERE (r.rfq_number LIKE :keyword OR pr.pr_number LIKE :keyword OR pr.purpose LIKE :keyword)
                  ORDER BY r.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total RFQs
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Count RFQs by status
    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get RFQ statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_rfqs,
                    SUM(CASE WHEN status = 'Draft' THEN 1 ELSE 0 END) as draft_rfqs,
                    SUM(CASE WHEN status = 'Published' THEN 1 ELSE 0 END) as published_rfqs,
                    SUM(CASE WHEN status = 'Closed' THEN 1 ELSE 0 END) as closed_rfqs,
                    SUM(CASE WHEN status = 'Awarded' THEN 1 ELSE 0 END) as awarded_rfqs,
                    SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled_rfqs
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Check if RFQ number exists
    public function rfqNumberExists($rfq_number) {
        $query = "SELECT rfq_id FROM " . $this->table_name . " WHERE rfq_number = :rfq_number";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_number", $rfq_number);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Generate RFQ number
    public function generateRFQNumber() {
        $year = date('Y');
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " WHERE YEAR(rfq_date) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = str_pad($row['count'] + 1, 4, '0', STR_PAD_LEFT);
        
        return "RFQ-$year-$sequence";
    }
    
    // Validate RFQ data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // RFQ date validation
        if (empty($data['rfq_date'])) {
            $errors['rfq_date'] = 'RFQ date is required';
        } elseif (!validateDate($data['rfq_date'])) {
            $errors['rfq_date'] = 'Invalid RFQ date format';
        }
        
        // Purchase Request validation
        if (empty($data['pr_id'])) {
            $errors['pr_id'] = 'Purchase Request is required';
        }
        
        // Bid opening date validation
        if (empty($data['bid_opening_date'])) {
            $errors['bid_opening_date'] = 'Bid opening date is required';
        } elseif (!validateDate($data['bid_opening_date'])) {
            $errors['bid_opening_date'] = 'Invalid bid opening date format';
        } elseif (strtotime($data['bid_opening_date']) < strtotime($data['rfq_date'])) {
            $errors['bid_opening_date'] = 'Bid opening date must be after RFQ date';
        }
        
        // Bid opening time validation
        if (empty($data['bid_opening_time'])) {
            $errors['bid_opening_time'] = 'Bid opening time is required';
        }
        
        // Pre-bid conference validation (optional)
        if (!empty($data['pre_bid_conference_date'])) {
            if (!validateDate($data['pre_bid_conference_date'])) {
                $errors['pre_bid_conference_date'] = 'Invalid pre-bid conference date format';
            } elseif (strtotime($data['pre_bid_conference_date']) < strtotime($data['rfq_date'])) {
                $errors['pre_bid_conference_date'] = 'Pre-bid conference date must be after RFQ date';
            }
        }
        
        // Status validation
        if (empty($data['status'])) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($data['status'], ['Draft', 'Published', 'Closed', 'Awarded', 'Cancelled'])) {
            $errors['status'] = 'Invalid status value';
        }
        
        // Terms and conditions validation
        if (empty($data['terms_conditions'])) {
            $errors['terms_conditions'] = 'Terms and conditions are required';
        }
        
        return $errors;
    }
    
    // Update RFQ status
    public function updateStatus($status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status, updated_at = CURRENT_TIMESTAMP
                  WHERE rfq_id = :rfq_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        
        return $stmt->execute();
    }
    
    // Get RFQs for BAC evaluation
    public function getForEvaluation() {
        $query = "SELECT r.*, pr.pr_number, pr.purpose, pr.total_amount as pr_amount,
                  u.full_name as created_by_name, d.department_name,
                  (SELECT COUNT(*) FROM supplier_quotations sq WHERE sq.rfq_id = r.rfq_id) as quotation_count
                  FROM " . $this->table_name . " r
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN users u ON r.created_by = u.user_id
                  LEFT JOIN departments d ON pr.department_id = d.department_id
                  WHERE r.status = 'Closed' AND r.bid_opening_date <= CURDATE()
                  ORDER BY r.bid_opening_date ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
