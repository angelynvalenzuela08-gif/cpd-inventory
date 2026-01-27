<?php
/**
 * Department Head Dashboard
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is department head
if (!isLoggedIn()) {
    redirect('../../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'Department Head') {
    redirect('../../dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department Head Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bagong-pilipinas.css">
</head>
<body class="bg-gray-50" x-data="deptDashboard()">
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
                        <p class="header-subtitle">Department Head Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-white opacity-90">Department Head</div>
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
                            <a href="pr_management.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-file-alt mr-2"></i>PR Management
                            </a>
                            <a href="budget_monitoring.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-chart-pie mr-2"></i>Budget Monitoring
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
                <a href="../procurement/pr_list.php" class="nav-link">
                    <i class="fas fa-file-alt mr-2"></i>Purchase Requests
                </a>
                <a href="../procurement/budget_tracking.php" class="nav-link">
                    <i class="fas fa-chart-pie mr-2"></i>Budget Tracking
                </a>
                <a href="../reports/dept_reports.php" class="nav-link">
                    <i class="fas fa-chart-bar mr-2"></i>Department Reports
                </a>
                <a href="approvals.php" class="nav-link">
                    <i class="fas fa-check-circle mr-2"></i>Approvals
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Department Head Dashboard</h2>
            <p class="text-gray-600 mt-1">Department requests and budget monitoring</p>
        </div>

        <!-- Department Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total PRs -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total PRs</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalPRs.toLocaleString()"></dd>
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

            <!-- Budget Utilization -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <i class="fas fa-chart-pie text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Budget Utilization</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.budgetUtilization + '%'"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Projects -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                            <i class="fas fa-project-diagram text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Active Projects</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.activeProjects"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Budget Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Budget Status by Fund</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="budgetStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- PR Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">PR Status Distribution</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="prStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent PRs -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent Purchase Requests</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="pr in recentPRs" :key="pr.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-file-alt text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="pr.number"></p>
                                        <p class="text-xs text-gray-500" x-text="pr.requested_by"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="pr.date"></p>
                                    <span class="badge" :class="getPRStatusClass(pr.status)" x-text="pr.status"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../procurement/pr_list.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all PRs →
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
                            View budget details →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Department Actions</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="../procurement/create_pr.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-alt text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create PR</p>
                            </div>
                        </a>
                        <a href="budget_request.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-peso-sign text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Request Budget</p>
                            </div>
                        </a>
                        <a href="approvals.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-check-circle text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Approve Requests</p>
                            </div>
                        </a>
                        <a href="../reports/dept_reports.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-chart-bar text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Department Reports</p>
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
        function deptDashboard() {
            return {
                showUserMenu: false,
                stats: {
                    totalPRs: 156,
                    pendingApprovals: 12,
                    budgetUtilization: 78,
                    activeProjects: 8
                },
                recentPRs: [
                    { id: 1, number: 'PR-2024-0001', requested_by: 'Juan Cruz', date: '2024-01-22', status: 'Approved' },
                    { id: 2, number: 'PR-2024-0002', requested_by: 'Maria Santos', date: '2024-01-22', status: 'Submitted' },
                    { id: 3, number: 'PR-2024-0003', requested_by: 'Roberto Reyes', date: '2024-01-21', status: 'Draft' },
                    { id: 4, number: 'PR-2024-0004', requested_by: 'Ana Garcia', date: '2024-01-21', status: 'Approved' },
                    { id: 5, number: 'PR-2024-0005', requested_by: 'Carlos Miguel', date: '2024-01-20', status: 'Rejected' }
                ],
                budgetAlerts: [
                    { id: 1, type: 'warning', title: 'Budget Running Low', description: 'Fund 101 at 85% utilization', date: '2024-01-22', severity: 'High' },
                    { id: 2, type: 'info', title: 'New Budget Allocation', description: 'Additional ₱500,000 allocated', date: '2024-01-20', severity: 'Low' },
                    { id: 3, type: 'error', title: 'Overspending Alert', description: 'Fund 102 exceeded by 5%', date: '2024-01-19', severity: 'Critical' },
                    { id: 4, type: 'success', title: 'Budget Replenished', description: 'Fund 103 replenished', date: '2024-01-18', severity: 'Low' }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Budget Status Chart
                    const budgetCtx = document.getElementById('budgetStatusChart').getContext('2d');
                    new Chart(budgetCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Fund 101', 'Fund 102', 'Fund 103'],
                            datasets: [{
                                label: 'Allocated',
                                data: [1000000, 500000, 750000],
                                backgroundColor: '#0055A4'
                            }, {
                                label: 'Utilized',
                                data: [850000, 425000, 585000],
                                backgroundColor: '#BF0D3E'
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
                                            return '₱' + value.toLocaleString();
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                    
                    // PR Status Chart
                    const prCtx = document.getElementById('prStatusChart').getContext('2d');
                    new Chart(prCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Draft', 'Submitted', 'Approved', 'Rejected', 'Processed'],
                            datasets: [{
                                data: [12, 25, 45, 8, 66],
                                backgroundColor: ['#6b7280', '#3b82f6', '#10b981', '#ef4444', '#8b5cf6'],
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
                },
                
                getPRStatusClass(status) {
                    const classes = {
                        'Draft': 'badge-secondary',
                        'Submitted': 'badge-primary',
                        'Approved': 'badge-success',
                        'Rejected': 'badge-danger',
                        'Processed': 'badge-accent'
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
