<?php
/**
 * Inventory Model
 * CPD Inventory System
 */

class Inventory {
    private $conn;
    private $table_name = "inventory_items";
    
    public $item_id;
    public $item_code;
    public $item_description;
    public $category_id;
    public $unit_of_measure;
    public $item_type;
    public $specifications;
    public $barcode;
    public $qr_code;
    public $is_active;
    public $created_at;
    public $updated_at;
    
    // Extended properties
    public $reorder_level;
    public $property_number;
    public $current_condition;
    public $serial_number;
    public $acquisition_date;
    public $acquisition_cost;
    public $assigned_to;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Create new inventory item
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (item_code, item_description, category_id, unit_of_measure, item_type, 
                   specifications, barcode, qr_code, is_active) 
                  VALUES (:item_code, :item_description, :category_id, :unit_of_measure, :item_type, 
                          :specifications, :barcode, :qr_code, :is_active)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->item_code = htmlspecialchars(strip_tags($this->item_code));
        $this->item_description = htmlspecialchars(strip_tags($this->item_description));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->unit_of_measure = htmlspecialchars(strip_tags($this->unit_of_measure));
        $this->item_type = htmlspecialchars(strip_tags($this->item_type));
        // specifications is JSON, do not sanitize with htmlspecialchars as it breaks JSON format
        //$this->specifications = htmlspecialchars(strip_tags($this->specifications));
        $this->barcode = htmlspecialchars(strip_tags($this->barcode));
        $this->qr_code = htmlspecialchars(strip_tags($this->qr_code));
        $this->is_active = htmlspecialchars(strip_tags($this->is_active));
        
