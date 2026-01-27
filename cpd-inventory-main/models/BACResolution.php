<?php
/**
 * BAC Resolution Model
 * CPD Inventory System
 */

class BACResolution {
    private $conn;
    private $table_name = "bac_resolutions";
    
    public $resolution_id;
    public $resolution_number;
    public $resolution_date;
    public $rfq_id;
    public $resolution_type;
    public $awarded_supplier_id;
    public $awarded_amount;
    public $resolution_content;
    public $bac_chairman;
    public $bac_members;
    public $status;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new BAC resolution
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (resolution_number, resolution_date, rfq_id, resolution_type, awarded_supplier_id, 
                   awarded_amount, resolution_content, bac_chairman, bac_members, status) 
                  VALUES (:resolution_number, :resolution_date, :rfq_id, :resolution_type, :awarded_supplier_id, 
                          :awarded_amount, :resolution_content, :bac_chairman, :bac_members, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->resolution_number = htmlspecialchars(strip_tags($this->resolution_number));
        $this->resolution_date = htmlspecialchars(strip_tags($this->resolution_date));
        $this->rfq_id = htmlspecialchars(strip_tags($this->rfq_id));
        $this->resolution_type = htmlspecialchars(strip_tags($this->resolution_type));
        $this->awarded_supplier_id = htmlspecialchars(strip_tags($this->awarded_supplier_id));
        $this->awarded_amount = htmlspecialchars(strip_tags($this->awarded_amount));
        $this->resolution_content = htmlspecialchars(strip_tags($this->resolution_content));
        $this->bac_chairman = htmlspecialchars(strip_tags($this->bac_chairman));
        $this->bac_members = htmlspecialchars(strip_tags($this->bac_members));
        $this->status = htmlspecialchars(strip_tags($this->status));
        
        // Bind values
        $stmt->bindParam(":resolution_number", $this->resolution_number);
        $stmt->bindParam(":resolution_date", $this->resolution_date);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->bindParam(":resolution_type", $this->resolution_type);
        $stmt->bindParam(":awarded_supplier_id", $this->awarded_supplier_id);
        $stmt->bindParam(":awarded_amount", $this->awarded_amount);
        $stmt->bindParam(":resolution_content", $this->resolution_content);
        $stmt->bindParam(":bac_chairman", $this->bac_chairman);
        $stmt->bindParam(":bac_members", $this->bac_members);
        $stmt->bindParam(":status", $this->status);
        
        if ($stmt->execute()) {
            $this->resolution_id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    // Read all BAC resolutions
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT br.*, r.rfq_number, r.rfq_date, s.supplier_name,
                  (SELECT COUNT(*) FROM supplier_quotations sq WHERE sq.rfq_id = r.rfq_id) as quotation_count
                  FROM " . $this->table_name . " br
                  LEFT JOIN rfqs r ON br.rfq_id = r.rfq_id
                  LEFT JOIN suppliers s ON br.awarded_supplier_id = s.supplier_id
                  ORDER BY br.resolution_date DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single BAC resolution
    public function readOne() {
        $query = "SELECT br.*, r.rfq_number, r.rfq_date, r.bid_opening_date, r.bid_opening_time,
                  pr.pr_number, pr.purpose, pr.total_amount as pr_amount,
                  s.supplier_name, s.business_address, s.contact_person, s.contact_number,
                  d.department_name, f.fund_name
                  FROM " . $this->table_name . " br
                  LEFT JOIN rfqs r ON br.rfq_id = r.rfq_id
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN suppliers s ON br.awarded_supplier_id = s.supplier_id
                  LEFT JOIN departments d ON pr.department_id = d.department_id
                  LEFT JOIN fund_clusters f ON pr.fund_id = f.fund_id
                  WHERE br.resolution_id = :resolution_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":resolution_id", $this->resolution_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $this->resolution_number = $row['resolution_number'];
            $this->resolution_date = $row['resolution_date'];
            $this->rfq_id = $row['rfq_id'];
            $this->resolution_type = $row['resolution_type'];
            $this->awarded_supplier_id = $row['awarded_supplier_id'];
            $this->awarded_amount = $row['awarded_amount'];
            $this->resolution_content = $row['resolution_content'];
            $this->bac_chairman = $row['bac_chairman'];
            $this->bac_members = $row['bac_members'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return $row;
        }
        
        return false;
    }
    
    // Update BAC resolution
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET resolution_date = :resolution_date, resolution_type = :resolution_type, 
                      awarded_supplier_id = :awarded_supplier_id, awarded_amount = :awarded_amount,
                      resolution_content = :resolution_content, bac_chairman = :bac_chairman,
                      bac_members = :bac_members, status = :status, updated_at = CURRENT_TIMESTAMP
                  WHERE resolution_id = :resolution_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->resolution_date = htmlspecialchars(strip_tags($this->resolution_date));
        $this->resolution_type = htmlspecialchars(strip_tags($this->resolution_type));
        $this->awarded_supplier_id = htmlspecialchars(strip_tags($this->awarded_supplier_id));
        $this->awarded_amount = htmlspecialchars(strip_tags($this->awarded_amount));
        $this->resolution_content = htmlspecialchars(strip_tags($this->resolution_content));
        $this->bac_chairman = htmlspecialchars(strip_tags($this->bac_chairman));
        $this->bac_members = htmlspecialchars(strip_tags($this->bac_members));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->resolution_id = htmlspecialchars(strip_tags($this->resolution_id));
        
        // Bind values
        $stmt->bindParam(":resolution_date", $this->resolution_date);
        $stmt->bindParam(":resolution_type", $this->resolution_type);
        $stmt->bindParam(":awarded_supplier_id", $this->awarded_supplier_id);
        $stmt->bindParam(":awarded_amount", $this->awarded_amount);
        $stmt->bindParam(":resolution_content", $this->resolution_content);
        $stmt->bindParam(":bac_chairman", $this->bac_chairman);
        $stmt->bindParam(":bac_members", $this->bac_members);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":resolution_id", $this->resolution_id);
        
        return $stmt->execute();
    }
    
