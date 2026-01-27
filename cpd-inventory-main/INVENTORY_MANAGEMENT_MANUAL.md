# Inventory Management System User Manual

## Table of Contents
1. [Overview](#overview)
2. [Getting Started](#getting-started)
3. [Dashboard Features](#dashboard-features)
4. [Item Management](#item-management)
5. [Category Management](#category-management)
6. [Search and Filter](#search-and-filter)
7. [Stock Management](#stock-management)
8. [Export Functionality](#export-functionality)
9. [Troubleshooting](#troubleshooting)

## Overview

The Inventory Management System is a comprehensive tool for tracking and managing office supplies and consumables. It provides real-time stock monitoring, automated reorder alerts, and detailed transaction tracking.

### Key Features
- Real-time inventory tracking
- Automated low-stock alerts
- Category-based organization
- Transaction history
- Export capabilities
- Search and filter functionality

## Getting Started

### Access Requirements
- System Administrator or Administrator role
- Active database connection
- Modern web browser (Chrome, Firefox, Safari, Edge)

### Navigation
1. Log in to the admin panel
2. Navigate to **Inventory Management** from the main menu
3. The inventory dashboard will load automatically

## Dashboard Features

### Statistics Cards
The dashboard displays four key metrics:

1. **Total Items**: Number of unique inventory items
2. **Low Stock**: Items below reorder level
3. **Total Value**: Combined value of all inventory
4. **Categories**: Number of active categories

### Low Stock Alerts
- **Red indicators**: Critical stock (< 4 units)
- **Yellow indicators**: Warning stock (4-10 units)
- **Green indicators**: Safe stock (> 10 units)
- Click **Restock** to quickly replenish items

## Item Management

### Adding New Items
1. Click the **Add Item** button (blue)
2. Fill in the required fields:
   - **Unit Type**: Select from dropdown (Box, Pack, Pieces, Rolls, Units)
   - **Category**: Choose appropriate category
   - **Item Name**: Descriptive name (e.g., "Bondpaper, A4, Sub. 20")
   - **Specifications**: Detailed description (e.g., "500 sheets/ream, 5 reams/box")
   - **Initial Quantity**: Starting stock amount
   - **Unit Cost**: Cost per unit (optional)
3. Click **Add Item** to save

### Editing Items
1. Click the **Edit** icon (pencil) next to any item
2. Modify the desired fields
3. Click **Update Item** to save changes

### Deleting Items
1. Click the **Delete** icon (trash) next to any item
2. Confirm deletion in the dialog
3. Item will be permanently removed

### Quick Quantity Adjustment
- **Plus (+)**: Add 1 unit to stock
- **Minus (-)**: Remove 1 unit from stock
- **Restock**: Open restock modal for larger quantities

## Category Management

### Accessing Category Management
1. Click the **Categories** button (purple)
2. The Category Management modal will open

### Adding Categories
1. In the **Add New Category** section:
   - **Category Code**: Unique identifier (e.g., "PAPER")
   - **Category Name**: Descriptive name (e.g., "Office Paper")
   - **Description**: Optional details
2. Click **Add Category**

### Editing Categories
1. Click the **Edit** icon (pencil) next to any category
2. The edit form will appear on the left
3. Modify the desired fields
4. Click **Update Category** or **Cancel**

### Deleting Categories
1. Click the **Delete** icon (trash) next to any category
2. Confirm deletion in the dialog
3. **Important**: Items in the deleted category will become uncategorized

### Searching Categories
- Use the search bar above the category list
- Search by category name or code
- Results filter in real-time

## Search and Filter

### Global Search
- Search by item name, category, or unit type
- Results update as you type
- Case-insensitive search

### Advanced Filters
1. **Category Filter**: Show items from specific category
2. **Unit Type Filter**: Filter by measurement unit
3. **Stock Status Filter**:
   - Critical (< 4 units)
   - Warning (4-10 units)
   - Safe (> 10 units)

### Sorting Options
- **Sort by Name**: Alphabetical order
- **Sort by Quantity**: Low to high stock
- **Sort by Category**: Group by category

## Stock Management

### Restocking Items
1. Click the **Restock** icon (boxes) next to any item
2. Fill in the restock form:
   - **Quantity**: Amount to add
   - **Unit Cost**: Cost per unit (optional)
   - **Date**: Transaction date
   - **Reference Number**: PO or invoice number (optional)
   - **Supplier**: Supplier name (optional)
   - **Remarks**: Additional notes (optional)
3. Click **Restock Item**

### Transaction Types
- **Receipt**: Stock in (restocking)
- **Issuance**: Stock out (distribution)
- **Adjustment**: Manual corrections

## Export Functionality

### Exporting Inventory Data
1. Click the **Export** button (green)
2. System generates CSV file with:
   - Item codes and descriptions
   - Current quantities
   - Unit costs
   - Total values
3. File downloads automatically

### Export Contents
- **Balance Report**: Current inventory status
- **Item Details**: Complete item information
- **Valuation**: Cost calculations

## Troubleshooting

### Common Issues

#### Category Delete Not Working
**Problem**: Category remains after deletion
**Solutions**:
1. Refresh the page after deletion
2. Check browser console for errors
3. Ensure you have administrator privileges
4. Verify database connection

#### Items Not Showing
**Problem**: No items displayed in inventory
**Solutions**:
1. Check database connection
2. Verify items are marked as active
3. Check search filters
4. Refresh the page

#### Toast Messages Not Appearing
**Problem**: No feedback messages shown
**Solutions**:
1. Check browser console for JavaScript errors
2. Ensure `dynamicMessageContainer` exists
3. Refresh the page

#### Restock Not Working
**Problem**: Stock quantity doesn't update
**Solutions**:
1. Check if stock card exists for the item
2. Verify form submission completed
3. Check for database errors

### Error Messages

#### Database Connection Failed
- **Cause**: MySQL server not running or incorrect credentials
- **Solution**: Start MySQL/XAMPP and verify database settings

#### Invalid Action
- **Cause**: Form submission error
- **Solution**: Refresh page and try again

#### Failed to Delete Category
- **Cause**: Database constraint or permission issue
- **Solution**: Check database logs and user permissions

### Performance Tips

1. **Regular Maintenance**: Archive old transactions
2. **Database Optimization**: Run periodic optimizations
3. **Browser Cache**: Clear cache if experiencing slowness
4. **Bulk Operations**: Use export/import for large updates

### Support

For technical support:
1. Check browser console for errors
2. Review server logs
3. Verify database integrity
4. Contact system administrator

---

**Version**: 1.0  
**Last Updated**: <?php echo date('Y-m-d'); ?>  
**System**: CPD Inventory Management
