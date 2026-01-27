<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Acknowledgement Receipt - <?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #0055A4 0%, #003d7a 100%);
        }
        .bg-gradient-secondary {
            background: linear-gradient(135deg, #BF0D3E 0%, #8a0a2c 100%);
        }
        .text-primary {
            color: #0055A4;
        }
        .text-secondary {
            color: #BF0D3E;
        }
        .border-primary {
            border-color: #0055A4;
        }
        .btn-primary {
            background-color: #0055A4;
            border-color: #0055A4;
        }
        .btn-primary:hover {
            background-color: #003d7a;
            border-color: #003d7a;
        }
        .btn-secondary {
            background-color: #BF0D3E;
            border-color: #BF0D3E;
        }
        .btn-secondary:hover {
            background-color: #8a0a2c;
            border-color: #8a0a2c;
        }
        .bg-yellow-accent {
            background-color: #FCD116;
        }
        .text-yellow-accent {
            color: #FCD116;
        }
        .par-header {
            border-top: 3px solid #0055A4;
            border-bottom: 3px solid #BF0D3E;
        }
        .par-table {
            border-collapse: collapse;
        }
        .par-table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #374151;
            border: 1px solid #e5e7eb;
        }
        .par-table td {
            border: 1px solid #e5e7eb;
            padding: 8px;
        }
        .par-signature {
            border-bottom: 1px solid #374151;
            width: 250px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .par-header {
                border-top: 3px solid #000;
                border-bottom: 3px solid #000;
            }
            .par-table th, .par-table td {
                border: 1px solid #000;
            }
            .par-signature {
                border-bottom: 1px solid #000;
            }
        }
    </style>
