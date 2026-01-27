<?php
/**
 * Inventory Management
 * CPD Inventory System
 * 
 * Full CRUD functionality for office supplies inventory management
 */

$page_title = 'Inventory Management';

// Load config first to get access to system functions
require_once __DIR__ . '/../config/config.php';

// Initialize controller and handle requests BEFORE any output
require_once __DIR__ . '/../controllers/InventoryController.php';
$controller = new InventoryController();

// Debug: Check if controller and database are working
if (!$controller->db) {
    error_log("Database connection is null");
    $_SESSION['inventory_message'] = ['status' => 'error', 'message' => 'Database connection failed. Please ensure MySQL is running and the database is properly configured.'];
    // Don't redirect here, let the page load with the error message
} else {
    // Test database connection with a simple query
    try {
        $test_query = $controller->db->query("SELECT 1");
        if (!$test_query) {
            error_log("Database query test failed");
            $_SESSION['inventory_message'] = ['status' => 'error', 'message' => 'Database query test failed. Please check database configuration.'];
            // Don't redirect here, let the page load with the error message
        }
    } catch (Exception $e) {
        error_log("Database connection test exception: " . $e->getMessage());
        $_SESSION['inventory_message'] = ['status' => 'error', 'message' => 'Database connection error: ' . $e->getMessage() . '. Please ensure MySQL is running.'];
        // Don't redirect here, let the page load with the error message
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $result = $controller->handleRequest();
    
    // Store result in session for display after redirect
    if ($result) {
        $_SESSION['inventory_message'] = $result;
        redirect('admin_inventory.php');
    } else {
        $_SESSION['inventory_message'] = ['status' => 'error', 'message' => 'Action returned no result'];
        redirect('admin_inventory.php');
    }
}

// Handle AJAX requests for getting item data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_item') {
    $item_id = $_GET['id'] ?? 0;
    $item_data = $controller->getItem($item_id);
    
    header('Content-Type: application/json');
    echo json_encode($item_data);
    exit();
}

// Handle AJAX requests for getting category data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_category') {
    $category_id = $_GET['id'] ?? 0;
    $category_data = $controller->getCategory($category_id);
    
    header('Content-Type: application/json');
    echo json_encode($category_data);
    exit();
}

// Handle AJAX delete category requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_category_ajax') {
    $category_id = $_POST['category_id'] ?? 0;
    
    if ($category_id > 0) {
        $result = $controller->deleteCategory();
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }
}

// Handle restock action
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'restock') {
    $restock_item_id = $_GET['id'] ?? 0;
    $restock_item_data = [];
    
    if ($restock_item_id > 0 && $controller->db) {
        $restock_item_data = $controller->getItem($restock_item_id);
    }
}

// NOW include header after all redirects/outputs are handled
require_once __DIR__ . '/includes/admin_header.php';

// Get inventory data only if database is available
$dashboardData = ['stats' => ['total_items' => 0, 'low_stock' => 0, 'total_value' => 0], 'low_stock_items' => [], 'recent_transactions' => []];
$products = [];
$categories = [];

if ($controller->db) {
    try {
        $dashboardData = $controller->getDashboardData();
        $products = $controller->getProducts('', 'item_description', 'ASC');
        
        // Get categories for dropdown
        require_once __DIR__ . '/../models/Inventory.php';
        $inventory_model = new Inventory($controller->db);
        $categories = $inventory_model->getCategories();
    } catch (Exception $e) {
        error_log("Error loading data: " . $e->getMessage());
        // Keep empty arrays, will show setup message below
    }
}

// Display session message if exists
$message = $_SESSION['inventory_message'] ?? null;
unset($_SESSION['inventory_message']);

// Check if restock modal should be opened automatically
$auto_open_restock = false;
if (isset($_GET['action']) && $_GET['action'] === 'restock' && !empty($restock_item_data)) {
    $auto_open_restock = true;
}
?>

