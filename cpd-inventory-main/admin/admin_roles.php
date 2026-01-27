<?php
/**
 * Admin Roles Management
 * CPD Inventory System
 */

$page_title = 'Role Management';
require_once __DIR__ . '/includes/admin_header.php';
require_once __DIR__ . '/../controllers/RoleController.php';
?>

<div x-data="roleManagement" x-init="init()">
<!-- Page Header -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Role Management</h2>
    <p class="text-gray-600 mt-1">Manage system roles and permissions</p>
</div>

<!-- Roles Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Roles -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                    <i class="fas fa-user-tag text-blue-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Roles</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="roleStats.totalRoles"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Roles with Permissions -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                    <i class="fas fa-key text-green-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">With Permissions</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="roleStats.rolesWithPermissions"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Add New Role -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                    <i class="fas fa-plus text-purple-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Quick Action</dt>
                        <dd>
                            <button @click="showAddRoleModal = true" class="text-sm gov-btn-primary">
                                Add Role
                            </button>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Roles Table -->
<div class="gov-card">
    <div class="gov-card-header">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-white">System Roles</h3>
            <div class="flex space-x-2">
                <button @click="showAddRoleModal = true" class="gov-btn-primary text-sm">
                    <i class="fas fa-plus mr-2"></i>Add Role
                </button>
                <button @click="exportRoles()" class="gov-btn-accent text-sm">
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
                           @input="searchRoles()"
                           placeholder="Search roles..." 
                           class="gov-form-input pl-10">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>

        <!-- Roles Table -->
        <div class="overflow-x-auto">
            <table class="gov-table">
                <thead>
                    <tr>
                        <th class="text-left">Role Name</th>
                        <th class="text-left">Description</th>
                        <th class="text-left">Permissions</th>
                        <th class="text-left">Created</th>
                        <th class="text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="role in filteredRoles" :key="role.role_id">
                        <tr>
                            <td>
                                <div class="flex items-center space-x-3">
                                    <div class="gov-seal w-8 h-8 text-xs">
                                        <i class="fas fa-user-tag"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="role.role_name"></p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm text-gray-900" x-text="role.role_description"></td>
                            <td>
                                <span class="gov-badge gov-badge-info" x-show="role.permissions">
                                    <i class="fas fa-key mr-1"></i>Configured
                                </span>
                                <span class="gov-badge gov-badge-secondary" x-show="!role.permissions">
                                    <i class="fas fa-minus mr-1"></i>None
                                </span>
                            </td>
                            <td class="text-sm text-gray-500" x-text="new Date(role.created_at).toLocaleDateString()"></td>
                            <td>
                                <div class="flex space-x-2">
                                    <button @click="editRole(role)" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="deleteRole(role)" class="text-red-600 hover:text-red-800">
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

<!-- Add Role Modal -->
<div x-show="showAddRoleModal" 
     x-transition
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Add New Role</h3>
            <form @submit.prevent="addRole()" class="mt-4 space-y-4">
                <div>
                    <label class="gov-form-label">Role Name</label>
                    <input type="text" x-model="newRole.role_name" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Description</label>
                    <textarea x-model="newRole.role_description" required class="gov-form-input" rows="3"></textarea>
                </div>
                <div>
                    <label class="gov-form-label">Permissions (JSON)</label>
                    <textarea x-model="newRole.permissions" class="gov-form-input" rows="4" 
                              placeholder='{"users": ["read", "write"], "inventory": ["read"]}'>
                    </textarea>
                    <p class="text-xs text-gray-500 mt-1">Optional: Enter permissions in JSON format</p>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showAddRoleModal = false" 
                            class="gov-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="gov-btn-primary">
                        Add Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Role Modal -->