</head>
<body class="bg-gray-50" x-data="parForm()">
    <!-- Header -->
    <header class="bg-gradient-primary shadow-lg no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-warehouse text-white text-2xl mr-3"></i>
                    <div>
                        <h1 class="text-white text-xl font-bold"><?php echo SYSTEM_NAME; ?></h1>
                        <p class="text-blue-100 text-sm">Computer Property and Devices Inventory System</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white text-sm">Welcome, <?php echo $_SESSION['full_name']; ?></span>
                    <a href="logout.php" class="text-white hover:text-blue-200">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="dashboard.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="reports.php" class="py-3 px-1 border-b-2 border-primary text-primary font-medium">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
                <a href="par_list.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-file-contract mr-2"></i>PAR List
                </a>
                <a href="ics_list.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-clipboard-list mr-2"></i>ICS List
                </a>
            </div>
        </div>
    </nav>

    <!-- Action Buttons (No Print) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 no-print">
        <div class="flex justify-between items-center">
            <div class="flex space-x-3">
                <a href="reports.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Reports
                </a>
                <button @click="window.print()" class="btn-primary text-white px-4 py-2 rounded-md hover:opacity-90">
                    <i class="fas fa-print mr-2"></i>Print PAR
                </button>
                <button @click="generatePDF" class="btn-secondary text-white px-4 py-2 rounded-md hover:opacity-90">
                    <i class="fas fa-file-pdf mr-2"></i>Generate PDF
                </button>
            </div>
            <div class="flex space-x-3">
                <button @click="saveDraft" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">
                    <i class="fas fa-save mr-2"></i>Save Draft
                </button>
                <button @click="submitPAR" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                    <i class="fas fa-check mr-2"></i>Submit PAR
                </button>
            </div>
        </div>
    </div>

    <!-- PAR Form -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow-lg rounded-lg">
            <!-- PAR Header -->
            <div class="par-header p-6">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">PROPERTY ACKNOWLEDGEMENT RECEIPT</h1>
                    <p class="text-sm text-gray-600 mt-1">As required by COA Circular No. 94-001</p>
                </div>

                <!-- PAR Information -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">PAR Number</label>
                        <input 
                            type="text" 
                            x-model="par.par_number"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="PAR-YYYY-XXXX"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">PAR Date</label>
                        <input 
                            type="date" 
                            x-model="par.par_date"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Entity Name</label>
                        <input 
                            type="text" 
                            x-model="par.entity_name"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            value="<?php echo AGENCY_NAME; ?>"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fund Cluster</label>
                        <select 
                            x-model="par.fund_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                        >
                            <option value="">Select Fund</option>
                            <option value="101">101 - General Appropriations</option>
                            <option value="102">102 - Special Trust Fund</option>
                            <option value="103">103 - Local Government Fund</option>
                        </select>
                    </div>
                </div>

                <!-- Received By Information -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Received By</label>
                        <select 
                            x-model="par.received_by"
                            @change="updateReceiverInfo"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                        >
                            <option value="">Select Employee</option>
                            <template x-for="employee in employees" :key="employee.id">
                                <option :value="employee.id" x-text="employee.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Position</label>
                        <input 
                            type="text" 
                            x-model="par.position"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Position/Title"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Office/Department</label>
                        <input 
                            type="text" 
                            x-model="par.office"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Office/Department"
                        >
                    </div>
                </div>
            </div>

            <!-- Property Items Table -->
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Property Items</h3>
                    <div class="flex space-x-2">
                        <button @click="addItem" class="btn-primary text-white px-3 py-1 rounded text-sm hover:opacity-90">
                            <i class="fas fa-plus mr-1"></i>Add Item
                        </button>
                        <button @click="loadFromInventory" class="bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm hover:bg-gray-300">
                            <i class="fas fa-download mr-1"></i>Load from Inventory
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="par-table min-w-full">
                        <thead>
                            <tr>
                                <th class="w-12 text-center">No.</th>
                                <th class="w-32">Property Number</th>
                                <th class="min-w-64">Description</th>
                                <th class="w-20 text-center">Quantity</th>
                                <th class="w-24 text-right">Unit Value</th>
                                <th class="w-24 text-right">Total Value</th>
                                <th class="w-32">Date Acquired</th>
                                <th class="w-32">Remarks</th>
                                <th class="w-12 no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in par.items" :key="index">
                                <tr>
                                    <td class="text-center" x-text="index + 1"></td>
                                    <td>
                                        <input 
                                            type="text" 
                                            x-model="item.property_number"
                                            class="w-full border-0 focus:ring-0 text-sm"
                                            placeholder="PROP-XXXX"
                                        >
                                    </td>
                                    <td>
                                        <input 
                                            type="text" 
                                            x-model="item.description"
                                            class="w-full border-0 focus:ring-0 text-sm"
                                            placeholder="Item description"
                                        >
                                    </td>
                                    <td class="text-center">
                                        <input 
                                            type="number" 
                                            x-model="item.quantity"
                                            @input="updateItemTotal(index)"
                                            min="1"
                                            class="w-16 border-0 focus:ring-0 text-center text-sm"
                                        >
                                    </td>
                                    <td class="text-right">
                                        <input 
                                            type="number" 
                                            x-model="item.unit_value"
                                            @input="updateItemTotal(index)"
                                            step="0.01"
                                            min="0"
                                            class="w-20 border-0 focus:ring-0 text-right text-sm"
                                        >
                                    </td>
                                    <td class="text-right" x-text="'₱' + item.total_value.toLocaleString()"></td>
                                    <td>
                                        <input 
                                            type="date" 
                                            x-model="item.date_acquired"
                                            class="w-full border-0 focus:ring-0 text-sm"
                                        >
                                    </td>
                                    <td>
                                        <input 
                                            type="text" 
                                            x-model="item.remarks"
                                            class="w-full border-0 focus:ring-0 text-sm"
                                            placeholder="Remarks"
                                        >
                                    </td>
                                    <td class="text-center no-print">
                                        <button @click="removeItem(index)" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="font-semibold">
                                <td colspan="5" class="text-right">TOTAL:</td>
                                <td class="text-right" x-text="'₱' + grandTotal.toLocaleString()"></td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Inventory Item Selection Modal -->
                <div x-show="showInventoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                        <div class="mt-3">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Select Property Items</h3>
                            
                            <!-- Search -->
                            <div class="mb-4">
                                <input 
                                    type="text" 
                                    x-model="inventorySearch"
                                    placeholder="Search items..."
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                >
                            </div>

                            <!-- Items List -->
                            <div class="max-h-64 overflow-y-auto">
                                <template x-for="item in filteredInventoryItems" :key="item.id">
                                    <div class="flex items-center justify-between p-2 border-b hover:bg-gray-50">
                                        <div class="flex-1">
                                            <label class="flex items-center">
                                                <input 
                                                    type="checkbox" 
                                                    :value="item.id"
                                                    x-model="selectedInventoryItems"
                                                    class="rounded border-gray-300 text-primary focus:ring-primary"
                                                >
                                                <span class="ml-2">
                                                    <span x-text="item.description"></span>
                                                    <span class="text-xs text-gray-500 ml-2" x-text="'(' + item.property_number + ')'"></span>
                                                </span>
                                            </label>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm text-gray-900" x-text="'₱' + item.value.toLocaleString()"></div>
                                            <div class="text-xs text-gray-500" x-text="item.date_acquired"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Modal Actions -->
                            <div class="flex justify-end space-x-3 mt-4">
                                <button @click="showInventoryModal = false" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">
                                    Cancel
                                </button>
                                <button @click="addSelectedItems" class="btn-primary text-white px-4 py-2 rounded-md hover:opacity-90">
                                    Add Selected Items
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Certification and Signatures -->
            <div class="p-6 border-t">
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Certification</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-700 mb-2">
                            CERTIFIED that all property items listed above were received by the undersigned in good order and condition, 
                            and shall be held accountable for their safekeeping and proper use.
                        </p>
                        <p class="text-sm text-gray-700">
                            All items are chargeable to the appropriate fund and shall be recorded in the property records of this agency.
                        </p>
                    </div>
                </div>

                <!-- Signatures -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="mb-2">
                            <div class="par-signature inline-block"></div>
                        </div>
                        <p class="text-sm font-medium text-gray-900" x-text="par.received_by_name"></p>
                        <p class="text-sm text-gray-600" x-text="par.position"></p>
                        <p class="text-sm text-gray-600">Received By</p>
                    </div>
                    <div class="text-center">
                        <div class="mb-2">
                            <div class="par-signature inline-block"></div>
                        </div>
                        <p class="text-sm font-medium text-gray-900">_________________________</p>
                        <p class="text-sm text-gray-600">Property Officer</p>
                    </div>
                    <div class="text-center">
                        <div class="mb-2">
                            <div class="par-signature inline-block"></div>
                        </div>
                        <p class="text-sm font-medium text-gray-900">_________________________</p>
                        <p class="text-sm text-gray-600">Agency Head / Authorized Representative</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center text-sm text-gray-500">
                <p>&copy; <?php echo date('Y'); ?> <?php echo AGENCY_NAME; ?></p>
                <p class="mt-1">
                    <span class="text-primary">RA 9184 Compliant</span> • 
                    <span class="text-secondary">COA Compliant</span> • 
                    <span class="text-green-600">Data Privacy Act Compliant</span>
                </p>
            </div>
        </div>
    </footer>

    <script>
        function parForm() {
            return {
                par: {
                    par_number: 'PAR-<?php echo date("Y"); ?>-' + Math.floor(Math.random() * 10000).toString().padStart(4, '0'),
                    par_date: '<?php echo date("Y-m-d"); ?>',
                    entity_name: '<?php echo AGENCY_NAME; ?>',
                    fund_id: '',
                    received_by: '',
                    received_by_name: '',
                    position: '',
                    office: '',
                    items: []
                },
                employees: [
                    { id: 1, name: 'Juan Cruz', position: 'IT Specialist', office: 'IT Department' },
                    { id: 2, name: 'Maria Santos', position: 'Administrative Officer', office: 'Admin Department' },
                    { id: 3, name: 'Roberto Reyes', position: 'Accountant', office: 'Finance Department' },
                    { id: 4, name: 'Ana Garcia', position: 'HR Officer', office: 'HR Department' }
                ],
                inventoryItems: [
                    { id: 1, property_number: 'PROP-2024-0001', description: 'Desktop Computer Dell OptiPlex 5000', value: 25000, date_acquired: '2024-01-15' },
                    { id: 2, property_number: 'PROP-2024-0002', description: 'Laptop HP ProBook 440', value: 35000, date_acquired: '2024-01-15' },
                    { id: 3, property_number: 'PROP-2024-0003', description: 'Printer HP LaserJet Pro', value: 12000, date_acquired: '2024-01-16' },
                    { id: 4, property_number: 'PROP-2024-0004', description: 'Monitor LG 24MP60G', value: 8000, date_acquired: '2024-01-16' },
                    { id: 5, property_number: 'PROP-2024-0005', description: 'Projector Epson EB-X41', value: 28000, date_acquired: '2024-01-17' }
                ],
                showInventoryModal: false,
                inventorySearch: '',
                selectedInventoryItems: [],
                
                get grandTotal() {
                    return this.par.items.reduce((total, item) => total + item.total_value, 0);
                },
                
                get filteredInventoryItems() {
                    if (!this.inventorySearch) return this.inventoryItems;
                    
                    return this.inventoryItems.filter(item => 
                        item.description.toLowerCase().includes(this.inventorySearch.toLowerCase()) ||
                        item.property_number.toLowerCase().includes(this.inventorySearch.toLowerCase())
                    );
                },
                
                addItem() {
                    this.par.items.push({
                        property_number: '',
                        description: '',
                        quantity: 1,
                        unit_value: 0,
                        total_value: 0,
                        date_acquired: '<?php echo date("Y-m-d"); ?>',
                        remarks: ''
                    });
                },
                
                removeItem(index) {
                    this.par.items.splice(index, 1);
                },
                
                updateItemTotal(index) {
                    const item = this.par.items[index];
                    item.total_value = item.quantity * item.unit_value;
                },
                
                updateReceiverInfo() {
                    const employee = this.employees.find(emp => emp.id == this.par.received_by);
                    if (employee) {
                        this.par.received_by_name = employee.name;
                        this.par.position = employee.position;
                        this.par.office = employee.office;
                    }
                },
                
                loadFromInventory() {
                    this.showInventoryModal = true;
                    this.selectedInventoryItems = [];
                },
                
                addSelectedItems() {
                    this.selectedInventoryItems.forEach(itemId => {
                        const item = this.inventoryItems.find(inv => inv.id == itemId);
                        if (item && !this.par.items.find(parItem => parItem.property_number === item.property_number)) {
                            this.par.items.push({
                                property_number: item.property_number,
                                description: item.description,
                                quantity: 1,
                                unit_value: item.value,
                                total_value: item.value,
                                date_acquired: item.date_acquired,
                                remarks: ''
                            });
                        }
                    });
                    
                    this.showInventoryModal = false;
                    this.selectedInventoryItems = [];
                },
                
                saveDraft() {
                    // Save draft functionality
                    alert('PAR draft saved successfully!');
                },
                
                submitPAR() {
                    if (this.par.items.length === 0) {
                        alert('Please add at least one item to the PAR.');
                        return;
                    }
                    
                    if (!this.par.received_by) {
                        alert('Please select who received the items.');
                        return;
                    }
                    
                    if (!this.par.fund_id) {
                        alert('Please select a fund cluster.');
                        return;
                    }
                    
                    // Submit PAR
                    alert('PAR submitted successfully!');
                    // Redirect to PAR list
                    window.location.href = 'par_list.php';
                },
                
                generatePDF() {
                    // Generate PDF functionality
                    alert('PDF generation feature will be available soon.');
                }
            }
        }
    </script>
</body>
</html>
