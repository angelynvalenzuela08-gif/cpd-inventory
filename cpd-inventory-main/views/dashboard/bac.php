<?php
/**
 * BAC Chairman Dashboard
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is BAC Chairman
if (!isLoggedIn()) {
    redirect('../../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'BAC Chairman') {
    redirect('../../dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAC Chairman Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bagong-pilipinas.css">
</head>
<body class="bg-gray-50" x-data="bacDashboard()">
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
                        <p class="header-subtitle">BAC Chairman Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-white opacity-90">BAC Chairman</div>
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
                            <a href="rfq_evaluation.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-gavel mr-2"></i>Evaluation
                            </a>
                            <a href="resolutions.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-file-contract mr-2"></i>Resolutions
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
                <a href="../procurement/rfq_list.php" class="nav-link">
                    <i class="fas fa-file-invoice mr-2"></i>RFQ Management
                </a>
                <a href="../procurement/bac_evaluation.php" class="nav-link">
                    <i class="fas fa-gavel mr-2"></i>Evaluation
                </a>
                <a href="../procurement/resolutions.php" class="nav-link">
                    <i class="fas fa-file-contract mr-2"></i>BAC Resolutions
                </a>
                <a href="../procurement/abstract_bids.php" class="nav-link">
                    <i class="fas fa-list-alt mr-2"></i>Abstract of Bids
                </a>
                <a href="../reports/bac_reports.php" class="nav-link">
                    <i class="fas fa-chart-bar mr-2"></i>BAC Reports
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">BAC Chairman Dashboard</h2>
            <p class="text-gray-600 mt-1">BAC processes and procurement oversight</p>
        </div>

        <!-- BAC Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Active RFQs -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-file-invoice text-blue-600 text-xl"></i>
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

            <!-- Pending Evaluation -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-gavel text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Pending Evaluation</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.pendingEvaluation"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resolutions This Month -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                            <i class="fas fa-file-contract text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Resolutions This Month</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.resolutionsMonth"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Awards -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                            <i class="fas fa-trophy text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Awards (YTD)</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalAwards"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Procurement Method Distribution -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Procurement Methods</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="procurementMethodChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Monthly BAC Activity -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Monthly BAC Activity</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="bacActivityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- RFQs for Evaluation -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">RFQs for Evaluation</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="rfq in rfqsForEvaluation" :key="rfq.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-file-invoice text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="rfq.number"></p>
                                        <p class="text-xs text-gray-500" x-text="rfq.purpose"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="rfq.bid_opening"></p>
                                    <span class="badge badge-warning" x-text="rfq.quotations + ' quotes'"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../procurement/bac_evaluation.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all RFQs →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Resolutions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent BAC Resolutions</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="resolution in recentResolutions" :key="resolution.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-file-contract text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="resolution.number"></p>
                                        <p class="text-xs text-gray-500" x-text="resolution.supplier"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="resolution.date"></p>
                                    <span class="badge" :class="getResolutionStatusClass(resolution.status)" x-text="resolution.status"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../procurement/resolutions.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all resolutions →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">BAC Actions</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="../procurement/create_rfq.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-invoice text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create RFQ</p>
                            </div>
                        </a>
                        <a href="../procurement/bac_evaluation.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-gavel text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Evaluate Quotations</p>
                            </div>
                        </a>
                        <a href="../procurement/create_resolution.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-contract text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create Resolution</p>
                            </div>
                        </a>
                        <a href="../reports/abstract_bids.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-list-alt text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Abstract of Bids</p>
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
        function bacDashboard() {
            return {
                showUserMenu: false,
                stats: {
                    activeRFQs: 8,
                    pendingEvaluation: 5,
                    resolutionsMonth: 12,
                    totalAwards: 45
                },
                rfqsForEvaluation: [
                    { id: 1, number: 'RFQ-2024-0001', purpose: 'Computer Equipment', bid_opening: '2024-01-25', quotations: 3 },
                    { id: 2, number: 'RFQ-2024-0002', purpose: 'Office Supplies', bid_opening: '2024-01-26', quotations: 5 },
                    { id: 3, number: 'RFQ-2024-0003', purpose: 'Network Equipment', bid_opening: '2024-01-27', quotations: 2 },
                    { id: 4, number: 'RFQ-2024-0004', purpose: 'Furniture', bid_opening: '2024-01-28', quotations: 4 },
                    { id: 5, number: 'RFQ-2024-0005', purpose: 'Vehicle Rental', bid_opening: '2024-01-29', quotations: 1 }
                ],
                recentResolutions: [
                    { id: 1, number: 'BAC-2024-0001', supplier: 'ABC Computer Solutions', date: '2024-01-22', status: 'Approved' },
                    { id: 2, number: 'BAC-2024-0002', supplier: 'XYZ Office Supplies', date: '2024-01-21', status: 'Implemented' },
                    { id: 3, number: 'BAC-2024-0003', supplier: 'TechPro Philippines', date: '2024-01-20', status: 'Draft' },
                    { id: 4, number: 'BAC-2024-0004', supplier: 'Global IT Solutions', date: '2024-01-19', status: 'Approved' },
                    { id: 5, number: 'BAC-2024-0005', supplier: 'Office Depot Inc.', date: '2024-01-18', status: 'Implemented' }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Procurement Method Chart
                    const methodCtx = document.getElementById('procurementMethodChart').getContext('2d');
                    new Chart(methodCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Public Bidding', 'Shopping', 'Negotiated Procurement', 'Small Value'],
                            datasets: [{
                                data: [45, 25, 20, 10],
                                backgroundColor: ['#0055A4', '#BF0D3E', '#FCD116', '#10b981'],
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
                    
                    // BAC Activity Chart
                    const activityCtx = document.getElementById('bacActivityChart').getContext('2d');
                    new Chart(activityCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                            datasets: [{
                                label: 'RFQs Created',
                                data: [8, 12, 6, 11, 9, 8],
                                backgroundColor: '#0055A4'
                            }, {
                                label: 'Resolutions',
                                data: [6, 10, 5, 8, 7, 12],
                                backgroundColor: '#BF0D3E'
                            }, {
                                label: 'Awards',
                                data: [5, 8, 4, 7, 6, 9],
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
                
                getResolutionStatusClass(status) {
                    const classes = {
                        'Draft': 'badge-secondary',
                        'Approved': 'badge-success',
                        'Implemented': 'badge-primary'
                    };
                    return classes[status] || 'badge-secondary';
                }
            }
        }
    </script>
</body>
</html>
