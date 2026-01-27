<?php
/**
 * Admin Dashboard
 * CPD Inventory System
 */

// Include required files
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Get current user
$user = getCurrentUser();

// Check if user is System Administrator
if ($user['role_name'] !== 'System Administrator') {
    redirect('../index.php');
}

// Define page title with fallback
$page_title = isset($page_title) ? $page_title : 'System Administrator Dashboard';
if (empty($page_title)) {
    $page_title = 'System Administrator Dashboard';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/government-theme.css">
    <style>
        /* Main Layout Styles */
        /* Flexbox handles layout now, removing explicit margins */
        .admin-main-content-container {
            /* transition: margin-left 0.3s ease-in-out; */ /* No longer needed for flex */
            background-color: #f9fafb;
        }
        
        /* Sidebar transition fix */
        .gov-sidebar {
            transition: width 0.3s ease-in-out, min-width 0.3s ease-in-out;
        }
        
            .admin-content-area {
            /* height: calc(100vh - 100px); */ /* Handled by flex */
            /* overflow-y: auto; */ /* Handled by flex */
            /* overflow-x: hidden; */ /* Handled by flex */
        }
        
        .admin-content-area::-webkit-scrollbar {
            width: 8px;
        }
        
        .admin-content-area::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .admin-content-area::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .admin-content-area::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .admin-main-content-container {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden" x-data="adminDashboard()">
    <!-- Admin Sidebar Component -->
    <?php include __DIR__ . '/includes/admin_sidebar.php'; ?>
    
    <!-- Main Content Area -->
    <div class="admin-main-content-container flex-1 flex flex-col overflow-hidden relative">
        <!-- Admin Navbar Component -->
        <?php include __DIR__ . '/includes/admin_navbar.php'; ?>
        
        <!-- Main Content -->
        <main class="admin-content-area bg-gray-50 p-6 flex-1 overflow-x-hidden overflow-y-auto">
           
            <!-- System Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Users -->
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                                    <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalUsers.toLocaleString()"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Sessions -->
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                                <i class="fas fa-user-check text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Sessions</dt>
                                    <dd class="text-lg font-semibold text-gray-900" x-text="stats.activeSessions"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Health -->
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                                <i class="fas fa-heartbeat text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">System Health</dt>
                                    <dd class="text-lg font-semibold text-green-600">Healthy</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Database Size -->
                <div class="gov-card">
                    <div class="gov-card-body">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                                <i class="fas fa-database text-purple-600 text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Database Size</dt>
                                    <dd class="text-lg font-semibold text-gray-900" x-text="stats.databaseSize"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- User Activity Chart -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-white">User Activity (Last 7 Days)</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="relative h-64">
                            <canvas id="userActivityChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- System Performance -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-white">System Performance</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">CPU Usage</span>
                                <div class="flex items-center space-x-2">
                                    <div class="w-32 bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-500 h-2 rounded-full" style="width: 35%"></div>
                                    </div>
                                    <span class="text-sm font-medium">35%</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Memory Usage</span>
                                <div class="flex items-center space-x-2">
                                    <div class="w-32 bg-gray-200 rounded-full h-2">
                                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 68%"></div>
                                    </div>
                                    <span class="text-sm font-medium">68%</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Disk Usage</span>
                                <div class="flex items-center space-x-2">
                                    <div class="w-32 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: 45%"></div>
                                    </div>
                                    <span class="text-sm font-medium">45%</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Network I/O</span>
                                <div class="flex items-center space-x-2">
                                    <div class="w-32 bg-gray-200 rounded-full h-2">
                                        <div class="bg-purple-500 h-2 rounded-full" style="width: 22%"></div>
                                    </div>
                                    <span class="text-sm font-medium">22%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Logins -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-white">Recent Logins</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-3">
                            <template x-for="login in recentLogins" :key="login.id">
                                <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-user-circle text-gray-400"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900" x-text="login.user"></p>
                                            <p class="text-xs text-gray-500" x-text="login.role"></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500" x-text="login.time"></p>
                                        <span class="gov-badge" :class="login.status === 'Success' ? 'gov-badge-success' : 'gov-badge-danger'" x-text="login.status"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="mt-4 text-center">
                            <a href="system_logs.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                View all login logs →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- System Alerts -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-white">System Alerts</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-3">
                            <template x-for="alert in systemAlerts" :key="alert.id">
                                <div class="flex items-start space-x-3 p-3 rounded-lg" :class="getAlertClass(alert.type)">
                                    <div class="flex-shrink-0">
                                        <i :class="getAlertIcon(alert.type)" class="text-lg"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium" x-text="alert.title"></p>
                                        <p class="text-xs text-gray-600" x-text="alert.description"></p>
                                        <p class="text-xs text-gray-500 mt-1" x-text="alert.time"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="mt-4 text-center">
                            <a href="notifications.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                View all alerts →
                            </a>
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
                sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
                
                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
                },
                stats: {
                    totalUsers: 156,
                    activeSessions: 42,
                    databaseSize: '2.4 GB'
                },
                recentLogins: [
                    { id: 1, user: 'Juan Cruz', role: 'Property Officer', time: '2 mins ago', status: 'Success' },
                    { id: 2, user: 'Maria Santos', role: 'Supply Officer', time: '15 mins ago', status: 'Success' },
                    { id: 3, user: 'Roberto Reyes', role: 'BAC Chairman', time: '1 hour ago', status: 'Success' },
                    { id: 4, user: 'Unknown', role: 'N/A', time: '2 hours ago', status: 'Failed' },
                    { id: 5, user: 'Ana Garcia', role: 'Department Head', time: '3 hours ago', status: 'Success' }
                ],
                systemAlerts: [
                    { id: 1, type: 'warning', title: 'High Memory Usage', description: 'Memory usage is above 65%', time: '30 mins ago' },
                    { id: 2, type: 'info', title: 'System Update Available', description: 'Version 1.2.0 is ready for installation', time: '2 hours ago' },
                    { id: 3, type: 'success', title: 'Backup Completed', description: 'Automated backup completed successfully', time: '6 hours ago' },
                    { id: 4, type: 'error', title: 'Failed Login Attempts', description: 'Multiple failed attempts from IP 192.168.1.100', time: '1 day ago' }
                ],
                
                // Common methods
                getAlertIcon(type) {
                    const icons = {
                        'warning': 'fas fa-exclamation-triangle text-yellow-600',
                        'info': 'fas fa-info-circle text-blue-600',
                        'success': 'fas fa-check-circle text-green-600',
                        'error': 'fas fa-times-circle text-red-600'
                    };
                    return icons[type] || 'fas fa-info-circle text-gray-600';
                },
                
                getAlertClass(type) {
                    const classes = {
                        'warning': 'bg-yellow-50 border-yellow-200',
                        'info': 'bg-blue-50 border-blue-200',
                        'success': 'bg-green-50 border-green-200',
                        'error': 'bg-red-50 border-red-200'
                    };
                    return classes[type] || 'bg-gray-50 border-gray-200';
                },
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // User Activity Chart
                    const userActivityCtx = document.getElementById('userActivityChart').getContext('2d');
                    new Chart(userActivityCtx, {
                        type: 'line',
                        data: {
                            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                            datasets: [{
                                label: 'Active Users',
                                data: [45, 52, 48, 58, 62, 35, 28],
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
