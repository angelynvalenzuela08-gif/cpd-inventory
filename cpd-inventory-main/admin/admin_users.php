<?php
/**
 * Admin Users Management
 * CPD Inventory System
 */

$page_title = 'User Management';
require_once __DIR__ . '/includes/admin_header.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/RoleController.php';
require_once __DIR__ . '/../controllers/DepartmentController.php';
?>

<div x-data="userManagement" x-init="init()">

<!-- Tab Navigation -->
<div class="border-b border-gray-200 mb-8">
    <nav class="-mb-px flex space-x-8">
        <button @click="activeTab = 'users'" 
                :class="activeTab === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
            <i class="fas fa-users mr-2"></i>Users
        </button>
        <button @click="activeTab = 'roles'" 
                :class="activeTab === 'roles' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
            <i class="fas fa-user-tag mr-2"></i>Roles
        </button>
        <button @click="activeTab = 'departments'" 
                :class="activeTab === 'departments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
            <i class="fas fa-building mr-2"></i>Departments
        </button>
    </nav>
</div>

<!-- Users Tab Content -->
<div x-show="activeTab === 'users'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
<!-- Users Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="userStats.totalUsers"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Users -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                    <i class="fas fa-user-check text-green-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Active Users</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="userStats.activeUsers"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Inactive Users -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                    <i class="fas fa-user-times text-red-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Inactive Users</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="userStats.inactiveUsers"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- New Users This Month -->
    <div class="gov-card">
        <div class="gov-card-body">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                    <i class="fas fa-user-plus text-purple-600 text-xl"></i>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">New This Month</dt>
                        <dd class="text-lg font-semibold text-gray-900" x-text="userStats.newUsers"></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="gov-card">
    <div class="gov-card-header">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-white">System Users</h3>
            <div class="flex space-x-2">
                <button @click="showAddUserModal = true" class="gov-btn-primary text-sm">
                    <i class="fas fa-plus mr-2"></i>Add User
                </button>
                <button @click="exportUsers()" class="gov-btn-accent text-sm">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>
    <div class="gov-card-body">
        <!-- Search and Filter -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-4 space-y-2 md:space-y-0">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           x-model="searchTerm" 
                           @input="filterUsers()"
                           placeholder="Search users..." 
                           class="gov-form-input pl-10">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <div class="flex space-x-2">
                <select x-model="filterRole" @change="filterUsers()" class="gov-form-select w-40">
                    <option value="">All Roles</option>
                    <option value="System Administrator">System Administrator</option>
                    <option value="Property Officer">Property Officer</option>
                    <option value="Supply Officer">Supply Officer</option>
                    <option value="BAC Chairman">BAC Chairman</option>
                    <option value="Department Head">Department Head</option>
                    <option value="Budget Officer">Budget Officer</option>
                </select>
                <select x-model="filterStatus" @change="filterUsers()" class="gov-form-select w-32">
                    <option value="">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>

        <!-- Users Table -->
        <div class="overflow-x-auto">
            <table class="gov-table">
                <thead>
                    <tr>
                        <th class="text-left">User</th>
                        <th class="text-left">Role</th>
                        <th class="text-left">Department</th>
                        <th class="text-left">Status</th>
                        <th class="text-left">Last Login</th>
                        <th class="text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="user in filteredUsers" :key="user.id">
                        <tr>
                            <td>
                                <div class="flex items-center space-x-3">
                                    <div class="gov-seal w-8 h-8 text-xs">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="user.name"></p>
                                        <p class="text-xs text-gray-500" x-text="user.email"></p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="gov-badge gov-badge-primary" x-text="user.role"></span>
                            </td>
                            <td class="text-sm text-gray-900" x-text="user.department"></td>
                            <td>
                                <span class="gov-badge" 
                                      :class="user.status === 'Active' ? 'gov-badge-success' : 'gov-badge-danger'"
                                      x-text="user.status"></span>
                            </td>
                            <td class="text-sm text-gray-500" x-text="user.lastLogin"></td>
                            <td>
                                <div class="flex space-x-2">
                                    <button @click="editUser(user)" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="toggleUserStatus(user)" 
                                            :class="user.status === 'Active' ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800'">
                                        <i :class="user.status === 'Active' ? 'fas fa-ban' : 'fas fa-check'"></i>
                                    </button>
                                    <button @click="deleteUser(user)" class="text-red-600 hover:text-red-800">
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

