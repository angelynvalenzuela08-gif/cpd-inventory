<?php
require_once '../config/config.php';
require_once '../models/Notification.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

$database = new Database();
$db = $database->getConnection();
$notification = new Notification($db);

// Get POST data
$data = json_decode(file_get_contents("php://input"));

if (isset($data->action)) {
    if ($data->action === 'mark_read' && isset($data->id)) {
        if ($notification->markAsRead($data->id, $user_id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark as read']);
        }
    } elseif ($data->action === 'mark_all_read') {
        if ($notification->markAllAsRead($user_id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark all as read']);
        }
    } elseif ($data->action === 'get_count') {
        $count = $notification->countUnread($user_id);
        echo json_encode(['success' => true, 'count' => $count]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No action specified']);
}
?>