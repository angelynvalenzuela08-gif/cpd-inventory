<?php
/**
 * Admin Sidebar Component
 * CPD Inventory System
 */

// Check if user is logged in and is admin
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'System Administrator') {
    redirect('../index.php');
}
?>

<!-- Government Sidebar -->
<aside class="admin-sidebar-container gov-sidebar flex-shrink-0 transition-all duration-300 ease-in-out" 
       :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', sidebarCollapsed ? 'w-20' : 'w-64']">
    <div class="gov-sidebar-header flex-shrink-0 relative bg-white border-b border-gray-100">
        <div class="flex items-center justify-center mb-1" :class="sidebarCollapsed ? 'flex-col' : ''">
            <img src="../uploads/images/cpd-logo.png" alt="CPD Logo" class="h-16 w-auto object-contain transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 mb-2 h-10 w-10' : 'mr-3'">
            <h2 class="gov-sidebar-title m-0 transition-opacity duration-300" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"><?php echo SYSTEM_NAME; ?></h2>
        </div>
    </div>
    
    <nav class="admin-sidebar-content gov-sidebar-menu">
        <div class="gov-sidebar-section transition-opacity duration-300" x-show="!sidebarCollapsed">System Administrator</div>
        <div class="gov-sidebar-section text-center" x-show="sidebarCollapsed" title="System Administrator">
            <i class="fas fa-ellipsis-h"></i>
        </div>
        
        <a href="dashboard.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Dashboard Overview' : ''">
            <i class="fas fa-tachometer-alt w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Dashboard Overview</span>
        </a>
        <a href="admin_users.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'User Management' : ''">
            <i class="fas fa-users w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">User Management</span>
        </a>
        <a href="admin_inventory.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_inventory.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Inventory Management' : ''">
            <i class="fas fa-boxes w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Inventory Management</span>
        </a>
        <a href="admin_procurement.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_procurement.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Procurement' : ''">
            <i class="fas fa-shopping-cart w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Procurement</span>
        </a>
        
        <div class="gov-sidebar-section mt-4 transition-opacity duration-300" x-show="!sidebarCollapsed">System</div>
        <div class="gov-sidebar-section mt-4 text-center" x-show="sidebarCollapsed" title="System">
            <i class="fas fa-ellipsis-h"></i>
        </div>
        
        <a href="admin_rfq.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_rfq.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'RFQ Management' : ''">
            <i class="fas fa-file-invoice w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">RFQ Management</span>
        </a>
        <a href="admin_suppliers.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_suppliers.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Suppliers' : ''">
            <i class="fas fa-building w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Suppliers</span>
        </a>
        <a href="admin_reports.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_reports.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Reports & Analytics' : ''">
            <i class="fas fa-chart-bar w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Reports & Analytics</span>
        </a>
        
        <div class="gov-sidebar-section mt-4 transition-opacity duration-300" x-show="!sidebarCollapsed">Administration</div>
        <div class="gov-sidebar-section mt-4 text-center" x-show="sidebarCollapsed" title="Administration">
            <i class="fas fa-ellipsis-h"></i>
        </div>
        
        <a href="admin_audit.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_audit.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Audit Trail' : ''">
            <i class="fas fa-history w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Audit Trail</span>
        </a>
        <a href="admin_settings.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_settings.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Settings' : ''">
            <i class="fas fa-cog w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Settings</span>
        </a>
        <a href="notifications.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Notifications' : ''">
            <i class="fas fa-bell w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Notifications</span>
        </a>
        
        <a href="admin_help_support.php" class="admin-sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_help_support.php' ? 'active' : ''; ?>" :title="sidebarCollapsed ? 'Help & Support' : ''">
            <i class="fas fa-question-circle w-5 transition-all duration-300" :class="sidebarCollapsed ? 'mr-0 text-xl' : 'mr-3'"></i>
            <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Help & Support</span>
        </a>
        
        <!-- Add extra space for scrolling -->
        <div class="h-20"></div>
    </nav>
</aside>

<style>
/* Admin Sidebar Styles */
.admin-sidebar-container {
    /* height: 100vh; */ /* Let flex container handle height */
    /* position: fixed; */ /* Removed to fix margin sync issue */
    /* left: 0; */
    /* top: 0; */
    z-index: 50;
    display: flex;
    flex-direction: column;
    background-color: #0038a8;
    border-right: none !important; /* Force no border to blend with navbar */
    box-shadow: none !important; /* Remove shadow that falls on navbar */
}

.gov-sidebar-header {
    height: 100px; /* Match navbar height */
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: #ffffff !important; /* Force pure white */
    background-image: none !important; /* Remove any inherited gradient */
    background-color: #ffffff !important;
    border-bottom: 1px solid #f3f4f6 !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); /* Match navbar shadow */
    z-index: 41; /* Ensure it stays on top */
}

.gov-sidebar-title {
    color: #1f2937 !important; /* Dark gray for title */
    text-shadow: none !important;
}

.gov-sidebar-subtitle {
    color: #4b5563 !important; /* Gray-600 for subtitle */
}

.admin-sidebar-content {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding-top: 0;
    padding-bottom: 0;
    margin-top: 0;
}

.admin-sidebar-content::-webkit-scrollbar {
    width: 6px;
}

.admin-sidebar-content::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.admin-sidebar-content::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 3px;
}

.admin-sidebar-content::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

/* Ensure perfect alignment with navbar */
.admin-sidebar-item {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem; /* Match navbar py-4 */
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    transition: all 0.2s ease;
    border-left: 4px solid transparent;
    font-weight: 500;
    font-size: 0.875rem;
    line-height: 1.25rem;
    min-height: 72px; /* Match navbar py-4 + text height */
}

.admin-sidebar-item:hover {
    background-color: rgba(255, 255, 255, 0.1);
    color: var(--white);
    border-left-color: #ffd700;
}

.admin-sidebar-item.active {
    background-color: rgba(255, 255, 255, 0.15);
    color: var(--white);
    border-left-color: #ffd700;
    font-weight: 600;
}

.admin-sidebar-item i {
    width: 1.25rem;
    text-align: center;
}

.gov-sidebar-section {
    padding: 0.25rem 1.5rem 0.25rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #ffd700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    line-height: 1rem;
    margin-top: 0;
}

.gov-sidebar-title {
    color: var(--white);
    font-weight: 700;
    font-size: 1.25rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    margin: 0;
    text-align: left;
}

.gov-sidebar-subtitle {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.875rem;
    font-weight: 400;
    margin: 0;
    text-align: center;
}

/* Responsive adjustments */
@media (max-width: 1024px) {
    .admin-sidebar-container {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar-container.open {
        transform: translateX(0);
    }
}
</style>
