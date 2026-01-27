<?php
/**
 * Inventory Management (Static UI Only)
 * CPD Inventory System
 * 
 * NOTE: This file is a standalone static version.
 * It contains mock data and does not connect to the database.
 */

// Mock Data for Static UI
$dashboardData = [
    'stats' => [
        'total_items' => 124,
        'low_stock' => 3,
        'total_value' => 45250.75
    ],
    'low_stock_items' => [
        [
            'item_description' => 'A4 Bond Paper (Sub 20)',
            'current_quantity' => 5,
            'unit_of_measure' => 'Reams',
            'reorder_level' => 10
        ],
        [
            'item_description' => 'Epson 003 Ink (Black)',
            'current_quantity' => 2,
            'unit_of_measure' => 'Bottles',
            'reorder_level' => 5
        ],
        [
            'item_description' => 'Whiteboard Marker (Blue)',
            'current_quantity' => 3,
            'unit_of_measure' => 'pcs',
            'reorder_level' => 10
        ]
    ],
    'recent_transactions' => [
        [
            'transaction_date' => date('Y-m-d H:i:s'),
            'transaction_type' => 'Receipt',
            'transaction_number' => 'TRX-20231025-001',
            'item_description' => 'Ballpen (Black)',
            'quantity' => 50,
            'operator' => 'Admin',
            'remarks' => 'Monthly supply replenishment'
        ],
        [
            'transaction_date' => date('Y-m-d H:i:s', strtotime('-2 hours')),
            'transaction_type' => 'Issuance',
            'transaction_number' => 'TRX-20231025-002',
            'item_description' => 'A4 Bond Paper (Sub 20)',
            'quantity' => -2,
            'operator' => 'Staff',
            'remarks' => 'For HR Department printing'
        ],
        [
            'transaction_date' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'transaction_type' => 'Adjustment',
            'transaction_number' => 'TRX-20231024-005',
            'item_description' => 'Stapler #35',
            'quantity' => -1,
            'operator' => 'Admin',
            'remarks' => 'Damaged unit found during audit'
        ]
    ]
];

$products = [
    [
        'item_id' => 1,
        'item_code' => 'OS-001',
        'item_description' => 'A4 Bond Paper (Sub 20)',
        'category_name' => 'Office Supplies',
        'stock_quantity' => 5,
        'reorder_level' => 10,
        'unit_of_measure' => 'Reams',
        'storage_location' => 'Cabinet A-1',
        'item_type' => 'Consumable'
    ],
    [
        'item_id' => 2,
        'item_code' => 'OS-002',
        'item_description' => 'Ballpen (Black)',
        'category_name' => 'Office Supplies',
        'stock_quantity' => 85,
        'reorder_level' => 20,
        'unit_of_measure' => 'pcs',
        'storage_location' => 'Cabinet A-2',
        'item_type' => 'Consumable'
    ],
    [
        'item_id' => 3,
        'item_code' => 'IT-001',
        'item_description' => 'Logitech Mouse M220',
        'category_name' => 'IT Equipment',
        'stock_quantity' => 12,
        'reorder_level' => 5,
        'unit_of_measure' => 'units',
        'storage_location' => 'Tech Room',
        'item_type' => 'Property'
    ],
    [
        'item_id' => 4,
        'item_code' => 'OS-003',
        'item_description' => 'Epson 003 Ink (Black)',
        'category_name' => 'Consumables',
        'stock_quantity' => 2,
        'reorder_level' => 5,
        'unit_of_measure' => 'Bottles',
        'storage_location' => 'Cabinet B-1',
        'item_type' => 'Consumable'
    ],
    [
        'item_id' => 5,
        'item_code' => 'FUR-001',
        'item_description' => 'Office Chair (Ergonomic)',
        'category_name' => 'Furniture',
        'stock_quantity' => 8,
        'reorder_level' => 2,
        'unit_of_measure' => 'units',
        'storage_location' => 'Storage Room',
        'item_type' => 'Property'
    ]
];

