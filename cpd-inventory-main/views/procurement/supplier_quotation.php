<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Quotation Submission - <?php echo SYSTEM_NAME; ?></title>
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
        .drop-zone {
            border: 2px dashed #cbd5e1;
            transition: all 0.3s ease;
        }
        .drop-zone.dragover {
            border-color: #0055A4;
            background-color: #f0f9ff;
        }
    </style>
</head>
<body class="bg-gray-50" x-data="quotationForm()">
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
                    <span class="text-white text-sm">Supplier Portal</span>
                    <a href="login.php" class="text-white hover:text-blue-200">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- RFQ Information Banner -->
    <div class="bg-blue-50 border-b border-blue-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-blue-100 rounded-full p-2">
                        <i class="fas fa-file-invoice text-blue-600"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-blue-900">RFQ: RFQ-<?php echo date("Y"); ?>-0001</h2>
                        <p class="text-sm text-blue-700">Bid Opening: <?php echo date("Y-m-d"); ?> 09:00 AM</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="bg-yellow-accent text-gray-900 px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-clock mr-1"></i>
                        2 days remaining
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Submit Quotation</h2>
            <p class="text-gray-600 mt-1">Complete the form below to submit your quotation for this RFQ</p>
        </div>

        <!-- Quotation Form -->
        <div class="bg-white shadow-lg rounded-lg">
            <form @submit.prevent="handleSubmit" class="p-6 space-y-6">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                <!-- Flash Messages -->
                <div x-show="flashMessage" x-transition class="mb-4">
                    <div :class="flashType === 'success' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'" class="border rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i :class="flashType === 'success' ? 'fas fa-check-circle text-green-400' : 'fas fa-exclamation-circle text-red-400'"></i>
                            </div>
                            <div class="ml-3">
                                <p :class="flashType === 'success' ? 'text-green-800' : 'text-red-800'" class="text-sm" x-text="flashMessage"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Supplier Information -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Company Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Company Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Company Name *</label>
                            <input 
                                type="text" 
                                x-model="form.supplier_name"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.supplier_name ? 'border-red-500' : ''"
                                required
                            >
                            <p x-show="errors.supplier_name" class="mt-1 text-sm text-red-600" x-text="errors.supplier_name"></p>
                        </div>

                        <!-- Contact Person -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Contact Person *</label>
                            <input 
                                type="text" 
                                x-model="form.contact_person"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.contact_person ? 'border-red-500' : ''"
                                required
                            >
                            <p x-show="errors.contact_person" class="mt-1 text-sm text-red-600" x-text="errors.contact_person"></p>
                        </div>

                        <!-- Business Address -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Business Address *</label>
                            <textarea 
                                x-model="form.business_address"
                                rows="2"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.business_address ? 'border-red-500' : ''"
                                required
                            ></textarea>
                            <p x-show="errors.business_address" class="mt-1 text-sm text-red-600" x-text="errors.business_address"></p>
                        </div>

                        <!-- Contact Number -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Contact Number *</label>
                            <input 
                                type="tel" 
                                x-model="form.contact_number"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.contact_number ? 'border-red-500' : ''"
                                placeholder="09XX-XXX-XXXX"
                                required
                            >
                            <p x-show="errors.contact_number" class="mt-1 text-sm text-red-600" x-text="errors.contact_number"></p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email Address *</label>
                            <input 
                                type="email" 
                                x-model="form.email"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.email ? 'border-red-500' : ''"
                                required
                            >
                            <p x-show="errors.email" class="mt-1 text-sm text-red-600" x-text="errors.email"></p>
                        </div>

                        <!-- TIN -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tax Identification Number (TIN) *</label>
                            <input 
                                type="text" 
                                x-model="form.tin"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                :class="errors.tin ? 'border-red-500' : ''"
                                placeholder="XXX-XXX-XXX-XXX"
                                required
                            >
                            <p x-show="errors.tin" class="mt-1 text-sm text-red-600" x-text="errors.tin"></p>
                        </div>

                        <!-- Quotation Reference -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Quotation Reference Number</label>
                            <input 
                                type="text" 
                                x-model="form.quotation_reference"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                placeholder="Your internal quotation number"
                            >
                        </div>
                    </div>
                </div>

                <!-- Required Documents -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Required Documents</h3>
                    <div class="space-y-4">
                        <!-- Document Upload Areas -->
                        <template x-for="doc in requiredDocuments" :key="doc.type">
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-file-alt text-gray-400"></i>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900" x-text="doc.name"></h4>
                                            <p class="text-xs text-gray-500" x-text="doc.description"></p>
                                        </div>
                                    </div>
                                    <span :class="doc.uploaded ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" 
                                          class="px-2 py-1 text-xs rounded-full" x-text="doc.uploaded ? 'Uploaded' : 'Required'"></span>
                                </div>
                                
                                <!-- Upload Area -->
                                <div class="drop-zone rounded-lg p-6 text-center cursor-pointer"
                                     @dragover.prevent="dragover = true"
                                     @dragleave.prevent="dragover = false"
                                     @drop.prevent="handleFileDrop($event, doc.type)"
                                     :class="dragover ? 'dragover' : ''">
                                    <input type="file" :id="'file-' + doc.type" class="hidden" @change="handleFileSelect($event, doc.type)">
                                    <label :for="'file-' + doc.type" class="cursor-pointer">
                                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                        <p class="text-sm text-gray-600">Drop file here or click to browse</p>
                                        <p class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX (Max 5MB)</p>
                                    </label>
                                </div>
                                
                                <!-- Uploaded File Info -->
                                <div x-show="doc.uploaded" class="mt-3 flex items-center justify-between bg-green-50 p-3 rounded">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-file-pdf text-red-500"></i>
                                        <span class="text-sm text-gray-700" x-text="doc.fileName"></span>
                                    </div>
                                    <button type="button" @click="removeDocument(doc.type)" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-800">
                                    All required documents must be uploaded to complete your quotation submission. 
                                    Documents must be valid and current as of the bid opening date.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quotation Items -->
                <div class="border-b border-gray-200 pb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Quotation Items</h3>
                        <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                            Total Amount: ₱<span x-text="calculateTotal().toLocaleString()"></span>
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="text-sm font-medium text-gray-900">Item <span x-text="index + 1"></span></h4>
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded-full" x-text="item.item_code"></span>
                                </div>
                                
                                <div class="bg-gray-50 rounded p-3 mb-3">
                                    <p class="text-sm font-medium text-gray-700" x-text="item.description"></p>
                                    <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                        <span>Quantity: <span x-text="item.quantity"></span> <span x-text="item.unit_of_measure"></span></span>
                                        <span>Budget: ₱<span x-text="item.budget_cost.toLocaleString()"></span></span>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Unit Price *</label>
                                        <input 
                                            type="number" 
                                            x-model="item.unit_price"
                                            step="0.01"
                                            min="0"
                                            @input="updateItemTotal(index)"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            required
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Total Price</label>
                                        <input 
                                            type="text" 
                                            :value="'₱' + (item.unit_price * item.quantity).toLocaleString()"
                                            class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm"
                                            readonly
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Brand</label>
                                        <input 
                                            type="text" 
                                            x-model="item.brand"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Model</label>
                                        <input 
                                            type="text" 
                                            x-model="item.model"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                        >
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Specifications</label>
                                        <textarea 
                                            x-model="item.specifications"
                                            rows="2"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                            placeholder="Enter detailed specifications..."
                                        ></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Warranty Period</label>
                                        <input 
                                            type="text" 
                                            x-model="item.warranty_period"
                                            placeholder="e.g., 1 year"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Delivery Terms</label>
                                        <input 
                                            type="text" 
                                            x-model="item.delivery_terms"
                                            placeholder="e.g., 30 days"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                        >
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="pb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Additional Information</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Remarks / Special Conditions</label>
                        <textarea 
                            x-model="form.remarks"
                            rows="4"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            placeholder="Any additional information, special conditions, or clarifications..."
                        ></textarea>
                    </div>
                </div>

                <!-- Terms and Conditions Agreement -->
                <div class="border-b border-gray-200 pb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Terms and Conditions</h3>
                        <div class="space-y-3 text-sm text-gray-600">
                            <p>By submitting this quotation, you certify that:</p>
                            <ul class="list-disc list-inside space-y-2 ml-4">
                                <li>All information provided is true and accurate</li>
                                <li>Your company is legally authorized to do business in the Philippines</li>
                                <li>All submitted documents are valid and authentic</li>
                                <li>You can deliver the items as specified within the required timeframe</li>
                                <li>All items meet or exceed the technical specifications</li>
                                <li>You comply with RA 9184 (Government Procurement Act)</li>
                                <li>You agree to the terms and conditions specified in the RFQ</li>
                            </ul>
                        </div>
                        
                        <div class="mt-4">
                            <label class="flex items-center">
                                <input 
                                    type="checkbox" 
                                    x-model="form.agree_terms"
                                    class="rounded border-gray-300 text-primary focus:ring-primary"
                                    required
                                >
                                <span class="ml-2 text-sm text-gray-700">
                                    I agree to the terms and conditions above
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <button 
                        type="button"
                        @click="saveDraft"
                        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300"
                    >
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button 
                        type="submit"
                        class="btn-primary text-white px-6 py-2 rounded-md hover:opacity-90"
                        :disabled="loading || !form.agree_terms"
                    >
                        <template x-if="loading">
                            <span class="flex items-center">
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Submitting...
                            </span>
                        </template>
                        <template x-if="!loading">
                            <span>
                                <i class="fas fa-paper-plane mr-2"></i>
                                Submit Quotation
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
        function quotationForm() {
            return {
                form: {
                    supplier_name: '',
                    contact_person: '',
                    business_address: '',
                    contact_number: '',
                    email: '',
                    tin: '',
                    quotation_reference: '',
                    remarks: '',
                    agree_terms: false
                },
                requiredDocuments: [
                    { type: 'philgeps', name: 'PhilGEPS Registration', description: 'Valid PhilGEPS registration certificate', uploaded: false, fileName: '' },
                    { type: 'business_permit', name: 'Business Permit', description: 'Current business permit from LGU', uploaded: false, fileName: '' },
                    { type: 'dti', name: 'DTI/SEC Registration', description: 'DTI (sole proprietor) or SEC (corporation) registration', uploaded: false, fileName: '' },
                    { type: 'bir', name: 'BIR Registration', description: 'BIR Certificate of Registration', uploaded: false, fileName: '' },
                    { type: 'financial', name: 'Financial Statements', description: 'Latest audited financial statements', uploaded: false, fileName: '' }
                ],
                items: [
                    {
                        item_code: 'IT-001',
                        description: 'Desktop Computer Unit',
                        quantity: 5,
                        unit_of_measure: 'units',
                        budget_cost: 25000,
                        unit_price: 0,
                        brand: '',
                        model: '',
                        specifications: '',
                        warranty_period: '',
                        delivery_terms: ''
                    },
                    {
                        item_code: 'IT-002',
                        description: 'LED Monitor 24 inch',
                        quantity: 5,
                        unit_of_measure: 'units',
                        budget_cost: 8000,
                        unit_price: 0,
                        brand: '',
                        model: '',
                        specifications: '',
                        warranty_period: '',
                        delivery_terms: ''
                    },
                    {
                        item_code: 'IT-003',
                        description: 'Laptop Computer',
                        quantity: 2,
                        unit_of_measure: 'units',
                        budget_cost: 35000,
                        unit_price: 0,
                        brand: '',
                        model: '',
                        specifications: '',
                        warranty_period: '',
                        delivery_terms: ''
                    }
                ],
                loading: false,
                dragover: false,
                errors: {},
                flashMessage: '',
                flashType: '',
                
                handleFileDrop(event, docType) {
                    event.preventDefault();
                    this.dragover = false;
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        this.processFile(files[0], docType);
                    }
                },
                
                handleFileSelect(event, docType) {
                    const files = event.target.files;
                    if (files.length > 0) {
                        this.processFile(files[0], docType);
                    }
                },
                
                processFile(file, docType) {
                    // Validate file
                    if (file.size > 5242880) { // 5MB
                        this.showFlash('File size exceeds 5MB limit', 'error');
                        return;
                    }
                    
                    const allowedTypes = ['pdf', 'doc', 'docx'];
                    const fileExt = file.name.split('.').pop().toLowerCase();
                    if (!allowedTypes.includes(fileExt)) {
                        this.showFlash('Invalid file type. Only PDF, DOC, DOCX allowed', 'error');
                        return;
                    }
                    
                    // Update document status
                    const doc = this.requiredDocuments.find(d => d.type === docType);
                    if (doc) {
                        doc.uploaded = true;
                        doc.fileName = file.name;
                    }
                    
                    this.showFlash(`${doc.name} uploaded successfully`, 'success');
                },
                
                removeDocument(docType) {
                    const doc = this.requiredDocuments.find(d => d.type === docType);
                    if (doc) {
                        doc.uploaded = false;
                        doc.fileName = '';
                    }
                },
                
                updateItemTotal(index) {
                    // Total is calculated automatically
                },
                
                calculateTotal() {
                    return this.items.reduce((total, item) => {
                        return total + (item.unit_price * item.quantity);
                    }, 0);
                },
                
                validateForm() {
                    this.errors = {};
                    
                    // Validate required fields
                    if (!this.form.supplier_name) {
                        this.errors.supplier_name = 'Company name is required';
                    }
                    
                    if (!this.form.contact_person) {
                        this.errors.contact_person = 'Contact person is required';
                    }
                    
                    if (!this.form.business_address) {
                        this.errors.business_address = 'Business address is required';
                    }
                    
                    if (!this.form.contact_number) {
                        this.errors.contact_number = 'Contact number is required';
                    }
                    
                    if (!this.form.email) {
                        this.errors.email = 'Email is required';
                    }
                    
                    if (!this.form.tin) {
                        this.errors.tin = 'TIN is required';
                    }
                    
                    // Validate documents
                    const missingDocs = this.requiredDocuments.filter(doc => !doc.uploaded);
                    if (missingDocs.length > 0) {
                        this.showFlash('Please upload all required documents', 'error');
                        return false;
                    }
                    
                    // Validate items
                    const invalidItems = this.items.filter(item => item.unit_price <= 0);
                    if (invalidItems.length > 0) {
                        this.showFlash('Please enter unit price for all items', 'error');
                        return false;
                    }
                    
                    return Object.keys(this.errors).length === 0;
                },
                
                async handleSubmit() {
                    if (!this.validateForm()) {
                        return;
                    }
                    
                    this.loading = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        this.loading = false;
                        this.showFlash('Quotation submitted successfully! You will receive a confirmation email.', 'success');
                        
                        // Redirect after delay
                        setTimeout(() => {
                            window.location.href = 'quotation_confirmation.html';
                        }, 3000);
                    }, 2000);
                },
                
                saveDraft() {
                    // Save draft functionality
                    this.showFlash('Draft saved successfully', 'success');
                },
                
                showFlash(message, type) {
                    this.flashMessage = message;
                    this.flashType = type;
                    
                    setTimeout(() => {
                        this.flashMessage = '';
                        this.flashType = '';
                    }, 5000);
                }
            }
        }
    </script>
</body>
</html>