        // Bind values
        $stmt->bindParam(":item_code", $this->item_code);
        $stmt->bindParam(":item_description", $this->item_description);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":unit_of_measure", $this->unit_of_measure);
        $stmt->bindParam(":item_type", $this->item_type);
        $stmt->bindParam(":specifications", $this->specifications);
        $stmt->bindParam(":barcode", $this->barcode);
        $stmt->bindParam(":qr_code", $this->qr_code);
        $stmt->bindParam(":is_active", $this->is_active);
        
        if ($stmt->execute()) {
            $this->item_id = $this->conn->lastInsertId();
            
            // Create stock card for all items to track quantity
            $this->createStockCard();
            
            // Create property card for assets
            if ($this->item_type === 'Property') {
                $this->createPropertyCard();
            }
            
            return true;
        }
        
        return false;
    }
    
    // Read all inventory items
    public function readAll($limit = 20, $offset = 0) {
        $query = "SELECT ii.*, c.category_name,
                  COALESCE(sc.current_quantity, 0) as stock_quantity,
                  COALESCE(sc.reorder_level, 0) as reorder_level,
                  COALESCE(pc.property_number, 'N/A') as property_number,
                  COALESCE(pc.current_condition, 'N/A') as current_condition
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  LEFT JOIN property_cards pc ON ii.item_id = pc.item_id
                  WHERE ii.is_active = 1
                  ORDER BY ii.item_description
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Read single inventory item
    public function readOne() {
        $query = "SELECT ii.*, c.category_name,
                  COALESCE(sc.current_quantity, 0) as stock_quantity,
                  COALESCE(sc.reorder_level, 0) as reorder_level,
                  COALESCE(sc.unit_cost, 0) as unit_cost,
                  COALESCE(sc.storage_location, '') as storage_location,
                  COALESCE(pc.property_number, 'N/A') as property_number
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  LEFT JOIN property_cards pc ON ii.item_id = pc.item_id
                  WHERE ii.item_id = ?
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->item_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->item_code = $row['item_code'];
            $this->item_description = $row['item_description'];
            $this->category_id = $row['category_id'];
            $this->unit_of_measure = $row['unit_of_measure'];
            $this->item_type = $row['item_type'];
            $this->specifications = $row['specifications'];
            $this->barcode = $row['barcode'];
            $this->qr_code = $row['qr_code'];
            $this->is_active = $row['is_active'];
            // Add extra fields to object if needed, or return the row
            return $row;
        }

        return false;
    }

    // Get Dashboard Statistics
    public function getDashboardStats() {
        $stats = [
            'total_items' => 0,
            'total_property' => 0,
            'total_consumable' => 0,
            'low_stock' => 0,
            'total_value' => 0
        ];

        // Total Items
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_items'] = $row['total'];

        // Total Property
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE is_active = 1 AND item_type = 'Property'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_property'] = $row['total'];

        // Total Consumables
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE is_active = 1 AND item_type = 'Consumable'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_consumable'] = $row['total'];

        // Low Stock Items (Only for consumables with stock cards)
        $query = "SELECT COUNT(*) as low_stock FROM stock_cards sc
                  JOIN inventory_items ii ON sc.item_id = ii.item_id
                  WHERE sc.current_quantity <= sc.reorder_level AND ii.is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['low_stock'] = $row['low_stock'];

        // Total Value (Quantity * Unit Cost)
        $query = "SELECT SUM(sc.current_quantity * sc.unit_cost) as total_value FROM stock_cards sc
                  JOIN inventory_items ii ON sc.item_id = ii.item_id
                  WHERE ii.is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats['total_value'] = $row['total_value'] ?? 0;

        return $stats;
    }

    // Search Items with Sorting and Filtering
    public function search($keyword, $sort_by = 'item_description', $order = 'ASC', $type = null) {
        $keyword = "%{$keyword}%";
        
        // Allowed sort columns to prevent SQL injection
        $allowed_sorts = ['item_description', 'stock_quantity', 'category_name'];
        if (!in_array($sort_by, $allowed_sorts)) {
            $sort_by = 'item_description';
        }
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $query = "SELECT ii.*, c.category_name,
                  COALESCE(sc.current_quantity, 0) as stock_quantity,
                  COALESCE(sc.reorder_level, 0) as reorder_level,
                  COALESCE(sc.storage_location, '') as storage_location,
                  pc.property_number,
                  pc.current_condition,
                  pc.serial_number,
                  pc.acquisition_date,
                  pc.acquisition_cost,
                  pc.assigned_to
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  LEFT JOIN property_cards pc ON ii.item_id = pc.item_id
                  WHERE ii.is_active = 1 AND (ii.item_description LIKE :keyword1 
                  OR ii.item_code LIKE :keyword2 
                  OR c.category_name LIKE :keyword3)";
        
        if ($type && in_array($type, ['Consumable', 'Property'])) {
            $query .= " AND ii.item_type = :type";
        }
        
        $query .= " ORDER BY {$sort_by} {$order}";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":keyword1", $keyword);
        $stmt->bindParam(":keyword2", $keyword);
        $stmt->bindParam(":keyword3", $keyword);
        
        if ($type && in_array($type, ['Consumable', 'Property'])) {
            $stmt->bindParam(":type", $type);
        }
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update Stock Quantity (called by Transaction model)
    public function updateStock($item_id, $new_quantity) {
        $query = "UPDATE stock_cards SET current_quantity = :qty WHERE item_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":qty", $new_quantity);
        $stmt->bindParam(":id", $item_id);
        return $stmt->execute();
    }

    // Update inventory item
    public function update() {
        // 1. Update Inventory Items
        $query = "UPDATE " . $this->table_name . " 
                  SET item_description = :item_description, category_id = :category_id, 
                      unit_of_measure = :unit_of_measure, item_type = :item_type, 
                      specifications = :specifications, updated_at = CURRENT_TIMESTAMP
                  WHERE item_id = :item_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->item_description = htmlspecialchars(strip_tags($this->item_description));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->unit_of_measure = htmlspecialchars(strip_tags($this->unit_of_measure));
        $this->item_type = htmlspecialchars(strip_tags($this->item_type));
        // specifications is JSON, do not sanitize
        //$this->specifications = htmlspecialchars(strip_tags($this->specifications));
        $this->item_id = htmlspecialchars(strip_tags($this->item_id));
        
        // Bind values
        $stmt->bindParam(":item_description", $this->item_description);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":unit_of_measure", $this->unit_of_measure);
        $stmt->bindParam(":item_type", $this->item_type);
        $stmt->bindParam(":specifications", $this->specifications);
        $stmt->bindParam(":item_id", $this->item_id);
        
        if (!$stmt->execute()) {
            return false;
        }

        // 2. Update Stock Cards (reorder_level)
        if ($this->item_type === 'Consumable' && !empty($this->reorder_level)) {
             $query = "UPDATE stock_cards SET reorder_level = :reorder_level WHERE item_id = :item_id";
             $stmt = $this->conn->prepare($query);
             $stmt->bindParam(":reorder_level", $this->reorder_level);
             $stmt->bindParam(":item_id", $this->item_id);
             $stmt->execute();
        }

        // 3. Update Property Cards if Property
        if ($this->item_type === 'Property') {
            // Check if property card exists
            $check = "SELECT item_id FROM property_cards WHERE item_id = :item_id";
            $stmt = $this->conn->prepare($check);
            $stmt->bindParam(":item_id", $this->item_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                // Update
                $query = "UPDATE property_cards SET 
                          property_number = :property_number,
                          current_condition = :current_condition,
                          serial_number = :serial_number,
                          acquisition_date = :acquisition_date,
                          acquisition_cost = :acquisition_cost,
                          assigned_to = :assigned_to,
                          updated_at = CURRENT_TIMESTAMP
                          WHERE item_id = :item_id";
                $stmt = $this->conn->prepare($query);
                
                $stmt->bindParam(":property_number", $this->property_number);
                $stmt->bindParam(":current_condition", $this->current_condition);
                $stmt->bindParam(":serial_number", $this->serial_number);
                $stmt->bindParam(":acquisition_date", $this->acquisition_date);
                $stmt->bindParam(":acquisition_cost", $this->acquisition_cost);
                $stmt->bindParam(":assigned_to", $this->assigned_to);
                $stmt->bindParam(":item_id", $this->item_id);
                $stmt->execute();
            } else {
                // Create
                $this->createPropertyCard();
            }
        }
        
        return true;
    }
    
    // Delete inventory item (soft delete)
    public function delete() {
        $query = "UPDATE " . $this->table_name . " 
                  SET is_active = 0, updated_at = CURRENT_TIMESTAMP
                  WHERE item_id = :item_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_id", $this->item_id);
        
        return $stmt->execute();
    }
    
    // Create stock card for consumables
    private function createStockCard() {
        // Properties default to 1, Consumables default to 0
        $initial_qty = ($this->item_type === 'Property') ? 1 : 0;
        
        $query = "INSERT INTO stock_cards (item_id, stock_number, current_quantity, reorder_level, maximum_level) 
                  VALUES (:item_id, :stock_number, :initial_qty, :reorder_level, 0)";
        
        $stmt = $this->conn->prepare($query);
        
        $stock_number = $this->generateStockNumber();
        $reorder_level = !empty($this->reorder_level) ? $this->reorder_level : 10;
        
        $stmt->bindParam(":item_id", $this->item_id);
        $stmt->bindParam(":stock_number", $stock_number);
        $stmt->bindParam(":initial_qty", $initial_qty);
        $stmt->bindParam(":reorder_level", $reorder_level);
        
        return $stmt->execute();
    }
    
    // Create property card for assets
    private function createPropertyCard() {
        $query = "INSERT INTO property_cards (item_id, property_number, current_condition, serial_number, acquisition_date, acquisition_cost, assigned_to) 
                  VALUES (:item_id, :property_number, :current_condition, :serial_number, :acquisition_date, :acquisition_cost, :assigned_to)";
        
        $stmt = $this->conn->prepare($query);
        
        $property_number = !empty($this->property_number) ? $this->property_number : $this->generatePropertyNumber();
        $current_condition = !empty($this->current_condition) ? $this->current_condition : 'Good';
        
        $stmt->bindParam(":item_id", $this->item_id);
        $stmt->bindParam(":property_number", $property_number);
        $stmt->bindParam(":current_condition", $current_condition);
        $stmt->bindParam(":serial_number", $this->serial_number);
        $stmt->bindParam(":acquisition_date", $this->acquisition_date);
        $stmt->bindParam(":acquisition_cost", $this->acquisition_cost);
        $stmt->bindParam(":assigned_to", $this->assigned_to);
        
        return $stmt->execute();
    }
    
    // Generate stock number
    private function generateStockNumber() {
        $year = date('Y');
        $query = "SELECT COUNT(*) as count FROM stock_cards WHERE YEAR(created_at) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = str_pad($row['count'] + 1, 4, '0', STR_PAD_LEFT);
        
        return "STK-$year-$sequence";
    }
    
    // Generate property number
    private function generatePropertyNumber() {
        $year = date('Y');
        $query = "SELECT COUNT(*) as count FROM property_cards WHERE YEAR(created_at) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = str_pad($row['count'] + 1, 4, '0', STR_PAD_LEFT);
        
        return "PROP-$year-$sequence";
    }
    
    // Get items by type
    public function getByType($item_type, $limit = 20, $offset = 0) {
        $query = "SELECT ii.*, c.category_name,
                  COALESCE(sc.current_quantity, 0) as stock_quantity,
                  COALESCE(pc.property_number, 'N/A') as property_number
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  LEFT JOIN property_cards pc ON ii.item_id = pc.item_id
                  WHERE ii.item_type = :item_type AND ii.is_active = 1
                  ORDER BY ii.item_description
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_type", $item_type);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get items by category
    public function getByCategory($category_id, $limit = 20, $offset = 0) {
        $query = "SELECT ii.*, c.category_name,
                  COALESCE(sc.current_quantity, 0) as stock_quantity,
                  COALESCE(pc.property_number, 'N/A') as property_number
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  LEFT JOIN property_cards pc ON ii.item_id = pc.item_id
                  WHERE ii.category_id = :category_id AND ii.is_active = 1
                  ORDER BY ii.item_description
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category_id", $category_id);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Count total items
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Count items by type
    public function countByType($item_type) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE item_type = :item_type AND is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_type", $item_type);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    
    // Get categories for dropdown
    public function getCategories() {
        $query = "SELECT category_id, category_code, category_name, description 
                  FROM item_categories 
                  ORDER BY category_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get low stock items
    public function getLowStockItems($limit = 5) {
        $query = "SELECT ii.*, c.category_name, sc.current_quantity, sc.reorder_level
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  WHERE ii.item_type = 'Consumable' AND ii.is_active = 1
                  AND sc.current_quantity <= sc.reorder_level
                  ORDER BY sc.current_quantity ASC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get inventory statistics
    public function getStatistics() {
        $query = "SELECT 
                    COUNT(*) as total_items,
                    SUM(CASE WHEN item_type = 'Consumable' THEN 1 ELSE 0 END) as consumable_items,
                    SUM(CASE WHEN item_type = 'Property' THEN 1 ELSE 0 END) as property_items,
                    SUM(CASE WHEN item_type = 'Service' THEN 1 ELSE 0 END) as service_items,
                    COALESCE(SUM(CASE WHEN item_type = 'Consumable' THEN sc.current_quantity ELSE 0 END), 0) as total_stock_quantity
                  FROM " . $this->table_name . " ii
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  WHERE ii.is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Generate item code
    public function generateItemCode($category_code = 'GEN') {
        $year = date('Y');
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " WHERE YEAR(created_at) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $sequence = str_pad($row['count'] + 1, 4, '0', STR_PAD_LEFT);
        
        return "$category_code-$year-$sequence";
    }

    // Check if item code exists
    public function itemCodeExists($item_code) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " WHERE item_code = :item_code AND is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_code", $item_code);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] > 0;
    }
    
    // Validate inventory data
    public function validate($data, $is_update = false) {
        $errors = [];
        
        // Item code validation
        if (empty($data['item_code'])) {
            $errors['item_code'] = 'Item code is required';
        } elseif (!$is_update && $this->itemCodeExists($data['item_code'])) {
            $errors['item_code'] = 'Item code already exists';
        }
        
        // Item description validation
        if (empty($data['item_description'])) {
            $errors['item_description'] = 'Item description is required';
        } elseif (strlen($data['item_description']) < 3) {
            $errors['item_description'] = 'Item description must be at least 3 characters';
        }
        
        // Category validation
        if (empty($data['category_id'])) {
            $errors['category_id'] = 'Category is required';
        }
        
        // Unit of measure validation
        if (empty($data['unit_of_measure'])) {
            $errors['unit_of_measure'] = 'Unit of measure is required';
        }
        
        // Item type validation
        if (empty($data['item_type'])) {
            $errors['item_type'] = 'Item type is required';
        } elseif (!in_array($data['item_type'], ['Consumable', 'Property', 'Service'])) {
            $errors['item_type'] = 'Invalid item type';
        }
        
        return $errors;
    }
    
    // Update stock level
    public function updateStockLevel($quantity_change, $transaction_type) {
        if ($this->item_type !== 'Consumable') {
            return false;
        }
        
        $query = "UPDATE stock_cards 
                  SET current_quantity = current_quantity + :quantity_change,
                      last_updated = CURRENT_TIMESTAMP
                  WHERE item_id = :item_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quantity_change", $quantity_change);
        $stmt->bindParam(":item_id", $this->item_id);
        
        return $stmt->execute();
    }
    
    // Get stock card details
    public function getStockCard() {
        if ($this->item_type !== 'Consumable') {
            return false;
        }
        
        $query = "SELECT sc.* FROM stock_cards sc WHERE sc.item_id = :item_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_id", $this->item_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get property card details
    public function getPropertyCard() {
        if ($this->item_type !== 'Property') {
            return false;
        }
        
        $query = "SELECT pc.*, u.full_name as assigned_to_name
                  FROM property_cards pc
                  LEFT JOIN users u ON pc.assigned_to = u.user_id
                  WHERE pc.item_id = :item_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_id", $this->item_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get transaction history
    public function getTransactionHistory($limit = 50) {
        $query = "SELECT it.*, u.full_name as requested_by_name
                  FROM inventory_transactions it
                  LEFT JOIN users u ON it.requested_by = u.user_id
                  WHERE it.item_id = :item_id
                  ORDER BY it.transaction_date DESC, it.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_id", $this->item_id);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get Inventory Balance Report
    public function getInventoryBalanceReport() {
        $query = "SELECT ii.item_code, ii.item_description, c.category_name, ii.unit_of_measure,
                  COALESCE(sc.current_quantity, 0) as quantity,
                  COALESCE(sc.unit_cost, 0) as unit_cost,
                  (COALESCE(sc.current_quantity, 0) * COALESCE(sc.unit_cost, 0)) as total_value
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN stock_cards sc ON ii.item_id = sc.item_id
                  WHERE ii.is_active = 1 AND ii.item_type = 'Consumable'
                  ORDER BY c.category_name, ii.item_description";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get Property Accountability Report
    public function getPropertyAccountabilityReport() {
        $query = "SELECT ii.item_code, ii.item_description, c.category_name,
                  pc.property_number, pc.serial_number, pc.acquisition_date,
                  pc.acquisition_cost, pc.current_condition,
                  u.full_name as assigned_to
                  FROM " . $this->table_name . " ii
                  LEFT JOIN item_categories c ON ii.category_id = c.category_id
                  LEFT JOIN property_cards pc ON ii.item_id = pc.item_id
                  LEFT JOIN users u ON pc.assigned_to = u.user_id
                  WHERE ii.is_active = 1 AND ii.item_type = 'Property'
                  ORDER BY u.full_name, ii.item_description";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Record inventory transaction
    public function recordTransaction($transaction_data) {
        $query = "INSERT INTO inventory_transactions 
                  (transaction_number, transaction_date, transaction_type, reference_type, 
                   reference_number, item_id, quantity, unit_cost, total_cost, from_location, 
                   to_location, requested_by, approved_by, received_by, remarks) 
                  VALUES (:transaction_number, :transaction_date, :transaction_type, :reference_type, 
                          :reference_number, :item_id, :quantity, :unit_cost, :total_cost, :from_location, 
                          :to_location, :requested_by, :approved_by, :received_by, :remarks)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":transaction_number", $transaction_data['transaction_number']);
        $stmt->bindParam(":transaction_date", $transaction_data['transaction_date']);
        $stmt->bindParam(":transaction_type", $transaction_data['transaction_type']);
        $stmt->bindParam(":reference_type", $transaction_data['reference_type']);
        $stmt->bindParam(":reference_number", $transaction_data['reference_number']);
        $stmt->bindParam(":item_id", $this->item_id);
        $stmt->bindParam(":quantity", $transaction_data['quantity']);
        $stmt->bindParam(":unit_cost", $transaction_data['unit_cost']);
        $stmt->bindParam(":total_cost", $transaction_data['total_cost']);
        $stmt->bindParam(":from_location", $transaction_data['from_location']);
        $stmt->bindParam(":to_location", $transaction_data['to_location']);
        $stmt->bindParam(":requested_by", $transaction_data['requested_by']);
        $stmt->bindParam(":approved_by", $transaction_data['approved_by']);
        $stmt->bindParam(":received_by", $transaction_data['received_by']);
        $stmt->bindParam(":remarks", $transaction_data['remarks']);
        
        if ($stmt->execute()) {
            // Update stock level for consumables
            if ($this->item_type === 'Consumable') {
                $quantity_change = $transaction_data['transaction_type'] === 'Receipt' ? 
                                 $transaction_data['quantity'] : -$transaction_data['quantity'];
                $this->updateStockLevel($quantity_change, $transaction_data['transaction_type']);
            }
            
            return true;
        }
        
        return false;
    }
}
?>