<!-- Inventory Management Content -->
<div class="inventory-management-container" x-data="inventoryManager()" x-init="<?php if ($auto_open_restock && !empty($restock_item_data)): ?>restockItem(<?php echo $restock_item_data['item_id']; ?>);<?php endif; ?>">
    <!-- Database Setup Guide (shown when database is not available) -->
    <?php if (!$controller->db): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
        <div class="flex items-center mb-4">
            <i class="fas fa-exclamation-triangle text-red-600 mr-3 text-2xl"></i>
            <h2 class="text-xl font-bold text-red-800">Database Connection Required</h2>
        </div>
        
        <div class="text-red-700 mb-4">
            <p class="mb-2">The inventory management system requires a MySQL database connection to function properly.</p>
            <p class="mb-4">Please follow these steps to set up the database:</p>
        </div>
        
        <div class="bg-white rounded-lg p-4 border border-red-200">
            <h3 class="font-semibold text-gray-800 mb-3">Setup Instructions:</h3>
            <ol class="list-decimal list-inside space-y-2 text-sm text-gray-700">
                <li><strong>Start MySQL Server:</strong> Ensure MySQL/XAMPP is running</li>
                <li><strong>Create Database:</strong> Run the following SQL command:
                    <pre class="bg-gray-100 p-2 mt-1 rounded text-xs">CREATE DATABASE cpd_inventory_system;</pre>
                </li>
                <li><strong>Import Schema:</strong> Import the database schema from <code>database/schema.sql</code></li>
                <li><strong>Verify Connection:</strong> Check that database credentials in <code>config/database.php</code> are correct</li>
                <li><strong>Refresh Page:</strong> Reload this page after setup is complete</li>
            </ol>
            
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                <p class="text-sm text-yellow-800">
                    <strong>Need Help?</strong> Check the <code>DATABASE_FIX_README.md</code> file in the project root for detailed instructions.
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Header Section -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <!-- Left side content can be added here if needed -->
            </div>
            
            <div class="flex space-x-3">
                <button @click="showCategoryModal = true;" 
                        <?php echo !$controller->db ? 'disabled' : ''; ?> 
                        class="<?php echo !$controller->db ? 'bg-gray-400 cursor-not-allowed' : 'bg-purple-600 hover:bg-purple-700'; ?> text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </button>
                <button @click="showAddModal = true; showEditModal = false; showBulkAddModal = false;" 
                        <?php echo !$controller->db ? 'disabled' : ''; ?>
                        class="<?php echo !$controller->db ? 'bg-gray-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'; ?> text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                    <i class="fas fa-plus"></i>
                    <span>Add Item</span>
                </button>
                <button @click="exportData()" 
                        <?php echo !$controller->db ? 'disabled' : ''; ?>
                        class="<?php echo !$controller->db ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700'; ?> text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                    <i class="fas fa-download"></i>
                    <span>Export</span>
                </button>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Items</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $dashboardData['stats']['total_items'] ?? 0; ?></p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <i class="fas fa-boxes text-blue-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Low Stock</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo $dashboardData['stats']['low_stock'] ?? 0; ?></p>
                    </div>
                    <div class="bg-red-100 rounded-full p-3">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Value</p>
                        <p class="text-2xl font-bold text-gray-900">₱<?php echo number_format($dashboardData['stats']['total_value'] ?? 0, 2); ?></p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <i class="fas fa-peso-sign text-green-600"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Categories</p>
                        <p class="text-2xl font-bold text-gray-900"><?php echo count($categories); ?></p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <i class="fas fa-tags text-purple-600"></i>
                    </div>
                </div>
            </div>
        </div>
        
         <!-- Alert Message -->
    <?php if ($message): ?>
    <div id="alertMessage" class="mb-4 p-4 rounded-lg <?php echo $message['status'] === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'; ?> fade-in">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas <?php echo $message['status'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
                <span><?php echo htmlspecialchars($message['message']); ?></span>
            </div>
            <button onclick="this.parentElement.parentElement.style.display='none'" class="ml-4 text-<?php echo $message['status'] === 'success' ? 'green' : 'red'; ?>-500 hover:text-<?php echo $message['status'] === 'success' ? 'green' : 'red'; ?>-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Dynamic Message Container (for JavaScript messages) -->
    <div id="dynamicMessageContainer"></div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="md:col-span-2">
                <div class="relative">
                    <input type="text" 
                           x-model="searchTerm" 
                           @input="filterItems()"
                           placeholder="Search by Item Name, Category, or Unit Type..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <div>
                <select x-model="selectedCategory" @change="filterItems()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <select x-model="selectedUnitType" @change="filterItems()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Unit Types</option>
                    <option value="box">Box</option>
                    <option value="pack">Pack</option>
                    <option value="pieces">Pieces</option>
                    <option value="rolls">Rolls</option>
                    <option value="units">Units</option>
                </select>
            </div>
            <div>
                <select x-model="selectedStockStatus" @change="filterItems()" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Stock Levels</option>
                    <option value="critical">🔴 Critical (&lt;4)</option>
                    <option value="warning">🟡 Warning (4-10)</option>
                    <option value="safe">🟢 Safe (&gt;10)</option>
                </select>
            </div>
        </div>
        <div class="mt-4 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                <span x-text="filteredCount + ' items shown'"></span>
            </div>
            <div class="flex space-x-2">
                <button @click="sortBy('name')" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded text-sm">
                    Sort by Name <i class="fas fa-sort"></i>
                </button>
                <button @click="sortBy('quantity')" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded text-sm">
                    Sort by Quantity <i class="fas fa-sort"></i>
                </button>
                <button @click="sortBy('category')" class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded text-sm">
                    Sort by Category <i class="fas fa-sort"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <?php if (!empty($dashboardData['low_stock_items'])): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <div class="flex items-center mb-3">
            <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
            <h3 class="text-lg font-semibold text-red-800">Low Stock Alerts</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <?php foreach ($dashboardData['low_stock_items'] as $item): ?>
            <div class="bg-white rounded-lg p-3 border border-red-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($item['item_description']); ?></p>
                        <p class="text-sm text-gray-600">
                            Stock: <span class="text-red-600 font-bold"><?php echo $item['current_quantity']; ?></span> / 
                            Reorder: <?php echo $item['reorder_level']; ?> <?php echo htmlspecialchars($item['unit_of_measure']); ?>
                        </p>
                    </div>
                    <button onclick="restockItem(<?php echo $item['item_id']; ?>)" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                        Restock
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Inventory Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Inventory Items</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Specifications</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="inventoryTableBody">
                    <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <i class="fas fa-box-open text-4xl mb-4"></i>
                                <p class="text-lg font-medium">No inventory items found</p>
                                <p class="text-sm mt-2">
                                    <?php if ($controller->db): ?>
                                        Start by adding your first inventory item using the "Add Item" button above.
                                    <?php else: ?>
                                        Please set up the database connection first.
                                    <?php endif; ?>
                                </p>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): 
                            $quantity = $product['stock_quantity'] ?? 0;
                            $stockStatus = '';
                            $rowClass = '';
                            
                            if ($quantity < 4) {
                                $stockStatus = '🔴 Critical';
                                $rowClass = 'bg-red-50 border-l-4 border-red-500';
                            } elseif ($quantity >= 4 && $quantity <= 10) {
                                $stockStatus = '🟡 Warning';
                                $rowClass = 'bg-yellow-50 border-l-4 border-yellow-500';
                            } else {
                                $stockStatus = '🟢 Safe';
                                $rowClass = 'bg-green-50 border-l-4 border-green-500';
                            }
                            
                            // Parse specifications JSON if needed
                            $specifications = '';
                            if (!empty($product['specifications'])) {
                                $spec_data = json_decode($product['specifications'], true);
                                $specifications = $spec_data['details'] ?? $product['specifications'];
                            }
                        ?>
                        <tr class="hover:bg-gray-50 <?php echo $rowClass; ?>" 
                        data-category="<?php echo $product['category_id']; ?>" 
                        data-unit-type="<?php echo htmlspecialchars($product['unit_of_measure']); ?>"
                        style="pointer-events: none;">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" style="pointer-events: auto;">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                <?php echo htmlspecialchars($product['unit_of_measure']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium" style="pointer-events: auto;">
                            <?php echo htmlspecialchars($product['item_description']); ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600" style="pointer-events: auto;">
                            <div class="max-w-xs truncate" title="<?php echo htmlspecialchars($specifications); ?>">
                                <?php echo htmlspecialchars($specifications ?: 'No specifications'); ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" style="pointer-events: auto;">
                            <?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="pointer-events: auto;">
                            <span class="font-bold text-lg <?php echo $quantity < 4 ? 'text-red-600' : ($quantity <= 10 ? 'text-yellow-600' : 'text-green-600'); ?>">
                                <?php echo $quantity; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm" style="pointer-events: auto;">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $quantity < 4 ? 'bg-red-100 text-red-800' : ($quantity <= 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'); ?>">
                                <?php echo $stockStatus; ?>
                            </span>
                        </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" style="position: relative;">
                                <div class="flex space-x-1" style="pointer-events: auto;">
                                    <button onclick="restockItem(<?php echo $product['item_id']; ?>)" 
                                        class="text-blue-600 hover:text-blue-900 p-1 cursor-pointer" 
                                        title="Restock"
                                        style="pointer-events: auto; z-index: 10; position: relative;">
                                        <i class="fas fa-boxes"></i>
                                    </button>
                                    <button onclick="editItem(<?php echo $product['item_id']; ?>)" 
                                        class="text-purple-600 hover:text-purple-900 p-1 cursor-pointer" 
                                        title="Edit"
                                        style="pointer-events: auto; z-index: 10; position: relative;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteItem(<?php echo $product['item_id']; ?>)" 
                                        class="text-red-600 hover:text-red-900 p-1 cursor-pointer" 
                                        title="Delete"
                                        style="pointer-events: auto; z-index: 10; position: relative;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Item Modal with Bulk Add Option -->
    <div x-show="showAddModal || showEditModal" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" x-show="showAddModal || showEditModal" @click="closeModal()">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <!-- Modal Header -->
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" x-text="showEditModal ? 'Edit Item' : 'Add Items'"></h3>
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-600">
                                <span x-show="!showEditModal">
                                    <span x-text="temporaryItems.length + ' item' + (temporaryItems.length !== 1 ? 's' : '')"></span> added
                                </span>
                            </div>
                            <button @click="showEditModal = false" 
                                    x-show="showEditModal"
                                    class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Switch to Add
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Add Items Form -->
                <div x-show="!showEditModal" class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <!-- Current Item Form -->
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit Type</label>
                                <select x-model="currentItem.unit_of_measure" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Unit Type</option>
                                    <option value="box">Box</option>
                                    <option value="pack">Pack</option>
                                    <option value="pieces">Pieces</option>
                                    <option value="rolls">Rolls</option>
                                    <option value="units">Units</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select x-model="currentItem.category_id" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Item Name</label>
                                <input type="text" x-model="currentItem.item_description" required
                                       placeholder="e.g., Bondpaper, A4, Sub. 20"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Specifications</label>
                                <textarea x-model="currentItem.specifications" rows="3"
                                          placeholder="e.g., 500 sheets/ream, 5 reams/box; color, size, weight, material"
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Initial Quantity</label>
                                <input type="number" x-model="currentItem.initial_quantity" min="0"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit Cost (Optional)</label>
                                <input type="number" x-model="currentItem.acquisition_cost" step="0.01" min="0"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Debug Info -->
                    <div class="bg-gray-100 border border-gray-300 rounded-lg p-3 mb-4">
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Debug Info:</h4>
                        <div class="text-xs text-gray-600">
                            <p>Items in list: <span x-text="temporaryItems.length"></span></p>
                            <p>Current item: <span x-text="JSON.stringify(currentItem)"></span></p>
                            <p>Item name: <span x-text="currentItem.item_description"></span></p>
                            <p>Unit type: <span x-text="currentItem.unit_of_measure"></span></p>
                            <p>Category: <span x-text="currentItem.category_id"></span></p>
                        </div>
                        <div class="mt-3 space-x-2">
                            <button @click="console.log('Test button clicked', temporaryItems, currentItem)" 
                                    class="bg-red-500 text-white px-3 py-1 rounded text-xs">
                                Test Console
                            </button>
                            <button @click="temporaryItems.push({id: Date.now(), item_description: 'Test Item', unit_of_measure: 'box', category_id: '1'})" 
                                    class="bg-green-500 text-white px-3 py-1 rounded text-xs">
                                Add Test Item
                            </button>
                            <button @click="clearCurrentItem()" 
                                    class="bg-yellow-500 text-white px-3 py-1 rounded text-xs">
                                Clear Current
                            </button>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" @click="addToTemporaryList()" 
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            <i class="fas fa-plus mr-2"></i>
                            Add to List
                        </button>
                        <button type="button" @click="clearCurrentItem()" 
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Clear Form
                        </button>
                    </div>
                    
                    <!-- Temporary Items List -->
                    <div x-show="temporaryItems.length > 0" class="border-t border-gray-200 pt-4">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Items to Add</h4>
                        <div class="max-h-48 overflow-y-auto space-y-2">
                            <template x-for="(item, index) in temporaryItems" :key="item.id">
                                <div class="bg-white border border-gray-200 rounded-lg p-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900" x-text="item.item_description"></p>
                                            <p class="text-sm text-gray-500">
                                                <span x-text="item.unit_of_measure"></span> • 
                                                <span x-text="item.category_id"></span>
                                            </p>
                                        </div>
                                        <button @click="removeFromTemporaryList(index)" 
                                                class="text-red-600 hover:text-red-900 text-sm">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Buttons for Add Items -->
                <div x-show="!showEditModal && temporaryItems.length > 0" class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="submitAllItems()" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                        <i class="fas fa-check-circle mr-2"></i>
                        Submit All Items
                    </button>
                    <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
                
                <!-- Edit Item Form (unchanged) -->
                <div x-show="showEditModal" class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="edit_product">
                        <input type="hidden" name="item_id" x-model="editItem.id">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit Type</label>
                                <select name="unit" x-model="editItem.unit_of_measure" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Unit Type</option>
                                    <option value="box">Box</option>
                                    <option value="pack">Pack</option>
                                    <option value="pieces">Pieces</option>
                                    <option value="rolls">Rolls</option>
                                    <option value="units">Units</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select name="category_id" x-model="editItem.category_id" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Item Name</label>
                                <input type="text" name="item_description" x-model="editItem.item_description" required
                                       placeholder="e.g., Bondpaper, A4, Sub. 20"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Specifications</label>
                                <textarea name="specifications" x-model="editItem.specifications" rows="3"
                                          placeholder="e.g., 500 sheets/ream, 5 reams/box; color, size, weight, material"
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Initial Quantity</label>
                                <input type="number" name="initial_quantity" x-model="editItem.initial_quantity" min="0"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit Cost (Optional)</label>
                                <input type="number" name="acquisition_cost" x-model="editItem.acquisition_cost" step="0.01" min="0"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Update Item
                            </button>
                            <button type="button" @click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Management Modal -->
    <div x-show="showCategoryModal" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" x-show="showCategoryModal" @click="showCategoryModal = false">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Category Management</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Add New Category Form -->
                        <div>
                            <h4 class="text-md font-semibold text-gray-800 mb-3">Add New Category</h4>
                            <form method="POST" class="space-y-4">
                                <input type="hidden" name="action" value="add_category">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category Code</label>
                                    <input type="text" name="category_code" x-model="newCategory.category_code" required
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category Name</label>
                                    <input type="text" name="category_name" x-model="newCategory.category_name" required
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea name="description" x-model="newCategory.description" rows="3"
                                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                                    Add Category
                                </button>
                            </form>
                        </div>
                        
                        <!-- Edit Category Form -->
                        <div x-show="editCategory.category_id">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">Edit Category</h4>
                            <form method="POST" class="space-y-4">
                                <input type="hidden" name="action" value="edit_category">
                                <input type="hidden" name="category_id" x-model="editCategory.category_id">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category Code</label>
                                    <input type="text" name="category_code" x-model="editCategory.category_code" required
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Category Name</label>
                                    <input type="text" name="category_name" x-model="editCategory.category_name" required
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea name="description" x-model="editCategory.description" rows="3"
                                              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                                </div>
                                <div class="flex space-x-2">
                                    <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                                        Update Category
                                    </button>
                                    <button type="button" @click="cancelEditCategory()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Existing Categories List -->
                        <div class="md:col-span-2">
                            <h4 class="text-md font-semibold text-gray-800 mb-3">Existing Categories</h4>
                            
                            <!-- Search Bar -->
                            <div class="mb-4">
                                <div class="relative">
                                    <input type="text" 
                                           x-model="categorySearchTerm" 
                                           @input="filterCategories()"
                                           placeholder="Search categories by name or code..." 
                                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 rounded-lg p-4 max-h-64 overflow-y-auto">
                                <?php foreach ($categories as $category): ?>
                                <div class="category-card bg-white rounded-lg p-3 mb-2 border border-gray-200">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="font-medium text-gray-900"><?php echo htmlspecialchars($category['category_name']); ?></p>
                                            <p class="text-sm text-gray-600">Code: <?php echo htmlspecialchars($category['category_code']); ?></p>
                                            <?php if (!empty($category['description'])): ?>
                                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($category['description']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex space-x-1">
                                            <button onclick="editCategory(<?php echo $category['category_id']; ?>)" 
                                                    class="text-blue-600 hover:text-blue-900 text-sm mr-2"
                                                    title="Edit Category">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteCategory(<?php echo $category['category_id']; ?>)" 
                                                    class="text-red-600 hover:text-red-900 text-sm"
                                                    title="Delete Category">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="showCategoryModal = false" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Restock Modal -->
    <div x-show="showRestockModal" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" x-show="showRestockModal" @click="showRestockModal = false">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="stock_in">
                    <input type="hidden" name="item_id" x-model="restockItem.item_id">
                    
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="mb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Restock Item</h3>
                            <p class="text-sm text-gray-500 mt-1">Add stock to inventory</p>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <p class="text-sm font-medium text-gray-900">Item: <span x-text="restockItem.item_description"></span></p>
                                <p class="text-sm text-gray-600">Current Stock: <span x-text="restockItem.current_quantity || 0"></span> <span x-text="restockItem.unit_of_measure"></span></p>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                    <input type="number" name="quantity" x-model="restockItem.quantity" required min="1" step="1"
                                           placeholder="Enter quantity"
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Unit Cost (Optional)</label>
                                    <input type="number" name="unit_cost" x-model="restockItem.unit_cost" step="0.01" min="0"
                                           placeholder="0.00"
                                           class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date</label>
                                <input type="date" name="date" x-model="restockItem.date" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Reference Number (Optional)</label>
                                <input type="text" name="reference_no" x-model="restockItem.reference_no"
                                       placeholder="PO-12345"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Supplier (Optional)</label>
                                <input type="text" name="supplier" x-model="restockItem.supplier"
                                       placeholder="Supplier name"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Remarks (Optional)</label>
                                <textarea name="remarks" x-model="restockItem.remarks" rows="2"
                                          placeholder="Additional notes..."
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Restock Item
                        </button>
                        <button type="button" @click="showRestockModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>

<style>
.fade-in {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-out {
    animation: fadeOut 0.3s ease-out;
}

@keyframes fadeOut {
    from { opacity: 1; transform: translateY(0); }
    to { opacity: 0; transform: translateY(-10px); }
}
</style>

<script>
// Message display function
function showMessage(message, type = 'info', autoHide = true) {
    const container = document.getElementById('dynamicMessageContainer');
    
    if (!container) {
        console.error('dynamicMessageContainer not found!');
        return;
    }
    
    const messageId = 'msg-' + Date.now();
    
    const bgColor = type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 
                   type === 'error' ? 'bg-red-100 border-red-400 text-red-700' : 
                   type === 'warning' ? 'bg-yellow-100 border-yellow-400 text-yellow-700' : 
                   'bg-blue-100 border-blue-400 text-blue-700';
    
    const icon = type === 'success' ? 'fa-check-circle' : 
                type === 'error' ? 'fa-exclamation-circle' : 
                type === 'warning' ? 'fa-exclamation-triangle' : 
                'fa-info-circle';
    
    const iconColor = type === 'success' ? 'text-green-500' : 
                     type === 'error' ? 'text-red-500' : 
                     type === 'warning' ? 'text-yellow-500' : 
                     'text-blue-500';
    
    const messageHtml = `
        <div id="${messageId}" class="mb-4 p-4 rounded-lg ${bgColor} fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas ${icon} ${iconColor} mr-2"></i>
                    <span>${message}</span>
                </div>
                <button onclick="hideMessage('${messageId}')" class="ml-4 ${iconColor} hover:opacity-70">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', messageHtml);
    
    if (autoHide) {
        setTimeout(() => hideMessage(messageId), 5000);
    }
}

function hideMessage(messageId) {
    const element = document.getElementById(messageId);
    if (element) {
        element.classList.add('fade-out');
        setTimeout(() => {
            element.remove();
        }, 300);
    }
}

// Auto-hide PHP messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    // Test if container exists
    const container = document.getElementById('dynamicMessageContainer');
    if (container) {
        // Container found, no action needed
    } else {
        console.error('dynamicMessageContainer NOT found!');
    }
    
    const phpMessage = document.getElementById('alertMessage');
    if (phpMessage) {
        setTimeout(() => {
            phpMessage.classList.add('fade-out');
            setTimeout(() => {
                phpMessage.style.display = 'none';
            }, 300);
        }, 5000);
    }
});
</script>

<script>
function inventoryManager() {
    return {
        showAddModal: false,
        showEditModal: false,
        showCategoryModal: false,
        showBulkAddModal: false,
        showContinuousAdd: false,
        showRestockModal: false,
        searchTerm: '',
        selectedCategory: '',
        selectedUnitType: '',
        selectedStockStatus: '',
        filteredCount: 0,
        sortField: 'item_description',
        sortOrder: 'asc',
        editItem: {
            id: '',
            item_code: '',
            item_description: '',
            category_id: '',
            unit_of_measure: '',
            specifications: '',
            initial_quantity: 0,
            acquisition_cost: 0
        },
        newCategory: {
            category_code: '',
            category_name: '',
            description: ''
        },
        editCategory: {
            category_id: '',
            category_code: '',
            category_name: '',
            description: ''
        },
        bulkItems: [],
        temporaryItems: [],
        currentItem: {
            unit_of_measure: '',
            item_description: '',
            specifications: '',
            initial_quantity: 0,
            acquisition_cost: 0,
            category_id: ''
        },
        continuousSession: {
            started: false,
            itemCount: 0,
            lastAddedTime: null
        },
        categorySearchTerm: '',
        restockItem: {
            item_id: '',
            item_description: '',
            current_quantity: 0,
            unit_of_measure: '',
            quantity: 1,
            unit_cost: 0,
            date: new Date().toISOString().split('T')[0],
            reference_no: '',
            supplier: '',
            remarks: ''
        },
        
        init() {
            console.log('Alpine.js inventoryManager initialized');
            console.log('Initial temporaryItems:', this.temporaryItems);
            console.log('Initial currentItem:', this.currentItem);
        },
        
        filterItems() {
            const rows = document.querySelectorAll('#inventoryTableBody tr');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const category = row.dataset.category;
                const unitType = row.dataset.unitType;
                const quantityCell = row.querySelector('td:nth-child(5) span');
                const quantity = parseInt(quantityCell?.textContent) || 0;
                
                const matchesSearch = text.includes(this.searchTerm.toLowerCase());
                const matchesCategory = !this.selectedCategory || category === this.selectedCategory;
                const matchesUnitType = !this.selectedUnitType || unitType === this.selectedUnitType;
                
                let matchesStockStatus = true;
                if (this.selectedStockStatus === 'critical') {
                    matchesStockStatus = quantity < 4;
                } else if (this.selectedStockStatus === 'warning') {
                    matchesStockStatus = quantity >= 4 && quantity <= 10;
                } else if (this.selectedStockStatus === 'safe') {
                    matchesStockStatus = quantity > 10;
                }
                
                const shouldShow = matchesSearch && matchesCategory && matchesUnitType && matchesStockStatus;
                row.style.display = shouldShow ? '' : 'none';
                
                if (shouldShow) visibleCount++;
            });
            
            this.filteredCount = visibleCount;
        },
        
        sortBy(field) {
            if (this.sortField === field) {
                this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortField = field;
                this.sortOrder = 'asc';
            }
            
            const tbody = document.querySelector('#inventoryTableBody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                let aValue, bValue;
                
                switch(field) {
                    case 'name':
                        aValue = a.querySelector('td:nth-child(2)').textContent.trim();
                        bValue = b.querySelector('td:nth-child(2)').textContent.trim();
                        break;
                    case 'quantity':
                        aValue = parseInt(a.querySelector('td:nth-child(5) span').textContent) || 0;
                        bValue = parseInt(b.querySelector('td:nth-child(5) span').textContent) || 0;
                        break;
                    case 'category':
                        aValue = a.querySelector('td:nth-child(4)').textContent.trim();
                        bValue = b.querySelector('td:nth-child(4)').textContent.trim();
                        break;
                    default:
                        return 0;
                }
                
                if (this.sortOrder === 'asc') {
                    return aValue > bValue ? 1 : -1;
                } else {
                    return aValue < bValue ? 1 : -1;
                }
            });
            
            rows.forEach(row => tbody.appendChild(row));
        },
        
        closeModal() {
            this.showAddModal = false;
            this.showEditModal = false;
            this.showCategoryModal = false;
            this.showBulkAddModal = false;
            this.showContinuousAdd = false;
            this.showRestockModal = false;
            this.editItem = {
                id: '',
                item_code: '',
                item_description: '',
                category_id: '',
                unit_of_measure: '',
                specifications: '',
                initial_quantity: 0,
                acquisition_cost: 0
            };
            this.newCategory = {
                category_code: '',
                category_name: '',
                description: ''
            };
            this.editCategory = {
                category_id: '',
                category_code: '',
                category_name: '',
                description: ''
            };
            this.bulkItems = [];
            this.temporaryItems = [];
            this.currentItem = {
                unit_of_measure: '',
                item_description: '',
                specifications: '',
                initial_quantity: 0,
                acquisition_cost: 0,
                category_id: ''
            };
            this.continuousSession = {
                started: false,
                itemCount: 0,
                lastAddedTime: null
            };
            this.restockItem = {
                item_id: '',
                item_description: '',
                current_quantity: 0,
                unit_of_measure: '',
                quantity: 1,
                unit_cost: 0,
                date: new Date().toISOString().split('T')[0],
                reference_no: '',
                supplier: '',
                remarks: ''
            };
        },
        
        filterCategories() {
            const categoryCards = document.querySelectorAll('.category-card');
            let visibleCount = 0;
            
            categoryCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const matchesSearch = text.includes(this.categorySearchTerm.toLowerCase());
                card.style.display = matchesSearch ? '' : 'none';
                if (matchesSearch) visibleCount++;
            });
        },
        
        addBulkItem() {
            this.bulkItems.push({
                id: Date.now(),
                unit_of_measure: '',
                item_description: '',
                specifications: '',
                initial_quantity: 0,
                acquisition_cost: 0,
                category_id: ''
            });
        },
        
        removeBulkItem(index) {
            this.bulkItems.splice(index, 1);
        },
        
        clearBulkItems() {
            this.bulkItems = [];
        },
        
        validateBulkItems() {
            let errors = [];
            this.bulkItems.forEach((item, index) => {
                if (!item.item_description.trim()) {
                    errors.push(`Row ${index + 1}: Item name is required`);
                }
                if (!item.unit_of_measure) {
                    errors.push(`Row ${index + 1}: Unit type is required`);
                }
                if (!item.category_id) {
                    errors.push(`Row ${index + 1}: Category is required`);
                }
                if (item.initial_quantity < 0) {
                    errors.push(`Row ${index + 1}: Quantity must be 0 or greater`);
                }
                if (item.acquisition_cost < 0) {
                    errors.push(`Row ${index + 1}: Unit cost must be 0 or greater`);
                }
            });
            return errors;
        },
        
        submitBulkAdd() {
            const errors = this.validateBulkItems();
            if (errors.length > 0) {
                showMessage('Please fix the following errors:\n' + errors.join('\n'), 'error', true);
                return;
            }
            
            if (this.bulkItems.length === 0) {
                showMessage('Please add at least one item', 'error', true);
                return;
            }
            
            showMessage('Adding items...', 'info', false);
            
            // Create form for bulk submission
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = window.location.href;
            
            let formData = '<input type="hidden" name="action" value="bulk_add_items">';
            
            this.bulkItems.forEach((item, index) => {
                formData += `<input type="hidden" name="items[${index}][unit_of_measure]" value="${item.unit_of_measure}">`;
                formData += `<input type="hidden" name="items[${index}][item_description]" value="${item.item_description}">`;
                formData += `<input type="hidden" name="items[${index}][specifications]" value="${item.specifications}">`;
                formData += `<input type="hidden" name="items[${index}][initial_quantity]" value="${item.initial_quantity}">`;
                formData += `<input type="hidden" name="items[${index}][acquisition_cost]" value="${item.acquisition_cost}">`;
                formData += `<input type="hidden" name="items[${index}][category_id]" value="${item.category_id}">`;
            });
            
            form.innerHTML = formData;
            document.body.appendChild(form);
            form.submit();
        },
        
        // Continuous Add Methods
        startContinuousSession() {
            this.continuousSession.started = true;
            this.continuousSession.itemCount = 0;
            this.continuousSession.lastAddedTime = new Date();
            this.continuousItems = [];
            showMessage('Continuous add session started. Add items and submit when done!', 'info', true);
        },
        
        addContinuousItem() {
            const newItem = {
                id: Date.now(),
                unit_of_measure: '',
                item_description: '',
                specifications: '',
                initial_quantity: 0,
                acquisition_cost: 0,
                category_id: ''
            };
            
            this.continuousItems.push(newItem);
            this.continuousSession.itemCount++;
            this.continuousSession.lastAddedTime = new Date();
            
            // Focus on the first input of the new item
            setTimeout(() => {
                const firstInput = document.querySelector(`[data-item-id="${newItem.id}"] input`);
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        },
        
        removeContinuousItem(index) {
            this.continuousItems.splice(index, 1);
            this.continuousSession.itemCount--;
        },
        
        clearContinuousItems() {
            this.continuousItems = [];
            this.continuousSession.itemCount = 0;
            showMessage('All items cleared', 'info', true);
        },
        
        validateContinuousItems() {
            let errors = [];
            this.continuousItems.forEach((item, index) => {
                if (!item.item_description.trim()) {
                    errors.push(`Item ${index + 1}: Name is required`);
                }
                if (!item.unit_of_measure) {
                    errors.push(`Item ${index + 1}: Unit type is required`);
                }
                if (!item.category_id) {
                    errors.push(`Item ${index + 1}: Category is required`);
                }
                if (item.initial_quantity < 0) {
                    errors.push(`Item ${index + 1}: Quantity must be 0 or greater`);
                }
                if (item.acquisition_cost < 0) {
                    errors.push(`Item ${index + 1}: Unit cost must be 0 or greater`);
                }
            });
            return errors;
        },
        
        submitContinuousAdd() {
            const errors = this.validateContinuousItems();
            if (errors.length > 0) {
                showMessage('Please fix the following errors:\n' + errors.join('\n'), 'error', true);
                return;
            }
            
            if (this.continuousItems.length === 0) {
                showMessage('Please add at least one item', 'error', true);
                return;
            }
            
            showMessage('Adding items...', 'info', false);
            
            // Create form for bulk submission
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = window.location.href;
            
            let formData = '<input type="hidden" name="action" value="bulk_add_items">';
            
            this.continuousItems.forEach((item, index) => {
                formData += `<input type="hidden" name="items[${index}][unit_of_measure]" value="${item.unit_of_measure}">`;
                formData += `<input type="hidden" name="items[${index}][item_description]" value="${item.item_description}">`;
                formData += `<input type="hidden" name="items[${index}][specifications]" value="${item.specifications}">`;
                formData += `<input type="hidden" name="items[${index}][initial_quantity]" value="${item.initial_quantity}">`;
                formData += `<input type="hidden" name="items[${index}][acquisition_cost]" value="${item.acquisition_cost}">`;
                formData += `<input type="hidden" name="items[${index}][category_id]" value="${item.category_id}">`;
            });
            
            form.innerHTML = formData;
            document.body.appendChild(form);
            form.submit();
        },
        
        // Continuous Add Methods
        addToTemporaryList() {
            console.log('addToTemporaryList called');
            console.log('Current item:', this.currentItem);
            
            // Validate current item
            if (!this.currentItem.item_description.trim()) {
                showMessage('Item name is required', 'error', true);
                return;
            }
            if (!this.currentItem.unit_of_measure) {
                showMessage('Unit type is required', 'error', true);
                return;
            }
            if (!this.currentItem.category_id) {
                showMessage('Category is required', 'error', true);
                return;
            }
            
            console.log('Validation passed, adding to temporary list');
            
            // Add to temporary list
            this.temporaryItems.push({...this.currentItem, id: Date.now()});
            this.temporarySession.itemCount++;
            this.temporarySession.lastAddedTime = new Date();
            
            console.log('Items in list:', this.temporaryItems.length);
            
            // Show success message
            showMessage('Item added to list. Continue adding or submit when done.', 'success', true);
            
            // Clear current item form
            this.clearCurrentItem();
            
            // Focus on first input for next item
            setTimeout(() => {
                const firstInput = document.querySelector('input[x-model="currentItem.item_description"]');
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        },
        
        clearCurrentItem() {
            console.log('clearCurrentItem called');
            this.currentItem = {
                unit_of_measure: '',
                item_description: '',
                specifications: '',
                initial_quantity: 0,
                acquisition_cost: 0,
                category_id: ''
            };
            console.log('Current item cleared:', this.currentItem);
        },
        
        removeFromTemporaryList(index) {
            this.temporaryItems.splice(index, 1);
            this.temporarySession.itemCount--;
            showMessage('Item removed from list', 'info', true);
        },
        
        clearAllTemporaryItems() {
            this.temporaryItems = [];
            this.temporarySession.itemCount = 0;
            this.clearCurrentItem();
            showMessage('All items cleared', 'info', true);
        },
        
        submitAllItems() {
            console.log('submitAllItems called');
            console.log('Temporary items:', this.temporaryItems);
            console.log('Items count:', this.temporaryItems.length);
            
            if (this.temporaryItems.length === 0) {
                showMessage('No items to submit', 'error', true);
                return;
            }
            
            showMessage('Submitting all items...', 'info', false);
            
            // Create form for bulk submission
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = window.location.href;
            
            let formData = '<input type="hidden" name="action" value="bulk_add_items">';
            console.log('Creating form data...');
            
            this.temporaryItems.forEach((item, index) => {
                console.log(`Processing item ${index}:`, item);
                formData += `<input type="hidden" name="items[${index}][unit_of_measure]" value="${item.unit_of_measure}">`;
                formData += `<input type="hidden" name="items[${index}][item_description]" value="${item.item_description}">`;
                formData += `<input type="hidden" name="items[${index}][specifications]" value="${item.specifications}">`;
                formData += `<input type="hidden" name="items[${index}][initial_quantity]" value="${item.initial_quantity}">`;
                formData += `<input type="hidden" name="items[${index}][acquisition_cost]" value="${item.acquisition_cost}">`;
                formData += `<input type="hidden" name="items[${index}][category_id]" value="${item.category_id}">`;
            });
            
            console.log('Form data created:', formData);
            form.innerHTML = formData;
            document.body.appendChild(form);
            
            console.log('Submitting form...');
            form.submit();
        },
        
        exportData() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="export_report">
                <input type="hidden" name="report_type" value="balance">
                <input type="hidden" name="start_date" value="<?php echo date('Y-m-01'); ?>">
                <input type="hidden" name="end_date" value="<?php echo date('Y-m-d'); ?>">
            `;
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    };
}

function editItem(itemId) {
    showMessage('Loading item data...', 'info', false);
    
    // Fetch item data via AJAX and populate edit form
    fetch(`admin_inventory.php?action=get_item&id=${itemId}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                showMessage('Item loaded successfully', 'success', true);
                
                // Try multiple ways to find and update the Alpine component
                let componentUpdated = false;
                
                // Method 1: Try the specific selector
                let alpineComponent = document.querySelector('[x-data="inventoryManager()"]');
                if (alpineComponent && alpineComponent._x_dataStack) {
                    const componentData = alpineComponent._x_dataStack[0];
                    updateComponentData(componentData, data);
                    componentUpdated = true;
                }
                
                // Method 2: Try any element with x-data
                if (!componentUpdated) {
                    alpineComponent = document.querySelector('[x-data]');
                    if (alpineComponent && alpineComponent._x_dataStack) {
                        const componentData = alpineComponent._x_dataStack[0];
                        updateComponentData(componentData, data);
                        componentUpdated = true;
                    }
                }
                
                // Method 3: Try Alpine's magic method
                if (!componentUpdated && typeof Alpine !== 'undefined' && Alpine.$store) {
                    try {
                        Alpine.evaluate(document.querySelector('[x-data]'), `
                            editItem.id = '${data.item_id}';
                            editItem.item_code = '${data.item_code}';
                            editItem.item_description = '${data.item_description.replace(/'/g, "\\'")}';
                            editItem.category_id = '${data.category_id}';
                            editItem.unit_of_measure = '${data.unit_of_measure}';
                            editItem.specifications = '${(data.specifications ? JSON.parse(data.specifications).details : '').replace(/'/g, "\\'")}';
                            editItem.initial_quantity = '${data.stock_quantity || 0}';
                            editItem.acquisition_cost = '${data.acquisition_cost || 0}';
                            showEditModal = true;
                            showAddModal = false;
                        `);
                        componentUpdated = true;
                    } catch (e) {
                        console.error('Alpine.evaluate failed:', e);
                    }
                }
                
                if (componentUpdated) {
                    // Modal should be visible now
                } else {
                    showMessage('Unable to open edit modal. Please refresh the page and try again.', 'error', true);
                }
            } else {
                showMessage('No item data received. Please try again.', 'error', true);
            }
        })
        .catch(error => {
            console.error('Error fetching item data:', error);
            showMessage('Error loading item data. Please try again.', 'error', true);
        });
}

function updateRestockData(componentData, data) {
    // Update the restockItem data
    componentData.restockItem.item_id = data.item_id;
    componentData.restockItem.item_description = data.item_description;
    componentData.restockItem.current_quantity = data.stock_quantity || 0;
    componentData.restockItem.unit_of_measure = data.unit_of_measure;
    componentData.restockItem.quantity = 1;
    componentData.restockItem.unit_cost = data.acquisition_cost || 0;
    componentData.restockItem.date = new Date().toISOString().split('T')[0];
    componentData.restockItem.reference_no = '';
    componentData.restockItem.supplier = '';
    componentData.restockItem.remarks = '';
    
    // Show the restock modal
    componentData.showRestockModal = true;
}

function updateComponentData(componentData, data) {
    // Update the editItem data
    componentData.editItem.id = data.item_id;
    componentData.editItem.item_code = data.item_code;
    componentData.editItem.item_description = data.item_description;
    componentData.editItem.category_id = data.category_id;
    componentData.editItem.unit_of_measure = data.unit_of_measure;
    componentData.editItem.specifications = data.specifications ? JSON.parse(data.specifications).details : '';
    componentData.editItem.initial_quantity = data.stock_quantity || 0;
    componentData.editItem.acquisition_cost = data.acquisition_cost || 0;
    
    // Show the edit modal
    componentData.showEditModal = true;
    componentData.showAddModal = false;
}

function viewItem(itemId) {
    // View item details
    window.open(`admin_inventory.php?action=view&id=${itemId}`, '_blank');
}

function deleteItem(itemId) {
    if (confirm('Are you sure you want to delete this item?')) {
        showMessage('Deleting item...', 'info', false);
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_product">
            <input type="hidden" name="item_id" value="${itemId}">
        `;
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
}

