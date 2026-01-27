<?php
/**
 * Admin Navbar Component
 * CPD Inventory System
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

$user = getCurrentUser();
$page_title = isset($page_title) ? $page_title : 'Administrator Dashboard';
?>

<!-- Admin Top Navigation Bar -->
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
            
            <h1 class="gov-header-title"><?php echo $page_title; ?></h1>
        </div>
        
        <div class="flex items-center space-x-4">
            <!-- Notifications -->
            <div class="relative" x-data="{ showNotifications: false }">
                <?php
                // Get unread notification count and recent notifications
                require_once '../models/Notification.php';
                $database = new Database();
                $db = $database->getConnection();
                if ($db) {
                    $notification = new Notification($db);
                    $unread_count = $notification->countUnread($user['user_id']);
                    $recent_notifications = $notification->getRecentNotifications($user['user_id'], 5);
                } else {
                    $unread_count = 0;
                    $recent_notifications = [];
                }
                ?>
                <button @click="showNotifications = !showNotifications" class="text-white hover:text-gray-200 p-2 relative">
                    <i class="fas fa-bell text-xl"></i>
                    <?php if ($unread_count > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </button>
                
                <!-- Notification Preview Dropdown -->
                <div x-show="showNotifications" 
                     @click.away="showNotifications = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 transform scale-100"
                     x-transition:leave-end="opacity-0 transform scale-95"
                     class="absolute right-0 mt-2 w-96 bg-white rounded-md shadow-lg z-50 max-h-96 overflow-hidden">
                    
                    <!-- Header -->
                    <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                        <a href="notifications.php" class="text-xs text-blue-600 hover:text-blue-800">View All</a>
                    </div>
                    
                    <!-- Notifications List -->
                    <div class="max-h-80 overflow-y-auto">
                        <?php if (!empty($recent_notifications)): ?>
                            <?php foreach ($recent_notifications as $notif): ?>
                                <div class="notification-item px-4 py-3 hover:bg-gray-50 border-b border-gray-100 cursor-pointer <?php echo $notif['is_read'] ? 'bg-gray-50' : 'bg-white'; ?>"
                                     onclick="handleNotificationClick(<?php echo $notif['notification_id']; ?>, '<?php echo htmlspecialchars($notif['link']); ?>')">
                                    <div class="flex items-start space-x-3">
                                        <!-- Unread Indicator -->
                                        <?php if (!$notif['is_read']): ?>
                                            <div class="flex-shrink-0 mt-1">
                                                <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex-shrink-0 mt-1">
                                                <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Content -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-medium text-gray-900 <?php echo $notif['is_read'] ? 'font-normal' : ''; ?>">
                                                    <?php echo htmlspecialchars($notif['title']); ?>
                                                </p>
                                                <button onclick="event.stopPropagation(); markAsRead(<?php echo $notif['notification_id']; ?>)" 
                                                        class="text-gray-400 hover:text-gray-600 ml-2">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">
                                                <?php echo htmlspecialchars(substr($notif['message'], 0, 80)) . (strlen($notif['message']) > 80 ? '...' : ''); ?>
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <?php echo timeAgo($notif['created_at']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="px-4 py-6 text-center text-gray-500">
                                <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                <p class="text-sm">No notifications yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-4 py-2 border-t border-gray-200 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <a href="notifications.php?action=mark_all_read" class="text-xs text-blue-600 hover:text-blue-800">
                                Mark all as read
                            </a>
                            <a href="notifications.php" class="text-xs text-gray-600 hover:text-gray-800">
                                Manage notifications
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- User Menu -->
            <div class="relative">
                <button @click="showUserMenu = !showUserMenu" class="text-white hover:text-gray-200 p-2">
                    <i class="fas fa-user-circle text-xl"></i>
                </button>
                <div x-show="showUserMenu" @click.away="showUserMenu = false" 
                     x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                    <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i>Profile
                    </a>
                    <a href="admin_settings.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-cog mr-2"></i>Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Notification JavaScript -->
<script>
// Time ago function
function timeAgo($datetime) {
    const time = Date.parse($datetime);
    const now = new Date();
    const diff = Math.floor((now - time) / 1000);
    
    if (diff < 60) return 'Just now';
    if (diff < 3600) return Math.floor(diff / 60) + ' minutes ago';
    if (diff < 86400) return Math.floor(diff / 3600) + ' hours ago';
    if (diff < 604800) return Math.floor(diff / 86400) + ' days ago';
    return new Date(time).toLocaleDateString();
}

// Handle notification click
function handleNotificationClick(notificationId, link) {
    // Mark as read
    markAsRead(notificationId);
    
    // Redirect to link if provided
    if (link && link !== '#') {
        window.location.href = link;
    }
}

// Mark notification as read
function markAsRead(notificationId) {
    fetch('ajax_notifications.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'mark_read',
            id: notificationId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update UI
            const notificationItem = document.querySelector(`[onclick*="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.classList.remove('bg-white');
                notificationItem.classList.add('bg-gray-50');
                
                // Update unread indicator
                const indicator = notificationItem.querySelector('.bg-blue-600');
                if (indicator) {
                    indicator.classList.remove('bg-blue-600');
                    indicator.classList.add('bg-gray-300');
                }
                
                // Update font weight
                const title = notificationItem.querySelector('.font-medium');
                if (title) {
                    title.classList.remove('font-medium');
                    title.classList.add('font-normal');
                }
            }
            
            // Update unread count
            updateUnreadCount();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update unread count
function updateUnreadCount() {
    fetch('ajax_notifications.php?action=get_count')
    .then(response => response.json())
    .then(data => {
        const badge = document.querySelector('.bg-red-500');
        if (badge) {
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>

<style>
/* Admin Navbar Styles */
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
