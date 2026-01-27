<?php
/**
 * Reports & Analytics Management
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/ProcurementController.php';

// Initialize App
initializeApp();

// Initialize Controller
$procurementController = new ProcurementController();

// Get Data for Reports
$data = $procurementController->getDashboardData();
$pos = $data['purchase_orders'];
$expenses = $data['monthly_expenses'];

$page_title = 'Reports & Analytics';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="space-y-6">
    <!-- Header -->

    <!-- Success/Error Messages -->
    <?php if (!empty($message)): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $status === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Export Reports Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h4 class="font-bold text-gray-700 mb-4">Export Reports</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 text-left transition-colors">
                <i class="fas fa-download text-blue-600 mb-2"></i>
                <h5 class="font-medium text-gray-900">Inventory Report</h5>
                <p class="text-sm text-gray-600">Download complete inventory status</p>
            </button>
            <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 text-left transition-colors">
                <i class="fas fa-file-export text-green-600 mb-2"></i>
                <h5 class="font-medium text-gray-900">User Activity Report</h5>
                <p class="text-sm text-gray-600">Download user activity logs</p>
            </button>
            <button class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 text-left transition-colors">
                <i class="fas fa-calendar-alt text-purple-600 mb-2"></i>
                <h5 class="font-medium text-gray-900">Custom Date Range</h5>
                <p class="text-sm text-gray-600">Generate custom date range reports</p>
            </button>
        </div>
    </div>

    <!-- System Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Department Summary -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-bold text-gray-700 mb-4">Department Overview</h4>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="text-sm font-medium text-gray-900">IT Department</span>
                    <span class="text-sm font-bold text-blue-600">245 Items</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="text-sm font-medium text-gray-900">HR Department</span>
                    <span class="text-sm font-bold text-blue-600">132 Items</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="text-sm font-medium text-gray-900">Finance Department</span>
                    <span class="text-sm font-bold text-blue-600">89 Items</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="text-sm font-medium text-gray-900">Operations</span>
                    <span class="text-sm font-bold text-blue-600">178 Items</span>
                </div>
            </div>
        </div>

        <!-- System Health -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-bold text-gray-700 mb-4">System Health</h4>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-green-500 mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Database Status</span>
                    </div>
                    <span class="text-sm text-green-600 font-medium">Healthy</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-green-500 mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Backup Status</span>
                    </div>
                    <span class="text-sm text-green-600 font-medium">Up to date</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-yellow-500 mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Storage Usage</span>
                    </div>
                    <span class="text-sm text-yellow-600 font-medium">78%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-green-500 mr-3"></div>
                        <span class="text-sm font-medium text-gray-700">Active Users</span>
                    </div>
                    <span class="text-sm text-green-600 font-medium">12</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow p-6">
        <h4 class="font-bold text-gray-700 mb-4">Recent System Activity</h4>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <div class="text-sm font-medium text-gray-900">New inventory items added</div>
                    <div class="text-xs text-gray-500">2 hours ago by Admin</div>
                </div>
                <div class="text-sm text-blue-600">+15 items</div>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <div class="text-sm font-medium text-gray-900">System backup completed</div>
                    <div class="text-xs text-gray-500">6 hours ago</div>
                </div>
                <div class="text-sm text-green-600">Success</div>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div>
                    <div class="text-sm font-medium text-gray-900">User account created</div>
                    <div class="text-xs text-gray-500">1 day ago by Admin</div>
                </div>
                <div class="text-sm text-purple-600">New user</div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full mr-4">
                    <i class="fas fa-boxes text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">644</div>
                    <div class="text-sm text-gray-600">Total Items</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full mr-4">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">12</div>
                    <div class="text-sm text-gray-600">Active Users</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full mr-4">
                    <i class="fas fa-building text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">4</div>
                    <div class="text-sm text-gray-600">Departments</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full mr-4">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900">98%</div>
                    <div class="text-sm text-gray-600">System Uptime</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
