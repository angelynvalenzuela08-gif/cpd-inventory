<?php
/**
 * Property Officer Dashboard
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is property officer
if (!isLoggedIn()) {
    redirect('../../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'Property Officer') {
    redirect('../../dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Officer Dashboard - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/bagong-pilipinas.css">
</head>
<body class="bg-gray-50" x-data="propertyDashboard()">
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
                        <p class="header-subtitle">Property Officer Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-white opacity-90">Property Officer</div>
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
                            <a href="property_management.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-laptop-house mr-2"></i>Property Management
                            </a>
                            <a href="par_list.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-file-contract mr-2"></i>PAR Management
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
                <a href="../inventory/property_cards.php" class="nav-link">
                    <i class="fas fa-laptop-house mr-2"></i>Property Cards
                </a>
                <a href="../reports/par_list.php" class="nav-link">
                    <i class="fas fa-file-contract mr-2"></i>PARs
                </a>
                <a href="../inventory/electronic_devices.php" class="nav-link">
                    <i class="fas fa-desktop mr-2"></i>Electronic Devices
                </a>
                <a href="../inventory/maintenance_logs.php" class="nav-link">
                    <i class="fas fa-tools mr-2"></i>Maintenance
                </a>
                <a href="../reports/property_reports.php" class="nav-link">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Property Officer Dashboard</h2>
            <p class="text-gray-600 mt-1">Manage government property and assets</p>
        </div>

        <!-- Property Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Properties -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                            <i class="fas fa-laptop-house text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Properties</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.totalProperties.toLocaleString()"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Properties -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                            <i class="fas fa-user-check text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Assigned Properties</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.assignedProperties.toLocaleString()"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending PARs -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Pending PARs</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.pendingPARs"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Maintenance Due -->
            <div class="card stat-card">
                <div class="card-body">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Maintenance Due</dt>
                                <dd class="text-lg font-semibold text-gray-900" x-text="stats.maintenanceDue"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Property by Category -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Properties by Category</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="propertyCategoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Property Condition -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Property Condition Status</h3>
                </div>
                <div class="card-body">
                    <div class="relative h-64">
                        <canvas id="propertyConditionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent PARs -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent PARs</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="par in recentPARs" :key="par.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-file-contract text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="par.number"></p>
                                        <p class="text-xs text-gray-500" x-text="par.receiver"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="par.date"></p>
                                    <span class="badge" :class="getPARStatusClass(par.status)" x-text="par.status"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../reports/par_list.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all PARs →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Maintenance Schedule -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-medium text-gray-900">Maintenance Schedule</h3>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        <template x-for="maintenance in maintenanceSchedule" :key="maintenance.id">
                            <div class="flex items-center justify-between p-2 rounded hover:bg-gray-50">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-tools text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="maintenance.device"></p>
                                        <p class="text-xs text-gray-500" x-text="maintenance.type"></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500" x-text="maintenance.date"></p>
                                    <span class="badge" :class="getMaintenanceClass(maintenance.urgency)" x-text="maintenance.urgency"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="../inventory/maintenance_logs.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            View all maintenance →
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
                        <a href="../reports/par_form.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-file-contract text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Create PAR</p>
                            </div>
                        </a>
                        <a href="../inventory/add_property.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-plus-circle text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Add Property</p>
                            </div>
                        </a>
                        <a href="../inventory/property_transfer.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-exchange-alt text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Transfer Property</p>
                            </div>
                        </a>
                        <a href="../inventory/schedule_maintenance.php" class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-calendar-check text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700">Schedule Maintenance</p>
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
        function propertyDashboard() {
            return {
                showUserMenu: false,
                stats: {
                    totalProperties: 1247,
                    assignedProperties: 856,
                    pendingPARs: 12,
                    maintenanceDue: 8
                },
                recentPARs: [
                    { id: 1, number: 'PAR-2024-0001', receiver: 'Juan Cruz', date: '2024-01-22', status: 'Issued' },
                    { id: 2, number: 'PAR-2024-0002', receiver: 'Maria Santos', date: '2024-01-21', status: 'Approved' },
                    { id: 3, number: 'PAR-2024-0003', receiver: 'Roberto Reyes', date: '2024-01-20', status: 'Draft' },
                    { id: 4, number: 'PAR-2024-0004', receiver: 'Ana Garcia', date: '2024-01-19', status: 'Issued' },
                    { id: 5, number: 'PAR-2024-0005', receiver: 'Carlos Miguel', date: '2024-01-18', status: 'Received' }
                ],
                maintenanceSchedule: [
                    { id: 1, device: 'Desktop Computer - OPT-001', type: 'Preventive', date: '2024-01-25', urgency: 'Low' },
                    { id: 2, device: 'Printer - HP-001', type: 'Corrective', date: '2024-01-23', urgency: 'High' },
                    { id: 3, device: 'Laptop - LP-003', type: 'Inspection', date: '2024-01-28', urgency: 'Medium' },
                    { id: 4, device: 'Projector - EP-001', type: 'Preventive', date: '2024-01-30', urgency: 'Low' }
                ],
                
                init() {
                    this.initCharts();
                },
                
                initCharts() {
                    // Property Category Chart
                    const categoryCtx = document.getElementById('propertyCategoryChart').getContext('2d');
                    new Chart(categoryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['IT Equipment', 'Furniture', 'Vehicles', 'Others'],
                            datasets: [{
                                data: [645, 289, 156, 157],
                                backgroundColor: ['#8b5cf6', '#10b981', '#f59e0b', '#6b7280'],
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
                    
                    // Property Condition Chart
                    const conditionCtx = document.getElementById('propertyConditionChart').getContext('2d');
                    new Chart(conditionCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Excellent', 'Good', 'Fair', 'Poor', 'Condemned'],
                            datasets: [{
                                label: 'Properties',
                                data: [234, 567, 234, 156, 56],
                                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#f97316', '#ef4444']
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
                },
                
                getPARStatusClass(status) {
                    const classes = {
                        'Draft': 'badge-secondary',
                        'Issued': 'badge-primary',
                        'Approved': 'badge-success',
                        'Received': 'badge-accent'
                    };
                    return classes[status] || 'badge-secondary';
                },
                
                getMaintenanceClass(urgency) {
                    const classes = {
                        'High': 'badge-danger',
                        'Medium': 'badge-warning',
                        'Low': 'badge-success'
                    };
                    return classes[urgency] || 'badge-secondary';
                }
            }
        }
    </script>
</body>
</html>
