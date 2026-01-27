<?php
/**
 * Budget Officer Dashboard
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is budget officer
if (!isLoggedIn()) {
    redirect('../../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'Budget Officer') {
    redirect('../../dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Officer Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bagong-pilipinas.css">
</head>
<body class="bg-gray-50" x-data="budgetDashboard()">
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
                        <p class="header-subtitle">Budget Officer Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-white opacity-90">Budget Officer</div>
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
                            <a href="fund_management.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-peso-sign mr-2"></i>Fund Management
                            </a>
                            <a href="budget_monitoring.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-chart-pie mr-2"></i>Budget Monitoring
                            </a>
                            <a href="financial_reports.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-file-invoice-dollar mr-2"></i>Financial Reports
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
                <a href="fund_management.php" class="nav-link">
                    <i class="fas fa-peso-sign mr-2"></i>Fund Management
                </a>
                <a href="budget_monitoring.php" class="nav-link">
                    <i class="fas fa-chart-pie mr-2"></i>Budget Monitoring
                </a>
                <a href="expenditure_tracking.php" class="nav-link">
                    <i class="fas fa-money-check-alt mr-2"></i>Expenditures
                </a>
                <a href="financial_reports.php" class="nav-link">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>Financial Reports
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Budget Officer Dashboard</h2>
            <p class="text-gray-600 mt-1">Budget allocation and financial monitoring</p>
        </div>

        <!-- Budget Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Budget -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <i class="fas fa-peso-sign text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Budget</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalBudget"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Utilized Budget -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-money-check-alt text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Utilized Budget</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.utilizedBudget"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Remaining Budget -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                            <i class="fas fa-wallet text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Remaining Budget</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.remainingBudget"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- POs Issued -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-file-invoice text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">POs Issued (YTD)</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.posIssued"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Fund Utilization -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Fund Utilization</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="fundUtilizationChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Monthly Expenditures -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Monthly Expenditures</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="expenditureChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent POs -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent Purchase Orders</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="po in recentPOs" :key="po.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-file-invoice text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="po.number"></p>
                                        <p class="text-xs text-gray-500" x-text="po.supplier"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="po.date"></p>
                                    <span class="badge" :class="getPOStatusClass(po.status)" x-text="po.status"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="po_list.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all POs →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Budget Alerts -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Budget Alerts</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="alert in budgetAlerts" :key="alert.id">
                            <div class="flex items-center justify-between p-3 rounded-lg" :class="getAlertClass(alert.type)">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i :class="getAlertIcon(alert.type)" class="text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium" x-text="alert.title"></p>
                                        <p class="text-xs text-gray-600" x-text="alert.description"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="alert.date"></p>
                                    <span class="badge" :class="getAlertBadgeClass(alert.severity)" x-text="alert.severity"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="budget_monitoring.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all alerts →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Budget Actions</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="fund_allocation.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-plus-circle text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Allocate Fund</p>
                            </div>
                        </a>
                        <a href="budget_adjustment.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-edit text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Adjust Budget</p>
                            </div>
                        </a>
                        <a href="create_po.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-invoice text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create PO</p>
                            </div>
                        </a>
                        <a href="financial_reports.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-chart-bar text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Generate Reports</p>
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
        function budgetDashboard() {
            return {
                showUserMenu: false,
                stats: {
                    totalBudget: '₱12,500,000',
                    utilizedBudget: '₱9,750,000',
                    remainingBudget: '₱2,750,000',
                    posIssued: 45
                },
                recentPOs: [
                    { id: 1, number: 'PO-2024-0001', supplier: 'ABC Computer Solutions', date: '2024-01-22', status: 'Approved' },
                    { id: 2, number: 'PO-2024-0002', supplier: 'XYZ Office Supplies', date: '2024-01-22', status: 'Sent' },
                    { id: 3, number: 'PO-2024-0003', supplier: 'TechPro Philippines', date: '2024-01-21', status: 'Delivered' },
                    { id: 4, number: 'PO-2024-0004', supplier: 'Global IT Solutions', date: '2024-01-21', status: 'Accepted' },
                    { id: 5, number: 'PO-2024-0005', supplier: 'Office Depot Inc.', date: '2024-01-20', status: 'Draft' }
                ],
                budgetAlerts: [
                    { id: 1, type: 'warning', title: 'Fund 101 Low Balance', description: 'Only 15% remaining', date: '2024-01-22', severity: 'High' },
                    { id: 2, type: 'info', title: 'New Fund Release', description: '₱2,000,000 released', date: '2024-01-20', severity: 'Low' },
                    { id: 3, type: 'error', title: 'Overspending Alert', description: 'Fund 102 exceeded by 8%', date: '2024-01-19', severity: 'Critical' },
                    { id: 4, type: 'success', title: 'Budget Replenished', description: 'Fund 103 replenished', date: '2024-01-18', severity: 'Low' }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Fund Utilization Chart
                    const fundCtx = document.getElementById('fundUtilizationChart').getContext('2d');
                    new Chart(fundCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Fund 101', 'Fund 102', 'Fund 103'],
                            datasets: [{
                                label: 'Utilization',
                                data: [85, 92, 78],
                                backgroundColor: ['#0055A4', '#BF0D3E', '#FCD116'],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.label + ': ' + context.parsed + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                    
                    // Monthly Expenditures Chart
                    const expenditureCtx = document.getElementById('expenditureChart').getContext('2d');
                    new Chart(expenditureCtx, {
                        type: 'line',
                        data: {
                            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                            datasets: [{
                                label: 'Expenditures',
                                data: [1200000, 1450000, 980000, 1670000, 1890000, 1560000],
                                borderColor: '#0055A4',
                                backgroundColor: 'rgba(0, 85, 164, 0.1)',
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '₱' + (value/1000000).toFixed(1) + 'M';
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return '₱' + context.parsed.y.toLocaleString();
                                        }
                                    }
                                }
                            }
                        }
                    });
                },
                
                getPOStatusClass(status) {
                    const classes = {
                        'Draft': 'badge-secondary',
                        'Sent': 'badge-primary',
                        'Accepted': 'badge-success',
                        'Approved': 'badge-success',
                        'Delivered': 'badge-accent'
                    };
                    return classes[status] || 'badge-secondary';
                },
                
                getAlertIcon(type) {
                    const icons = {
                        'warning': 'fas fa-exclamation-triangle text-yellow-600',
                        'info': 'fas fa-info-circle text-blue-600',
                        'error': 'fas fa-times-circle text-red-600',
                        'success': 'fas fa-check-circle text-green-600'
                    };
                    return icons[type] || 'fas fa-info-circle text-gray-600';
                },
                
                getAlertClass(type) {
                    const classes = {
                        'warning': 'bg-yellow-50 border-yellow-200',
                        'info': 'bg-blue-50 border-blue-200',
                        'error': 'bg-red-50 border-red-200',
                        'success': 'bg-green-50 border-green-200'
                    };
                    return classes[type] || 'bg-gray-50 border-gray-200';
                },
                
                getAlertBadgeClass(severity) {
                    const classes = {
                        'Low': 'badge-success',
                        'Medium': 'badge-warning',
                        'High': 'badge-danger',
                        'Critical': 'badge-secondary'
                    };
                    return classes[severity] || 'badge-secondary';
                }
            }
        }
    </script>
</body>
</html>
