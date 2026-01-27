<?php
/**
 * Admin Help & Support
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Initialize App
initializeApp();

// Check if user is authorized
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();

$page_title = 'Help & Support';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div x-data="helpSupport()" class="space-y-6">
    <!-- Page Header -->
    

    <!-- Search Bar -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="relative">
                <input 
                    type="text" 
                    x-model="searchQuery"
                    @input="filterContent()"
                    placeholder="Search for help articles, FAQs, or manuals..."
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <div x-show="searchQuery" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button @click="clearSearch()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 hover:bg-blue-100 transition-colors cursor-pointer" @click="scrollToSection('getting-started')">
            <div class="flex items-center">
                <i class="fas fa-rocket text-blue-600 text-xl mr-3"></i>
                <div>
                    <h3 class="font-medium text-blue-900">Getting Started</h3>
                    <p class="text-sm text-blue-700">New user guide</p>
                </div>
            </div>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 hover:bg-green-100 transition-colors cursor-pointer" @click="scrollToSection('user-manual')">
            <div class="flex items-center">
                <i class="fas fa-book text-green-600 text-xl mr-3"></i>
                <div>
                    <h3 class="font-medium text-green-900">User Manual</h3>
                    <p class="text-sm text-green-700">Complete guide</p>
                </div>
            </div>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 hover:bg-purple-100 transition-colors cursor-pointer" @click="scrollToSection('faq')">
            <div class="flex items-center">
                <i class="fas fa-question-circle text-purple-600 text-xl mr-3"></i>
                <div>
                    <h3 class="font-medium text-purple-900">FAQ</h3>
                    <p class="text-sm text-purple-700">Common questions</p>
                </div>
            </div>
        </div>
        <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 hover:bg-orange-100 transition-colors cursor-pointer" @click="scrollToSection('contact')">
            <div class="flex items-center">
                <i class="fas fa-headset text-orange-600 text-xl mr-3"></i>
                <div>
                    <h3 class="font-medium text-orange-900">Contact Support</h3>
                    <p class="text-sm text-orange-700">Get help</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Getting Started Section -->
    <div id="getting-started" class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-rocket mr-2"></i>Getting Started
            </h3>
        </div>
        <div class="gov-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">For New Administrators</h4>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <div>
                                <a href="#" @click="showGuide('system-overview')" class="text-blue-600 hover:text-blue-800 font-medium">System Overview</a>
                                <p class="text-sm text-gray-600">Understanding the CPD Inventory System architecture</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <div>
                                <a href="#" @click="showGuide('first-login')" class="text-blue-600 hover:text-blue-800 font-medium">First Login Setup</a>
                                <p class="text-sm text-gray-600">Configure your account and security settings</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <div>
                                <a href="#" @click="showGuide('dashboard-navigation')" class="text-blue-600 hover:text-blue-800 font-medium">Dashboard Navigation</a>
                                <p class="text-sm text-gray-600">Learn your way around the admin dashboard</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <div>
                                <a href="#" @click="showGuide('basic-operations')" class="text-blue-600 hover:text-blue-800 font-medium">Basic Operations</a>
                                <p class="text-sm text-gray-600">Essential tasks every admin should know</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">Video Tutorials</h4>
                    <div class="space-y-3">
                        <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50">
                            <div class="flex items-center">
                                <i class="fas fa-play-circle text-red-500 text-xl mr-3"></i>
                                <div>
                                    <a href="#" @click="showVideo('system-introduction')" class="text-blue-600 hover:text-blue-800 font-medium">System Introduction (5:23)</a>
                                    <p class="text-sm text-gray-600">Complete overview of features</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50">
                            <div class="flex items-center">
                                <i class="fas fa-play-circle text-red-500 text-xl mr-3"></i>
                                <div>
                                    <a href="#" @click="showVideo('user-management')" class="text-blue-600 hover:text-blue-800 font-medium">User Management (8:15)</a>
                                    <p class="text-sm text-gray-600">Adding and managing user accounts</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50">
                            <div class="flex items-center">
                                <i class="fas fa-play-circle text-red-500 text-xl mr-3"></i>
                                <div>
                                    <a href="#" @click="showVideo('inventory-management')" class="text-blue-600 hover:text-blue-800 font-medium">Inventory Management (12:45)</a>
                                    <p class="text-sm text-gray-600">Managing items and stock levels</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Manual Section -->
    <div id="user-manual" class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-book mr-2"></i>User Manual
            </h3>
        </div>
        <div class="gov-card-body">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">Core Features</h4>
                    <ul class="space-y-2">
                        <li><a href="#" @click="showManual('dashboard-overview')" class="text-blue-600 hover:text-blue-800">Dashboard Overview</a></li>
                        <li><a href="#" @click="showManual('user-management')" class="text-blue-600 hover:text-blue-800">User Management</a></li>
                        <li><a href="#" @click="showManual('inventory-control')" class="text-blue-600 hover:text-blue-800">Inventory Control</a></li>
                        <li><a href="#" @click="showManual('department-management')" class="text-blue-600 hover:text-blue-800">Department Management</a></li>
                        <li><a href="#" @click="showManual('supplier-management')" class="text-blue-600 hover:text-blue-800">Supplier Management</a></li>
                        <li><a href="#" @click="showManual('reports-analytics')" class="text-blue-600 hover:text-blue-800">Reports & Analytics</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">Advanced Features</h4>
                    <ul class="space-y-2">
                        <li><a href="#" @click="showManual('audit-trail')" class="text-blue-600 hover:text-blue-800">Audit Trail</a></li>
                        <li><a href="#" @click="showManual('system-settings')" class="text-blue-600 hover:text-blue-800">System Settings</a></li>
                        <li><a href="#" @click="showManual('backup-recovery')" class="text-blue-600 hover:text-blue-800">Backup & Recovery</a></li>
                        <li><a href="#" @click="showManual('security-configuration')" class="text-blue-600 hover:text-blue-800">Security Configuration</a></li>
                        <li><a href="#" @click="showManual('notifications')" class="text-blue-600 hover:text-blue-800">Notifications</a></li>
                        <li><a href="#" @click="showManual('api-integration')" class="text-blue-600 hover:text-blue-800">API Integration</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900 mb-3">Downloads</h4>
                    <div class="space-y-2">
                        <a href="#" @click="downloadFile('complete-manual')" class="flex items-center p-2 border border-gray-200 rounded hover:bg-gray-50">
                            <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                            <span class="text-sm">Complete User Manual (PDF)</span>
                        </a>
                        <a href="#" @click="downloadFile('quick-reference')" class="flex items-center p-2 border border-gray-200 rounded hover:bg-gray-50">
                            <i class="fas fa-file-word text-blue-500 mr-2"></i>
                            <span class="text-sm">Quick Reference Guide (DOCX)</span>
                        </a>
                        <a href="#" @click="downloadFile('keyboard-shortcuts')" class="flex items-center p-2 border border-gray-200 rounded hover:bg-gray-50">
                            <i class="fas fa-file-excel text-green-500 mr-2"></i>
                            <span class="text-sm">Keyboard Shortcuts (XLSX)</span>
                        </a>
                        <a href="#" @click="downloadFile('training-materials')" class="flex items-center p-2 border border-gray-200 rounded hover:bg-gray-50">
                            <i class="fas fa-file-powerpoint text-orange-500 mr-2"></i>
                            <span class="text-sm">Training Materials (PPTX)</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div id="faq" class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-question-circle mr-2"></i>Frequently Asked Questions
            </h3>
        </div>
        <div class="gov-card-body">
            <!-- FAQ Categories -->
            <div class="mb-6">
                <div class="flex flex-wrap gap-2">
                    <button @click="filterFAQ('all')" :class="faqCategory === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-full text-sm font-medium">
                        All Questions
                    </button>
                    <button @click="filterFAQ('general')" :class="faqCategory === 'general' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-full text-sm font-medium">
                        General
                    </button>
                    <button @click="filterFAQ('user')" :class="faqCategory === 'user' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-full text-sm font-medium">
                        User Management
                    </button>
                    <button @click="filterFAQ('inventory')" :class="faqCategory === 'inventory' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-full text-sm font-medium">
                        Inventory
                    </button>
                    <button @click="filterFAQ('technical')" :class="faqCategory === 'technical' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-full text-sm font-medium">
                        Technical
                    </button>
                </div>
            </div>

            <!-- FAQ Items -->
            <div class="space-y-4">
                <template x-for="faq in filteredFAQs" :key="faq.id">
                    <div class="border border-gray-200 rounded-lg">
                        <button @click="toggleFAQ(faq.id)" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50">
                            <div class="flex items-center">
                                <i class="fas fa-question text-blue-500 mr-3"></i>
                                <span class="font-medium text-gray-900" x-text="faq.question"></span>
                            </div>
                            <i :class="faq.open ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-gray-400"></i>
                        </button>
                        <div x-show="faq.open" x-transition class="px-6 pb-4">
                            <div class="pl-8 text-gray-700" x-html="faq.answer"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Contact Support Section -->
    <div id="contact" class="gov-card">
        <div class="gov-card-header">
            <h3 class="text-lg font-medium text-white flex items-center">
                <i class="fas fa-headset mr-2"></i>Contact Support
            </h3>
        </div>
        <div class="gov-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-900 mb-4">Get Help</h4>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-envelope text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <h5 class="font-medium">Email Support</h5>
                                <p class="text-sm text-gray-600">support@cpd-inventory.gov.ph</p>
                                <p class="text-sm text-gray-500">Response time: 24-48 hours</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone text-green-500 mt-1 mr-3"></i>
                            <div>
                                <h5 class="font-medium">Phone Support</h5>
                                <p class="text-sm text-gray-600">(02) 1234-5678</p>
                                <p class="text-sm text-gray-500">Monday-Friday, 8:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-headset text-purple-500 mt-1 mr-3"></i>
                            <div>
                                <h5 class="font-medium">Live Chat</h5>
                                <p class="text-sm text-gray-600">Available during business hours</p>
                                <button @click="startLiveChat()" class="mt-1 text-blue-600 hover:text-blue-800 text-sm font-medium">Start Chat</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900 mb-4">Submit a Ticket</h4>
                    <form @submit.prevent="submitTicket()" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Issue Type</label>
                            <select x-model="ticket.type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select issue type</option>
                                <option value="bug">Bug Report</option>
                                <option value="feature">Feature Request</option>
                                <option value="account">Account Issue</option>
                                <option value="technical">Technical Problem</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                            <input type="text" x-model="ticket.subject" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Brief description of your issue">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea x-model="ticket.description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" placeholder="Detailed description of your issue"></textarea>
                        </div>
                        <button type="submit" class="w-full gov-btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>Submit Ticket
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function helpSupport() {
    return {
        searchQuery: '',
        faqCategory: 'all',
        faqs: [
            {
                id: 1,
                category: 'general',
                question: 'How do I reset my password?',
                answer: 'To reset your password, click on your profile icon in the top right corner and select "Change Password". Follow the prompts to create a new password. You will receive a confirmation email once the password is successfully changed.'
            },
            {
                id: 2,
                category: 'general',
                question: 'What are the system requirements?',
                answer: 'The CPD Inventory System requires: <br>• Modern web browser (Chrome, Firefox, Safari, Edge) <br>• Stable internet connection <br>• Minimum screen resolution of 1024x768 <br>• JavaScript enabled in browser'
            },
            {
                id: 3,
                category: 'user',
                question: 'How do I add a new user?',
                answer: 'Navigate to User Management → Add User. Fill in the required information including name, email, role, and department. The user will receive an email with their login credentials once created.'
            },
            {
                id: 4,
                category: 'user',
                question: 'Can I change a user\'s role?',
                answer: 'Yes, administrators can modify user roles. Go to User Management → Edit User, select the new role, and save changes. The change will take effect immediately.'
            },
            {
                id: 5,
                category: 'inventory',
                question: 'How do I add new inventory items?',
                answer: 'Go to Inventory Management → Add Item. Enter the item details including name, category, quantity, unit price, and location. You can also upload images and set reorder points.'
            },
            {
                id: 6,
                category: 'inventory',
                question: 'What is the audit trail?',
                answer: 'The audit trail tracks all system activities including logins, data changes, and administrative actions. It provides a comprehensive log for security and compliance purposes.'
            },
            {
                id: 7,
                category: 'technical',
                question: 'How often should I backup the system?',
                answer: 'We recommend daily automatic backups for production environments. You can configure backup schedules in System Settings → Backup Configuration. Manual backups can be created anytime.'
            },
            {
                id: 8,
                category: 'technical',
                question: 'Is the system mobile-friendly?',
                answer: 'Yes, the CPD Inventory System is fully responsive and works on mobile devices. However, for complex operations, we recommend using a desktop or tablet for better user experience.'
            }
        ],
        ticket: {
            type: '',
            subject: '',
            description: ''
        },
        filteredFAQs: [],
        
        init() {
            this.filteredFAQs = this.faqs;
        },
        
        filterContent() {
            if (!this.searchQuery) {
                this.filteredFAQs = this.faqs.filter(faq => this.faqCategory === 'all' || faq.category === this.faqCategory);
            } else {
                const query = this.searchQuery.toLowerCase();
                this.filteredFAQs = this.faqs.filter(faq => 
                    (this.faqCategory === 'all' || faq.category === this.faqCategory) &&
                    (faq.question.toLowerCase().includes(query) || faq.answer.toLowerCase().includes(query))
                );
            }
        },
        
        clearSearch() {
            this.searchQuery = '';
            this.filterContent();
        },
        
        filterFAQ(category) {
            this.faqCategory = category;
            this.filterContent();
        },
        
        toggleFAQ(id) {
            const faq = this.faqs.find(f => f.id === id);
            if (faq) {
                faq.open = !faq.open;
            }
        },
        
        scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth' });
        },
        
        showGuide(guideType) {
            const guides = {
                'system-overview': {
                    title: 'System Overview',
                    content: `
                        <h4>CPD Inventory System Architecture</h4>
                        <p>The CPD Inventory System is a comprehensive web-based application designed to manage inventory, users, and administrative operations for the Commission on Higher Education.</p>
                        
                        <h5 class="mt-4">Key Components:</h5>
                        <ul>
                            <li><strong>Dashboard:</strong> Central hub for system overview and quick access to features</li>
                            <li><strong>User Management:</strong> Control access and permissions for system users</li>
                            <li><strong>Inventory Control:</strong> Track and manage all inventory items</li>
                            <li><strong>Department Management:</strong> Organize users by departments</li>
                            <li><strong>Supplier Management:</strong> Manage vendor relationships</li>
                            <li><strong>Reports & Analytics:</strong> Generate insights and reports</li>
                        </ul>
                        
                        <h5 class="mt-4">System Flow:</h5>
                        <ol>
                            <li>Login with credentials</li>
                            <li>Access dashboard for overview</li>
                            <li>Navigate to specific modules</li>
                            <li>Perform operations based on role</li>
                            <li>Track changes via audit trail</li>
                        </ol>
                    `
                },
                'first-login': {
                    title: 'First Login Setup',
                    content: `
                        <h4>Getting Started with Your Account</h4>
                        
                        <h5>Step 1: Initial Login</h5>
                        <ul>
                            <li>Use the credentials provided in your welcome email</li>
                            <li>You will be prompted to change your password on first login</li>
                            <li>Create a strong password following the security requirements</li>
                        </ul>
                        
                        <h5>Step 2: Profile Configuration</h5>
                        <ul>
                            <li>Click your profile icon in the top-right corner</li>
                            <li>Update your personal information</li>
                            <li>Set your notification preferences</li>
                            <li>Configure your dashboard view</li>
                        </ul>
                        
                        <h5>Step 3: Security Settings</h5>
                        <ul>
                            <li>Enable two-factor authentication if available</li>
                            <li>Set up security questions</li>
                            <li>Review session timeout settings</li>
                        </ul>
                    `
                },
                'dashboard-navigation': {
                    title: 'Dashboard Navigation',
                    content: `
                        <h4>Understanding the Dashboard</h4>
                        
                        <h5>Main Navigation:</h5>
                        <ul>
                            <li><strong>Sidebar:</strong> Primary navigation menu on the left</li>
                            <li><strong>Top Bar:</strong> Contains notifications, profile, and logout</li>
                            <li><strong>Breadcrumbs:</strong> Shows your current location</li>
                        </ul>
                        
                        <h5>Dashboard Widgets:</h5>
                        <ul>
                            <li><strong>Quick Stats:</strong> Overview of key metrics</li>
                            <li><strong>Recent Activity:</strong> Latest system changes</li>
                            <li><strong>Pending Tasks:</strong> Items requiring attention</li>
                            <li><strong>System Status:</strong> Health and performance indicators</li>
                        </ul>
                        
                        <h5>Quick Actions:</h5>
                        <ul>
                            <li>Add new users directly from dashboard</li>
                            <li>Quick inventory item entry</li>
                            <li>Generate common reports</li>
                            <li>Access system settings</li>
                        </ul>
                    `
                },
                'basic-operations': {
                    title: 'Basic Operations',
                    content: `
                        <h4>Essential Administrative Tasks</h4>
                        
                        <h5>User Management:</h5>
                        <ol>
                            <li>Navigate to User Management</li>
                            <li>Click "Add User" for new accounts</li>
                            <li>Fill in required information</li>
                            <li>Assign appropriate role and department</li>
                            <li>Save and notify user</li>
                        </ol>
                        
                        <h5>Inventory Management:</h5>
                        <ol>
                            <li>Go to Inventory Control</li>
                            <li>Add new items with details</li>
                            <li>Set stock levels and reorder points</li>
                            <li>Upload item images if needed</li>
                            <li>Save to inventory</li>
                        </ol>
                        
                        <h5>Generating Reports:</h5>
                        <ol>
                            <li>Access Reports & Analytics</li>
                            <li>Select report type</li>
                            <li>Set date range and filters</li>
                            <li>Generate and download report</li>
                        </ol>
                    `
                }
            };
            
            const guide = guides[guideType];
            if (guide) {
                this.showModal(guide.title, guide.content);
            }
        },
        
        showVideo(videoType) {
            const videos = {
                'system-introduction': {
                    title: 'System Introduction Video',
                    url: '#', // In production, this would be a real video URL
                    description: 'Complete overview of CPD Inventory System features and functionality'
                },
                'user-management': {
                    title: 'User Management Tutorial',
                    url: '#',
                    description: 'Step-by-step guide to adding and managing user accounts'
                },
                'inventory-management': {
                    title: 'Inventory Management Tutorial',
                    url: '#',
                    description: 'Comprehensive guide to managing inventory items and stock levels'
                }
            };
            
            const video = videos[videoType];
            if (video) {
                alert(`Video: ${video.title}\n\n${video.description}\n\nVideo would open in a modal or new tab.`);
            }
        },
        
        showManual(manualType) {
            const manuals = {
                'dashboard-overview': {
                    title: 'Dashboard Overview',
                    content: `
                        <h4>Dashboard Features</h4>
                        <p>The dashboard provides a comprehensive view of your system status and quick access to important functions.</p>
                        
                        <h5>Navigation Elements:</h5>
                        <ul>
                            <li><strong>Sidebar Menu:</strong> Access all system modules</li>
                            <li><strong>Top Navigation:</strong> User profile, notifications, logout</li>
                            <li><strong>Breadcrumb Trail:</strong> Current location navigation</li>
                        </ul>
                        
                        <h5>Dashboard Components:</h5>
                        <ul>
                            <li><strong>Statistics Cards:</strong> Key metrics at a glance</li>
                            <li><strong>Recent Activity Feed:</strong> Latest system changes</li>
                            <li><strong>Quick Actions Panel:</strong> Common tasks shortcuts</li>
                            <li><strong>Alerts Section:</strong> Important notifications</li>
                        </ul>
                    `
                },
                'user-management': {
                    title: 'User Management Guide',
                    content: `
                        <h4>Managing System Users</h4>
                        
                        <h5>Adding New Users:</h5>
                        <ol>
                            <li>Navigate to User Management</li>
                            <li>Click "Add User" button</li>
                            <li>Complete the user form:
                                <ul>
                                    <li>Personal information (name, email)</li>
                                    <li>Role assignment (Administrator, Staff, etc.)</li>
                                    <li>Department assignment</li>
                                    <li>Contact information</li>
                                </ul>
                            </li>
                            <li>Set initial password or send welcome email</li>
                            <li>Save the user account</li>
                        </ol>
                        
                        <h5>User Roles and Permissions:</h5>
                        <ul>
                            <li><strong>System Administrator:</strong> Full system access</li>
                            <li><strong>Administrator:</strong> Management functions</li>
                            <li><strong>Staff:</strong> Basic operational access</li>
                            <li><strong>Viewer:</strong> Read-only access</li>
                        </ul>
                    `
                },
                'inventory-control': {
                    title: 'Inventory Management Complete Guide',
                    content: `
                        <h4>Inventory Management System Overview</h4>
                        <p>The Inventory Management System is a comprehensive tool for tracking and managing office supplies and consumables. It provides real-time stock monitoring, automated reorder alerts, and detailed transaction tracking.</p>
                        
                        <h5>Key Features</h5>
                        <ul>
                            <li><strong>Real-time inventory tracking</strong> - Monitor stock levels instantly</li>
                            <li><strong>Automated low-stock alerts</strong> - Get notified when items need restocking</li>
                            <li><strong>Category-based organization</strong> - Group items by type and purpose</li>
                            <li><strong>Transaction history</strong> - Complete audit trail of all movements</li>
                            <li><strong>Export capabilities</strong> - Generate reports and data exports</li>
                            <li><strong>Search and filter</strong> - Find items quickly and efficiently</li>
                        </ul>
                        
                        <h5>Getting Started</h5>
                        <h6>Access Requirements:</h6>
                        <ul>
                            <li>System Administrator or Administrator role</li>
                            <li>Active database connection</li>
                            <li>Modern web browser (Chrome, Firefox, Safari, Edge)</li>
                        </ul>
                        
                        <h6>Navigation:</h6>
                        <ol>
                            <li>Log in to the admin panel</li>
                            <li>Navigate to <strong>Inventory Management</strong> from the main menu</li>
                            <li>The inventory dashboard will load automatically</li>
                        </ol>
                        
                        <h5>Dashboard Features</h5>
                        <h6>Statistics Cards:</h6>
                        <ul>
                            <li><strong>Total Items</strong>: Number of unique inventory items</li>
                            <li><strong>Low Stock</strong>: Items below reorder level</li>
                            <li><strong>Total Value</strong>: Combined value of all inventory</li>
                            <li><strong>Categories</strong>: Number of active categories</li>
                        </ul>
                        
                        <h6>Low Stock Alerts:</h6>
                        <ul>
                            <li><strong>Red indicators</strong>: Critical stock (&lt; 4 units)</li>
                            <li><strong>Yellow indicators</strong>: Warning stock (4-10 units)</li>
                            <li><strong>Green indicators</strong>: Safe stock (&gt; 10 units)</li>
                            <li>Click <strong>Restock</strong> to quickly replenish items</li>
                        </ul>
                        
                        <h5>Item Management</h5>
                        <h6>Adding New Items:</h6>
                        <ol>
                            <li>Click the <strong>Add Item</strong> button (blue)</li>
                            <li>Fill in the required fields:
                                <ul>
                                    <li><strong>Unit Type</strong>: Select from dropdown (Box, Pack, Pieces, Rolls, Units)</li>
                                    <li><strong>Category</strong>: Choose appropriate category</li>
                                    <li><strong>Item Name</strong>: Descriptive name (e.g., "Bondpaper, A4, Sub. 20")</li>
                                    <li><strong>Specifications</strong>: Detailed description (e.g., "500 sheets/ream, 5 reams/box")</li>
                                    <li><strong>Initial Quantity</strong>: Starting stock amount</li>
                                    <li><strong>Unit Cost</strong>: Cost per unit (optional)</li>
                                </ul>
                            </li>
                            <li>Click <strong>Add Item</strong> to save</li>
                        </ol>
                        
                        <h6>Editing Items:</h6>
                        <ol>
                            <li>Click the <strong>Edit</strong> icon (pencil) next to any item</li>
                            <li>Modify the desired fields</li>
                            <li>Click <strong>Update Item</strong> to save changes</li>
                        </ol>
                        
                        <h6>Deleting Items:</h6>
                        <ol>
                            <li>Click the <strong>Delete</strong> icon (trash) next to any item</li>
                            <li>Confirm deletion in the dialog</li>
                            <li>Item will be permanently removed</li>
                        </ol>
                        
                        <h6>Quick Quantity Adjustment:</h6>
                        <ul>
                            <li><strong>Plus (+)</strong>: Add 1 unit to stock</li>
                            <li><strong>Minus (-)</strong>: Remove 1 unit from stock</li>
                            <li><strong>Restock</strong>: Open restock modal for larger quantities</li>
                        </ul>
                        
                        <h5>Category Management</h5>
                        <h6>Accessing Category Management:</h6>
                        <ol>
                            <li>Click the <strong>Categories</strong> button (purple)</li>
                            <li>The Category Management modal will open</li>
                        </ol>
                        
                        <h6>Adding Categories:</h6>
                        <ol>
                            <li>In the <strong>Add New Category</strong> section:
                                <ul>
                                    <li><strong>Category Code</strong>: Unique identifier (e.g., "PAPER")</li>
                                    <li><strong>Category Name</strong>: Descriptive name (e.g., "Office Paper")</li>
                                    <li><strong>Description</strong>: Optional details</li>
                                </ul>
                            </li>
                            <li>Click <strong>Add Category</strong></li>
                        </ol>
                        
                        <h6>Editing Categories:</h6>
                        <ol>
                            <li>Click the <strong>Edit</strong> icon (pencil) next to any category</li>
                            <li>The edit form will appear on the left</li>
                            <li>Modify the desired fields</li>
                            <li>Click <strong>Update Category</strong> or <strong>Cancel</strong></li>
                        </ol>
                        
                        <h6>Deleting Categories:</h6>
                        <ol>
                            <li>Click the <strong>Delete</strong> icon (trash) next to any category</li>
                            <li>Confirm deletion in the dialog</li>
                            <li><strong>Important</strong>: Items in the deleted category will become uncategorized</li>
                        </ol>
                        
                        <h6>Searching Categories:</h6>
                        <ul>
                            <li>Use the search bar above the category list</li>
                            <li>Search by category name or code</li>
                            <li>Results filter in real-time</li>
                        </ul>
                        
                        <h5>Search and Filter</h5>
                        <h6>Global Search:</h6>
                        <ul>
                            <li>Search by item name, category, or unit type</li>
                            <li>Results update as you type</li>
                            <li>Case-insensitive search</li>
                        </ul>
                        
                        <h6>Advanced Filters:</h6>
                        <ul>
                            <li><strong>Category Filter</strong>: Show items from specific category</li>
                            <li><strong>Unit Type Filter</strong>: Filter by measurement unit</li>
                            <li><strong>Stock Status Filter</strong>:
                                <ul>
                                    <li>Critical (&lt; 4 units)</li>
                                    <li>Warning (4-10 units)</li>
                                    <li>Safe (&gt; 10 units)</li>
                                </ul>
                            </li>
                        </ul>
                        
                        <h6>Sorting Options:</h6>
                        <ul>
                            <li><strong>Sort by Name</strong>: Alphabetical order</li>
                            <li><strong>Sort by Quantity</strong>: Low to high stock</li>
                            <li><strong>Sort by Category</strong>: Group by category</li>
                        </ul>
                        
                        <h5>Stock Management</h5>
                        <h6>Restocking Items:</h6>
                        <ol>
                            <li>Click the <strong>Restock</strong> icon (boxes) next to any item</li>
                            <li>Fill in the restock form:
                                <ul>
                                    <li><strong>Quantity</strong>: Amount to add</li>
                                    <li><strong>Unit Cost</strong>: Cost per unit (optional)</li>
                                    <li><strong>Date</strong>: Transaction date</li>
                                    <li><strong>Reference Number</strong>: PO or invoice number (optional)</li>
                                    <li><strong>Supplier</strong>: Supplier name (optional)</li>
                                    <li><strong>Remarks</strong>: Additional notes (optional)</li>
                                </ul>
                            </li>
                            <li>Click <strong>Restock Item</strong></li>
                        </ol>
                        
                        <h6>Transaction Types:</h6>
                        <ul>
                            <li><strong>Receipt</strong>: Stock in (restocking)</li>
                            <li><strong>Issuance</strong>: Stock out (distribution)</li>
                            <li><strong>Adjustment</strong>: Manual corrections</li>
                        </ul>
                        
                        <h5>Export Functionality</h5>
                        <h6>Exporting Inventory Data:</h6>
                        <ol>
                            <li>Click the <strong>Export</strong> button (green)</li>
                            <li>System generates CSV file with:
                                <ul>
                                    <li>Item codes and descriptions</li>
                                    <li>Current quantities</li>
                                    <li>Unit costs</li>
                                    <li>Total values</li>
                                </ul>
                            </li>
                            <li>File downloads automatically</li>
                        </ol>
                        
                        <h6>Export Contents:</h6>
                        <ul>
                            <li><strong>Balance Report</strong>: Current inventory status</li>
                            <li><strong>Item Details</strong>: Complete item information</li>
                            <li><strong>Valuation</strong>: Cost calculations</li>
                        </ul>
                        
                        <h5>Troubleshooting</h5>
                        <h6>Common Issues:</h6>
                        
                        <p><strong>Category Delete Not Working</strong></p>
                        <ul>
                            <li><strong>Solution</strong>: Refresh the page after deletion</li>
                            <li>Check browser console for errors</li>
                            <li>Ensure you have administrator privileges</li>
                            <li>Verify database connection</li>
                        </ul>
                        
                        <p><strong>Items Not Showing</strong></p>
                        <ul>
                            <li><strong>Solution</strong>: Check database connection</li>
                            <li>Verify items are marked as active</li>
                            <li>Check search filters</li>
                            <li>Refresh the page</li>
                        </ul>
                        
                        <p><strong>Toast Messages Not Appearing</strong></p>
                        <ul>
                            <li><strong>Solution</strong>: Check browser console for JavaScript errors</li>
                            <li>Ensure dynamicMessageContainer exists</li>
                            <li>Refresh the page</li>
                        </ul>
                        
                        <p><strong>Restock Not Working</strong></p>
                        <ul>
                            <li><strong>Solution</strong>: Check if stock card exists for the item</li>
                            <li>Verify form submission completed</li>
                            <li>Check for database errors</li>
                        </ul>
                        
                        <h6>Error Messages:</h6>
                        
                        <p><strong>Database Connection Failed</strong></p>
                        <ul>
                            <li><strong>Cause</strong>: MySQL server not running or incorrect credentials</li>
                            <li><strong>Solution</strong>: Start MySQL/XAMPP and verify database settings</li>
                        </ul>
                        
                        <p><strong>Invalid Action</strong></p>
                        <ul>
                            <li><strong>Cause</strong>: Form submission error</li>
                            <li><strong>Solution</strong>: Refresh page and try again</li>
                        </ul>
                        
                        <p><strong>Failed to Delete Category</strong></p>
                        <ul>
                            <li><strong>Cause</strong>: Database constraint or permission issue</li>
                            <li><strong>Solution</strong>: Check database logs and user permissions</li>
                        </ul>
                        
                        <h6>Performance Tips:</h6>
                        <ul>
                            <li><strong>Regular Maintenance</strong>: Archive old transactions</li>
                            <li><strong>Database Optimization</strong>: Run periodic optimizations</li>
                            <li><strong>Browser Cache</strong>: Clear cache if experiencing slowness</li>
                            <li><strong>Bulk Operations</strong>: Use export/import for large updates</li>
                        </ul>
                    `
                },
                'department-management': {
                    title: 'Department Management Guide',
                    content: `
                        <h4>Managing Departments</h4>
                        
                        <h5>Creating Departments:</h5>
                        <ol>
                            <li>Navigate to Department Management</li>
                            <li>Click "Add Department"</li>
                            <li>Enter department details:
                                <ul>
                                    <li>Department name</li>
                                    <li>Department code</li>
                                    <li>Head of department</li>
                                    <li>Contact information</li>
                                    <li>Budget allocation</li>
                                </ul>
                            </li>
                            <li>Save department</li>
                        </ol>
                        
                        <h5>Assigning Users to Departments:</h5>
                        <ol>
                            <li>Edit user profile</li>
                            <li>Select department from dropdown</li>
                            <li>Save changes</li>
                        </ol>
                    `
                },
                'supplier-management': {
                    title: 'Supplier Management Guide',
                    content: `
                        <h4>Managing Suppliers</h4>
                        
                        <h5>Adding Suppliers:</h5>
                        <ol>
                            <li>Go to Supplier Management</li>
                            <li>Click "Add Supplier"</li>
                            <li>Complete supplier information:
                                <ul>
                                    <li>Company name and contact person</li>
                                    <li>Address and contact details</li>
                                    <li>TIN and business permits</li>
                                    <li>Payment terms</li>
                                    <li>Product categories supplied</li>
                                </ul>
                            </li>
                            <li>Save supplier record</li>
                        </ol>
                        
                        <h5>Supplier Performance:</h5>
                        <ul>
                            <li>Track delivery times</li>
                            <li>Monitor product quality</li>
                            <li>Review pricing competitiveness</li>
                            <li>Assess service reliability</li>
                        </ul>
                    `
                },
                'reports-analytics': {
                    title: 'Reports & Analytics Guide',
                    content: `
                        <h4>Generating Reports</h4>
                        
                        <h5>Available Reports:</h5>
                        <ul>
                            <li><strong>Inventory Reports:</strong> Stock levels, movements, valuations</li>
                            <li><strong>User Activity Reports:</strong> Login history, system usage</li>
                            <li><strong>Financial Reports:</strong> Purchase costs, asset values</li>
                            <li><strong>Department Reports:</strong> Usage by department</li>
                            <li><strong>Supplier Reports:</strong> Performance, order history</li>
                        </ul>
                        
                        <h5>Generating Custom Reports:</h5>
                        <ol>
                            <li>Select report type</li>
                            <li>Set date range</li>
                            <li>Apply filters (department, category, etc.)</li>
                            <li>Choose output format (PDF, Excel, CSV)</li>
                            <li>Generate and download</li>
                        </ol>
                    `
                },
                'audit-trail': {
                    title: 'Audit Trail Guide',
                    content: `
                        <h4>Understanding Audit Trail</h4>
                        
                        <h5>What is Tracked:</h5>
                        <ul>
                            <li>User logins and logouts</li>
                            <li>Data additions and modifications</li>
                            <li>System configuration changes</li>
                            <li>Failed login attempts</li>
                            <li>Permission changes</li>
                        </ul>
                        
                        <h5>Viewing Audit Trail:</h5>
                        <ol>
                            <li>Navigate to Audit Trail</li>
                            <li>Set date range for search</li>
                            <li>Apply filters (user, action, module)</li>
                            <li>Review activity logs</li>
                            <li>Export logs if needed</li>
                        </ol>
                        
                        <h5>Security Benefits:</h5>
                        <ul>
                            <li>Accountability for all actions</li>
                            <li>Compliance with regulations</li>
                            <li>Incident investigation support</li>
                            <li>Performance monitoring</li>
                        </ul>
                    `
                },
                'system-settings': {
                    title: 'System Settings Guide',
                    content: `
                        <h4>Configuring System Settings</h4>
                        
                        <h5>Security Settings:</h5>
                        <ul>
                            <li>Password policies (length, complexity, expiry)</li>
                            <li>Session timeout settings</li>
                            <li>Login attempt limits</li>
                            <li>Two-factor authentication</li>
                            <li>IP whitelist configuration</li>
                        </ul>
                        
                        <h5>Backup Settings:</h5>
                        <ul>
                            <li>Automatic backup schedule</li>
                            <li>Backup storage location</li>
                            <li>Retention period settings</li>
                            <li>Backup type selection</li>
                        </ul>
                        
                        <h5>System Maintenance:</h5>
                        <ul>
                            <li>Maintenance mode toggle</li>
                            <li>System update settings</li>
                            <li>Log management</li>
                            <li>Performance monitoring</li>
                        </ul>
                    `
                },
                'backup-recovery': {
                    title: 'Backup & Recovery Guide',
                    content: `
                        <h4>System Backup and Recovery</h4>
                        
                        <h5>Creating Backups:</h5>
                        <ol>
                            <li>Go to System Settings → Backup</li>
                            <li>Choose backup type (Full, Database, Files)</li>
                            <li>Select compression option</li>
                            <li>Click "Create Backup"</li>
                            <li>Monitor backup progress</li>
                        </ol>
                        
                        <h5>Automated Backups:</h5>
                        <ul>
                            <li>Set backup frequency (daily, weekly, monthly)</li>
                            <li>Configure retention period</li>
                            <li>Choose storage location</li>
                            <li>Enable email notifications</li>
                        </ul>
                        
                        <h5>System Recovery:</h5>
                        <ol>
                            <li>Select backup file from history</li>
                            <li>Verify backup integrity</li>
                            <li>Initiate restore process</li>
                            <li>Confirm restore action</li>
                            <li>Wait for completion</li>
                        </ol>
                    `
                },
                'security-configuration': {
                    title: 'Security Configuration Guide',
                    content: `
                        <h4>System Security Setup</h4>
                        
                        <h5>Password Security:</h5>
                        <ul>
                            <li>Minimum password length (8+ characters)</li>
                            <li>Complexity requirements (uppercase, lowercase, numbers, symbols)</li>
                            <li>Password expiry (90 days recommended)</li>
                            <li>Password history (prevent reuse)</li>
                        </ul>
                        
                        <h5>Access Control:</h5>
                        <ul>
                            <li>Role-based permissions</li>
                            <li>Department-level access</li>
                            <li>IP address restrictions</li>
                            <li>Session management</li>
                        </ul>
                        
                        <h5>Monitoring:</h5>
                        <ul>
                            <li>Login attempt monitoring</li>
                            <li>Audit trail logging</li>
                            <li>Failed login alerts</li>
                            <li>Suspicious activity detection</li>
                        </ul>
                    `
                },
                'notifications': {
                    title: 'Notifications Guide',
                    content: `
                        <h4>System Notifications</h4>
                        
                        <h5>Notification Types:</h5>
                        <ul>
                            <li><strong>System Alerts:</strong> Important system updates</li>
                            <li><strong>Inventory Alerts:</strong> Low stock warnings</li>
                            <li><strong>User Notifications:</strong> Account updates</li>
                            <li><strong>Task Reminders:</strong> Pending actions</li>
                        </ul>
                        
                        <h5>Managing Notifications:</h5>
                        <ol>
                            <li>Click bell icon in top navigation</li>
                            <li>View notification list</li>
                            <li>Mark as read or delete</li>
                            <li>Access notification settings</li>
                        </ol>
                        
                        <h5>Notification Preferences:</h5>
                        <ul>
                            <li>Email notification settings</li>
                            <li>In-app notification preferences</li>
                            <li>Alert frequency controls</li>
                            <li>Do not disturb settings</li>
                        </ul>
                    `
                },
                'api-integration': {
                    title: 'API Integration Guide',
                    content: `
                        <h4>System API Integration</h4>
                        
                        <h5>Available Endpoints:</h5>
                        <ul>
                            <li><strong>Users API:</strong> User management operations</li>
                            <li><strong>Inventory API:</strong> Item management</li>
                            <li><strong>Reports API:</strong> Report generation</li>
                            <li><strong>Authentication API:</strong> User authentication</li>
                        </ul>
                        
                        <h5>Authentication:</h5>
                        <ul>
                            <li>API key generation</li>
                            <li>OAuth 2.0 support</li>
                            <li>Token-based authentication</li>
                            <li>Rate limiting</li>
                        </ul>
                        
                        <h5>Integration Examples:</h5>
                        <ul>
                            <li>REST API documentation</li>
                            <li>SDK libraries</li>
                            <li>Sample code snippets</li>
                            <li>Postman collections</li>
                        </ul>
                    `
                }
            };
            
            const manual = manuals[manualType];
            if (manual) {
                this.showModal(manual.title, manual.content);
            }
        },
        
        downloadFile(fileType) {
            const files = {
                'complete-manual': 'downloads/CPD_Inventory_User_Manual.pdf',
                'quick-reference': 'downloads/CPD_Quick_Reference_Guide.docx',
                'keyboard-shortcuts': 'downloads/CPD_Keyboard_Shortcuts.xlsx',
                'training-materials': 'downloads/CPD_Training_Materials.pptx'
            };
            
            const filename = files[fileType];
            if (filename) {
                // Create a temporary link to trigger download
                const link = document.createElement('a');
                link.href = filename;
                link.download = filename.split('/').pop(); // Get just the filename
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Show success message
                alert(`Downloading: ${filename.split('/').pop()}`);
            }
        },
        
        startLiveChat() {
            alert('Live chat feature would open here. Available during business hours (8:00 AM - 5:00 PM, Monday-Friday).');
        },
        
        showModal(title, content) {
            // Create modal element
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50';
            modal.innerHTML = `
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">${title}</h3>
                            <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="mt-2 px-7 py-3">
                            <div class="text-sm text-gray-700">
                                ${content}
                            </div>
                        </div>
                        <div class="items-center px-4 py-3">
                            <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        },
        
        submitTicket() {
            if (!this.ticket.type || !this.ticket.subject || !this.ticket.description) {
                alert('Please fill in all required fields');
                return;
            }
            
            alert('Support ticket submitted successfully! You will receive a confirmation email shortly.\n\nTicket Details:\nType: ' + this.ticket.type + '\nSubject: ' + this.ticket.subject);
            this.ticket = { type: '', subject: '', description: '' };
        }
    }
}
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
