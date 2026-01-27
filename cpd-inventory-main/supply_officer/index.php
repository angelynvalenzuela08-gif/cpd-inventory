<?php
/**
 * Supply Officer Dashboard
 * CPD Inventory System
 */

// Include required files
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Inventory.php';
require_once __DIR__ . '/../models/InventoryTransaction.php';

// Initialize application
initializeApp();

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Get current user
$user = getCurrentUser();

// Check if user is Supply Officer
if ($user['role_name'] !== 'Supply Officer') {
    redirect('../index.php');
}

// Initialize DB and Models
$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);
$inventoryModel = new Inventory($db);
$transactionModel = new InventoryTransaction($db);

// Get Statistics
$inv_stats = $inventoryModel->getDashboardStats();

// Get Recent Movements
$recent_txns = $transactionModel->getRecent(5);
$recent_movements = [];
foreach ($recent_txns as $txn) {
    $recent_movements[] = [
        'id' => $txn['transaction_id'],
        'item' => $txn['item_description'],
        'type' => ($txn['transaction_type'] === 'Receipt' || $txn['transaction_type'] === 'Stock In') ? 'in' : 'out',
        'quantity' => abs($txn['quantity']),
        'date' => date('M j, Y, g:i A', strtotime($txn['transaction_date']))
    ];
}

// Define page title
$page_title = 'Supply Officer Dashboard';

?>

<?php include __DIR__ . '/includes/header.php'; ?>

<div x-data="supplyDashboard()">
    <!-- Inventory Overview Cards -->
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Inventory Overview</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Property Items -->
        <div class="gov-card border-l-4 border-blue-500">
            <div class="gov-card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                        <i class="fas fa-laptop text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Property Items</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="stats.totalProperty.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Total Consumables -->
        <div class="gov-card border-l-4 border-green-500">
            <div class="gov-card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                        <i class="fas fa-boxes text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Consumables</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="stats.totalConsumables.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Low Stock Alerts -->
        <div class="gov-card border-l-4 border-yellow-500">
            <div class="gov-card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Low Stock Alerts</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="stats.lowStock.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Items for Reordering -->
        <div class="gov-card border-l-4 border-red-500">
            <div class="gov-card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                        <i class="fas fa-shopping-cart text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Items for Reordering</dt>
                            <dd class="text-2xl font-bold text-gray-900" x-text="stats.reorderItems.toLocaleString()"></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Inventory Distribution -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h3 class="text-lg font-medium text-white">Inventory Distribution</h3>
            </div>
            <div class="gov-card-body">
                <div class="relative h-64" x-show="stats.totalProperty > 0 || stats.totalConsumables > 0">
                    <canvas id="inventoryDistributionChart"></canvas>
                </div>
                <div class="h-64 flex flex-col items-center justify-center text-gray-500" x-show="stats.totalProperty == 0 && stats.totalConsumables == 0">
                    <i class="fas fa-chart-pie text-4xl mb-2 text-gray-300"></i>
                    <p>No inventory data available</p>
                </div>
            </div>
        </div>
    
        <!-- Recent Stock Movement -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h3 class="text-lg font-medium text-white">Recent Stock Movement</h3>
            </div>
            <div class="gov-card-body">
                <div class="space-y-4">
                    <template x-for="movement in recentMovements" :key="movement.id">
                        <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0 rounded-full p-2" :class="movement.type === 'in' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'">
                                    <i :class="movement.type === 'in' ? 'fas fa-arrow-down' : 'fas fa-arrow-up'"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900" x-text="movement.item"></p>
                                    <p class="text-xs text-gray-500" x-text="movement.date"></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold" :class="movement.type === 'in' ? 'text-green-600' : 'text-red-600'" x-text="(movement.type === 'in' ? '+' : '-') + movement.quantity"></p>
                                <p class="text-xs text-gray-500">Quantity</p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function supplyDashboard() {
        return {
            stats: {
                totalProperty: <?php echo $inv_stats['total_property']; ?>,
                totalConsumables: <?php echo $inv_stats['total_consumable']; ?>,
                lowStock: <?php echo $inv_stats['low_stock']; ?>,
                reorderItems: <?php echo $inv_stats['low_stock']; ?> // Using low_stock as proxy
            },
            
            recentMovements: <?php echo json_encode($recent_movements); ?>,

            init() {
                this.initCharts();
            },

            initCharts() {
                // Inventory Distribution Chart
                const ctxInv = document.getElementById('inventoryDistributionChart').getContext('2d');
                new Chart(ctxInv, {
                    type: 'doughnut',
                    data: {
                        labels: ['Property', 'Consumables'],
                        datasets: [{
                            data: [<?php echo $inv_stats['total_property']; ?>, <?php echo $inv_stats['total_consumable']; ?>],
                            backgroundColor: ['#3b82f6', '#10b981'],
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
            }
        }
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>