// Static search params
$search = $_GET['search'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - CPD-NIR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Main Layout Styles */
        .admin-main-content-container { background-color: #f9fafb; }
        .gov-sidebar { transition: width 0.3s ease-in-out, min-width 0.3s ease-in-out; }
        .admin-content-area::-webkit-scrollbar { width: 8px; }
        .admin-content-area::-webkit-scrollbar-track { background: #f1f1f1; }
        .admin-content-area::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
        .admin-content-area::-webkit-scrollbar-thumb:hover { background: #555; }
        @media (max-width: 1024px) { .admin-main-content-container { margin-left: 0; } }

        /* Sidebar Styles */
        .admin-sidebar-container { z-index: 50; display: flex; flex-direction: column; background-color: #0038a8; border-right: none !important; box-shadow: none !important; }
        .gov-sidebar-header { height: 100px; display: flex; flex-direction: column; justify-content: center; background: #ffffff !important; border-bottom: 1px solid #f3f4f6 !important; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); z-index: 41; }
        .gov-sidebar-title { color: #1f2937 !important; text-shadow: none !important; }
        .admin-sidebar-content { flex: 1; overflow-y: auto; overflow-x: hidden; }
        .admin-sidebar-item { display: flex; align-items: center; padding: 1rem 1.5rem; color: rgba(255, 255, 255, 0.9); text-decoration: none; transition: all 0.2s ease; border-left: 4px solid transparent; font-weight: 500; font-size: 0.875rem; min-height: 72px; }
        .admin-sidebar-item:hover { background-color: rgba(255, 255, 255, 0.1); color: white; border-left-color: #ffd700; }
        .admin-sidebar-item.active { background-color: rgba(255, 255, 255, 0.1); color: white; border-left-color: #ffd700; }

        /* Navbar Styles */
        .admin-navbar { background: #ffffff !important; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border-bottom: 1px solid #f3f4f6 !important; height: 100px; position: relative; z-index: 40; }
        .admin-navbar .gov-header-title { color: #1f2937; font-weight: 700; font-size: 1.5rem; }
        .admin-navbar .text-white { color: #4b5563; }
        .admin-navbar .text-white:hover { color: #1f2937; }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden" x-data="adminDashboard()">
    
    <!-- Sidebar -->
    <aside class="admin-sidebar-container gov-sidebar flex-shrink-0 transition-all duration-300 ease-in-out" 
           :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', sidebarCollapsed ? 'w-20' : 'w-64']">
        <div class="gov-sidebar-header flex-shrink-0 relative bg-white border-b border-gray-100">
            <div class="flex items-center justify-center mb-1" :class="sidebarCollapsed ? 'flex-col' : ''">
                <!-- Placeholder Logo -->
                <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-800 font-bold" :class="sidebarCollapsed ? 'h-10 w-10 text-xs mb-2' : 'mr-3'">CPD</div>
                <h2 class="gov-sidebar-title m-0 transition-opacity duration-300" x-show="!sidebarCollapsed">CPD-NIR</h2>
            </div>
        </div>
        
        <nav class="admin-sidebar-content gov-sidebar-menu">
            <div class="gov-sidebar-section transition-opacity duration-300 px-4 py-2 text-xs font-semibold text-blue-200 uppercase tracking-wider" x-show="!sidebarCollapsed">System Administrator</div>
            
            <a href="#" class="admin-sidebar-item" :title="sidebarCollapsed ? 'Dashboard Overview' : ''">
                <i class="fas fa-tachometer-alt w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
                <span x-show="!sidebarCollapsed">Dashboard Overview</span>
            </a>
            <a href="#" class="admin-sidebar-item" :title="sidebarCollapsed ? 'User Management' : ''">
                <i class="fas fa-users w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
                <span x-show="!sidebarCollapsed">User Management</span>
            </a>
            <a href="#" class="admin-sidebar-item active" :title="sidebarCollapsed ? 'Inventory Management' : ''">
                <i class="fas fa-boxes w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
                <span x-show="!sidebarCollapsed">Inventory Management</span>
            </a>
            
            <div class="gov-sidebar-section mt-4 transition-opacity duration-300 px-4 py-2 text-xs font-semibold text-blue-200 uppercase tracking-wider" x-show="!sidebarCollapsed">System</div>
            
            <a href="#" class="admin-sidebar-item" :title="sidebarCollapsed ? 'Reports' : ''">
                <i class="fas fa-chart-bar w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
                <span x-show="!sidebarCollapsed">Reports</span>
            </a>
            <a href="#" class="admin-sidebar-item" :title="sidebarCollapsed ? 'Settings' : ''">
                <i class="fas fa-cog w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
                <span x-show="!sidebarCollapsed">Settings</span>
            </a>
            
            <div class="h-20"></div>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main-content-container flex-1 flex flex-col overflow-hidden relative">
        
        <!-- Navbar -->
        <header class="admin-navbar gov-header flex-shrink-0">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-white mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <button @click="toggleSidebar()" class="hidden lg:block text-white mr-4 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <!-- Page Title Removed -->
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="text-white hover:text-gray-200 p-2 relative">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                        </button>
                    </div>
                    
                    <div class="relative">
                        <button @click="showUserMenu = !showUserMenu" class="text-white hover:text-gray-200 p-2">
                            <i class="fas fa-user-circle text-xl"></i>
                        </button>
                        <div x-show="showUserMenu" @click.away="showUserMenu = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"><i class="fas fa-user mr-2"></i>Profile</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="admin-content-area bg-gray-50 p-6 flex-1 overflow-x-hidden overflow-y-auto">
            
            <div class="p-6" x-data="{ 
                currentTab: '<?php echo $_GET['tab'] ?? 'overview'; ?>',
                showAddProductModal: false,
                showEditProductModal: false,
                showStockInModal: false,
                showStockOutModal: false,
                showAdjustmentModal: false,
                showDeleteModal: false,
                showReportModal: false,
                selectedItem: null,
                searchQuery: '<?php echo htmlspecialchars($search); ?>'
            }">

                <!-- Action Buttons -->
                <div class="mb-8 flex justify-end items-center">
                    <div class="flex space-x-3">
                        <button @click="showAddProductModal = true" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                            <i class="fas fa-plus mr-2"></i> Add Product
                        </button>
                        <button @click="showStockInModal = true" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center">
                            <i class="fas fa-arrow-down mr-2"></i> Stock In
                        </button>
                        <button @click="showStockOutModal = true" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center">
                            <i class="fas fa-arrow-up mr-2"></i> Stock Out
                        </button>
                    </div>
                </div>

                <!-- Static Feedback Message Demo -->
                <div class="mb-6 p-4 rounded-lg bg-blue-100 text-blue-700 border border-blue-200 flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        <span>This is a static UI demo. Backend functionality has been disabled.</span>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-gray-500 hover:text-gray-700">&times;</button>
                </div>

                <!-- Navigation Tabs -->
                <div class="mb-6 border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8">
                        <button @click="currentTab = 'overview'" 
                            :class="{'border-blue-500 text-blue-600': currentTab === 'overview', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentTab !== 'overview'}"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Overview
                        </button>
                        <button @click="currentTab = 'products'" 
                            :class="{'border-blue-500 text-blue-600': currentTab === 'products', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentTab !== 'products'}"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Product List
                        </button>
                        <button @click="currentTab = 'transactions'" 
                            :class="{'border-blue-500 text-blue-600': currentTab === 'transactions', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentTab !== 'transactions'}"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                            Recent Transactions
                        </button>
                    </nav>
                </div>

                <!-- Tab Content: Overview -->
                <div x-show="currentTab === 'overview'" class="space-y-6">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                    <i class="fas fa-boxes text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 font-medium">Total Inventory Items</p>
                                    <h3 class="text-2xl font-bold text-gray-800"><?php echo $dashboardData['stats']['total_items']; ?></h3>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                                    <i class="fas fa-exclamation-triangle text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 font-medium">Low Stock Alerts</p>
                                    <h3 class="text-2xl font-bold text-gray-800"><?php echo $dashboardData['stats']['low_stock']; ?></h3>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                    <i class="fas fa-peso-sign text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 font-medium">Total Inventory Value</p>
                                    <h3 class="text-2xl font-bold text-gray-800">₱<?php echo number_format($dashboardData['stats']['total_value'], 2); ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Low Stock Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                            <h3 class="font-semibold text-gray-800">Low Stock Warnings</h3>
                            <span class="text-xs font-medium bg-red-100 text-red-700 px-2 py-1 rounded-full">Critical</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="bg-gray-50 text-gray-700 font-medium uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-3">Item Name</th>
                                        <th class="px-6 py-3">Current Stock</th>
                                        <th class="px-6 py-3">Reorder Level</th>
                                        <th class="px-6 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($dashboardData['low_stock_items'] as $item): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($item['item_description']); ?></td>
                                        <td class="px-6 py-4 text-red-600 font-bold"><?php echo $item['current_quantity']; ?> <?php echo $item['unit_of_measure']; ?></td>
                                        <td class="px-6 py-4"><?php echo $item['reorder_level']; ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Low Stock</span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: Product List -->
                <div x-show="currentTab === 'products'" class="space-y-6">
                    <!-- Search and Filter -->
                    <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 flex flex-wrap gap-4 justify-between items-center">
                        <form action="" method="GET" class="flex-1 max-w-md relative" onsubmit="event.preventDefault();">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                                   placeholder="Search by ID, Name, or Category..." 
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </form>
                        <div class="flex gap-2">
                            <button @click="showReportModal = true" class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-file-export mr-2"></i> Export Report
                            </button>
                            <button onclick="window.print()" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-print mr-2"></i> Print List
                            </button>
                        </div>
                    </div>

                    <!-- Products Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-gray-600">
                                <thead class="bg-gray-50 text-gray-700 font-medium uppercase text-xs">
                                    <tr>
                                        <th class="px-6 py-3">Code</th>
                                        <th class="px-6 py-3">Product Name</th>
                                        <th class="px-6 py-3">Category</th>
                                        <th class="px-6 py-3 text-center">Stock</th>
                                        <th class="px-6 py-3">Location</th>
                                        <th class="px-6 py-3 text-center">Status</th>
                                        <th class="px-6 py-3 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach ($products as $product): ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-mono text-xs"><?php echo htmlspecialchars($product['item_code']); ?></td>
                                        <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($product['item_description']); ?></td>
                                        <td class="px-6 py-4"><?php echo htmlspecialchars($product['category_name']); ?></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="font-bold <?php echo $product['stock_quantity'] <= $product['reorder_level'] ? 'text-red-600' : 'text-gray-900'; ?>">
                                                <?php echo $product['stock_quantity']; ?>
                                            </span>
                                            <span class="text-xs text-gray-400 block"><?php echo $product['unit_of_measure']; ?></span>
                                        </td>
                                        <td class="px-6 py-4"><?php echo htmlspecialchars($product['storage_location']); ?></td>
                                        <td class="px-6 py-4 text-center">
                                            <?php if ($product['stock_quantity'] == 0): ?>
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">Out of Stock</span>
                                            <?php elseif ($product['stock_quantity'] <= $product['reorder_level']): ?>
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Low Stock</span>
                                            <?php else: ?>
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Normal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <button @click="selectedItem = <?php echo htmlspecialchars(json_encode($product)); ?>; showAdjustmentModal = true" 
                                                    class="text-yellow-600 hover:text-yellow-800 text-xs font-medium mr-3" title="Adjust Stock">
                                                <i class="fas fa-balance-scale"></i> Adjust
                                            </button>
                                            <button @click="selectedItem = <?php echo htmlspecialchars(json_encode($product)); ?>; showEditProductModal = true" 
                                                    class="text-blue-600 hover:text-blue-800 text-xs font-medium mr-3" title="Edit Details">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button @click="selectedItem = <?php echo htmlspecialchars(json_encode($product)); ?>; showDeleteModal = true" 
                                                    class="text-red-600 hover:text-red-800 text-xs font-medium" title="Delete Product">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination (Static) -->
                        <div class="px-6 py-4 border-t border-gray-100 flex justify-between items-center text-xs text-gray-500">
                            <span>Showing <?php echo count($products); ?> items</span>
                            <div class="flex gap-2">
                                <button class="px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50" disabled>Previous</button>
                                <button class="px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50" disabled>Next</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: Recent Transactions -->
                <div x-show="currentTab === 'transactions'" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="font-semibold text-gray-800">Recent Stock Movements</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-gray-700 font-medium uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Type</th>
                                    <th class="px-6 py-3">Reference</th>
                                    <th class="px-6 py-3">Item</th>
                                    <th class="px-6 py-3 text-right">Qty</th>
                                    <th class="px-6 py-3">Operator</th>
                                    <th class="px-6 py-3">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($dashboardData['recent_transactions'] as $trx): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap"><?php echo date('M d, Y', strtotime($trx['transaction_date'])); ?></td>
                                    <td class="px-6 py-4">
                                        <?php 
                                            $badgeClass = match($trx['transaction_type']) {
                                                'Receipt' => 'bg-green-100 text-green-700',
                                                'Issuance' => 'bg-blue-100 text-blue-700',
                                                'Adjustment' => 'bg-yellow-100 text-yellow-700',
                                                default => 'bg-gray-100 text-gray-700'
                                            };
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $badgeClass; ?>">
                                            <?php echo $trx['transaction_type']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-mono text-xs"><?php echo $trx['transaction_number']; ?></td>
                                    <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($trx['item_description']); ?></td>
                                    <td class="px-6 py-4 text-right font-bold">
                                        <?php echo $trx['quantity'] > 0 ? '+' : ''; ?><?php echo $trx['quantity']; ?>
                                    </td>
                                    <td class="px-6 py-4"><?php echo htmlspecialchars($trx['operator']); ?></td>
                                    <td class="px-6 py-4 text-gray-500 italic"><?php echo htmlspecialchars($trx['remarks']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modals (Static) -->
                <!-- Add Product Modal -->
                <div x-show="showAddProductModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showAddProductModal = false">
                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                        </div>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Add New Product</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Demo Mode: Form submission is disabled.</p>
                                    <div class="mt-4 grid grid-cols-1 gap-4">
                                        <input type="text" placeholder="Item Name" class="border p-2 rounded w-full">
                                        <input type="number" placeholder="Initial Stock" class="border p-2 rounded w-full">
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button" @click="showAddProductModal = false; alert('Demo: Product added!')" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Save</button>
                                <button type="button" @click="showAddProductModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Product Modal (Placeholder) -->
                <div x-show="showEditProductModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="showEditProductModal = false">
                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                        </div>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Product</h3>
                                <p class="text-sm text-gray-500 mt-2">Editing: <span x-text="selectedItem ? selectedItem.item_description : ''"></span></p>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button" @click="showEditProductModal = false; alert('Demo: Changes saved!')" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Save Changes</button>
                                <button type="button" @click="showEditProductModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        function adminDashboard() {
            return {
                showUserMenu: false,
                sidebarOpen: true,
                sidebarCollapsed: false,
                
                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                }
            }
        }
    </script>
</body>
</html>
