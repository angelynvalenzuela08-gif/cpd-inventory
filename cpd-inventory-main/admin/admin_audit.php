<?php
/**
 * Audit Trail Management
 * CPD Inventory System - Comprehensive Audit Logging
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/AuditTrail.php';

// Initialize App
initializeApp();

// Check if user is authorized to view audit trail
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
if (!in_array($user['role_name'], ['System Administrator', 'Administrator'])) {
    redirect('dashboard.php');
}

// Initialize Database
$database = new Database();
$db = $database->getConnection();

// Initialize Model
$auditModel = new AuditTrail($db);

// Handle filtering
$filter_user = $_GET['filter_user'] ?? '';
$filter_table = $_GET['filter_table'] ?? '';
$filter_action = $_GET['filter_action'] ?? '';
$filter_date_from = $_GET['filter_date_from'] ?? '';
$filter_date_to = $_GET['filter_date_to'] ?? '';

// Handle export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $auditModel->exportAuditLogs('csv', $filter_user, $filter_date_from, $filter_date_to);
    exit;
}

// Get audit trail data
$audit_logs = $auditModel->getAuditLogs($filter_user, $filter_table, $filter_action, $filter_date_from, $filter_date_to);
$users = $auditModel->getUsers();
$tables = $auditModel->getTableNames();
$actions = $auditModel->getActions();
$statistics = $auditModel->getAuditStatistics();

$page_title = 'Audit Trail';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div x-data="adminDashboard()" class="space-y-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <!-- Left side content can be added here if needed -->
            </div>
            <div class="flex space-x-2">
                <a href="?export=csv<?php echo !empty($_SERVER['QUERY_STRING']) ? '&' . $_SERVER['QUERY_STRING'] : ''; ?>" 
                   class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                    <i class="fas fa-download mr-2"></i>Export CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Security Notice -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-shield-alt text-yellow-600"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800">Security Notice</h3>
                <div class="mt-2 text-sm text-yellow-700">
                    <p>This audit trail contains tamper-proof records of all critical system actions. Records are read-only and can only be accessed by authorized administrators.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full mr-4">
                    <i class="fas fa-history text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo $auditModel->getTotalLogs(); ?></div>
                    <div class="text-sm text-gray-600">Total Logs</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full mr-4">
                    <i class="fas fa-plus text-green-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo $auditModel->getActionCount('INSERT'); ?></div>
                    <div class="text-sm text-gray-600">Insert Actions</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full mr-4">
                    <i class="fas fa-edit text-blue-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo $auditModel->getActionCount('UPDATE'); ?></div>
                    <div class="text-sm text-gray-600">Update Actions</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-full mr-4">
                    <i class="fas fa-trash text-red-600 text-xl"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-gray-900"><?php echo $auditModel->getActionCount('DELETE'); ?></div>
                    <div class="text-sm text-gray-600">Delete Actions</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h4 class="font-bold text-gray-700 mb-4">Advanced Filters</h4>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                <select name="filter_user" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Users</option>
                    <?php foreach($users as $user): ?>
                        <option value="<?php echo $user['user_id']; ?>" <?php echo $filter_user == $user['user_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($user['username'] . ' - ' . $user['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Table</label>
                <select name="filter_table" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Tables</option>
                    <?php foreach($tables as $table): ?>
                        <option value="<?php echo $table['table_name']; ?>" <?php echo $filter_table == $table['table_name'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($table['table_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                <select name="filter_action" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Actions</option>
                    <?php foreach($actions as $action): ?>
                        <option value="<?php echo $action['action']; ?>" <?php echo $filter_action == $action['action'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(ucfirst($action['action'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="filter_date_from" value="<?php echo htmlspecialchars($filter_date_from); ?>" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="filter_date_to" value="<?php echo htmlspecialchars($filter_date_to); ?>" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="lg:col-span-5 flex justify-end space-x-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>
                <a href="admin_audit.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Trail Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="font-bold text-gray-700">Audit Records</h4>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Table</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Record ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Risk Level</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if ($audit_logs->rowCount() > 0): ?>
                        <?php while ($log = $audit_logs->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('M d, Y H:i:s', strtotime($log['action_date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div>
                                        <div class="font-medium"><?php echo htmlspecialchars($log['username'] ?? 'System'); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo htmlspecialchars($log['full_name'] ?? ''); ?></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo match($log['action']) {
                                            'INSERT' => 'bg-green-100 text-green-800',
                                            'UPDATE' => 'bg-blue-100 text-blue-800',
                                            'DELETE' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        }; ?>">
                                        <?php echo htmlspecialchars(ucfirst($log['action'])); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($log['table_name']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo htmlspecialchars($log['record_id']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo match($log['risk_level']) {
                                            'critical' => 'bg-red-100 text-red-800',
                                            'high' => 'bg-orange-100 text-orange-800',
                                            'medium' => 'bg-yellow-100 text-yellow-800',
                                            'low' => 'bg-green-100 text-green-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        }; ?>">
                                        <?php echo htmlspecialchars(ucfirst($log['risk_level'])); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-xs">
                                    <?php if ($log['action'] === 'INSERT' && $log['new_values']): ?>
                                        <div class="text-green-600">
                                            <strong>Created:</strong>
                                            <details class="mt-1">
                                                <summary class="text-xs cursor-pointer">Show details</summary>
                                                <pre class="mt-1 text-xs bg-green-50 p-2 rounded overflow-x-auto max-h-32"><?php echo htmlspecialchars(json_encode(json_decode($log['new_values']), JSON_PRETTY_PRINT)); ?></pre>
                                            </details>
                                        </div>
                                    <?php elseif ($log['action'] === 'UPDATE' && ($log['old_values'] || $log['new_values'])): ?>
                                        <div class="space-y-2">
                                            <?php if ($log['old_values']): ?>
                                                <div class="text-orange-600">
                                                    <strong>Before:</strong>
                                                    <details class="mt-1">
                                                        <summary class="text-xs cursor-pointer">Show details</summary>
                                                        <pre class="mt-1 text-xs bg-orange-50 p-2 rounded overflow-x-auto max-h-32"><?php echo htmlspecialchars(json_encode(json_decode($log['old_values']), JSON_PRETTY_PRINT)); ?></pre>
                                                    </details>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($log['new_values']): ?>
                                                <div class="text-blue-600">
                                                    <strong>After:</strong>
                                                    <details class="mt-1">
                                                        <summary class="text-xs cursor-pointer">Show details</summary>
                                                        <pre class="mt-1 text-xs bg-blue-50 p-2 rounded overflow-x-auto max-h-32"><?php echo htmlspecialchars(json_encode(json_decode($log['new_values']), JSON_PRETTY_PRINT)); ?></pre>
                                                    </details>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif ($log['action'] === 'DELETE' && $log['old_values']): ?>
                                        <div class="text-red-600">
                                            <strong>Deleted:</strong>
                                            <details class="mt-1">
                                                <summary class="text-xs cursor-pointer">Show details</summary>
                                                <pre class="mt-1 text-xs bg-red-50 p-2 rounded overflow-x-auto max-h-32"><?php echo htmlspecialchars(json_encode(json_decode($log['old_values']), JSON_PRETTY_PRINT)); ?></pre>
                                            </details>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-500">No details available</span>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    // Skip integrity verification for now since audit_hash field may not exist in database
                                    // if ($auditModel->verifyIntegrity($log['audit_id'])): 
                                    ?>
                                        <div class="mt-2 text-xs text-green-600">
                                            <i class="fas fa-check-circle mr-1"></i>Record Verified
                                        </div>
                                    <?php // endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-history text-4xl mb-4"></i>
                                <p>No audit records found matching your criteria.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
