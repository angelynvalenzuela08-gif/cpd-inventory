<?php
/**
 * Notifications Page
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Notification.php';

// Initialize application
initializeApp();

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Get current user
$user = getCurrentUser();

// Check if user is Supply Officer
if ($user['role_name'] !== 'Supply Officer') {
    redirect('../index.php');
}

// Initialize DB and Notification
$database = new Database();
$db = $database->getConnection();
$notifObj = new Notification($db);

$user_id = $user['user_id'];

// Handle Mark as Read
if (isset($_GET['mark_read'])) {
    $notif_id = $_GET['mark_read'];
    $notifObj->markAsRead($notif_id, $user_id);
    redirect('notifications.php');
}

// Handle Mark All as Read
if (isset($_POST['mark_all_read'])) {
    $notifObj->markAllAsRead($user_id);
    redirect('notifications.php');
}

// Get all notifications (with pagination - simplified to limit 50 for now)
$notifications = $notifObj->getAll($user_id, 50);

$page_title = 'Notifications';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Notifications</h1>
            <p class="text-gray-600">View and manage your system notifications</p>
        </div>
        <form method="POST" action="">
            <button type="submit" name="mark_all_read" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-50 shadow-sm flex items-center">
                <i class="fas fa-check-double mr-2"></i> Mark All as Read
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="divide-y divide-gray-200">
            <?php if ($notifications->rowCount() > 0): ?>
                <?php while ($notif = $notifications->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="p-6 hover:bg-gray-50 transition-colors <?php echo $notif['is_read'] ? 'bg-gray-50 opacity-75' : 'bg-white'; ?>">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 pt-1 mr-4">
                                <?php 
                                $icon_color = 'text-blue-500 bg-blue-100';
                                $icon_class = 'fa-info-circle';
                                
                                if ($notif['type'] == 'success') {
                                    $icon_color = 'text-green-500 bg-green-100';
                                    $icon_class = 'fa-check-circle';
                                } elseif ($notif['type'] == 'warning') {
                                    $icon_color = 'text-yellow-500 bg-yellow-100';
                                    $icon_class = 'fa-exclamation-triangle';
                                } elseif ($notif['type'] == 'error') {
                                    $icon_color = 'text-red-500 bg-red-100';
                                    $icon_class = 'fa-times-circle';
                                }
                                ?>
                                <div class="h-10 w-10 rounded-full <?php echo $icon_color; ?> flex items-center justify-center">
                                    <i class="fas <?php echo $icon_class; ?> text-lg"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-lg font-medium text-gray-900 truncate">
                                        <?php echo htmlspecialchars($notif['title']); ?>
                                        <?php if (!$notif['is_read']): ?>
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                New
                                            </span>
                                        <?php endif; ?>
                                    </h3>
                                    <span class="text-sm text-gray-500 whitespace-nowrap ml-4">
                                        <?php echo date('M j, Y g:i a', strtotime($notif['created_at'])); ?>
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-gray-600"><?php echo htmlspecialchars($notif['message']); ?></p>
                                
                                <?php if (!empty($notif['link'])): ?>
                                    <div class="mt-3">
                                        <a href="<?php echo htmlspecialchars($notif['link']); ?>" class="text-sm font-medium text-blue-600 hover:text-blue-500 flex items-center">
                                            View Details <i class="fas fa-arrow-right ml-1 text-xs"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if (!$notif['is_read']): ?>
                                <div class="ml-4 flex-shrink-0">
                                    <a href="?mark_read=<?php echo $notif['notification_id']; ?>" class="text-gray-400 hover:text-blue-600" title="Mark as read">
                                        <i class="fas fa-check"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="p-12 text-center">
                    <div class="inline-block h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                        <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">No notifications</h3>
                    <p class="mt-1 text-gray-500">You're all caught up! Check back later for new updates.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
