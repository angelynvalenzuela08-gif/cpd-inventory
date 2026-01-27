<?php
/**
 * Main Entry Point
 * CPD Inventory System
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Get current user data
$user = getCurrentUser();

// Role-based dashboard routing
$role_dashboard = [
    'System Administrator' => 'views/dashboard/admin.php',
    'Property Officer' => 'views/dashboard/property.php',
    'Supply Officer' => 'views/dashboard/supply.php',
    'BAC Chairman' => 'views/dashboard/bac.php',
    'Department Head' => 'views/dashboard/dept.php',
    'Budget Officer' => 'views/dashboard/budget.php'
];

$role_name = $user['role_name'];
$dashboard_file = $role_dashboard[$role_name] ?? 'views/dashboard/admin.php';

// Include the appropriate dashboard
if (file_exists(__DIR__ . '/' . $dashboard_file)) {
    include __DIR__ . '/' . $dashboard_file;
} else {
    // Fallback to main dashboard
    include __DIR__ . '/views/dashboard/main.php';
}
?>
