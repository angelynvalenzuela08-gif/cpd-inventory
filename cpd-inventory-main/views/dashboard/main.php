<?php
/**
 * Main Dashboard (Fallback)
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../../login.php');
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bagong-pilipinas.css">
</head>
<body class="bg-gray-50" x-data="mainDashboard()">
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
                        <p class="header-subtitle">Computer Property and Devices Inventory System</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-white opacity-90">Welcome,</div>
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
                            <a href="../../settings.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i>Settings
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
                <a href="../../index.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="../../inventory_items.php" class="nav-link">
                    <i class="fas fa-boxes mr-2"></i>Inventory
                </a>
                <a href="../../procurement.php" class="nav-link">
                    <i class="fas fa-shopping-cart mr-2"></i>Procurement
                </a>
                <a href="../../rfq_list.php" class="nav-link">
                    <i class="fas fa-file-invoice mr-2"></i>RFQs
                </a>
                <a href="../../suppliers.php" class="nav-link">
                    <i class="fas fa-building mr-2"></i>Suppliers
                </a>
                <a href="../../reports.php" class="nav-link">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
                <a href="../../users.php" class="nav-link">
                    <i class="fas fa-users mr-2"></i>Users
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">System Dashboard</h2>
            <p class="text-gray-600 mt-1">Overview of all system activities and status</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Items -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-boxes text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Items</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalItems.toLocaleString()"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active RFQs -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <i class="fas fa-file-invoice text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Active RFQs</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.activeRFQs"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Pending Approvals</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.pendingApprovals"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Low Stock Alerts</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.lowStockItems"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Inventory Distribution -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Inventory Distribution</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="inventoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Procurement Activity -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Procurement Activity</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="procurementChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Transactions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent Transactions</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        <template x-for="transaction in recentTransactions" :key="transaction.id">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div :class="getTransactionIconClass(transaction.type)" class="rounded-full p-2">
                                        <i :class="getTransactionIcon(transaction.type)" class="text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="transaction.description"></p>
                                        <p class="text-xs text-gray-500" x-text="transaction.date"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium" :class="getTransactionAmountClass(transaction.type)" x-text="transaction.amount"></p>
                                    <p class="text-xs text-gray-500" x-text="transaction.user"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../../transactions.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all transactions →
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Notifications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">System Notifications</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="notification in notifications" :key="notification.id">
                            <div class="flex items-start space-x-3 p-3 rounded-lg" :class="getNotificationClass(notification.type)">
                                <div class="flex-shrink-0">
                                    <i :class="getNotificationIcon(notification.type)" class="text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium" x-text="notification.title"></p>
                                    <p class="text-xs text-gray-600" x-text="notification.message"></p>
                                    <p class="text-xs text-gray-500 mt-1" x-text="notification.time"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../../notifications.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all notifications →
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
                        <a href="../../add_item.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-plus-circle text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Add New Item</p>
                            </div>
                        </a>
                        <a href="../../create_pr.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-alt text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create PR</p>
                            </div>
                        </a>
                        <a href="../../create_rfq.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-invoice text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create RFQ</p>
                            </div>
                        </a>
                        <a href="../../generate_report.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-chart-bar text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Generate Report</p>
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
        function mainDashboard() {
            return {
                showUserMenu: false,
                stats: {
                    totalItems: 1247,
                    activeRFQs: 8,
                    pendingApprovals: 15,
                    lowStockItems: 12
                },
                recentTransactions: [
                    { id: 1, description: 'Received Desktop Computers', type: 'Receipt', amount: '+5 units', date: '2024-01-22', user: 'J. Cruz' },
                    { id: 2, description: 'Issued Office Supplies', type: 'Issuance', amount: '-12 units', date: '2024-01-22', user: 'M. Santos' },
                    { id: 3, description: 'RFQ-2024-0001 Awarded', type: 'Award', amount: '₱150,000', date: '2024-01-21', user: 'BAC Chairman' },
                    { id: 4, description: 'PAR-2024-0001 Generated', type: 'Document', amount: '3 items', date: '2024-01-21', user: 'Property Officer' },
                    { id: 5, description: 'Stock Adjustment', type: 'Adjustment', amount: '+50 units', date: '2024-01-20', user: 'Admin' }
                ],
                notifications: [
                    { id: 1, type: 'warning', title: 'Low Stock Alert', message: 'A4 Paper Bond is below reorder level', time: '2 hours ago' },
                    { id: 2, type: 'info', title: 'New RFQ', message: 'RFQ-2024-0005 requires evaluation', time: '4 hours ago' },
                    { id: 3, type: 'success', title: 'PAR Approved', message: 'PAR-2024-0003 has been approved', time: '1 day ago' },
                    { id: 4, type: 'error', title: 'Failed Login', message: 'Multiple failed login attempts detected', time: '2 days ago' }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Inventory Distribution Chart
                    const inventoryCtx = document.getElementById('inventoryChart').getContext('2d');
                    new Chart(inventoryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Consumables', 'Properties', 'Services'],
                            datasets: [{
                                data: [856, 391, 0],
                                backgroundColor: ['#10b981', '#8b5cf6', '#f59e0b'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                    
                    // Procurement Activity Chart
                    const procurementCtx = document.getElementById('procurementChart').getContext('2d');
                    new Chart(procurementCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                            datasets: [{
                                label: 'Purchase Requests',
                                data: [12, 19, 8, 15, 10, 18],
                                backgroundColor: '#0055A4'
                            }, {
                                label: 'RFQs Created',
                                data: [8, 12, 6, 11, 7, 14],
                                backgroundColor: '#BF0D3E'
                            }, {
                                label: 'Awards',
                                data: [5, 8, 4, 7, 5, 9],
                                backgroundColor: '#FCD116'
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
                },
                
                getTransactionIcon(type) {
                    const icons = {
                        'Receipt': 'fa-download',
                        'Issuance': 'fa-upload',
                        'Award': 'fa-trophy',
                        'Document': 'fa-file',
                        'Adjustment': 'fa-cog'
                    };
                    return icons[type] || 'fa-circle';
                },
                
                getTransactionIconClass(type) {
                    const classes = {
                        'Receipt': 'bg-green-500',
                        'Issuance': 'bg-red-500',
                        'Award': 'bg-yellow-500',
                        'Document': 'bg-blue-500',
                        'Adjustment': 'bg-gray-500'
                    };
                    return classes[type] || 'bg-gray-500';
                },
                
                getTransactionAmountClass(type) {
                    return type === 'Receipt' ? 'text-green-600' : 'text-red-600';
                },
                
                getNotificationIcon(type) {
                    const icons = {
                        'warning': 'fas fa-exclamation-triangle text-yellow-600',
                        'info': 'fas fa-info-circle text-blue-600',
                        'success': 'fas fa-check-circle text-green-600',
                        'error': 'fas fa-times-circle text-red-600'
                    };
                    return icons[type] || 'fas fa-info-circle text-gray-600';
                },
                
                getNotificationClass(type) {
                    const classes = {
                        'warning': 'bg-yellow-50 border-yellow-200',
                        'info': 'bg-blue-50 border-blue-200',
                        'success': 'bg-green-50 border-green-200',
                        'error': 'bg-red-50 border-red-200'
                    };
                    return classes[type] || 'bg-gray-50 border-gray-200';
                }
            }
        }
    </script>
</body>
</html>