function restockItem(itemId) {
    showMessage('Loading restock form...', 'info', false);
    
    // Fetch item data via AJAX and populate restock form
    fetch(`admin_inventory.php?action=get_item&id=${itemId}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                showMessage('Restock form loaded', 'success', true);
                
                // Try multiple ways to find and update the Alpine component
                let componentUpdated = false;
                
                // Method 1: Try the specific selector
                let alpineComponent = document.querySelector('[x-data="inventoryManager()"]');
                if (alpineComponent && alpineComponent._x_dataStack) {
                    const componentData = alpineComponent._x_dataStack[0];
                    updateRestockData(componentData, data);
                    componentUpdated = true;
                }
                
                // Method 2: Try any element with x-data
                if (!componentUpdated) {
                    alpineComponent = document.querySelector('[x-data]');
                    if (alpineComponent && alpineComponent._x_dataStack) {
                        const componentData = alpineComponent._x_dataStack[0];
                        updateRestockData(componentData, data);
                        componentUpdated = true;
                    }
                }
                
                // Method 3: Try Alpine's magic method
                if (!componentUpdated && typeof Alpine !== 'undefined' && Alpine.$store) {
                    try {
                        Alpine.evaluate(document.querySelector('[x-data]'), `
                            restockItem.item_id = '${data.item_id}';
                            restockItem.item_description = '${data.item_description.replace(/'/g, "\\'")}';
                            restockItem.current_quantity = '${data.stock_quantity || 0}';
                            restockItem.unit_of_measure = '${data.unit_of_measure}';
                            restockItem.quantity = 1;
                            restockItem.unit_cost = '${data.acquisition_cost || 0}';
                            restockItem.date = new Date().toISOString().split('T')[0];
                            restockItem.reference_no = '';
                            restockItem.supplier = '';
                            restockItem.remarks = '';
                            showRestockModal = true;
                        `);
                        componentUpdated = true;
                    } catch (e) {
                        console.error('Alpine.evaluate failed:', e);
                    }
                }
                
                if (componentUpdated) {
                    // Modal should be visible now
                } else {
                    showMessage('Unable to open restock modal. Please refresh the page and try again.', 'error', true);
                }
            } else {
                showMessage('No item data received. Please try again.', 'error', true);
            }
        })
        .catch(error => {
            console.error('Error fetching item data:', error);
            showMessage('Error loading restock form. Please try again.', 'error', true);
        });
}

function adjustQuantity(itemId, change) {
    // Show immediate feedback
    const action = change > 0 ? 'Adding' : 'Subtracting';
    showMessage(`${action} 1 item...`, 'info', false);
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="adjust_quantity">
        <input type="hidden" name="item_id" value="${itemId}">
        <input type="hidden" name="quantity_change" value="${change}">
    `;
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function deleteCategory(categoryId) {
    if (confirm('Are you sure you want to delete this category? Items in this category will be uncategorized.')) {
        showMessage('Deleting category...', 'info', false);
        
        // Try AJAX delete first
        fetch('admin_inventory.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=delete_category_ajax&category_id=${categoryId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showMessage('Category deleted successfully', 'success', true);
                // Remove the category card from DOM
                const categoryCard = document.querySelector(`.category-card:has([onclick*="deleteCategory(${categoryId})"])`);
                if (categoryCard) {
                    categoryCard.remove();
                }
                // Close and reopen modal to refresh the list
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showMessage('Failed to delete category: ' + data.message, 'error', true);
                // Fallback to form submission
                submitDeleteForm(categoryId);
            }
        })
        .catch(error => {
            console.error('AJAX delete failed:', error);
            // Fallback to form submission
            submitDeleteForm(categoryId);
        });
    }
}

