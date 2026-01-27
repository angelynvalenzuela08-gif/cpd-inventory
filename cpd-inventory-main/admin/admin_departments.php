<?php
/**
 * Admin Departments Management
 * CPD Inventory System
 */

$page_title = 'Department Management';
require_once __DIR__ . '/includes/admin_header.php';
require_once __DIR__ . '/../controllers/DepartmentController.php';
?>

<div x-data="departmentManagement" x-init="init()">
<!-- Page Header -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Department Management</h2>
    <p class="text-gray-600 mt-1">Manage organizational departments and responsibility centers</p>
</div>

<!-- Departments Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Departments -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Departments</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="departmentStats.totalDepartments"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- With Department Head -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                    <i class="fas fa-user-tie text-green-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">With Department Head</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="departmentStats.departmentsWithHead"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- With Email -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                    <i class="fas fa-envelope text-purple-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">With Email</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="departmentStats.departmentsWithEmail"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Add New Department -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-orange-100 rounded-full p-3">
                    <i class="fas fa-plus text-orange-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Quick Action</dt>
                        <dd>
                            <button @click="showAddDepartmentModal = true" class="text-sm gov-btn-primary">
                                Add Department
                            </button>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Departments Table -->
<div class="gov-card">
    <div class="gov-card-header">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-white">Departments</h3>
            <div class="flex space-x-2">
                <button @click="showAddDepartmentModal = true" class="gov-btn-primary text-sm">
                    <i class="fas fa-plus mr-2"></i>Add Department
                </button>
                <button @click="exportDepartments()" class="gov-btn-accent text-sm">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>
    <div class="gov-card-body">
        <!-- Search -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-4 space-y-2 md:space-y-0">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           x-model="searchTerm" 
                           @input="searchDepartments()"
                           placeholder="Search departments..." 
                           class="gov-form-input pl-10">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>

        <!-- Departments Table -->
        <div class="overflow-x-auto">
            <table class="gov-table">
                <thead>
                    <tr>
                        <th class="text-left">Department</th>
                        <th class="text-left">Code</th>
                        <th class="text-left">Department Head</th>
                        <th class="text-left">Contact</th>
                        <th class="text-left">Email</th>
                        <th class="text-left">Created</th>
                        <th class="text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="dept in filteredDepartments" :key="dept.department_id">
                        <tr>
                            <td>
                                <div class="flex items-center space-x-3">
                                    <div class="gov-seal w-8 h-8 text-xs">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="dept.department_name"></p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="gov-badge gov-badge-primary" x-text="dept.department_code"></span>
                            </td>
                            <td class="text-sm text-gray-900" x-text="dept.department_head || 'Not Assigned'"></td>
                            <td class="text-sm text-gray-900" x-text="dept.contact_number || 'N/A'"></td>
                            <td class="text-sm text-gray-900">
                                <a x-show="dept.email" :href="`mailto:${dept.email}`" class="text-blue-600 hover:text-blue-800" x-text="dept.email"></a>
                                <span x-show="!dept.email" class="text-gray-400">N/A</span>
                            </td>
                            <td class="text-sm text-gray-500" x-text="new Date(dept.created_at).toLocaleDateString()"></td>
                            <td>
                                <div class="flex space-x-2">
                                    <button @click="editDepartment(dept)" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="deleteDepartment(dept)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-between items-center mt-4">
            <div class="text-sm text-gray-700">
                Showing <span x-text="pagination.start"></span> to <span x-text="pagination.end"></span> of 
                <span x-text="pagination.total"></span> results
            </div>
            <div class="flex space-x-2">
                <button @click="previousPage()" 
                        :disabled="pagination.currentPage === 1"
                        class="gov-btn-primary text-sm disabled:opacity-50">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <span class="px-3 py-1 text-sm text-gray-700">
                    Page <span x-text="pagination.currentPage"></span> of <span x-text="pagination.totalPages"></span>
                </span>
                <button @click="nextPage()" 
                        :disabled="pagination.currentPage === pagination.totalPages"
                        class="gov-btn-primary text-sm disabled:opacity-50">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Department Modal -->