<div x-show="showEditRoleModal" 
     x-transition
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Edit Role</h3>
            <form @submit.prevent="updateRole()" class="mt-4 space-y-4">
                <div>
                    <label class="gov-form-label">Role Name</label>
                    <input type="text" x-model="editRole.role_name" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Description</label>
                    <textarea x-model="editRole.role_description" required class="gov-form-input" rows="3"></textarea>
                </div>
                <div>
                    <label class="gov-form-label">Permissions (JSON)</label>
                    <textarea x-model="editRole.permissions" class="gov-form-input" rows="4" 
                              placeholder='{"users": ["read", "write"], "inventory": ["read"]}'>
                    </textarea>
                    <p class="text-xs text-gray-500 mt-1">Optional: Enter permissions in JSON format</p>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showEditRoleModal = false" 
                            class="gov-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="gov-btn-primary">
                        Update Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Role management data
    document.addEventListener('alpine:init', () => {
        Alpine.data('roleManagement', () => ({
            showAddRoleModal: false,
            showEditRoleModal: false,
            searchTerm: '',
            roleStats: {
                totalRoles: 0,
                rolesWithPermissions: 0
            },
            roles: [],
            loading: false,
            error: null,
            newRole: {
                role_name: '',
                role_description: '',
                permissions: ''
            },
            editRole: {
                role_id: '',
                role_name: '',
                role_description: '',
                permissions: ''
            },
            pagination: {
                currentPage: 1,
                totalPages: 1,
                total: 0,
                start: 0,
                end: 0
            },
            
            get filteredRoles() {
                let filtered = this.roles;
                
                if (this.searchTerm) {
                    filtered = filtered.filter(role => 
                        role.role_name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        role.role_description.toLowerCase().includes(this.searchTerm.toLowerCase())
                    );
                }
                
                return filtered;
            },
            
            async loadRoles() {
                this.loading = true;
                this.error = null;
                
                try {
                    const response = await fetch(`../controllers/RoleController.php?action=getAll&limit=20&offset=${(this.pagination.currentPage - 1) * 20}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.roles = result.data;
                        this.pagination.total = result.total;
                        this.pagination.totalPages = Math.ceil(result.total / 20);
                        this.pagination.start = (this.pagination.currentPage - 1) * 20 + 1;
                        this.pagination.end = Math.min(this.pagination.currentPage * 20, result.total);
                    } else {
                        this.error = result.message;
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.error = 'Failed to load roles';
                    this.showNotification('Failed to load roles', 'error');
                } finally {
                    this.loading = false;
                }
            },
            
            async loadRoleStats() {
                try {
                    const response = await fetch('../controllers/RoleController.php?action=stats');
                    const result = await response.json();
                    
                    if (result.success) {
                        this.roleStats = result.data;
                    }
                } catch (error) {
                    console.error('Failed to load role stats:', error);
                }
            },
            
            async addRole() {
                try {
                    const roleData = {
                        role_name: this.newRole.role_name,
                        role_description: this.newRole.role_description,
                        permissions: this.newRole.permissions
                    };
                    
                    const response = await fetch('../controllers/RoleController.php?action=create', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(roleData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.showNotification('Role added successfully', 'success');
                        this.showAddRoleModal = false;
                        this.resetNewRole();
                        await this.loadRoles();
                        await this.loadRoleStats();
                    } else {
                        let errorMessage = result.message || 'Failed to add role';
                        
                        if (result.errors) {
                            const errorMessages = Object.values(result.errors);
                            errorMessage = errorMessages.join(', ');
                            console.error('Validation errors:', result.errors);
                        }
                        
                        this.showNotification(errorMessage, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to add role', 'error');
                }
            },
            
            async editRole(role) {
                try {
                    const response = await fetch(`../controllers/RoleController.php?action=get&id=${role.role_id}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const roleData = result.data;
                        this.editRole = {
                            role_id: roleData.role_id,
                            role_name: roleData.role_name,
                            role_description: roleData.role_description,
                            permissions: roleData.permissions || ''
                        };
                        this.showEditRoleModal = true;
                    } else {
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to load role data', 'error');
                }
            },
            
            async updateRole() {
                try {
                    const roleData = {
                        role_name: this.editRole.role_name,
                        role_description: this.editRole.role_description,
                        permissions: this.editRole.permissions
                    };
                    
                    const response = await fetch(`../controllers/RoleController.php?action=update&id=${this.editRole.role_id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(roleData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.showNotification('Role updated successfully', 'success');
                        this.showEditRoleModal = false;
                        this.resetEditRole();
                        await this.loadRoles();
                        await this.loadRoleStats();
                    } else {
                        let errorMessage = result.message || 'Failed to update role';
                        
                        if (result.errors) {
                            const errorMessages = Object.values(result.errors);
                            errorMessage = errorMessages.join(', ');
                            console.error('Validation errors:', result.errors);
                        }
                        
                        this.showNotification(errorMessage, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to update role', 'error');
                }
            },
            
            async deleteRole(role) {
                if (this.confirmAction(`Are you sure you want to delete ${role.role_name}?`)) {
                    try {
                        const response = await fetch(`../controllers/RoleController.php?action=delete&id=${role.role_id}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            const index = this.roles.findIndex(r => r.role_id === role.role_id);
                            if (index > -1) {
                                this.roles.splice(index, 1);
                            }
                            this.showNotification('Role deleted successfully', 'success');
                            await this.loadRoleStats();
                        } else {
                            this.showNotification(result.message, 'error');
                        }
                    } catch (error) {
                        this.showNotification('Failed to delete role', 'error');
                    }
                }
            },
            
            exportRoles() {
                this.showNotification('Exporting roles...', 'info');
            },
            
            resetNewRole() {
                this.newRole = {
                    role_name: '',
                    role_description: '',
                    permissions: ''
                };
            },
            
            resetEditRole() {
                this.editRole = {
                    role_id: '',
                    role_name: '',
                    role_description: '',
                    permissions: ''
                };
            },
            
            async previousPage() {
                if (this.pagination.currentPage > 1) {
                    this.pagination.currentPage--;
                    await this.loadRoles();
                }
            },
            
            async nextPage() {
                if (this.pagination.currentPage < this.pagination.totalPages) {
                    this.pagination.currentPage++;
                    await this.loadRoles();
                }
            },
            
            searchRoles() {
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
                this.loadRoles();
                this.loadRoleStats();
            }
        }));
    });
</script>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
