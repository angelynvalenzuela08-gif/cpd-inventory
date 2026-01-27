<?php
/**
 * Supply Officer Header Component
 * CPD Inventory System
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Initialize application
initializeApp();

// Check if user is logged in and is Supply Officer
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
if ($user['role_name'] !== 'Supply Officer') {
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
    <script>
        function adminDashboard() {
            return {
                showUserMenu: false,
                sidebarOpen: true,
                sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
                
                init() {
                    this.initializeDarkMode();
                },

                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
                },
                
                // Common methods for all admin pages
                getAlertIcon(type) {
                    const icons = {
                        'warning': 'fas fa-exclamation-triangle text-yellow-600',
                        'info': 'fas fa-info-circle text-blue-600',
                        'success': 'fas fa-check-circle text-green-600',
                        'error': 'fas fa-times-circle text-red-600'
                    };
                    return icons[type] || 'fas fa-info-circle text-gray-600';
                },
                
                getAlertClass(type) {
                    const classes = {
                        'warning': 'bg-yellow-50 border-yellow-200',
                        'info': 'bg-blue-50 border-blue-200',
                        'success': 'bg-green-50 border-green-200',
                        'error': 'bg-red-50 border-red-200'
                    };
                    return classes[type] || 'bg-gray-50 border-gray-200';
                },
                
                formatDate(date) {
                    return new Date(date).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                },
                
                formatTime(date) {
                    return new Date(date).toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },
                
                formatCurrency(amount) {
                    return new Intl.NumberFormat('en-PH', {
                        style: 'currency',
                        currency: 'PHP'
                    }).format(amount);
                },
                
                confirmAction(message) {
                    return confirm(message);
                },
                
                showNotification(message, type = 'info') {
                    // Simple notification system
                    const notification = document.createElement('div');
                    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                        type === 'success' ? 'bg-green-500' :
                        type === 'error' ? 'bg-red-500' :
                        type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
                    } text-white`;
                    notification.textContent = message;
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.remove();
                    }, 3000);
                },
                
                // Admin-specific methods
                exportData(data, filename) {
                    const csv = this.convertToCSV(data);
                    const blob = new Blob([csv], { type: 'text/csv' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    a.click();
                    window.URL.revokeObjectURL(url);
                },
                
                convertToCSV(data) {
                    const headers = Object.keys(data[0]);
                    const csvHeaders = headers.join(',');
                    const csvRows = data.map(row => 
                        headers.map(header => `"${row[header] || ''}"`).join(',')
                    );
                    return [csvHeaders, ...csvRows].join('\n');
                },
                
                printReport(elementId) {
                    const printContent = document.getElementById(elementId).innerHTML;
                    const originalContent = document.body.innerHTML;
                    document.body.innerHTML = printContent;
                    window.print();
                    document.body.innerHTML = originalContent;
                    location.reload();
                },
                
                toggleDarkMode() {
                    document.body.classList.toggle('dark');
                    localStorage.setItem('darkMode', document.body.classList.contains('dark'));
                },
                
                initializeDarkMode() {
                    const darkMode = localStorage.getItem('darkMode') === 'true';
                    if (darkMode) {
                        document.body.classList.add('dark');
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden" x-data="adminDashboard()">
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <!-- Main Content Area -->
    <div class="admin-main-content-container flex-1 flex flex-col overflow-hidden relative">
        <!-- Navbar -->
        <?php include __DIR__ . '/navbar.php'; ?>
        
        <!-- Main Content -->
        <main class="admin-content-area bg-gray-50 p-6 flex-1 overflow-x-hidden overflow-y-auto">