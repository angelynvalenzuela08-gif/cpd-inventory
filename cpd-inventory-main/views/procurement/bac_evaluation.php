<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAC Evaluation - <?php echo SYSTEM_NAME; ?></title>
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
        .score-badge {
            transition: all 0.3s ease;
        }
        .score-badge:hover {
            transform: scale(1.05);
        }
        .quotation-card {
            transition: all 0.3s ease;
        }
        .quotation-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .winner-card {
            border: 2px solid #10b981;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }
        .evaluation-table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #374151;
        }
        .evaluation-table td {
            border-bottom: 1px solid #e5e7eb;
        }
    </style>
</head>
<body class="bg-gray-50" x-data="bacEvaluation()">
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
                <a href="rfq_list.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-file-invoice mr-2"></i>RFQ Management
                </a>
                <a href="bac_evaluation.php" class="py-3 px-1 border-b-2 border-primary text-primary font-medium">
                    <i class="fas fa-gavel mr-2"></i>BAC Evaluation
                </a>
                <a href="bac_resolutions.php" class="py-3 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-file-contract mr-2"></i>BAC Resolutions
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
                    <h2 class="text-2xl font-bold text-gray-900">BAC Evaluation</h2>
                    <p class="text-gray-600 mt-1">Evaluate supplier quotations and generate BAC resolutions</p>
                </div>
                <div class="flex space-x-3">
                    <select x-model="selectedRFQ" @change="loadQuotations" class="border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Select RFQ</option>
                        <template x-for="rfq in rfqs" :key="rfq.id">
                            <option :value="rfq.id" x-text="rfq.number + ' - ' + rfq.purpose"></option>
                        </template>
                    </select>
                </div>
            </div>
        </div>

        <!-- RFQ Information -->
        <div x-show="selectedRFQ" class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">RFQ Information</h3>
                    <span class="bg-yellow-accent text-gray-900 px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-clock mr-1"></i>
                        Evaluation Period
                    </span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">RFQ Number:</span>
                        <p class="text-sm text-gray-900" x-text="currentRFQ?.number"></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Bid Opening:</span>
                        <p class="text-sm text-gray-900" x-text="currentRFQ?.bidOpening"></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Budget Amount:</span>
                        <p class="text-sm text-gray-900" x-text="'₱' + currentRFQ?.budget?.toLocaleString()"></p>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-sm font-medium text-gray-500">Purpose:</span>
                    <p class="text-sm text-gray-900 mt-1" x-text="currentRFQ?.purpose"></p>
                </div>
            </div>
        </div>

        <!-- Evaluation Summary -->
        <div x-show="quotations.length > 0" class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Evaluation Summary</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900" x-text="quotations.length"></div>
                        <div class="text-sm text-gray-500">Total Quotations</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600" x-text="responsiveQuotations"></div>
                        <div class="text-sm text-gray-500">Responsive</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-600" x-text="nonResponsiveQuotations"></div>
                        <div class="text-sm text-gray-500">Non-Responsive</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600" x-text="averageScore.toFixed(1)"></div>
                        <div class="text-sm text-gray-500">Average Score</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quotations Evaluation -->
        <div x-show="quotations.length > 0" class="space-y-6">
            <template x-for="(quotation, index) in sortedQuotations" :key="quotation.id">
                <div class="quotation-card bg-white rounded-lg shadow" :class="index === 0 ? 'winner-card' : ''">
                    <div class="p-6">
                        <!-- Quotation Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center space-x-3">
                                    <div :class="index === 0 ? 'bg-green-100' : 'bg-gray-100'" class="rounded-full p-3">
                                        <i :class="index === 0 ? 'fas fa-trophy text-green-600' : 'fas fa-building text-gray-600'" class="text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-medium text-gray-900" x-text="quotation.supplier_name"></h4>
                                        <p class="text-sm text-gray-500" x-text="quotation.contact_person"></p>
                                    </div>
                                </div>
                                <div x-show="index === 0" class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-star mr-1"></i>Recommended Winner
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="score-badge bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-lg font-bold">
                                    Score: <span x-text="quotation.score"></span>
                                </div>
                                <div class="text-sm text-gray-500 mt-1" x-text="'₱' + quotation.total_amount.toLocaleString()"></div>
                            </div>
                        </div>

                        <!-- Evaluation Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Scoring Breakdown -->
                            <div>
                                <h5 class="text-sm font-medium text-gray-700 mb-3">Scoring Breakdown</h5>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Price (40%)</span>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full" :style="'width: ' + quotation.price_score + '%'"></div>
                                            </div>
                                            <span class="text-sm font-medium" x-text="quotation.price_score.toFixed(1)"></span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Technical (30%)</span>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                                <div class="bg-green-600 h-2 rounded-full" :style="'width: ' + quotation.technical_score + '%'"></div>
                                            </div>
                                            <span class="text-sm font-medium" x-text="quotation.technical_score.toFixed(1)"></span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Delivery (20%)</span>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                                <div class="bg-yellow-600 h-2 rounded-full" :style="'width: ' + quotation.delivery_score + '%'"></div>
                                            </div>
                                            <span class="text-sm font-medium" x-text="quotation.delivery_score.toFixed(1)"></span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Warranty (10%)</span>
                                        <div class="flex items-center space-x-2">
                                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                                <div class="bg-purple-600 h-2 rounded-full" :style="'width: ' + quotation.warranty_score + '%'"></div>
                                            </div>
                                            <span class="text-sm font-medium" x-text="quotation.warranty_score.toFixed(1)"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Responsiveness Check -->
                            <div>
                                <h5 class="text-sm font-medium text-gray-700 mb-3">Responsiveness Check</h5>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" :checked="quotation.is_responsive" class="rounded border-gray-300 text-primary focus:ring-primary" disabled>
                                        <span class="ml-2 text-sm text-gray-700">Meets technical specifications</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" :checked="quotation.has_complete_docs" class="rounded border-gray-300 text-primary focus:ring-primary" disabled>
                                        <span class="ml-2 text-sm text-gray-700">Complete documentary requirements</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" :checked="quotation.within_budget" class="rounded border-gray-300 text-primary focus:ring-primary" disabled>
                                        <span class="ml-2 text-sm text-gray-700">Within budget allocation</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" :checked="quotation.valid_license" class="rounded border-gray-300 text-primary focus:ring-primary" disabled>
                                        <span class="ml-2 text-sm text-gray-700">Valid business license</span>
                                    </label>
                                </div>
                                
                                <div class="mt-3">
                                    <span :class="quotation.is_responsive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                                          class="px-2 py-1 text-xs rounded-full font-medium" 
                                          x-text="quotation.is_responsive ? 'RESPONSIVE' : 'NON-RESPONSIVE'"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Items Comparison -->
                        <div class="mt-6">
                            <h5 class="text-sm font-medium text-gray-700 mb-3">Items Comparison</h5>
                            <div class="overflow-x-auto">
                                <table class="evaluation-table min-w-full divide-y divide-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand/Model</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warranty</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="item in quotation.items" :key="item.id">
                                            <tr>
                                                <td class="px-4 py-2 text-sm text-gray-900" x-text="item.description"></td>
                                                <td class="px-4 py-2 text-sm text-gray-900" x-text="item.brand + ' ' + item.model"></td>
                                                <td class="px-4 py-2 text-sm text-gray-900" x-text="'₱' + item.unit_price.toLocaleString()"></td>
                                                <td class="px-4 py-2 text-sm text-gray-900" x-text="item.warranty_period"></td>
                                                <td class="px-4 py-2 text-sm text-gray-900" x-text="item.delivery_terms"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Evaluation Notes -->
                        <div class="mt-6">
                            <h5 class="text-sm font-medium text-gray-700 mb-3">Evaluation Notes</h5>
                            <textarea 
                                x-model="quotation.evaluation_notes"
                                rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                                placeholder="Enter evaluation notes and observations..."
                            ></textarea>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- No Quotations Message -->
        <div x-show="selectedRFQ && quotations.length === 0" class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Quotations Found</h3>
            <p class="text-gray-500">No quotations have been submitted for this RFQ yet.</p>
        </div>

        <!-- No RFQ Selected Message -->
        <div x-show="!selectedRFQ" class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-clipboard-list text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Select RFQ to Evaluate</h3>
            <p class="text-gray-500">Choose an RFQ from the dropdown above to start the evaluation process.</p>
        </div>

        <!-- Action Buttons -->
        <div x-show="quotations.length > 0" class="mt-8 flex justify-end space-x-3">
            <button 
                @click="generateResolution"
                class="btn-primary text-white px-6 py-2 rounded-md hover:opacity-90"
                :disabled="loading"
            >
                <template x-if="loading">
                    <span class="flex items-center">
                        <i class="fas fa-spinner fa-spin mr-2"></i>
                        Generating...
                    </span>
                </template>
                <template x-if="!loading">
                    <span>
                        <i class="fas fa-file-contract mr-2"></i>
                        Generate BAC Resolution
                    </span>
                </template>
            </button>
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
        function bacEvaluation() {
            return {
                selectedRFQ: '',
                rfqs: [
                    { id: 1, number: 'RFQ-2024-0001', purpose: 'Computer Equipment Purchase', bidOpening: '2024-01-25 09:00', budget: 150000 },
                    { id: 2, number: 'RFQ-2024-0002', purpose: 'Office Supplies', bidOpening: '2024-01-26 14:00', budget: 50000 },
                    { id: 3, number: 'RFQ-2024-0003', purpose: 'Network Equipment', bidOpening: '2024-01-27 10:00', budget: 200000 }
                ],
                currentRFQ: null,
                quotations: [],
                loading: false,
                
                get sortedQuotations() {
                    return [...this.quotations].sort((a, b) => b.score - a.score);
                },
                
                get responsiveQuotations() {
                    return this.quotations.filter(q => q.is_responsive).length;
                },
                
                get nonResponsiveQuotations() {
                    return this.quotations.filter(q => !q.is_responsive).length;
                },
                
                get averageScore() {
                    if (this.quotations.length === 0) return 0;
                    return this.quotations.reduce((sum, q) => sum + q.score, 0) / this.quotations.length;
                },
                
                loadQuotations() {
                    if (!this.selectedRFQ) {
                        this.currentRFQ = null;
                        this.quotations = [];
                        return;
                    }
                    
                    this.currentRFQ = this.rfqs.find(rfq => rfq.id == this.selectedRFQ);
                    
                    // Mock quotations data
                    this.quotations = [
                        {
                            id: 1,
                            supplier_name: 'ABC Computer Solutions',
                            contact_person: 'Juan Cruz',
                            total_amount: 145000,
                            score: 92.5,
                            price_score: 38,
                            technical_score: 28,
                            delivery_score: 18,
                            warranty_score: 8.5,
                            is_responsive: true,
                            has_complete_docs: true,
                            within_budget: true,
                            valid_license: true,
                            evaluation_notes: 'Excellent technical specifications, competitive pricing, and comprehensive warranty.',
                            items: [
                                { id: 1, description: 'Desktop Computer', brand: 'Dell', model: 'OptiPlex 5000', unit_price: 25000, warranty_period: '3 years', delivery_terms: '15 days' },
                                { id: 2, description: 'LED Monitor', brand: 'LG', model: '24MP60G', unit_price: 8000, warranty_period: '2 years', delivery_terms: '15 days' },
                                { id: 3, description: 'Laptop', brand: 'HP', model: 'ProBook 440', unit_price: 35000, warranty_period: '3 years', delivery_terms: '15 days' }
                            ]
                        },
                        {
                            id: 2,
                            supplier_name: 'XYZ Tech Supplies',
                            contact_person: 'Maria Santos',
                            total_amount: 148000,
                            score: 85.2,
                            price_score: 35,
                            technical_score: 25,
                            delivery_score: 17,
                            warranty_score: 8.2,
                            is_responsive: true,
                            has_complete_docs: true,
                            within_budget: true,
                            valid_license: true,
                            evaluation_notes: 'Good quality products but slightly higher price and longer delivery time.',
                            items: [
                                { id: 1, description: 'Desktop Computer', brand: 'Lenovo', model: 'ThinkCentre M70q', unit_price: 26000, warranty_period: '2 years', delivery_terms: '30 days' },
                                { id: 2, description: 'LED Monitor', brand: 'Samsung', model: 'S24R350', unit_price: 8500, warranty_period: '2 years', delivery_terms: '30 days' },
                                { id: 3, description: 'Laptop', brand: 'Acer', model: 'Aspire 5', unit_price: 36000, warranty_period: '2 years', delivery_terms: '30 days' }
                            ]
                        },
                        {
                            id: 3,
                            supplier_name: 'TechPro Philippines',
                            contact_person: 'Roberto Reyes',
                            total_amount: 155000,
                            score: 78.8,
                            price_score: 32,
                            technical_score: 24,
                            delivery_score: 15,
                            warranty_score: 7.8,
                            is_responsive: false,
                            has_complete_docs: true,
                            within_budget: false,
                            valid_license: true,
                            evaluation_notes: 'Exceeds budget allocation and some items don't meet minimum specifications.',
                            items: [
                                { id: 1, description: 'Desktop Computer', brand: 'ASUS', model: 'ExpertCenter D700', unit_price: 27000, warranty_period: '1 year', delivery_terms: '45 days' },
                                { id: 2, description: 'LED Monitor', brand: 'AOC', model: '24G2', unit_price: 9000, warranty_period: '1 year', delivery_terms: '45 days' },
                                { id: 3, description: 'Laptop', brand: 'MSI', model: 'Modern 14', unit_price: 38000, warranty_period: '1 year', delivery_terms: '45 days' }
                            ]
                        }
                    ];
                },
                
                async generateResolution() {
                    this.loading = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        this.loading = false;
                        
                        const winner = this.sortedQuotations[0];
                        if (winner) {
                            alert(`BAC Resolution generated successfully!\n\nAwarded to: ${winner.supplier_name}\nAmount: ₱${winner.total_amount.toLocaleString()}\nScore: ${winner.score}`);
                            
                            // Redirect to resolution page
                            window.location.href = 'bac_resolution_form.php?rfq_id=' + this.selectedRFQ + '&supplier_id=' + winner.id;
                        }
                    }, 2000);
                }
            }
        }
    </script>
</body>
</html>