<!-- Add User Modal -->
<div x-show="showAddUserModal" 
     x-transition
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Add New User</h3>
            <form @submit.prevent="addUser()" class="mt-4 space-y-4">
                <div>
                    <label class="gov-form-label">Full Name</label>
                    <input type="text" x-model="newUser.name" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Email</label>
                    <input type="email" x-model="newUser.email" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Username</label>
                    <input type="text" x-model="newUser.username" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Password</label>
                    <input type="password" x-model="newUser.password" required class="gov-form-input">
                    <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters with uppercase, lowercase, and numbers</p>
                </div>
                <div>
                    <label class="gov-form-label">Confirm Password</label>
                    <input type="password" x-model="newUser.confirmPassword" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Role</label>
                    <select x-model="newUser.role" required class="gov-form-select">
                        <option value="">Select Role</option>
                        <option value="System Administrator">System Administrator</option>
                        <option value="Property Officer">Property Officer</option>
                        <option value="Supply Officer">Supply Officer</option>
                        <option value="BAC Chairman">BAC Chairman</option>
                        <option value="Department Head">Department Head</option>
                        <option value="Budget Officer">Budget Officer</option>
                    </select>
                </div>
                <div>
                    <label class="gov-form-label">Department</label>
                    <select x-model="newUser.department" required class="gov-form-select">
                        <option value="">Select Department</option>
                        <option value="IT">Information Technology</option>
                        <option value="ADMIN">Administrative Office</option>
                        <option value="FINANCE">Finance Department</option>
                        <option value="HR">Human Resources</option>
                        <option value="PROCUR">Procurement Office</option>
                        <option value="GENSERV">General Services</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showAddUserModal = false" 
                            class="gov-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="gov-btn-primary">
                        Add User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div x-show="showEditUserModal" 
     x-transition
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Edit User</h3>
            <form @submit.prevent="updateUser()" class="mt-4 space-y-4">
                <div>
                    <label class="gov-form-label">Full Name</label>
                    <input type="text" x-model="editUser.name" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Email</label>
                    <input type="email" x-model="editUser.email" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Username</label>
                    <input type="text" x-model="editUser.username" required class="gov-form-input">
                </div>
                <div>
                    <label class="gov-form-label">Role</label>
                    <select x-model="editUser.role" required class="gov-form-select">
                        <option value="">Select Role</option>
                        <option value="System Administrator">System Administrator</option>
                        <option value="Property Officer">Property Officer</option>
                        <option value="Supply Officer">Supply Officer</option>
                        <option value="BAC Chairman">BAC Chairman</option>
                        <option value="Department Head">Department Head</option>
                        <option value="Budget Officer">Budget Officer</option>
                    </select>
                </div>
                <div>
                    <label class="gov-form-label">Department</label>
                    <select x-model="editUser.department" required class="gov-form-select">
                        <option value="">Select Department</option>
                        <option value="IT">Information Technology</option>
                        <option value="ADMIN">Administrative Office</option>
                        <option value="FINANCE">Finance Department</option>
                        <option value="HR">Human Resources</option>
                        <option value="PROCUR">Procurement Office</option>
                        <option value="GENSERV">General Services</option>
                    </select>
                </div>
                <div>
                    <label class="gov-form-label">Status</label>
                    <select x-model="editUser.is_active" required class="gov-form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showEditUserModal = false" 
                            class="gov-btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="gov-btn-primary">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- End Users Tab Content -->
</div>

<!-- Roles Tab Content -->
<div x-show="activeTab === 'roles'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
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
                               x-model="roleSearchTerm" 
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
        </div>
    </div>
</div>

<!-- Departments Tab Content -->
<div x-show="activeTab === 'departments'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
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
                               x-model="departmentSearchTerm" 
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
        </div>
    </div>
</div>

<!-- Role Management Modals -->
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

