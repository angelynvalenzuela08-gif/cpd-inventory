<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request for Quotation - <?php echo SYSTEM_NAME; ?></title>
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
    </style>
</head>
<body class="bg-gray-50" x-data="rfqForm()">
    <!-- Header -->
    <header class="bg-gradient-primary shadow-lg">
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
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="dashboard.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="rfq_list.php" class="py-3 px-1 border-b-2 border-primary text-primary font-medium">
                    <i class="fas fa-file-invoice mr-2"></i>RFQ Management
                </a>
                <a href="suppliers.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-building mr-2"></i>Suppliers
                </a>
                <a href="reports.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Request for Quotation</h2>
                    <p class="text-gray-600 mt-1">Create a new RFQ following RA 9184 guidelines</p>
                </div>
                <div class="flex space-x-3">
                    <a href="rfq_list.php" class="btn-secondary text-white px-4 py-2 rounded-md hover:opacity-90">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- RFQ Form -->
        <div class="bg-white shadow-lg rounded-lg">
            <form @submit.prevent="handleSubmit" class="p-6 space-y-6">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                <!-- Flash Messages -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="bg-red-50 border border-red-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-800">
                                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="bg-green-50 border border-green-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-800">
                                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- RFQ Information -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">RFQ Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- RFQ Number -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">RFQ Number</label>
                            <input 
                                type="text" 
                                x-model="form.rfq_number"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                readonly
                            >
                        </div>

                        <!-- RFQ Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">RFQ Date *</label>
                            <input 
                                type="date" 
                                x-model="form.rfq_date"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.rfq_date ? 'border-red-500' : ''"
                                required
                            >
                            <?php if (isset($errors['rfq_date'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['rfq_date']; ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Purchase Request -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Purchase Request *</label>
                            <select 
                                x-model="form.pr_id"
                                @change="loadPRDetails"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.pr_id ? 'border-red-500' : ''"
                                required
                            >
                                <option value="">Select Purchase Request</option>
                                <?php foreach ($purchase_requests as $pr): ?>
                                    <option value="<?php echo $pr['pr_id']; ?>">
                                        <?php echo $pr['pr_number']; ?> - <?php echo $pr['purpose']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['pr_id'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['pr_id']; ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select 
                                x-model="form.status"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.status ? 'border-red-500' : ''"
                            >
                                <option value="Draft">Draft</option>
                                <option value="Published">Published</option>
                                <option value="Closed">Closed</option>
                                <option value="Awarded">Awarded</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <?php if (isset($errors['status'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['status']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- PR Details (shown when PR is selected) -->
                <div x-show="prDetails" x-transition class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Purchase Request Details</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <span class="text-sm font-medium text-gray-500">PR Number:</span>
                                <p class="text-sm text-gray-900" x-text="prDetails.pr_number"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Department:</span>
                                <p class="text-sm text-gray-900" x-text="prDetails.department_name"></p>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-gray-500">Total Amount:</span>
                                <p class="text-sm text-gray-900" x-text="'₱' + parseFloat(prDetails.total_amount).toLocaleString()"></p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <span class="text-sm font-medium text-gray-500">Purpose:</span>
                            <p class="text-sm text-gray-900 mt-1" x-text="prDetails.purpose"></p>
                        </div>
                    </div>
                </div>

                <!-- Bid Schedule -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Bid Schedule</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Bid Opening Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bid Opening Date *</label>
                            <input 
                                type="date" 
                                x-model="form.bid_opening_date"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.bid_opening_date ? 'border-red-500' : ''"
                                required
                            >
                            <?php if (isset($errors['bid_opening_date'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['bid_opening_date']; ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Bid Opening Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bid Opening Time *</label>
                            <input 
                                type="time" 
                                x-model="form.bid_opening_time"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.bid_opening_time ? 'border-red-500' : ''"
                                required
                            >
                            <?php if (isset($errors['bid_opening_time'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['bid_opening_time']; ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Pre-Bid Conference Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pre-Bid Conference Date</label>
                            <input 
                                type="date" 
                                x-model="form.pre_bid_conference_date"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.pre_bid_conference_date ? 'border-red-500' : ''"
                            >
                            <?php if (isset($errors['pre_bid_conference_date'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['pre_bid_conference_date']; ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Pre-Bid Conference Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pre-Bid Conference Time</label>
                            <input 
                                type="time" 
                                x-model="form.pre_bid_conference_time"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.pre_bid_conference_time ? 'border-red-500' : ''"
                            >
                            <?php if (isset($errors['pre_bid_conference_time'])): ?>
                                <p class="mt-1 text-sm text-red-600"><?php echo $errors['pre_bid_conference_time']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Terms and Conditions</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Terms and Conditions *</label>
                        <textarea 
                            x-model="form.terms_conditions"
                            rows="6"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            :class="errors.terms_conditions ? 'border-red-500' : ''"
                            placeholder="Enter the terms and conditions for this RFQ..."
                            required
                        ></textarea>
                        <?php if (isset($errors['terms_conditions'])): ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo $errors['terms_conditions']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Standard Terms Template -->
                    <div class="mt-4">
                        <button 
                            type="button"
                            @click="loadStandardTerms"
                            class="text-sm text-primary hover:text-blue-600 font-medium"
                        >
                            <i class="fas fa-file-alt mr-1"></i>Load Standard RA 9184 Terms
                        </button>
                    </div>
                </div>

                <!-- RFQ Items -->
                <div class="pb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">RFQ Items</h3>
                        <button 
                            type="button"
                            @click="loadPRItems"
                            x-show="form.pr_id"
                            class="btn-primary text-white px-4 py-2 rounded-md text-sm hover:opacity-90"
                        >
                            <i class="fas fa-download mr-2"></i>Load PR Items
                        </button>
                    </div>
                    
                    <div x-show="items.length > 0" class="space-y-4">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="text-sm font-medium text-gray-900">Item <span x-text="index + 1"></span></h4>
                                    <button 
                                        type="button"
                                        @click="removeItem(index)"
                                        class="text-red-500 hover:text-red-700"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Item Description *</label>
                                        <input 
                                            type="text" 
                                            x-model="item.description"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            required
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Quantity *</label>
                                        <input 
                                            type="number" 
                                            x-model="item.quantity"
                                            min="1"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            required
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Unit of Measure *</label>
                                        <input 
                                            type="text" 
                                            x-model="item.unit_of_measure"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            required
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Budget Cost *</label>
                                        <input 
                                            type="number" 
                                            x-model="item.budget_cost"
                                            step="0.01"
                                            min="0"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            required
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Delivery Period</label>
                                        <input 
                                            type="text" 
                                            x-model="item.delivery_period"
                                            placeholder="e.g., 30 days"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                        >
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Technical Specifications</label>
                                        <textarea 
                                            x-model="item.technical_specifications"
                                            rows="3"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            placeholder="Enter detailed technical specifications..."
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <div x-show="items.length === 0" class="text-center py-8 text-gray-500">
                        <i class="fas fa-box-open text-4xl mb-3"></i>
                        <p>No items added yet. Select a Purchase Request and click "Load PR Items" to add items.</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="rfq_list.php" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300">
                        Cancel
                    </a>
                    <button 
                        type="submit"
                        class="btn-primary text-white px-6 py-2 rounded-md hover:opacity-90"
                        :disabled="loading"
                    >
                        <template x-if="loading">
                            <span class="flex items-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Saving...
                            </span>
                        </template>
                        <template x-if="!loading">
                            <span>
                                <i class="fas fa-save mr-2"></i>
                                Save RFQ
                            </span>
                        </template>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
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
        function rfqForm() {
            return {
                form: {
                    rfq_number: '<?php echo "RFQ-" . date("Y") . "-" . str_pad(rand(1, 9999), 4, "0", STR_PAD_LEFT); ?>',
                    rfq_date: '<?php echo date("Y-m-d"); ?>',
                    pr_id: '',
                    bid_opening_date: '',
                    bid_opening_time: '09:00',
                    pre_bid_conference_date: '',
                    pre_bid_conference_time: '14:00',
                    terms_conditions: '',
                    status: 'Draft'
                },
                prDetails: null,
                items: [],
                loading: false,
                errors: {},
                
                loadPRDetails() {
                    if (!this.form.pr_id) {
                        this.prDetails = null;
                        return;
                    }
                    
                    // This would normally fetch from API
                    // For demo, using mock data
                    this.prDetails = {
                        pr_number: 'PR-<?php echo date("Y"); ?>-0001',
                        department_name: 'Information Technology Department',
                        total_amount: 50000,
                        purpose: 'Purchase of computer equipment for office use'
                    };
                },
                
                loadPRItems() {
                    if (!this.form.pr_id) return;
                    
                    // This would normally fetch from API
                    // For demo, adding sample items
                    this.items = [
                        {
                            description: 'Desktop Computer Unit',
                            quantity: 5,
                            unit_of_measure: 'units',
                            budget_cost: 25000,
                            delivery_period: '30 days',
                            technical_specifications: 'Intel Core i5, 8GB RAM, 256GB SSD'
                        },
                        {
                            description: 'LED Monitor 24 inch',
                            quantity: 5,
                            unit_of_measure: 'units',
                            budget_cost: 8000,
                            delivery_period: '30 days',
                            technical_specifications: '1920x1080 resolution, HDMI, VGA ports'
                        },
                        {
                            description: 'Laptop Computer',
                            quantity: 2,
                            unit_of_measure: 'units',
                            budget_cost: 35000,
                            delivery_period: '30 days',
                            technical_specifications: 'Intel Core i7, 16GB RAM, 512GB SSD'
                        }
                    ];
                },
                
                removeItem(index) {
                    this.items.splice(index, 1);
                },
                
                loadStandardTerms() {
                    this.form.terms_conditions = `TERMS AND CONDITIONS

1. ELIGIBILITY REQUIREMENTS
   - Valid PhilGEPS Registration
   - Valid Business Permit
   - Valid DTI/SEC Registration
   - Tax Identification Number (TIN)
   - Mayor's Permit

2. TECHNICAL SPECIFICATIONS
   - All items must meet or exceed the technical specifications
   - Brand new items with manufacturer's warranty
   - All software must be licensed

3. DELIVERY TERMS
   - Delivery within 30 days from receipt of Purchase Order
   - Free delivery to designated government office
   - Installation and setup included

4. PAYMENT TERMS
   - 30 days upon satisfactory delivery and acceptance
   - Payment upon submission of complete documents
   - Withholding tax as per BIR regulations

5. WARRANTY
   - Minimum 1-year warranty for all items
   - On-site service for warranty claims
   - Technical support during warranty period

6. PENALTIES
   - 1% penalty per day for late delivery
   - 10% penalty for non-compliance with specifications
   - Blacklisting for serious violations

7. DOCUMENTARY REQUIREMENTS
   - Official Receipt
   - Sales Invoice
   - Delivery Receipt
   - Warranty Certificate
   - Technical Specifications Sheet

8. GOVERNMENT COMPLIANCE
   - Compliance with RA 9184 (Government Procurement Act)
   - Compliance with COA Circulars
   - Compliance with Data Privacy Act`;
                },
                
                async handleSubmit() {
                    this.loading = true;
                    this.errors = {};
                    
                    // Basic validation
                    if (!this.form.rfq_date) {
                        this.errors.rfq_date = 'RFQ date is required';
                        this.loading = false;
                        return;
                    }
                    
                    if (!this.form.pr_id) {
                        this.errors.pr_id = 'Purchase Request is required';
                        this.loading = false;
                        return;
                    }
                    
                    if (!this.form.bid_opening_date) {
                        this.errors.bid_opening_date = 'Bid opening date is required';
                        this.loading = false;
                        return;
                    }
                    
                    if (!this.form.bid_opening_time) {
                        this.errors.bid_opening_time = 'Bid opening time is required';
                        this.loading = false;
                        return;
                    }
                    
                    if (!this.form.terms_conditions) {
                        this.errors.terms_conditions = 'Terms and conditions are required';
                        this.loading = false;
                        return;
                    }
                    
                    if (this.items.length === 0) {
                        alert('Please add at least one item to the RFQ');
                        this.loading = false;
                        return;
                    }
                    
                    // Simulate form submission
                    setTimeout(() => {
                        this.loading = false;
                        alert('RFQ created successfully!');
                        window.location.href = 'rfq_list.php';
                    }, 2000);
                }
            }
        }
    </script>
</body>
</html>
