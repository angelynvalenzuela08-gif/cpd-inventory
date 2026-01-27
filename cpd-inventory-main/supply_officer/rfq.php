<?php
/**
 * RFQ / Request Management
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
$prs = $data['purchase_requests'];

$page_title = 'RFQ Management';
require_once __DIR__ . '/includes/header.php';
?>

<div x-data="{ 
    showCreatePRModal: false,
    showViewPRModal: false,
    prItems: [{desc: '', qty: 1, cost: 0, uom: 'pcs'}],
    selectedPR: null,
    
    viewPRDetails(pr) {
        this.selectedPR = pr;
        this.showViewPRModal = true;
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

    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">RFQ / Request Management</h1>
            <p class="text-gray-600">Manage purchase requests and quotations.</p>
        </div>
        <button @click="showCreatePRModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm">
            <i class="fas fa-plus mr-2"></i>New Request
        </button>
    </div>

    <!-- Purchase Requests List -->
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
                        <?php if($pr['status'] == 'Pending'): ?>
                            <?php 
                                // Supply Officer Action
                                if ($pr['supply_officer_approval'] == 0): 
                            ?>
                            <form action="" method="POST" class="mb-1">
                                <input type="hidden" name="action" value="approve_pr">
                                <input type="hidden" name="pr_id" value="<?php echo $pr['pr_id']; ?>">
                                <input type="hidden" name="role_type" value="supply_officer">
                                <p class="text-xs font-semibold text-gray-500 mb-1">Supply Officer Action:</p>
                                <div class="flex space-x-1">
                                    <button type="submit" name="action_type" value="Approve" class="flex-1 bg-green-600 text-white px-2 py-1 rounded hover:bg-green-700 text-xs">Approve</button>
                                    <button type="submit" name="action_type" value="Reject" class="flex-1 bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 text-xs">Reject</button>
                                </div>
                            </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <!-- Status Indicators -->
                        <div class="bg-gray-50 p-2 rounded text-xs space-y-1 border border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500">Dept Head:</span>
                                <?php if($pr['dept_head_approval'] == 1): ?>
                                    <span class="text-green-600 font-medium"><i class="fas fa-check mr-1"></i>Approved</span>
                                <?php elseif($pr['dept_head_approval'] == 2): ?>
                                    <span class="text-red-600 font-medium"><i class="fas fa-times mr-1"></i>Rejected</span>
                                <?php else: ?>
                                    <span class="text-yellow-600 font-medium">Pending</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500">Supply Officer:</span>
                                <?php if($pr['supply_officer_approval'] == 1): ?>
                                    <span class="text-green-600 font-medium"><i class="fas fa-check mr-1"></i>Approved</span>
                                <?php elseif($pr['supply_officer_approval'] == 2): ?>
                                    <span class="text-red-600 font-medium"><i class="fas fa-times mr-1"></i>Rejected</span>
                                <?php else: ?>
                                    <span class="text-yellow-600 font-medium">Pending</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <button @click="viewPRDetails(<?php echo htmlspecialchars(json_encode($pr)); ?>)" class="text-blue-600 text-sm hover:underline mt-1 text-center">View Details</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Modals -->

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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