    // Delete BAC resolution
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE resolution_id = :resolution_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":resolution_id", $this->resolution_id);
        
        return $stmt->execute();
    }
    
    // Get resolutions by status
    public function getByStatus($status, $limit = 20, $offset = 0) {
        $query = "SELECT br.*, r.rfq_number, s.supplier_name
                  FROM " . $this->table_name . " br
                  LEFT JOIN rfqs r ON br.rfq_id = r.rfq_id
                  LEFT JOIN suppliers s ON br.awarded_supplier_id = s.supplier_id
                  WHERE br.status = :status
                  ORDER BY br.resolution_date DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Search resolutions
    public function search($keyword, $limit = 20, $offset = 0) {
        $query = "SELECT br.*, r.rfq_number, s.supplier_name
                  FROM " . $this->table_name . " br
                  LEFT JOIN rfqs r ON br.rfq_id = r.rfq_id
                  LEFT JOIN suppliers s ON br.awarded_supplier_id = s.supplier_id
                  WHERE (br.resolution_number LIKE :keyword OR r.rfq_number LIKE :keyword OR s.supplier_name LIKE :keyword)
                  ORDER BY br.resolution_date DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%$keyword%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total resolutions
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Count resolutions by status
    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get resolution statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_resolutions,
                    SUM(CASE WHEN status = 'Draft' THEN 1 ELSE 0 END) as draft_resolutions,
                    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved_resolutions,
                    SUM(CASE WHEN status = 'Implemented' THEN 1 ELSE 0 END) as implemented_resolutions,
                    SUM(awarded_amount) as total_awarded_amount
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Check if resolution number exists
    public function resolutionNumberExists($resolution_number) {
        $query = "SELECT resolution_id FROM " . $this->table_name . " WHERE resolution_number = :resolution_number";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":resolution_number", $resolution_number);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Generate resolution number
    public function generateResolutionNumber() {
        $year = date('Y');
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " WHERE YEAR(resolution_date) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = str_pad($row['count'] + 1, 4, '0', STR_PAD_LEFT);
        
        return "BAC-$year-$sequence";
    }
    
    // Get quotations for evaluation
    public function getQuotationsForEvaluation($rfq_id) {
        $query = "SELECT sq.*, s.supplier_name, s.contact_person, s.contact_number, s.email,
                  qi.item_description, qi.quantity, qi.unit_of_measure, qi.budget_cost,
                  qii.unit_price, qii.total_price, qii.brand, qii.model, qii.specifications,
                  qii.warranty_period, qii.delivery_terms
                  FROM supplier_quotations sq
                  LEFT JOIN suppliers s ON sq.supplier_id = s.supplier_id
                  LEFT JOIN quotation_items qii ON sq.quotation_id = qii.quotation_id
                  LEFT JOIN rfq_items qi ON qii.rfq_item_id = qi.rfq_item_id
                  WHERE sq.rfq_id = :rfq_id AND sq.status = 'Submitted'
                  ORDER BY sq.total_amount ASC, sq.quotation_id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $rfq_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Evaluate quotations and recommend winner
    public function evaluateQuotations($rfq_id) {
        $quotations = $this->getQuotationsForEvaluation($rfq_id);
        
        if (empty($quotations)) {
            return null;
        }
        
        // Group quotations by supplier
        $grouped_quotations = [];
        foreach ($quotations as $quotation) {
            $supplier_id = $quotation['supplier_id'];
            if (!isset($grouped_quotations[$supplier_id])) {
                $grouped_quotations[$supplier_id] = [
                    'supplier_id' => $supplier_id,
                    'supplier_name' => $quotation['supplier_name'],
                    'quotation_id' => $quotation['quotation_id'],
                    'total_amount' => $quotation['total_amount'],
                    'items' => []
                ];
            }
            $grouped_quotations[$supplier_id]['items'][] = $quotation;
        }
        
        // Evaluate each quotation
        $evaluated_quotations = [];
        foreach ($grouped_quotations as $quotation) {
            $score = $this->calculateQuotationScore($quotation);
            $evaluated_quotations[] = array_merge($quotation, ['score' => $score]);
        }
        
        // Sort by score (highest first)
        usort($evaluated_quotations, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        return $evaluated_quotations;
    }
    
    // Calculate quotation score
    private function calculateQuotationScore($quotation) {
        $score = 0;
        
        // Price score (40% of total)
        // Get budget amount from RFQ
        $query = "SELECT pr.total_amount FROM rfqs r LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id WHERE r.rfq_id = :rfq_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $this->rfq_id);
        $stmt->execute();
        $budget_result = $stmt->fetch(PDO::FETCH_ASSOC);
        $budget_amount = $budget_result['total_amount'];
        
        if ($quotation['total_amount'] <= $budget_amount) {
            $price_score = 40;
        } else {
            $over_budget_percentage = (($quotation['total_amount'] - $budget_amount) / $budget_amount) * 100;
            $price_score = max(0, 40 - $over_budget_percentage);
        }
        
        // Technical compliance score (30% of total)
        $technical_score = $this->evaluateTechnicalCompliance($quotation['items']);
        
        // Delivery terms score (20% of total)
        $delivery_score = $this->evaluateDeliveryTerms($quotation['items']);
        
        // Warranty score (10% of total)
        $warranty_score = $this->evaluateWarranty($quotation['items']);
        
        $total_score = $price_score + $technical_score + $delivery_score + $warranty_score;
        
        return round($total_score, 2);
    }
    
    // Evaluate technical compliance
    private function evaluateTechnicalCompliance($items) {
        $score = 0;
        $total_items = count($items);
        
        if ($total_items === 0) return 0;
        
        foreach ($items as $item) {
            // Simple check: if brand and model are specified, assume compliant
            if (!empty($item['brand']) && !empty($item['model'])) {
                $score += 30;
            } else {
                $score += 15; // Partial compliance
            }
        }
        
        return $score / $total_items;
    }
    
    // Evaluate delivery terms
    private function evaluateDeliveryTerms($items) {
        $score = 0;
        $total_items = count($items);
        
        if ($total_items === 0) return 0;
        
        foreach ($items as $item) {
            if (!empty($item['delivery_terms'])) {
                // Check if delivery is within reasonable time (e.g., 30 days)
                if (stripos($item['delivery_terms'], '30') !== false || 
                    stripos($item['delivery_terms'], '15') !== false ||
                    stripos($item['delivery_terms'], 'immediate') !== false) {
                    $score += 20;
                } else {
                    $score += 10;
                }
            } else {
                $score += 5;
            }
        }
        
        return $score / $total_items;
    }
    
    // Evaluate warranty
    private function evaluateWarranty($items) {
        $score = 0;
        $total_items = count($items);
        
        if ($total_items === 0) return 0;
        
        foreach ($items as $item) {
            if (!empty($item['warranty_period'])) {
                // Check warranty duration
                if (stripos($item['warranty_period'], '3') !== false || 
                    stripos($item['warranty_period'], '2') !== false ||
                    stripos($item['warranty_period'], '1') !== false) {
                    $score += 10;
                } else {
                    $score += 5;
                }
            } else {
                $score += 0;
            }
        }
        
        return $score / $total_items;
    }
    
    // Generate resolution content
    public function generateResolutionContent($rfq_id, $awarded_supplier_id) {
        $query = "SELECT r.rfq_number, r.rfq_date, r.bid_opening_date, r.bid_opening_time,
                  pr.pr_number, pr.purpose, pr.total_amount as pr_amount,
                  s.supplier_name, s.business_address,
                  d.department_name, f.fund_name,
                  sq.total_amount as awarded_amount
                  FROM rfqs r
                  LEFT JOIN purchase_requests pr ON r.pr_id = pr.pr_id
                  LEFT JOIN suppliers s ON :supplier_id = s.supplier_id
                  LEFT JOIN departments d ON pr.department_id = d.department_id
                  LEFT JOIN fund_clusters f ON pr.fund_id = f.fund_id
                  LEFT JOIN supplier_quotations sq ON r.rfq_id = sq.rfq_id AND sq.supplier_id = :supplier_id
                  WHERE r.rfq_id = :rfq_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":rfq_id", $rfq_id);
        $stmt->bindParam(":supplier_id", $awarded_supplier_id);
        $stmt->execute();
        
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$data) {
            return '';
        }
        
        $content = "BAC RESOLUTION NO. {$this->resolution_number}\n\n";
        $content .= "DATE: " . date('F d, Y', strtotime($this->resolution_date)) . "\n\n";
        $content .= "SUBJECT: AWARD OF CONTRACT FOR {$data['pr_number']}\n\n";
        $content .= "WHEREAS, the {$data['department_name']} submitted Purchase Request No. {$data['pr_number']} ";
        $content .= "for the procurement of {$data['purpose']} with an estimated budget of ₱" . 
                    number_format($data['pr_amount'], 2) . ";\n\n";
        $content .= "WHEREAS, Request for Quotation No. {$data['rfq_number']} was posted on " . 
                    date('F d, Y', strtotime($data['rfq_date'])) . " with bid opening on " . 
                    date('F d, Y', strtotime($data['bid_opening_date'])) . " at {$data['bid_opening_time']};\n\n";
        $content .= "WHEREAS, after evaluation of quotations received, the BAC recommends the award ";
        $content .= "of contract to {$data['supplier_name']} with a total amount of ₱" . 
                    number_format($data['awarded_amount'], 2) . ";\n\n";
        $content .= "NOW, THEREFORE, upon motion duly seconded, the BAC hereby resolves, as it ";
        $content .= "resolves to APPROVE the award of contract to {$data['supplier_name']} for the ";
        $content .= "procurement of items under {$data['pr_number']}.\n\n";
        $content .= "APPROVED by the BAC and certified:\n\n";
        $content .= "{$this->bac_chairman}\n";
        $content .= "BAC Chairman\n\n";
        $content .= "BAC Members:\n";
        $content .= $this->bac_members;
        
        return $content;
    }
    
    // Validate resolution data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // Resolution date validation
        if (empty($data['resolution_date'])) {
            $errors['resolution_date'] = 'Resolution date is required';
        } elseif (!validateDate($data['resolution_date'])) {
            $errors['resolution_date'] = 'Invalid resolution date format';
        }
        
        // RFQ validation
        if (empty($data['rfq_id'])) {
            $errors['rfq_id'] = 'RFQ is required';
        }
        
        // Resolution type validation
        if (empty($data['resolution_type'])) {
            $errors['resolution_type'] = 'Resolution type is required';
        } elseif (!in_array($data['resolution_type'], ['Canvass', 'Public Bidding', 'Shopping', 'Negotiated Procurement'])) {
            $errors['resolution_type'] = 'Invalid resolution type';
        }
        
        // Awarded supplier validation
        if (empty($data['awarded_supplier_id'])) {
            $errors['awarded_supplier_id'] = 'Awarded supplier is required';
        }
        
        // Awarded amount validation
        if (empty($data['awarded_amount'])) {
            $errors['awarded_amount'] = 'Awarded amount is required';
        } elseif (!is_numeric($data['awarded_amount']) || $data['awarded_amount'] <= 0) {
            $errors['awarded_amount'] = 'Awarded amount must be a positive number';
        }
        
        // BAC chairman validation
        if (empty($data['bac_chairman'])) {
            $errors['bac_chairman'] = 'BAC chairman is required';
        }
        
        // BAC members validation
        if (empty($data['bac_members'])) {
            $errors['bac_members'] = 'BAC members are required';
        }
        
        // Status validation
        if (empty($data['status'])) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($data['status'], ['Draft', 'Approved', 'Implemented'])) {
            $errors['status'] = 'Invalid status value';
        }
        
        return $errors;
    }
    
    // Update resolution status
    public function updateStatus($status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = :status, updated_at = CURRENT_TIMESTAMP
                  WHERE resolution_id = :resolution_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":resolution_id", $this->resolution_id);
        
        return $stmt->execute();
    }
}
?>
