<?php
/**
 * Procurement Management
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/ProcurementController.php';

// Initialize App
initializeApp();

// Initialize Controller
$procurementController = new ProcurementController();

// Handle POST requests
$message = '';
$status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $result = $procurementController->handleRequest();
        if (is_array($result)) {
            $message = $result['message'];
            $status = $result['status'];
        }
    }
}

// Get Data
$data = $procurementController->getDashboardData();
$pos = $data['purchase_orders'];
$prs = $data['purchase_requests'];
$catalog = $data['catalog'];
$expenses = $data['monthly_expenses'];

$page_title = 'Procurement Management';
require_once __DIR__ . '/includes/admin_header.php';
?>

<script>
    // Pre-encoded data for Alpine.js to avoid HTML attribute parsing issues
    const catalogData = <?php echo json_encode($catalog ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const posData = <?php echo json_encode($pos ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
</script>

<div x-data="{ 
    activeTab: 'po', 
    showCreatePOModal: false, 
    showCreatePRModal: false,
    showViewPRModal: false,
    showAddCatalogModal: false,
    poItems: [{desc: '', qty: 1, cost: 0, uom: 'pcs', item_id: null}],
    prItems: [{desc: '', qty: 1, cost: 0, uom: 'pcs'}],
    selectedPR: null,
    catalogItems: catalogData,
    allPOs: posData,
    
    viewPRDetails(pr) {
        this.selectedPR = pr;
        this.showViewPRModal = true;
    },
    
    addPOItem() {
        this.poItems.push({desc: '', qty: 1, cost: 0, uom: 'pcs', item_id: null});
    },
    onPOItemSelect(index) {
        const itemDesc = this.poItems[index].desc;
        const selectedItem = this.catalogItems.find(i => i.item_name === itemDesc);
        if (selectedItem) {
            this.poItems[index].uom = selectedItem.unit_of_measure;
            this.poItems[index].cost = selectedItem.suggested_price;
            this.poItems[index].item_id = selectedItem.item_id;
        } else {
             this.poItems[index].item_id = null;
        }
    },
    removePOItem(index) {
        this.poItems.splice(index, 1);
    },
    calculatePOTotal() {
        return this.poItems.reduce((total, item) => total + (item.qty * item.cost), 0);
    },
    
    addPRItem() {
        this.prItems.push({desc: '', qty: 1, cost: 0, uom: 'pcs'});
    },
    removePRItem(index) {
        this.prItems.splice(index, 1);
    }
}">

    <!-- Alert Messages -->
    <?php if (!empty($message)): ?>
        <div x-data="{ show: true }" x-show="show" class="mb-4 p-4 rounded-lg flex items-center justify-between <?php echo $status === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <div class="flex items-center">
                <i class="<?php echo $status === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'; ?> mr-2"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
            <button @click="show = false" class="text-current hover:text-gray-900">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Module Tabs -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex overflow-x-auto">
                <button @click="activeTab = 'po'" :class="{'border-blue-500 text-blue-600': activeTab === 'po', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'po'}" class="whitespace-nowrap py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors duration-200">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>Purchase Orders
                </button>
                <button @click="activeTab = 'catalog'" :class="{'border-blue-500 text-blue-600': activeTab === 'catalog', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'catalog'}" class="whitespace-nowrap py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors duration-200">
                    <i class="fas fa-book-open mr-2"></i>Product Catalog
                </button>
                <button @click="activeTab = 'pr'" :class="{'border-blue-500 text-blue-600': activeTab === 'pr', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'pr'}" class="whitespace-nowrap py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors duration-200">
                    <i class="fas fa-clipboard-check mr-2"></i>Requests & Approval
                </button>
                <button @click="activeTab = 'analytics'" :class="{'border-blue-500 text-blue-600': activeTab === 'analytics', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'analytics'}" class="whitespace-nowrap py-4 px-6 text-center border-b-2 font-medium text-sm transition-colors duration-200">
                    <i class="fas fa-chart-line mr-2"></i>Analytics
                </button>
            </nav>
        </div>
    </div>

    <!-- 1. Purchase Order Management -->
    <div x-show="activeTab === 'po'" class="space-y-6">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Purchase Orders</h3>
            <button @click="showCreatePOModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm">
                <i class="fas fa-plus mr-2"></i>Create PO
            </button>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PO Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if(empty($pos)): ?>
                            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No purchase orders found.</td></tr>
                        <?php else: ?>
                            <?php foreach($pos as $po): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600"><?php echo htmlspecialchars($po['po_number']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y', strtotime($po['order_date'])); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱<?php echo number_format($po['total_amount'], 2); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?php echo match($po['status']) {
                                            'Pending' => 'bg-yellow-100 text-yellow-800',
                                            'Approved' => 'bg-blue-100 text-blue-800',
                                            'Completed' => 'bg-green-100 text-green-800',
                                            'Cancelled' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        }; ?>">
                                        <?php echo htmlspecialchars($po['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="" method="POST" class="inline-block">
                                        <input type="hidden" name="action" value="update_po_status">
                                        <input type="hidden" name="po_id" value="<?php echo $po['po_id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <option value="" disabled selected>Update Status</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Approved">Approved</option>
                                            <option value="Ordered">Ordered</option>
                                            <option value="Received">Received</option>
                                            <option value="Completed">Completed</option>
                                            <option value="Cancelled">Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. Product Catalog -->
    <div x-show="activeTab === 'catalog'" class="space-y-6">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Product / Material Catalog</h3>
            <button @click="showAddCatalogModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm">
                <i class="fas fa-plus mr-2"></i>Add Item
            </button>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Suggested Price</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if(empty($catalog)): ?>
                        <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No items in catalog.</td></tr>
                    <?php else: ?>
                        <?php foreach($catalog as $item): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($item['item_name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($item['description']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($item['unit_of_measure']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱<?php echo number_format($item['suggested_price'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Purchase Requests Workflow -->
    <div x-show="activeTab === 'pr'" class="space-y-6">
        <div class="flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Purchase Requests Approval</h3>
            <button @click="showCreatePRModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm">
                <i class="fas fa-plus mr-2"></i>New Request
            </button>
        </div>
        
        <div class="space-y-4">
            <?php if(empty($prs)): ?>
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">No purchase requests found.</div>
            <?php else: ?>
                <?php foreach($prs as $pr): ?>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 <?php echo $pr['status'] == 'Pending' ? 'border-yellow-500' : ($pr['status'] == 'Approved' ? 'border-green-500' : 'border-gray-500'); ?>">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center mb-2">
                                <h4 class="text-lg font-bold text-gray-900 mr-3"><?php echo htmlspecialchars($pr['pr_number']); ?></h4>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    <?php echo match($pr['status']) {
                                        'Pending' => 'bg-yellow-100 text-yellow-800',
                                        'Approved' => 'bg-green-100 text-green-800',
                                        'Rejected' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-800'
                                    }; ?>">
                                    <?php echo htmlspecialchars($pr['status']); ?>
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-1"><strong>Department:</strong> <?php echo htmlspecialchars($pr['department']); ?></p>
                            <p class="text-sm text-gray-600 mb-1"><strong>Date:</strong> <?php echo date('M d, Y', strtotime($pr['request_date'])); ?></p>
                            <p class="text-sm text-gray-600"><strong>Purpose:</strong> <?php echo htmlspecialchars($pr['purpose']); ?></p>
                        </div>
                        <div class="flex flex-col space-y-2 w-64">
                            <button @click="viewPRDetails(<?php echo htmlspecialchars(json_encode($pr)); ?>)" class="text-blue-600 text-sm hover:underline mt-1 text-center">View Details</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- 4. Procurement Analytics -->
    <div x-show="activeTab === 'analytics'" class="space-y-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Procurement Analytics</h3>
        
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
            
            <!-- PO Status Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h4 class="font-bold text-gray-700 mb-4">PO Status Summary</h4>
                <div class="space-y-4">
                    <?php
                    $po_stats = [
                        'Pending' => 0,
                        'Approved' => 0,
                        'Completed' => 0,
                        'Cancelled' => 0
                    ];
                    
                    foreach($pos as $po) {
                        $status = $po['status'] ?? 'Unknown';
                        if (isset($po_stats[$status])) {
                            $po_stats[$status]++;
                        }
                    }
                    
                    $total_pos = array_sum($po_stats);
                    foreach($po_stats as $status => $count):
                        $percentage = $total_pos > 0 ? ($count / $total_pos) * 100 : 0;
                    ?>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 rounded-full mr-3 <?php 
                                echo match($status) {
                                    'Pending' => 'bg-yellow-500',
                                    'Approved' => 'bg-blue-500',
                                    'Completed' => 'bg-green-500',
                                    'Cancelled' => 'bg-red-500',
                                    default => 'bg-gray-500'
                                }; 
                            ?>"></div>
                            <span class="text-sm font-medium text-gray-700"><?php echo $status; ?></span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm text-gray-600 mr-3"><?php echo $count; ?></span>
                            <span class="text-sm text-gray-500"><?php echo number_format($percentage, 1); ?>%</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if ($total_pos == 0): ?>
                    <div class="text-center text-gray-500 py-4">
                        <i class="fas fa-chart-line text-4xl mb-2"></i>
                        <p>No purchase orders found</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Procurement Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full mr-4">
                        <i class="fas fa-file-invoice text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900"><?php echo count($pos); ?></div>
                        <div class="text-sm text-gray-600">Total POs</div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full mr-4">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900"><?php echo $po_stats['Completed'] ?? 0; ?></div>
                        <div class="text-sm text-gray-600">Completed</div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full mr-4">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900"><?php echo $po_stats['Pending'] ?? 0; ?></div>
                        <div class="text-sm text-gray-600">Pending</div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-full mr-4">
                        <i class="fas fa-peso-sign text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-gray-900">₱<?php echo number_format(array_sum(array_column($pos, 'total_amount')), 0); ?></div>
                        <div class="text-sm text-gray-600">Total Value</div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Modals -->
    
    <!-- Create PO Modal -->
    <div x-show="showCreatePOModal" class="fixed z-50 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-4xl w-full z-10">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="create_po">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Create Purchase Order</h3>
                    </div>
                    <div class="px-6 py-4 space-y-4 max-h-[70vh] overflow-y-auto">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Order Date</label>
                                <input type="date" name="order_date" required value="<?php echo date('Y-m-d'); ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Expected Delivery</label>
                                <input type="date" name="expected_delivery_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">Order Items</h4>
                            <template x-for="(item, index) in poItems" :key="index">
                                <div class="flex items-end gap-2 mb-2 bg-gray-50 p-2 rounded">
                                    <div class="flex-grow">
                                        <label class="text-xs text-gray-500">Item Description</label>
                                        <input type="text" x-model="item.desc" @input="onPOItemSelect(index)" list="catalogList" name="item_desc[]" required placeholder="Item Name/Desc" class="block w-full text-sm border-gray-300 rounded-md">
                                        <input type="hidden" x-model="item.item_id" name="item_id[]">
                                    </div>
                                    <datalist id="catalogList">
                                        <template x-for="cItem in catalogItems">
                                            <option :value="cItem.item_name"></option>
                                        </template>
                                    </datalist>
                                    <div class="w-20">
                                        <label class="text-xs text-gray-500">Qty</label>
                                        <input type="number" x-model="item.qty" name="quantity[]" min="1" required class="block w-full text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div class="w-24">
                                        <label class="text-xs text-gray-500">Unit</label>
                                        <input type="text" x-model="item.uom" name="uom[]" placeholder="pcs" class="block w-full text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div class="w-28">
                                        <label class="text-xs text-gray-500">Cost</label>
                                        <input type="number" step="0.01" x-model="item.cost" name="unit_cost[]" min="0" required class="block w-full text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div class="w-28 pt-2">
                                        <span class="text-sm font-bold text-gray-700" x-text="'₱' + (item.qty * item.cost).toFixed(2)"></span>
                                    </div>
                                    <button type="button" @click="removePOItem(index)" class="text-red-500 hover:text-red-700 p-2" x-show="poItems.length > 1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="addPOItem()" class="mt-2 text-sm text-blue-600 hover:text-blue-800">
                                <i class="fas fa-plus-circle mr-1"></i> Add Another Item
                            </button>
                        </div>
                        
                        <div class="flex justify-end border-t pt-4">
                            <div class="text-xl font-bold">Total: ₱<span x-text="calculatePOTotal().toFixed(2)"></span></div>
                            <input type="hidden" name="total_amount" :value="calculatePOTotal()">
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" @click="showCreatePOModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Create PO</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create PR Modal -->
    <div x-show="showCreatePRModal" class="fixed z-50 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-3xl w-full z-10">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="create_pr">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-medium text-gray-900">New Purchase Request</h3>
                    </div>
                    <div class="px-6 py-4 space-y-4 max-h-[70vh] overflow-y-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Department</label>
                                <input type="text" name="department" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Purpose</label>
                                <input type="text" name="purpose" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">Requested Items</h4>
                            <template x-for="(item, index) in prItems" :key="index">
                                <div class="flex items-end gap-2 mb-2 bg-gray-50 p-2 rounded">
                                    <div class="flex-grow">
                                        <input type="text" x-model="item.desc" name="pr_item_desc[]" required placeholder="Item Description" class="block w-full text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div class="w-20">
                                        <input type="number" x-model="item.qty" name="pr_quantity[]" min="1" required placeholder="Qty" class="block w-full text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div class="w-24">
                                        <input type="text" x-model="item.uom" name="pr_uom[]" placeholder="Unit" class="block w-full text-sm border-gray-300 rounded-md">
                                    </div>
                                    <button type="button" @click="removePRItem(index)" class="text-red-500 hover:text-red-700 p-2" x-show="prItems.length > 1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="addPRItem()" class="mt-2 text-sm text-blue-600 hover:text-blue-800">
                                <i class="fas fa-plus-circle mr-1"></i> Add Another Item
                            </button>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" @click="showCreatePRModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Add Catalog Item Modal -->
    <div x-show="showAddCatalogModal" class="fixed z-50 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg w-full z-10">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="add_catalog_item">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Add to Catalog</h3>
                    </div>
                    <div class="px-6 py-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Item Name</label>
                            <input type="text" name="item_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Unit of Measure</label>
                                <input type="text" name="unit_of_measure" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Suggested Price</label>
                                <input type="number" step="0.01" name="suggested_price" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Link to Inventory Item</label>
                            <select name="inventory_item_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Inventory Item (Optional)</option>
                                <?php foreach($inventoryItems as $invItem): ?>
                                    <option value="<?php echo $invItem['item_id']; ?>">
                                        <?php echo htmlspecialchars($invItem['item_description']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Linking allows auto-receipt into inventory when PO is received.</p>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" @click="showAddCatalogModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Add Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View PR Details Modal -->
    <div x-show="showViewPRModal" class="fixed z-50 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-3xl w-full z-10" @click.away="showViewPRModal = false">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Purchase Request Details</h3>
                    <button @click="showViewPRModal = false" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="px-6 py-4" x-if="selectedPR">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500">PR Number</p>
                            <p class="font-bold text-gray-900" x-text="selectedPR.pr_number"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                                :class="{
                                    'bg-yellow-100 text-yellow-800': selectedPR.status === 'Pending',
                                    'bg-green-100 text-green-800': selectedPR.status === 'Approved',
                                    'bg-red-100 text-red-800': selectedPR.status === 'Rejected',
                                    'bg-gray-100 text-gray-800': !['Pending', 'Approved', 'Rejected'].includes(selectedPR.status)
                                }" 
                                x-text="selectedPR.status">
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Department</p>
                            <p class="font-medium text-gray-900" x-text="selectedPR.department"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Date Requested</p>
                            <p class="font-medium text-gray-900" x-text="new Date(selectedPR.request_date).toLocaleDateString()"></p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-500">Purpose</p>
                            <p class="font-medium text-gray-900" x-text="selectedPR.purpose"></p>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Requested Items</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unit</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <template x-for="item in selectedPR.items" :key="item.item_id">
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900" x-text="item.item_description"></td>
                                            <td class="px-4 py-2 text-sm text-gray-900" x-text="item.quantity"></td>
                                            <td class="px-4 py-2 text-sm text-gray-500" x-text="item.unit_of_measure"></td>
                                        </tr>
                                    </template>
                                    <tr x-show="!selectedPR.items || selectedPR.items.length === 0">
                                        <td colspan="3" class="px-4 py-2 text-sm text-center text-gray-500">No items found for this request.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end">
                    <button type="button" @click="showViewPRModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Close</button>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