<!-- Department Management Modals -->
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
    // User management data
    document.addEventListener('alpine:init', () => {
        Alpine.data('userManagement', () => ({
            showAddUserModal: false,
            showEditUserModal: false,
            editingUser: null,
            searchTerm: '',
            filterRole: '',
            filterStatus: '',
            userStats: {
                totalUsers: 0,
                activeUsers: 0,
                inactiveUsers: 0,
                newUsers: 0
            },
            users: [],
            loading: false,
            error: null,
            newUser: {
                name: '',
                email: '',
                username: '',
                password: '',
                confirmPassword: '',
                role: '',
                department: ''
            },
            editUser: {
                id: '',
                name: '',
                email: '',
                username: '',
                role: '',
                department: '',
                is_active: 1
            },
            pagination: {
                currentPage: 1,
                totalPages: 1,
                total: 0,
                start: 0,
                end: 0
            },
            
            // Tab management
            activeTab: 'users',
            
            // Role management data
            showAddRoleModal: false,
            showEditRoleModal: false,
            roleSearchTerm: '',
            roleStats: {
                totalRoles: 0,
                rolesWithPermissions: 0
            },
            roles: [],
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
            
            // Department management data
            showAddDepartmentModal: false,
            showEditDepartmentModal: false,
            departmentSearchTerm: '',
            departmentStats: {
                totalDepartments: 0,
                departmentsWithHead: 0,
                departmentsWithEmail: 0
            },
            departments: [],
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
            
            get filteredRoles() {
                let filtered = this.roles;
                
                if (this.roleSearchTerm) {
                    filtered = filtered.filter(role => 
                        role.role_name.toLowerCase().includes(this.roleSearchTerm.toLowerCase()) ||
                        role.role_description.toLowerCase().includes(this.roleSearchTerm.toLowerCase())
                    );
                }
                
                return filtered;
            },
            
            get filteredDepartments() {
                let filtered = this.departments;
                
                if (this.departmentSearchTerm) {
                    filtered = filtered.filter(dept => 
                        dept.department_name.toLowerCase().includes(this.departmentSearchTerm.toLowerCase()) ||
                        dept.department_code.toLowerCase().includes(this.departmentSearchTerm.toLowerCase()) ||
                        (dept.department_head && dept.department_head.toLowerCase().includes(this.departmentSearchTerm.toLowerCase())) ||
                        (dept.email && dept.email.toLowerCase().includes(this.departmentSearchTerm.toLowerCase()))
                    );
                }
                
                return filtered;
            },
            
            get filteredUsers() {
                let filtered = this.users;
                
                if (this.searchTerm) {
                    filtered = filtered.filter(user => 
                        user.name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        user.email.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                        user.username.toLowerCase().includes(this.searchTerm.toLowerCase())
                    );
                }
                
                if (this.filterRole) {
                    filtered = filtered.filter(user => user.role === this.filterRole);
                }
                
                if (this.filterStatus) {
                    filtered = filtered.filter(user => user.status === this.filterStatus);
                }
                
                return filtered;
            },
            
            filterUsers() {
                // Filter logic is handled by computed property
            },
            
            async loadUsers() {
                this.loading = true;
                this.error = null;
                
                try {
                    const response = await fetch(`../controllers/UserController.php?action=getAll&limit=20&offset=${(this.pagination.currentPage - 1) * 20}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const mappedUsers = result.data.map(user => ({
                            id: user.user_id,
                            name: user.full_name,
                            email: user.email,
                            username: user.username,
                            role: user.role_name,
                            department: user.department_name || 'N/A',
                            status: user.is_active == 1 ? 'Active' : 'Inactive',
                            lastLogin: user.last_login ? new Date(user.last_login).toLocaleString() : 'Never'
                        }));
                        
                        // Use splice to maintain reactivity
                        this.users.splice(0, this.users.length, ...mappedUsers);
                        
                        this.pagination.total = result.total;
                        this.pagination.totalPages = Math.ceil(result.total / 20);
                        this.pagination.start = (this.pagination.currentPage - 1) * 20 + 1;
                        this.pagination.end = Math.min(this.pagination.currentPage * 20, result.total);
                    } else {
                        this.error = result.message;
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.error = 'Failed to load users';
                    this.showNotification('Failed to load users', 'error');
                } finally {
                    this.loading = false;
                }
            },
            
            async loadUserStats() {
                try {
                    const response = await fetch('../controllers/UserController.php?action=stats');
                    const result = await response.json();
                    
                    if (result.success) {
                        this.userStats = result.data;
                    }
                } catch (error) {
                    console.error('Failed to load user stats:', error);
                }
            },
            
            async addUser() {
                try {
                    // Frontend validation
                    if (!this.newUser.password) {
                        this.showNotification('Password is required', 'error');
                        return;
                    }
                    
                    if (this.newUser.password.length < 8) {
                        this.showNotification('Password must be at least 8 characters', 'error');
                        return;
                    }
                    
                    if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(this.newUser.password)) {
                        this.showNotification('Password must contain uppercase, lowercase, and numbers', 'error');
                        return;
                    }
                    
                    if (this.newUser.password !== this.newUser.confirmPassword) {
                        this.showNotification('Passwords do not match', 'error');
                        return;
                    }
                    
                    const userData = {
                        username: this.newUser.username,
                        password: this.newUser.password,
                        confirm_password: this.newUser.confirmPassword,
                        email: this.newUser.email,
                        full_name: this.newUser.name,
                        role_id: this.getRoleIdByName(this.newUser.role),
                        department_id: this.getDepartmentIdByName(this.newUser.department),
                        is_active: 1
                    };
                    
                    console.log('Sending user data:', userData); // Debug log
                    
                    const response = await fetch('../controllers/UserController.php?action=create', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(userData)
                    });
                    
                    const result = await response.json();
                    
                    console.log('Server response:', result); // Debug log
                    
                    if (result.success) {
                        this.showNotification('User added successfully', 'success');
                        this.showAddUserModal = false;
                        this.resetNewUser();
                        await this.loadUsers();
                        await this.loadUserStats();
                        // Force DOM update
                        await this.$nextTick();
                    } else {
                        let errorMessage = result.message || 'Failed to add user';
                        
                        // Show specific validation errors
                        if (result.errors) {
                            const errorMessages = Object.values(result.errors);
                            errorMessage = errorMessages.join(', ');
                            console.error('Validation errors:', result.errors);
                        }
                        
                        this.showNotification(errorMessage, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to add user', 'error');
                }
            },
            
            async editUser(user) {
                try {
                    const response = await fetch(`../controllers/UserController.php?action=get&id=${user.id}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const userData = result.data;
                        this.editUser = {
                            id: userData.user_id,
                            name: userData.full_name,
                            email: userData.email,
                            username: userData.username,
                            role: userData.role_name,
                            department: userData.department_name || 'IT',
                            is_active: userData.is_active
                        };
                        this.showEditUserModal = true;
                    } else {
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to load user data', 'error');
                }
            },
            
            async updateUser() {
                try {
                    const userData = {
                        username: this.editUser.username,
                        email: this.editUser.email,
                        full_name: this.editUser.name,
                        role_id: this.getRoleIdByName(this.editUser.role),
                        department_id: this.getDepartmentIdByName(this.editUser.department),
                        is_active: this.editUser.is_active
                    };
                    
                    const response = await fetch(`../controllers/UserController.php?action=update&id=${this.editUser.id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(userData)
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.showNotification('User updated successfully', 'success');
                        this.showEditUserModal = false;
                        this.resetEditUser();
                        await this.loadUsers();
                        await this.loadUserStats();
                    } else {
                        this.showNotification(result.message || 'Failed to update user', 'error');
                        if (result.errors) {
                            console.error('Validation errors:', result.errors);
                        }
                    }
                } catch (error) {
                    this.showNotification('Failed to update user', 'error');
                }
            },
            
            async toggleUserStatus(user) {
                const action = user.status === 'Active' ? 'deactivate' : 'activate';
                if (this.confirmAction(`Are you sure you want to ${action} ${user.name}?`)) {
                    try {
                        const response = await fetch(`../controllers/UserController.php?action=toggleStatus&id=${user.id}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            user.status = result.new_status == 1 ? 'Active' : 'Inactive';
                            this.showNotification(`User ${action}d successfully`, 'success');
                            await this.loadUserStats();
                        } else {
                            this.showNotification(result.message, 'error');
                        }
                    } catch (error) {
                        this.showNotification(`Failed to ${action} user`, 'error');
                    }
                }
            },
            
            async deleteUser(user) {
                if (this.confirmAction(`Are you sure you want to delete ${user.name}?`)) {
                    try {
                        const response = await fetch(`../controllers/UserController.php?action=delete&id=${user.id}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            const index = this.users.findIndex(u => u.id === user.id);
                            if (index > -1) {
                                this.users.splice(index, 1);
                            }
                            this.showNotification('User deleted successfully', 'success');
                            await this.loadUserStats();
                        } else {
                            this.showNotification(result.message, 'error');
                        }
                    } catch (error) {
                        this.showNotification('Failed to delete user', 'error');
                    }
                }
            },
            
            getRoleIdByName(roleName) {
                const roleMap = {
                    'System Administrator': 1,
                    'Property Officer': 2,
                    'Supply Officer': 3,
                    'BAC Chairman': 4,
                    'Department Head': 5,
                    'Budget Officer': 6
                };
                return roleMap[roleName] || 1;
            },
            
            getDepartmentIdByName(departmentName) {
                const deptMap = {
                    'IT': 1,
                    'ADMIN': 2,
                    'FINANCE': 3,
                    'HR': 4,
                    'PROCUR': 5,
                    'GENSERV': 6
                };
                return deptMap[departmentName] || 1;
            },
            
            exportUsers() {
                // Export logic here
                this.showNotification('Exporting users...', 'info');
            },
            
            // Helper functions
            showNotification(message, type = 'info') {
                // Create notification element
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
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 5000);
            },
            
            confirmAction(message) {
                return confirm(message);
            },
            
            resetNewUser() {
                this.newUser = {
                    name: '',
                    email: '',
                    username: '',
                    password: '',
                    confirmPassword: '',
                    role: '',
                    department: ''
                };
            },
            
            resetEditUser() {
                this.editUser = {
                    id: '',
                    name: '',
                    email: '',
                    username: '',
                    role: '',
                    department: '',
                    is_active: 1
                };
            },
            
            // Role Management Methods
            async loadRoles() {
                try {
                    const response = await fetch('../controllers/RoleController.php?action=getAll');
                    const result = await response.json();
                    
                    if (result.success) {
                        // Use splice to maintain reactivity
                        this.roles.splice(0, this.roles.length, ...result.data);
                    } else {
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to load roles', 'error');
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
                    // Validate permissions JSON if provided
                    let permissions = this.newRole.permissions;
                    if (permissions && permissions.trim() !== '') {
                        try {
                            // Try to parse JSON to validate it
                            JSON.parse(permissions);
                        } catch (e) {
                            this.showNotification('Invalid JSON format in permissions field', 'error');
                            return;
                        }
                    } else {
                        permissions = null; // Set to null if empty
                    }
                    
                    const roleData = {
                        role_name: this.newRole.role_name,
                        role_description: this.newRole.role_description,
                        permissions: permissions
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
                        // Force DOM update
                        await this.$nextTick();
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
                    // Validate permissions JSON if provided
                    let permissions = this.editRole.permissions;
                    if (permissions && permissions.trim() !== '') {
                        try {
                            // Try to parse JSON to validate it
                            JSON.parse(permissions);
                        } catch (e) {
                            this.showNotification('Invalid JSON format in permissions field', 'error');
                            return;
                        }
                    } else {
                        permissions = null; // Set to null if empty
                    }
                    
                    const roleData = {
                        role_name: this.editRole.role_name,
                        role_description: this.editRole.role_description,
                        permissions: permissions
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
                        // Force DOM update
                        await this.$nextTick();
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
            
            // Department Management Methods
            async loadDepartments() {
                try {
                    const response = await fetch('../controllers/DepartmentController.php?action=getAll');
                    const result = await response.json();
                    
                    if (result.success) {
                        // Use splice to maintain reactivity
                        this.departments.splice(0, this.departments.length, ...result.data);
                    } else {
                        this.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    this.showNotification('Failed to load departments', 'error');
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
                        // Force DOM update
                        await this.$nextTick();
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
                        // Force DOM update
                        await this.$nextTick();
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
            
            // Reset methods for roles and departments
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
            
            // Export methods
            exportRoles() {
                this.showNotification('Exporting roles...', 'info');
            },
            
            exportDepartments() {
                this.showNotification('Exporting departments...', 'info');
            },
            
            searchRoles() {
                // Search logic is handled by computed property
            },
            
            searchDepartments() {
                // Search logic is handled by computed property
            },
            
            async previousPage() {
                if (this.pagination.currentPage > 1) {
                    this.pagination.currentPage--;
                    await this.loadUsers();
                }
            },
            
            async nextPage() {
                if (this.pagination.currentPage < this.pagination.totalPages) {
                    this.pagination.currentPage++;
                    await this.loadUsers();
                }
            },
            
            // Initialize data on page load
            init() {
                this.loadUsers();
                this.loadUserStats();
                this.loadRoles();
                this.loadRoleStats();
                this.loadDepartments();
                this.loadDepartmentStats();
            }
        }));
    });
    
    // Initialize data when page loads
    document.addEventListener('DOMContentLoaded', () => {
        // Data will be initialized automatically by Alpine.js
    });
</script>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
