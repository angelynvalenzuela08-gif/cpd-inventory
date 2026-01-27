<?php
/**
 * Procurement Reports
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/ProcurementController.php';

// Initialize App
initializeApp();

// Check if user is logged in and is Supply Officer
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'Supply Officer') {
    redirect('../index.php');
}

// Initialize Controller
$procurementController = new ProcurementController();

// Handle POST requests
$message = '';
$status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reports might have filters in the future
}

// Get Data
$data = $procurementController->getDashboardData();
$expenses = $data['monthly_expenses'];

$page_title = 'Procurement Reports';
require_once __DIR__ . '/includes/header.php';
?>

<div x-data="{}">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Procurement Analytics</h1>
        <p class="text-gray-600">Overview of expenses and supplier performance.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Monthly Expenses -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-bold text-gray-700 mb-4">Monthly Expenses</h4>
            <div class="h-64 flex items-end justify-around space-x-2 border-b border-l border-gray-200 p-4">
                <?php 
                $max_expense = 0;
                foreach($expenses as $exp) {
                    if ($exp['total'] > $max_expense) $max_expense = $exp['total'];
                }
                if ($max_expense == 0) $max_expense = 1;
                
                for ($m = 1; $m <= 12; $m++): 
                    $val = 0;
                    foreach($expenses as $exp) {
                        if ($exp['month'] == $m) {
                            $val = $exp['total'];
                            break;
                        }
                    }
                    // Scale height to 85% to leave room for the label at the bottom
                    $height = ($val / $max_expense) * 85;
                ?>
                    <div class="w-full h-full flex flex-col items-center justify-end group">
                        <div class="w-full bg-blue-500 rounded-t transition-all duration-500 group-hover:bg-blue-600 relative" style="height: <?php echo $height ?: 1; ?>%">
                            <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-black text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                ₱<?php echo number_format($val); ?>
                            </div>
                        </div>
                        <span class="text-xs text-gray-500 mt-2 h-4"><?php echo date('M', mktime(0, 0, 0, $m, 10)); ?></span>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
        
        <!-- Supplier Performance Table (Simplified) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h4 class="font-bold text-gray-700 mb-4">Supplier Performance (Spend)</h4>
            <div class="overflow-y-auto max-h-64">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="pb-2">Supplier</th>
                            <th class="pb-2 text-right">Orders</th>
                            <th class="pb-2 text-right">Total Spend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['supplier_performance'] as $perf): ?>
                        <tr class="border-b last:border-0">
                            <td class="py-3"><?php echo htmlspecialchars($perf['supplier_name']); ?></td>
                            <td class="py-3 text-right"><?php echo $perf['completed_orders']; ?></td>
                            <td class="py-3 text-right font-medium">₱<?php echo number_format($perf['total_spend'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
