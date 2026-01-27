<?php
/**
 * Supplier Management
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

$page_title = 'Supplier Management';
require_once __DIR__ . '/includes/header.php';
?>

<div x-data="{ 
    showAddSupplierModal: false,
    showSupplierHistoryModal: false,
    selectedSupplier: null,
    supplierHistory: [],
    
    async viewSupplierHistory(supplier) {
        this.selectedSupplier = supplier;
        this.supplierHistory = []; // Clear previous
        this.showSupplierHistoryModal = true;
        
        // Fetch from backend
        const formData = new FormData();
        formData.append('action', 'get_supplier_history');
        formData.append('supplier_id', supplier.supplier_id);
        
        try {
            const response = await fetch('', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.status === 'success') {
                this.supplierHistory = result.data;
            } else {
                alert('Failed to load history');
            }
        } catch (e) {
            console.error(e);
            alert('Error loading history');
        }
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
            <h1 class="text-2xl font-bold text-gray-800">Supplier Management</h1>
            <p class="text-gray-600">Manage supplier information and performance.</p>
        </div>
        <button @click="showAddSupplierModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm">
            <i class="fas fa-plus mr-2"></i>Add Supplier
        </button>
    </div>

    <!-- Suppliers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($suppliers as $supplier): ?>
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200 border-l-4 <?php echo ($supplier['is_active'] ?? 1) ? 'border-blue-500' : 'border-gray-300 bg-gray-50'; ?>">
            <div class="flex justify-between items-start">
                <div class="flex items-center">
                    <div class="<?php echo ($supplier['is_active'] ?? 1) ? 'bg-blue-100' : 'bg-gray-200'; ?> p-3 rounded-full mr-4">
                        <i class="fas fa-building <?php echo ($supplier['is_active'] ?? 1) ? 'text-blue-600' : 'text-gray-500'; ?> text-xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-lg font-bold text-gray-900"><?php echo htmlspecialchars($supplier['supplier_name']); ?></h4>
                            <?php if(!($supplier['is_active'] ?? 1)): ?>
                                <span class="px-2 py-0.5 text-xs rounded-full bg-gray-200 text-gray-600">Inactive</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($supplier['contact_person']); ?></p>
                    </div>
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 py-1">
                        <button @click="viewSupplierHistory(<?php echo htmlspecialchars(json_encode($supplier)); ?>); open = false" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-history mr-2"></i> View History
                        </button>
                        
                        <form action="" method="POST">
                            <input type="hidden" name="action" value="toggle_supplier_status">
                            <input type="hidden" name="supplier_id" value="<?php echo $supplier['supplier_id']; ?>">
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-power-off mr-2"></i> <?php echo ($supplier['is_active'] ?? 1) ? 'Deactivate' : 'Activate'; ?>
                            </button>
                        </form>
                        
                        <form action="" method="POST" onsubmit="return confirm('Are you sure?')">
                            <input type="hidden" name="action" value="delete_supplier">
                            <input type="hidden" name="supplier_id" value="<?php echo $supplier['supplier_id']; ?>">
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <i class="fas fa-trash mr-2"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="mt-4 space-y-2 text-sm text-gray-600">
                <p><i class="fas fa-phone mr-2 w-4"></i> <?php echo htmlspecialchars($supplier['contact_number']); ?></p>
                <p><i class="fas fa-envelope mr-2 w-4"></i> <?php echo htmlspecialchars($supplier['email']); ?></p>
                <p><i class="fas fa-map-marker-alt mr-2 w-4"></i> <?php echo htmlspecialchars($supplier['address']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Modals -->
    
    <!-- Add Supplier Modal -->
    <div x-show="showAddSupplierModal" class="fixed z-50 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg w-full z-10">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="add_supplier">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Add New Supplier</h3>
                    </div>
                    <div class="px-6 py-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Supplier Name</label>
                            <input type="text" name="supplier_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Contact Person</label>
                                <input type="text" name="contact_person" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Contact Number</label>
                                <input type="text" name="contact_number" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Address</label>
                            <textarea name="address" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">TIN Number</label>
                            <input type="text" name="tin_number" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                        <button type="button" @click="showAddSupplierModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Save Supplier</button>
                    </div>
                </form>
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