<div x-show="showAddDepartmentModal" 
     x-transition
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Add New Department</h3>
            <form @submit.prevent="addDepartment()" class="mt-4 space-y-4">
                <div>
                    <label class="gov-form-label">Department Code</label>
                    <input type="text" x-model="newDepartment.department_code" required class="gov-form-input" 
                           placeholder="e.g., IT, ADMIN, FINANCE">
                    <p class="text-xs text-gray-500 mt-1">Uppercase letters and numbers only</p>
                </div>
                <div>
                    <label class="gov-form-label">Department Name</label>
                    <input type="text" x-model="newDepartment.department_name" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Department Head</label>
                    <input type="text" x-model="newDepartment.department_head" class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Contact Number</label>
                    <input type="tel" x-model="newDepartment.contact_number" class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Email</label>
                    <input type="email" x-model="newDepartment.email" class="gov-form-input">
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showAddDepartmentModal = false" 
                            class="gov-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="gov-btn-primary">
                        Add Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div x-show="showEditDepartmentModal" 
     x-transition
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Edit Department</h3>
            <form @submit.prevent="updateDepartment()" class="mt-4 space-y-4">
                <div>
                    <label class="gov-form-label">Department Code</label>
                    <input type="text" x-model="editDepartment.department_code" required class="gov-form-input" 
                           placeholder="e.g., IT, ADMIN, FINANCE">
                    <p class="text-xs text-gray-500 mt-1">Uppercase letters and numbers only</p>
                </div>
                <div>
                    <label class="gov-form-label">Department Name</label>
                    <input type="text" x-model="editDepartment.department_name" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Department Head</label>
                    <input type="text" x-model="editDepartment.department_head" class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Contact Number</label>
                    <input type="tel" x-model="editDepartment.contact_number" class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Email</label>
                    <input type="email" x-model="editDepartment.email" class="gov-form-input">
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showEditDepartmentModal = false" 
                            class="gov-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="gov-btn-primary">
                        Update Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Department management data
    document.addEventListener('alpine:init', () => {
        Alpine.data('departmentManagement', () => ({
            showAddDepartmentModal: false,
            showEditDepartmentModal: false,
            searchTerm: '',
            departmentStats: {
                totalDepartments: 0,
                departmentsWithHead: 0,
                departmentsWithEmail: 0
            },
            departments: [],
            loading: false,
            error: null,
            newDepartment: {
                department_code: '',
                department_name: '',
                department_head: '',
                contact_number: '',
                email: ''
            },
            editDepartment: {
                department_id: '',
                department_code: '',
                department_name: '',
                department_head: '',
                contact_number: '',
                email: ''
            },
            pagination: {
                currentPage: 1,
                totalPages: 1,
                total: 0,
                start: 0,
                end: 0
            },
            
            get filteredDepartments() {
                let filtered = this.departments;
                
                if (this.searchTerm) {
                    filtered = filtered.filter(dept => 
                        dept.department_name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        dept.department_code.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        (dept.department_head && dept.department_head.toLowerCase().includes(this.searchTerm.toLowerCase())) ||
                        (dept.email && dept.email.toLowerCase().includes(this.searchTerm.toLowerCase()))
                    );
                }
                
                return filtered;
            },
            
            async loadDepartments() {
                this.loading = true;
                this.error = null;
                
                try {
                    const response = await fetch(`../controllers/DepartmentController.php?action=getAll&limit=20&offset=${(this.pagination.currentPage - 1) * 20}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.departments = result.data;
                        this.pagination.total = result.total;
                        this.pagination.totalPages = Math.ceil(result.total / 20);
                        this.pagination.start = (this.pagination.currentPage - 1) * 20 + 1;
                        this.pagination.end = Math.min(this.pagination.currentPage * 20, result.total);
                    } else {
                        this.error = result.message;
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.error = 'Failed to load departments';
                    this.showNotification('Failed to load departments', 'error');
                } finally {
                    this.loading = false;
                }
            },
            
            async loadDepartmentStats() {
                try {
                    const response = await fetch('../controllers/DepartmentController.php?action=stats');
                    const result = await response.json();
                    
                    if (result.success) {
                        this.departmentStats = result.data;
                    }
                } catch (error) {
                    console.error('Failed to load department stats:', error);
                }
            },
            
            async addDepartment() {
                try {
                    const deptData = {
                        department_code: this.newDepartment.department_code,
                        department_name: this.newDepartment.department_name,
                        department_head: this.newDepartment.department_head,
                        contact_number: this.newDepartment.contact_number,
                        email: this.newDepartment.email
                    };
                    
                    const response = await fetch('../controllers/DepartmentController.php?action=create', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(deptData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.showNotification('Department added successfully', 'success');
                        this.showAddDepartmentModal = false;
                        this.resetNewDepartment();
                        await this.loadDepartments();
                        await this.loadDepartmentStats();
                    } else {
                        let errorMessage = result.message || 'Failed to add department';
                        
                        if (result.errors) {
                            const errorMessages = Object.values(result.errors);
                            errorMessage = errorMessages.join(', ');
                            console.error('Validation errors:', result.errors);
                        }
                        
                        this.showNotification(errorMessage, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to add department', 'error');
                }
            },
            
            async editDepartment(dept) {
                try {
                    const response = await fetch(`../controllers/DepartmentController.php?action=get&id=${dept.department_id}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const deptData = result.data;
                        this.editDepartment = {
                            department_id: deptData.department_id,
                            department_code: deptData.department_code,
                            department_name: deptData.department_name,
                            department_head: deptData.department_head || '',
                            contact_number: deptData.contact_number || '',
                            email: deptData.email || ''
                        };
                        this.showEditDepartmentModal = true;
                    } else {
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to load department data', 'error');
                }
            },
            
            async updateDepartment() {
                try {
                    const deptData = {
                        department_code: this.editDepartment.department_code,
                        department_name: this.editDepartment.department_name,
                        department_head: this.editDepartment.department_head,
                        contact_number: this.editDepartment.contact_number,
                        email: this.editDepartment.email
                    };
                    
                    const response = await fetch(`../controllers/DepartmentController.php?action=update&id=${this.editDepartment.department_id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(deptData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.showNotification('Department updated successfully', 'success');
                        this.showEditDepartmentModal = false;
                        this.resetEditDepartment();
                        await this.loadDepartments();
                        await this.loadDepartmentStats();
                    } else {
                        let errorMessage = result.message || 'Failed to update department';
                        
                        if (result.errors) {
                            const errorMessages = Object.values(result.errors);
                            errorMessage = errorMessages.join(', ');
                            console.error('Validation errors:', result.errors);
                        }
                        
                        this.showNotification(errorMessage, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to update department', 'error');
                }
            },
            
            async deleteDepartment(dept) {
                if (this.confirmAction(`Are you sure you want to delete ${dept.department_name}?`)) {
                    try {
                        const response = await fetch(`../controllers/DepartmentController.php?action=delete&id=${dept.department_id}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            const index = this.departments.findIndex(d => d.department_id === dept.department_id);
                            if (index > -1) {
                                this.departments.splice(index, 1);
                            }
                            this.showNotification('Department deleted successfully', 'success');
                            await this.loadDepartmentStats();
                        } else {
                            this.showNotification(result.message, 'error');
                        }
                    } catch (error) {
                        this.showNotification('Failed to delete department', 'error');
                    }
                }
            },
            
            exportDepartments() {
                this.showNotification('Exporting departments...', 'info');
            },
            
            resetNewDepartment() {
                this.newDepartment = {
                    department_code: '',
                    department_name: '',
                    department_head: '',
                    contact_number: '',
                    email: ''
                };
            },
            
            resetEditDepartment() {
                this.editDepartment = {
                    department_id: '',
                    department_code: '',
                    department_name: '',
                    department_head: '',
                    contact_number: '',
                    email: ''
                };
            },
            
            async previousPage() {
                if (this.pagination.currentPage > 1) {
                    this.pagination.currentPage--;
                    await this.loadDepartments();
                }
            },
            
            async nextPage() {
                if (this.pagination.currentPage < this.pagination.totalPages) {
                    this.pagination.currentPage++;
                    await this.loadDepartments();
                }
            },
            
            searchDepartments() {
                // Search logic is handled by computed property
            },
            
            // Helper functions
            showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 p-4 rounded-md shadow-lg z-50 ${
                    type === 'success' ? 'bg-green-500 text-white' :
                    type === 'error' ? 'bg-red-500 text-white' :
                    type === 'warning' ? 'bg-yellow-500 text-white' :
                    'bg-blue-500 text-white'
                }`;
                notification.innerHTML = `
                    <div class="flex items-center">
                        <span>${message}</span>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 5000);
            },
            
            confirmAction(message) {
                return confirm(message);
            },
            
            // Initialize data on page load
            init() {
                this.loadDepartments();
                this.loadDepartmentStats();
            }
        }));
    });
</script>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
