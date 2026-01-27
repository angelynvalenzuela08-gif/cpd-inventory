<?php
/**
 * Admin Header Component
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is admin
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'System Administrator') {
    redirect('../index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo SYSTEM_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/government-theme.css">
    <style>
        /* Main Layout Styles */
        /* Flexbox handles layout now */
        .admin-main-content-container {
            /* transition: margin-left 0.3s ease-in-out; */
            background-color: #f9fafb;
        }
        
        /* Sidebar transition fix */
        .gov-sidebar {
            transition: width 0.3s ease-in-out, min-width 0.3s ease-in-out;
        }
        
        .admin-content-area {
            /* height: calc(100vh - 100px); */
            /* overflow-y: auto; */
            /* overflow-x: hidden; */
        }
        
        .admin-content-area::-webkit-scrollbar {
            width: 8px;
        }
        
        .admin-content-area::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .admin-content-area::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        
        .admin-content-area::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .admin-main-content-container {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden" x-data="adminDashboard()">
    <!-- Admin Sidebar will be included here -->
    <?php include __DIR__ . '/admin_sidebar.php'; ?>
    
    <!-- Main Content Area -->
    <div class="admin-main-content-container flex-1 flex flex-col overflow-hidden relative">
        <!-- Admin Navbar will be included here -->
        <?php include __DIR__ . '/admin_navbar.php'; ?>
        
        <!-- Main Content -->
        <main class="admin-content-area bg-gray-50 p-6 flex-1 overflow-x-hidden overflow-y-auto">
