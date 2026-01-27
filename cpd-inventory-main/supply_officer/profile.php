<?php
/**
 * User Profile Management
 * CPD Inventory System
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';

// Initialize application (start session, etc.)
initializeApp();

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../login.php');
}

// Get current user
$user_session = getCurrentUser();

// Check if user is Supply Officer
if ($user_session['role_name'] !== 'Supply Officer') {
    redirect('../index.php');
}

// Initialize DB and User
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Get current user data
$user->user_id = $user_session['user_id'];
$user_data = $user->readOne();

$message = '';
$status = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update Profile Information
    if (isset($_POST['update_profile'])) {
        $user->username = $_POST['username'];
        $user->email = $_POST['email'];
        $user->full_name = $_POST['full_name'];
        // Preserve protected fields
        $user->role_id = $user_data['role_id'];
        $user->department_id = $user_data['department_id'];
        $user->is_active = $user_data['is_active'];
        
        // Handle Avatar Upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['avatar']['tmp_name'];
            $file_name = $_FILES['avatar']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = 'user_' . $user->user_id . '_' . time() . '.' . $file_ext;
                $upload_dir = '../uploads/avatars/';
                
                // Ensure directory exists
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    $user->avatar = $new_file_name;
                } else {
                    $message = "Failed to upload image.";
                    $status = "error";
                }
            } else {
                $message = "Invalid file type. Only JPG, PNG, and GIF are allowed.";
                $status = "error";
            }
        } else {
            // Keep existing avatar
            $user->avatar = $user_data['avatar'];
        }
        
        if (empty($message) && $user->update()) {
            $message = "Profile updated successfully.";
            $status = "success";
            
            // Update session data
            $_SESSION['user_full_name'] = $user->full_name;
            $_SESSION['username'] = $user->username;
            if (!empty($user->avatar)) {
                $_SESSION['user_avatar'] = $user->avatar;
            }
            
            // Refresh user data
            $user_data = $user->readOne();
            $_SESSION['user_data'] = $user_data;
        } elseif (empty($message)) {
            $message = "Unable to update profile. Please try again.";
            $status = "error";
        }
    }
    
    // Change Password
    if (isset($_POST['change_password'])) {
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                if ($user->updatePassword($new_password)) {
                    $message = "Password updated successfully.";
                    $status = "success";
                } else {
                    $message = "Unable to update password.";
                    $status = "error";
                }
            } else {
                $message = "Password must be at least 6 characters long.";
                $status = "error";
            }
        } else {
            $message = "Passwords do not match.";
            $status = "error";
        }
    }
}

$page_title = 'My Profile';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
        <p class="text-gray-600">Manage your account settings and preferences</p>
    </div>

    <!-- Alert Messages -->
    <?php if (!empty($message)): ?>
        <div class="mb-6 p-4 rounded-lg flex items-center justify-between <?php echo $status === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
            <div class="flex items-center">
                <i class="<?php echo $status === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'; ?> mr-2"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
                <div class="mb-4 relative inline-block">
                    <?php if (!empty($user_data['avatar']) && file_exists('../uploads/avatars/' . $user_data['avatar'])): ?>
                        <img src="../uploads/avatars/<?php echo htmlspecialchars($user_data['avatar']); ?>" alt="Profile Picture" class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-md">
                    <?php else: ?>
                        <div class="h-24 w-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto text-blue-600 text-3xl font-bold border-4 border-white shadow-md">
                            <?php echo strtoupper(substr($user_data['full_name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <div class="absolute bottom-0 right-0 bg-green-500 h-6 w-6 rounded-full border-4 border-white" title="Active"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($user_data['full_name']); ?></h3>
                <p class="text-blue-600 font-medium"><?php echo htmlspecialchars($user_data['role_name']); ?></p>
                <div class="mt-4 pt-4 border-t border-gray-100 text-left text-sm text-gray-600 space-y-2">
                    <div class="flex items-center">
                        <i class="fas fa-building w-6 text-gray-400"></i>
                        <span><?php echo htmlspecialchars($user_data['department_name']); ?></span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope w-6 text-gray-400"></i>
                        <span class="truncate"><?php echo htmlspecialchars($user_data['email']); ?></span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock w-6 text-gray-400"></i>
                        <span>Joined: <?php echo date('M Y', strtotime($user_data['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Forms -->
        <div class="md:col-span-2 space-y-6">
            <!-- Edit Profile -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Personal Information</h3>
                    <i class="fas fa-user-edit text-gray-400"></i>
                </div>
                <form action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <!-- Profile Picture Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Profile Picture</label>
                        <div class="mt-1 flex items-center">
                            <input type="file" name="avatar" accept="image/*" class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100">
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Allowed formats: JPG, PNG, GIF</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required class="pl-10 block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-at text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" required class="pl-10 block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-sm"></i>
                            </div>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required class="pl-10 block w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors shadow-sm flex items-center">
                            <i class="fas fa-save mr-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Change Password -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900">Security</h3>
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <form action="" method="POST" class="p-6 space-y-4">
                    <input type="hidden" name="change_password" value="1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                            <input type="password" name="new_password" required minlength="6" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                            <input type="password" name="confirm_password" required minlength="6" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-900 transition-colors shadow-sm flex items-center">
                            <i class="fas fa-key mr-2"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