function submitDeleteForm(categoryId) {
    // Create and submit form as fallback
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = window.location.href;
    form.innerHTML = `
        <input type="hidden" name="action" value="delete_category">
        <input type="hidden" name="category_id" value="${categoryId}">
    `;
    
    document.body.appendChild(form);
    form.submit();
    
    // Fallback: Force page refresh after 2 seconds
    setTimeout(() => {
        window.location.reload();
    }, 2000);
}

function editCategory(categoryId) {
    showMessage('Loading category data...', 'info', false);
    
    // Fetch category data via AJAX and populate edit form
    fetch(`admin_inventory.php?action=get_category&id=${categoryId}`)
        .then(response => response.json())
        .then(data => {
            if (data) {
                showMessage('Category loaded successfully', 'success', true);
                
                // Try multiple ways to find and update the Alpine component
                let componentUpdated = false;
                
                // Method 1: Try the specific selector
                let alpineComponent = document.querySelector('[x-data="inventoryManager()"]');
                if (alpineComponent && alpineComponent._x_dataStack) {
                    const componentData = alpineComponent._x_dataStack[0];
                    updateCategoryData(componentData, data);
                    componentUpdated = true;
                }
                
                // Method 2: Try any element with x-data
                if (!componentUpdated) {
                    alpineComponent = document.querySelector('[x-data]');
                    if (alpineComponent && alpineComponent._x_dataStack) {
                        const componentData = alpineComponent._x_dataStack[0];
                        updateCategoryData(componentData, data);
                        componentUpdated = true;
                    }
                }
                
                // Method 3: Try Alpine's magic method
                if (!componentUpdated && typeof Alpine !== 'undefined' && Alpine.$store) {
                    try {
                        Alpine.evaluate(document.querySelector('[x-data]'), `
                            editCategory.category_id = '${data.category_id}';
                            editCategory.category_code = '${data.category_code.replace(/'/g, "\\'")}';
                            editCategory.category_name = '${data.category_name.replace(/'/g, "\\'")}';
                            editCategory.description = '${(data.description || '').replace(/'/g, "\\'")}';
                        `);
                        componentUpdated = true;
                    } catch (e) {
                        console.error('Alpine.evaluate failed:', e);
                    }
                }
                
                if (componentUpdated) {
                    // Edit form should be visible now
                } else {
                    showMessage('Unable to open edit form. Please refresh the page and try again.', 'error', true);
                }
            } else {
                showMessage('No category data received. Please try again.', 'error', true);
            }
        })
        .catch(error => {
            console.error('Error fetching category data:', error);
            showMessage('Error loading category data. Please try again.', 'error', true);
        });
}

function updateCategoryData(componentData, data) {
    // Update the editCategory data
    componentData.editCategory.category_id = data.category_id;
    componentData.editCategory.category_code = data.category_code;
    componentData.editCategory.category_name = data.category_name;
    componentData.editCategory.description = data.description || '';
}

function cancelEditCategory() {
    // Try multiple ways to find and update the Alpine component
    let alpineComponent = document.querySelector('[x-data="inventoryManager()"]');
    if (alpineComponent && alpineComponent._x_dataStack) {
        const componentData = alpineComponent._x_dataStack[0];
        componentData.editCategory = {
            category_id: '',
            category_code: '',
            category_name: '',
            description: ''
        };
    }
}
</script>
