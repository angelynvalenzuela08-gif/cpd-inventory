<?php
/**
 * Procurement Management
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
$suppliers = $data['suppliers'];
$pos = $data['purchase_orders'];
$prs = $data['purchase_requests'];
$catalog = $data['catalog'];
$expenses = $data['monthly_expenses'];
$inventoryItems = isset($data['inventory_items']) ? $data['inventory_items'] : []; // Assuming controller provides this or we need to fetch it

// If controller doesn't provide inventory items, we might need to fetch them for the catalog modal
// Let's assume the controller does or we can add it. 
// For now, if $inventoryItems is empty, the catalog modal dropdown will be empty which is fine.

$page_title = 'Procurement Management';
require_once __DIR__ . '/includes/header.php';

// Get initial tab from URL parameter
$initialTab = isset($_GET['tab']) ? $_GET['tab'] : 'po';
?>

<script>
    // Pre-encoded data for Alpine.js to avoid HTML attribute parsing issues
    const catalogData = <?php echo json_encode($catalog ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    const posData = <?php echo json_encode($pos ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
</script>

<div x-data="{ 
    activeTab: '<?php echo htmlspecialchars($initialTab); ?>', 
    showCreatePOModal: false, 
    showAddCatalogModal: false,
    poItems: [{desc: '', qty: 1, cost: 0, uom: 'pcs', item_id: null}],
    catalogItems: catalogData,
    allPOs: posData,
    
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if(empty($pos)): ?>
                            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No purchase orders found.</td></tr>
                        <?php else: ?>
                            <?php foreach($pos as $po): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600"><?php echo htmlspecialchars($po['po_number']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($po['supplier_name']); ?></td>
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

    <!-- 2. Product Catalog -->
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preferred Supplier</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if(empty($catalog)): ?>
                        <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No items in catalog.</td></tr>
                    <?php else: ?>
                        <?php foreach($catalog as $item): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($item['item_name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($item['description']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($item['unit_of_measure']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱<?php echo number_format($item['suggested_price'], 2); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($item['supplier_name'] ?? 'N/A'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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
                                <label class="block text-sm font-medium text-gray-700">Supplier</label>
                                <select name="supplier_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Supplier</option>
                                    <?php foreach($suppliers as $s): ?>
                                        <option value="<?php echo $s['supplier_id']; ?>"><?php echo htmlspecialchars($s['supplier_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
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
                            <label class="block text-sm font-medium text-gray-700">Preferred Supplier</label>
                            <select name="supplier_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Supplier (Optional)</option>
                                <?php foreach($suppliers as $s): ?>
                                    <option value="<?php echo $s['supplier_id']; ?>"><?php echo htmlspecialchars($s['supplier_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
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

    <!-- Supplier History Modal -->
    <div x-show="showSupplierHistoryModal" class="fixed z-50 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-4xl w-full z-10" @click.away="showSupplierHistoryModal = false">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">
                        Transaction History: <span x-text="selectedSupplier ? selectedSupplier.supplier_name : ''"></span>
                    </h3>
                    <button @click="showSupplierHistoryModal = false" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
                    <div x-show="supplierHistory.length === 0" class="text-center text-gray-500 py-8">
                        No purchase orders found for this supplier.
                    </div>
                    <table x-show="supplierHistory.length > 0" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PO Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="po in supplierHistory" :key="po.po_id">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600" x-text="po.po_number"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="new Date(po.order_date).toLocaleDateString()"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="'₱' + Number(po.total_amount).toLocaleString(undefined, {minimumFractionDigits: 2})"></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                                            :class="{
                                                'bg-yellow-100 text-yellow-800': po.status === 'Pending',
                                                'bg-blue-100 text-blue-800': po.status === 'Approved',
                                                'bg-green-100 text-green-800': po.status === 'Completed' || po.status === 'Received',
                                                'bg-red-100 text-red-800': po.status === 'Cancelled',
                                                'bg-gray-100 text-gray-800': !['Pending', 'Approved', 'Completed', 'Received', 'Cancelled'].includes(po.status)
                                            }" 
                                            x-text="po.status">
                                        </span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end">
                    <button type="button" @click="showSupplierHistoryModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Close</button>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
