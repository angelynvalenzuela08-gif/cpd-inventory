<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #0055A4 0%, #003d7a 100%);
        }
        .bg-gradient-secondary {
            background: linear-gradient(135deg, #BF0D3E 0%, #8a0a2c 100%);
        }
        .text-primary {
            color: #0055A4;
        }
        .text-secondary {
            color: #BF0D3E;
        }
        .border-primary {
            border-color: #0055A4;
        }
        .btn-primary {
            background-color: #0055A4;
            border-color: #0055A4;
        }
        .btn-primary:hover {
            background-color: #003d7a;
            border-color: #003d7a;
        }
        .btn-secondary {
            background-color: #BF0D3E;
            border-color: #BF0D3E;
        }
        .btn-secondary:hover {
            background-color: #8a0a2c;
            border-color: #8a0a2c;
        }
        .bg-yellow-accent {
            background-color: #FCD116;
        }
        .text-yellow-accent {
            color: #FCD116;
        }
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50" x-data="inventoryDashboard()">
    <!-- Header -->
    <header class="bg-gradient-primary shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-warehouse text-white text-2xl mr-3"></i>
                    <div>
                        <h1 class="text-white text-xl font-bold"><?php echo SYSTEM_NAME; ?></h1>
                        <p class="text-blue-100 text-sm">Computer Property and Devices Inventory System</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white text-sm">Welcome, <?php echo $_SESSION['full_name']; ?></span>
                    <a href="logout.php" class="text-white hover:text-blue-200">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="dashboard.php" class="py-3 px-1 border-b-2 border-primary text-primary font-medium">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="inventory_items.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-boxes mr-2"></i>Inventory Items
                </a>
                <a href="stock_cards.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-clipboard-list mr-2"></i>Stock Cards
                </a>
                <a href="property_cards.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-file-contract mr-2"></i>Property Cards
                </a>
                <a href="transactions.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-exchange-alt mr-2"></i>Transactions
                </a>
                <a href="reports.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Inventory Dashboard</h2>
            <p class="text-gray-600 mt-1">Overview of inventory status and activities</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Items -->
            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                        <i class="fas fa-boxes text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Items</dt>
                            <dd class="text-lg font-semibold text-gray-900" x-text="stats.total_items.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Consumable Items -->
            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                        <i class="fas fa-box-open text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Consumables</dt>
                            <dd class="text-lg font-semibold text-gray-900" x-text="stats.consumable_items.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Property Items -->
            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                        <i class="fas fa-laptop text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Properties</dt>
                            <dd class="text-lg font-semibold text-gray-900" x-text="stats.property_items.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="stat-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Low Stock</dt>
                            <dd class="text-lg font-semibold text-gray-900" x-text="lowStockItems.length"></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Item Type Distribution -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Item Type Distribution</h3>
                <div class="relative h-64">
                    <canvas id="itemTypeChart"></canvas>
                </div>
            </div>

            <!-- Monthly Transactions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Monthly Transactions</h3>
                <div class="relative h-64">
                    <canvas id="transactionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Transactions -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Transactions</h3>
                </div>
                <div class="p-6">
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
                        <a href="transactions.php" class="text-sm text-primary hover:text-blue-600 font-medium">
                            View all transactions →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Low Stock Items -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Low Stock Items</h3>
                </div>
                <div class="p-6">
                    <div x-show="lowStockItems.length > 0" class="space-y-4">
                        <template x-for="item in lowStockItems" :key="item.id">
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-red-100 rounded-full p-2">
                                        <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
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
                        <a href="stock_cards.php" class="text-sm text-primary hover:text-blue-600 font-medium">
                            Manage stock levels →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <a href="add_item.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-plus-circle text-2xl text-gray-400 mb-2"></i>
                        <p class="text-sm font-medium text-gray-700">Add New Item</p>
                    </div>
                </a>
                <a href="receive_items.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-download text-2xl text-gray-400 mb-2"></i>
                        <p class="text-sm font-medium text-gray-700">Receive Items</p>
                    </div>
                </a>
                <a href="issue_items.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-upload text-2xl text-gray-400 mb-2"></i>
                        <p class="text-sm font-medium text-gray-700">Issue Items</p>
                    </div>
                </a>
                <a href="physical_count.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-primary hover:bg-blue-50 transition-colors">
                    <div class="text-center">
                        <i class="fas fa-clipboard-check text-2xl text-gray-400 mb-2"></i>
                        <p class="text-sm font-medium text-gray-700">Physical Count</p>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-sm text-gray-500">
                <p>&copy; <?php echo date('Y'); ?> <?php echo AGENCY_NAME; ?></p>
                <p class="mt-1">
                    <span class="text-primary">RA 9184 Compliant</span> • 
                    <span class="text-secondary">COA Compliant</span> • 
                    <span class="text-green-600">Data Privacy Act Compliant</span>
                </p>
            </div>
        </div>
    </footer>

    <script>
        function inventoryDashboard() {
            return {
                stats: {
                    total_items: 1247,
                    consumable_items: 856,
                    property_items: 391,
                    total_stock_quantity: 15420
                },
                lowStockItems: [
                    { id: 1, name: 'A4 Paper Bond', code: 'SUP-001', current: 5, reorder: 20 },
                    { id: 2, name: 'Toner Cartridge Black', code: 'SUP-015', current: 2, reorder: 5 },
                    { id: 3, name: 'Mouse USB', code: 'IT-008', current: 3, reorder: 10 },
                    { id: 4, name: 'Keyboard USB', code: 'IT-009', current: 4, reorder: 8 }
                ],
                recentTransactions: [
                    { id: 1, description: 'Received Desktop Computers', type: 'Receipt', amount: '+5 units', date: '2024-01-22', user: 'J. Cruz' },
                    { id: 2, description: 'Issued Office Supplies', type: 'Issuance', amount: '-12 units', date: '2024-01-22', user: 'M. Santos' },
                    { id: 3, description: 'Received Laptops', type: 'Receipt', amount: '+3 units', date: '2024-01-21', user: 'J. Cruz' },
                    { id: 4, description: 'Issued Printers', type: 'Issuance', amount: '-2 units', date: '2024-01-21', user: 'M. Santos' },
                    { id: 5, description: 'Stock Adjustment', type: 'Adjustment', amount: '+50 units', date: '2024-01-20', user: 'Admin' }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Item Type Distribution Chart
                    const itemTypeCtx = document.getElementById('itemTypeChart').getContext('2d');
                    new Chart(itemTypeCtx, {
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
                    
                    // Monthly Transactions Chart
                    const transactionCtx = document.getElementById('transactionChart').getContext('2d');
                    new Chart(transactionCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                            datasets: [{
                                label: 'Receipts',
                                data: [45, 52, 38, 65, 48, 72],
                                backgroundColor: '#10b981'
                            }, {
                                label: 'Issuances',
                                data: [32, 41, 28, 52, 35, 58],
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
                },
                
                getTransactionIcon(type) {
                    const icons = {
                        'Receipt': 'fa-download',
                        'Issuance': 'fa-upload',
                        'Transfer': 'fa-exchange-alt',
                        'Adjustment': 'fa-cog'
                    };
                    return icons[type] || 'fa-circle';
                },
                
                getTransactionIconClass(type) {
                    const classes = {
                        'Receipt': 'bg-green-500',
                        'Issuance': 'bg-red-500',
                        'Transfer': 'bg-blue-500',
                        'Adjustment': 'bg-yellow-500'
                    };
                    return classes[type] || 'bg-gray-500';
                },
                
                getTransactionAmountClass(type) {
                    return type === 'Receipt' ? 'text-green-600' : 'text-red-600';
                }
            }
        }
    </script>
</body>
</html>
