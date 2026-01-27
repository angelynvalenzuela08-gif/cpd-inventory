<?php
/**
 * Supply Officer Dashboard
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is supply officer
if (!isLoggedIn()) {
    redirect('../../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'Supply Officer') {
    redirect('../../dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supply Officer Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bagong-pilipinas.css">
</head>
<body class="bg-gray-50" x-data="supplyDashboard()">
    <!-- Header -->
    <header class="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="government-seal mr-4">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div>
                        <h1 class="header-title"><?php echo SYSTEM_NAME; ?></h1>
                        <p class="header-subtitle">Supply Officer Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-white opacity-90">Supply Officer</div>
                        <div class="text-white font-medium"><?php echo $user['full_name']; ?></div>
                    </div>
                    <div class="relative">
                        <button @click="showUserMenu = !showUserMenu" class="text-white hover:text-blue-200 p-2">
                            <i class="fas fa-user-circle text-xl"></i>
                        </button>
                        <div x-show="showUserMenu" @click.away="showUserMenu = false" 
                             x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                            <a href="../../profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i>Profile
                            </a>
                            <a href="stock_management.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-boxes mr-2"></i>Stock Management
                            </a>
                            <a href="ics_list.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-clipboard-list mr-2"></i>ICS Management
                            </a>
                            <hr class="my-1">
                            <a href="../../logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-1">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="../inventory/stock_cards.php" class="nav-link">
                    <i class="fas fa-boxes mr-2"></i>Stock Cards
                </a>
                <a href="../reports/ics_list.php" class="nav-link">
                    <i class="fas fa-clipboard-list mr-2"></i>ICS
                </a>
                <a href="../inventory/supplies.php" class="nav-link">
                    <i class="fas fa-box-open mr-2"></i>Supplies
                </a>
                <a href="../inventory/issuance.php" class="nav-link">
                    <i class="fas fa-upload mr-2"></i>Issuance
                </a>
                <a href="../reports/supply_reports.php" class="nav-link">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Supply Officer Dashboard</h2>
            <p class="text-gray-600 mt-1">Manage consumable supplies and inventory</p>
        </div>

        <!-- Supply Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Stock Items -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <i class="fas fa-boxes text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Stock Items</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalStockItems.toLocaleString()"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Low Stock Items -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Low Stock Items</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.lowStockItems"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending ICS -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Pending ICS</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.pendingICS"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Value -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-peso-sign text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Stock Value</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalStockValue"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Stock Levels -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Stock Levels Overview</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="stockLevelsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Monthly Issuance -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Monthly Issuance Trend</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="issuanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Issuances -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent Issuances</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="issuance in recentIssuances" :key="issuance.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-upload text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="issuance.item"></p>
                                        <p class="text-xs text-gray-500" x-text="issuance.requested_by"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="issuance.date"></p>
                                    <span class="badge badge-primary" x-text="issuance.quantity + ' units'"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../inventory/issuance.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all issuances →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Low Stock Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="item in lowStockItems" :key="item.id">
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="item.name"></p>
                                        <p class="text-xs text-gray-500" x-text="item.code"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-red-600" x-text="item.current + '/' + item.reorder"></p>
                                    <p class="text-xs text-gray-500">Current/Reorder</p>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div x-show="lowStockItems.length === 0" class="text-center py-8 text-gray-500">
                        <i class="fas fa-check-circle text-4xl mb-3"></i>
                        <p>No items with low stock</p>
                    </div>
                    <div x-show="lowStockItems.length > 0" class="mt-4 text-center">
                        <a href="../inventory/stock_cards.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            Manage stock levels →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="../reports/ics_form.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-clipboard-list text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create ICS</p>
                            </div>
                        </a>
                        <a href="../inventory/receive_items.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-download text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Receive Items</p>
                            </div>
                        </a>
                        <a href="../inventory/issue_items.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-upload text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Issue Items</p>
                            </div>
                        </a>
                        <a href="../inventory/physical_count.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-clipboard-check text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Physical Count</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-sm text-gray-500">
                <p>&copy; <?php echo date('Y'); ?> <?php echo AGENCY_NAME; ?></p>
                <p class="mt-1">
                    <span class="text-blue-600">RA 9184 Compliant</span> • 
                    <span class="text-red-600">COA Compliant</span> • 
                    <span class="text-green-600">Data Privacy Act Compliant</span>
                </p>
            </div>
        </div>
    </footer>

    <script>
        function supplyDashboard() {
            return {
                showUserMenu: false,
                stats: {
                    totalStockItems: 856,
                    lowStockItems: 12,
                    pendingICS: 8,
                    totalStockValue: '₱2,456,789'
                },
                recentIssuances: [
                    { id: 1, item: 'A4 Paper Bond', requested_by: 'Juan Cruz', date: '2024-01-22', quantity: 5 },
                    { id: 2, item: 'Ballpen Black', requested_by: 'Maria Santos', date: '2024-01-22', quantity: 12 },
                    { id: 3, item: 'Toner Cartridge', requested_by: 'Roberto Reyes', date: '2024-01-21', quantity: 2 },
                    { id: 4, item: 'Folder Fastener', requested_by: 'Ana Garcia', date: '2024-01-21', quantity: 10 },
                    { id: 5, item: 'Highlighter Yellow', requested_by: 'Carlos Miguel', date: '2024-01-20', quantity: 8 }
                ],
                lowStockItems: [
                    { id: 1, name: 'A4 Paper Bond', code: 'SUP-001', current: 5, reorder: 20 },
                    { id: 2, name: 'Toner Cartridge Black', code: 'SUP-015', current: 2, reorder: 5 },
                    { id: 3, name: 'Mouse USB', code: 'IT-008', current: 3, reorder: 10 },
                    { id: 4, name: 'Keyboard USB', code: 'IT-009', current: 4, reorder: 8 }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Stock Levels Chart
                    const stockCtx = document.getElementById('stockLevelsChart').getContext('2d');
                    new Chart(stockCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Office Supplies', 'IT Supplies', 'Cleaning Materials', 'Others'],
                            datasets: [{
                                label: 'Current Stock',
                                data: [450, 234, 123, 49],
                                backgroundColor: '#10b981'
                            }, {
                                label: 'Reorder Level',
                                data: [300, 200, 100, 50],
                                backgroundColor: '#ef4444'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                    
                    // Issuance Trend Chart
                    const issuanceCtx = document.getElementById('issuanceChart').getContext('2d');
                    new Chart(issuanceCtx, {
                        type: 'line',
                        data: {
                            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                            datasets: [{
                                label: 'Items Issued',
                                data: [245, 312, 189, 267, 298, 156],
                                borderColor: '#0055A4',
                                backgroundColor: 'rgba(0, 85, 164, 0.1)',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                }
                            }
                        }
                    });
                }
            }
        }
    </script>
</body>
</html>
