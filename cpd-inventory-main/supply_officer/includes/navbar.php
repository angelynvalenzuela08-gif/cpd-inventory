<?php
/**
 * Supply Officer Navbar Component
 * CPD Inventory System
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
$page_title = isset($page_title) ? $page_title : 'Supply Officer Dashboard';

// Initialize Notification
require_once __DIR__ . '/../../models/Notification.php';
if (!isset($db)) {
    $database = new Database();
    $db = $database->getConnection();
}
$notifObj = new Notification($db);
$unread_count = $notifObj->countUnread($user['user_id']);
$notifications = $notifObj->getAll($user['user_id'], 5); // Get latest 5
?>

<!-- Supply Officer Top Navigation Bar -->
<header class="admin-navbar gov-header flex-shrink-0">
    <div class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center">
            <!-- Mobile Toggle -->
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-white mr-4">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <!-- Desktop Toggle (Collapsible) -->
            <button @click="toggleSidebar()" class="hidden lg:block text-white mr-4 focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <!-- Page Title Removed -->
        </div>
        
        <div class="flex items-center space-x-4">
            <!-- Notifications -->
            <div class="relative" x-data="{ showNotifications: false, unreadCount: <?php echo $unread_count; ?> }">
                <button @click="showNotifications = !showNotifications" class="text-white hover:text-gray-200 p-2 relative">
                    <i class="fas fa-bell text-xl"></i>
                    <span x-show="unreadCount > 0" x-text="unreadCount" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"></span>
                </button>
                
                <!-- Notification Dropdown -->
                <div x-show="showNotifications" @click.away="showNotifications = false" 
                     x-transition 
                     class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg z-50 border border-gray-100 overflow-hidden">
                    <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="text-sm font-semibold text-gray-700">Notifications</h3>
                        <button @click="markAllRead()" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Mark all read</button>
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        <?php if ($notifications->rowCount() > 0): ?>
                            <?php while ($notif = $notifications->fetch(PDO::FETCH_ASSOC)): ?>
                                <div class="px-4 py-3 hover:bg-gray-50 border-b border-gray-100 <?php echo $notif['is_read'] ? 'opacity-75' : 'bg-blue-50'; ?>">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 pt-1">
                                            <?php 
                                            $icon_color = 'text-blue-500';
                                            $icon_class = 'fa-info-circle';
                                            
                                            if ($notif['type'] == 'success') {
                                                $icon_color = 'text-green-500';
                                                $icon_class = 'fa-check-circle';
                                            } elseif ($notif['type'] == 'warning') {
                                                $icon_color = 'text-yellow-500';
                                                $icon_class = 'fa-exclamation-triangle';
                                            } elseif ($notif['type'] == 'error') {
                                                $icon_color = 'text-red-500';
                                                $icon_class = 'fa-times-circle';
                                            }
                                            ?>
                                            <i class="fas <?php echo $icon_class; ?> <?php echo $icon_color; ?>"></i>
                                        </div>
                                        <div class="ml-3 w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($notif['title']); ?></p>
                                            <p class="text-xs text-gray-500 mt-1"><?php echo htmlspecialchars($notif['message']); ?></p>
                                            <p class="text-xs text-gray-400 mt-1"><?php echo date('M j, g:i a', strtotime($notif['created_at'])); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="px-4 py-6 text-center text-gray-500 text-sm">
                                No notifications found.
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="px-4 py-2 border-t border-gray-100 bg-gray-50 text-center">
                        <a href="notifications.php" class="text-xs text-blue-600 hover:text-blue-800 font-medium">View all notifications</a>
                    </div>
                </div>

                <script>
                    function markAllRead() {
                        fetch('ajax_notifications.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                action: 'mark_all_read'
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload page to update UI or update Alpine state (simpler to reload for now)
                                window.location.reload();
                            }
                        });
                    }
                </script>
            </div>
            
            <!-- User Menu -->
            <div class="relative">
                <button @click="showUserMenu = !showUserMenu" class="text-white hover:text-gray-200 p-2 flex items-center justify-center">
                    <?php if (!empty($user['avatar']) && file_exists(__DIR__ . '/../../uploads/avatars/' . $user['avatar'])): ?>
                        <img src="../uploads/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" alt="User Avatar" class="h-8 w-8 rounded-full object-cover border-2 border-gray-200">
                    <?php else: ?>
                        <i class="fas fa-user-circle text-xl"></i>
                    <?php endif; ?>
                </button>
                <div x-show="showUserMenu" @click.away="showUserMenu = false" 
                     x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                    <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i>My Profile
                    </a>
                    <hr class="my-1 border-gray-200">
                    <a href="../logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
/* Admin Navbar Styles (reused for consistency) */
.admin-navbar {
    background: #ffffff !important; /* Force pure white and override gradients */
    background-image: none !important;
    background-color: #ffffff !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    border-bottom: 1px solid #f3f4f6 !important;
    height: 100px;
    position: relative;
    z-index: 40;
}

.admin-navbar .gov-header-title {
    color: #1f2937; /* Dark gray for contrast */
    font-weight: 700;
    font-size: 1.5rem;
    text-shadow: none;
}

.admin-navbar .text-white {
    color: #4b5563; /* Gray-600 for icons */
}

.admin-navbar .text-white:hover {
    color: #1f2937; /* Gray-800 on hover */
}

.admin-navbar .notification-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ffd700;
    color: #0038a8;
    border-radius: 50%;
    font-size: 0.625rem;
    font-weight: 700;
    min-width: 1.25rem;
    height: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--white);
}

.admin-navbar .user-menu-dropdown {
    background: var(--white);
    border-radius: 0.375rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    border: 1px solid var(--gray-200);
    min-width: 12rem;
}

.admin-navbar .user-menu-dropdown a {
    color: var(--gray-700);
    font-size: 0.875rem;
    font-weight: 500;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.admin-navbar .user-menu-dropdown a:hover {
    background-color: var(--gray-50);
    color: #0038a8;
}

.admin-navbar .user-menu-dropdown hr {
    border-color: var(--gray-200);
    margin: 0.25rem 0;
}

/* Responsive adjustments */
@media (max-width: 1024px) {
    .admin-navbar {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .admin-navbar .gov-header-title {
        font-size: 1.25rem;
    }
}
</style>