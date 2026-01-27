# Database Column Fix for Purchase Request Approval System

## Problem
The application was throwing multiple PDOExceptions:
1. "Column not found: 1054 Unknown column 'pr.dept_head_id' in 'on clause'"
2. "Column not found: 1054 Unknown column 'c.inventory_item_id' in 'on clause'"

## Root Cause
The main `schema.sql` file was missing:
- Approval workflow columns from `purchase_requests` table
- Complete `procurement_catalog` table structure

But the code was designed for a two-level approval system and catalog functionality.

## Solution
Instead of simplifying the code, we restored the original design by adding the missing database components.

## Files Modified
- `models/Procurement.php` - Restored original two-level approval logic
- `controllers/ProcurementController.php` - Restored role-based approval handling
- `admin/admin_procurement.php` - Restored two-level approval UI
- `supply_officer/rfq.php` - Restored two-level approval UI

## Database Changes Required

### QUICK FIX - Run this SQL Script

**Option 1: Using phpMyAdmin**
1. Open phpMyAdmin
2. Select your database: `cpd_inventory_system`
3. Click "Import" tab
4. Choose file: `database/fix_all.sql`
5. Click "Go"

**Option 2: Using MySQL Console**
```bash
mysql -u root -p cpd_inventory_system < database/fix_all.sql
```

**Option 3: Copy-Paste in phpMyAdmin SQL Tab**
1. Open phpMyAdmin
2. Select database: `cpd_inventory_system`
3. Click "SQL" tab
4. Copy contents of `database/fix_all.sql`
5. Paste and execute

### Manual SQL Commands (if above fails)

#### 1. Add Approval Columns
```sql
ALTER TABLE purchase_requests 
ADD COLUMN dept_head_approval TINYINT(1) DEFAULT 0 COMMENT '0=Pending, 1=Approved, 2=Rejected',
ADD COLUMN dept_head_id INT DEFAULT NULL COMMENT 'ID of department head who approved/rejected',
ADD COLUMN supply_officer_approval TINYINT(1) DEFAULT 0 COMMENT '0=Pending, 1=Approved, 2=Rejected', 
ADD COLUMN supply_officer_id INT DEFAULT NULL COMMENT 'ID of supply officer who approved/rejected';

-- Add indexes for performance
CREATE INDEX idx_pr_dept_head_approval ON purchase_requests(dept_head_approval);
CREATE INDEX idx_pr_supply_officer_approval ON purchase_requests(supply_officer_approval);
```

#### 2. Create Procurement Catalog Table
```sql
CREATE TABLE IF NOT EXISTS procurement_catalog (
  catalog_id INT PRIMARY KEY AUTO_INCREMENT,
  item_id INT DEFAULT NULL,
  item_name VARCHAR(255) NOT NULL,
  description TEXT DEFAULT NULL,
  unit_of_measure VARCHAR(50) DEFAULT NULL,
  current_stock INT DEFAULT 0,
  suggested_price DECIMAL(10,2) DEFAULT 0.00,
  supplier_id INT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP(),
  inventory_item_id INT DEFAULT NULL,
  
  -- Foreign Key Constraints
  FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE SET NULL,
  FOREIGN KEY (inventory_item_id) REFERENCES inventory_items(item_id) ON DELETE SET NULL
);

-- Add indexes for catalog table
CREATE INDEX idx_catalog_supplier ON procurement_catalog(supplier_id);
CREATE INDEX idx_catalog_inventory ON procurement_catalog(inventory_item_id);
```

## Approval Workflow
1. **Department Head** reviews first
2. **Supply Officer** reviews second
3. PR is **Approved** only when BOTH approve
4. PR is **Rejected** if EITHER rejects
5. Status remains **Pending** until both complete review

## Column Values
- `dept_head_approval` / `supply_officer_approval`:
  - `0` = Pending
  - `1` = Approved  
  - `2` = Rejected
- `dept_head_id` / `supply_officer_id`: User ID of the approver

## Catalog Features
- Links procurement items to inventory items via `inventory_item_id`
- Tracks suppliers and suggested pricing
- Maintains current stock levels

## Testing
After applying the database changes, both errors should be resolved:
- Purchase request approval system will work as designed
- Procurement catalog functionality will be fully operational
