<?php
/**
 * Supplier Management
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

// Get Suppliers Data
$data = $procurementController->getDashboardData();
$suppliers = $data['suppliers'];

$page_title = 'Supplier Management';
require_once __DIR__ . '/includes/admin_header.php';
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
        } catch (error) {
            console.error('Error:', error);
            alert('Error loading history');
        }
    }
}">

    <!-- Success/Error Messages -->
    <?php if (!empty($message)): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $status === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-end items-center">
            <button @click="showAddSupplierModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-sm">
                <i class="fas fa-plus mr-2"></i>Add Supplier
            </button>
        </div>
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
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="fas fa-trash mr-2"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 space-y-2">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-phone mr-2 text-gray-400"></i>
                    <?php echo htmlspecialchars($supplier['phone'] ?? 'N/A'); ?>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-envelope mr-2 text-gray-400"></i>
                    <?php echo htmlspecialchars($supplier['email'] ?? 'N/A'); ?>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                    <?php echo htmlspecialchars($supplier['address'] ?? 'N/A'); ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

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
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Contact Person</label>
                            <input type="text" name="contact_person" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Address</label>
                            <textarea name="address" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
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
                
                <div class="px-6 py-4">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PO Number</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <template x-for="transaction in supplierHistory" :key="transaction.id">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="transaction.date"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600" x-text="transaction.po_number"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="transaction.items"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="transaction.amount"></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                                                  :class="transaction.status === 'Completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'" 
                                                  x-text="transaction.status"></span>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="supplierHistory.length === 0">
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No transaction history found</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end">
                    <button type="button" @click="showSupplierHistoryModal = false" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50">Close</button>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once 'includes/admin_footer.php'; ?>
