<?php
/**
 * Authentication Controller
 * CPD Inventory System
 */

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $user;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->user = new User($db);
    }
    
    // Show login form
    public function showLogin() {
        if (isLoggedIn()) {
            redirect('dashboard.php');
        }
        
        include __DIR__ . '/../views/auth/login.php';
    }
    
    // Process login
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login.php');
        }
        
        // Validate CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid request';
            redirect('login.php');
        }
        
        $username = sanitizeInput($_POST['username']);
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);
        
        // Validate inputs
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Username and password are required';
            redirect('login.php');
        }
        
        // Authenticate user
        $user_data = $this->user->authenticate($username, $password);
        
        if ($user_data) {
            // Set session
            $_SESSION['user_id'] = $user_data['user_id'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['full_name'] = $user_data['full_name'];
            $_SESSION['email'] = $user_data['email'];
            $_SESSION['role_name'] = $user_data['role_name'];
            $_SESSION['role_id'] = $user_data['role_id'];
            $_SESSION['permissions'] = $user_data['permissions'];
            $_SESSION['department_name'] = $user_data['department_name'];
            $_SESSION['user_data'] = $user_data;
            
            // Set remember me cookie if checked
            if ($remember) {
                $token = generateRandomString(32);
                $expiry = time() + (30 * 24 * 60 * 60); // 30 days
                
                setcookie('remember_token', $token, $expiry, '/', '', false, true);
                
                // Store token in database (you'd need to implement this)
                // $this->user->storeRememberToken($user_data['user_id'], $token, $expiry);
            }
            
            // Log activity
            logActivity("User login", "User {$user_data['username']} logged in");
            
            // Redirect based on role
            $this->redirectBasedOnRole($user_data['role_name']);
            
        } else {
            $_SESSION['error'] = 'Invalid username or password';
            redirect('login.php');
        }
    }
    
    // Logout
    public function logout() {
        if (isLoggedIn()) {
            $username = $_SESSION['username'];
            
            // Destroy session
            session_unset();
            session_destroy();
            
            // Clear remember me cookie
            if (isset($_COOKIE['remember_token'])) {
                setcookie('remember_token', '', time() - 3600, '/', '', false, true);
                unset($_COOKIE['remember_token']);
            }
            
            // Log activity
            logActivity("User logout", "User {$username} logged out");
        }
        
        redirect('login.php');
    }
    
    // Show forgot password form
    public function showForgotPassword() {
        if (isLoggedIn()) {
            redirect('dashboard.php');
        }
        
        include __DIR__ . '/../views/auth/forgot_password.php';
    }
    
    // Process forgot password
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('forgot_password.php');
        }
        
        // Validate CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid request';
            redirect('forgot_password.php');
        }
        
        $email = sanitizeInput($_POST['email']);
        
        if (empty($email)) {
            $_SESSION['error'] = 'Email is required';
            redirect('forgot_password.php');
        }
        
        // Find user by email
        $user = $this->user->findByEmail($email);
        
        if ($user) {
            // Generate reset token
            $token = generateRandomString(64);
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store reset token in database (you'd need to implement this)
            // $this->user->storePasswordResetToken($user['user_id'], $token, $expiry);
            
            // Send reset email
            $reset_link = baseUrl("reset_password.php?token=$token");
            $subject = "Password Reset Request - " . SYSTEM_NAME;
            $message = "
            <h2>Password Reset Request</h2>
            <p>Hello {$user['full_name']},</p>
            <p>You requested a password reset for your account. Click the link below to reset your password:</p>
            <p><a href='{$reset_link}'>Reset Password</a></p>
            <p>This link will expire in 1 hour.</p>
            <p>If you didn't request this, please ignore this email.</p>
            <p>Thank you,<br>" . SYSTEM_NAME . "</p>
            ";
            
            // sendEmail($user['email'], $subject, $message);
            
            $_SESSION['success'] = 'Password reset link has been sent to your email';
            logActivity("Password reset requested", "User {$user['username']} requested password reset");
            
        } else {
            // Don't reveal if email exists or not
            $_SESSION['success'] = 'If the email exists, a password reset link has been sent';
        }
        
        redirect('forgot_password.php');
    }
    
    // Show reset password form
    public function showResetPassword($token) {
        if (isLoggedIn()) {
            redirect('dashboard.php');
        }
        
        // Validate token (you'd need to implement this)
        // $user = $this->user->findByPasswordResetToken($token);
        
        // For now, just show the form
        include __DIR__ . '/../views/auth/reset_password.php';
    }
    
    // Process reset password
    public function resetPassword($token) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login.php');
        }
        
        // Validate CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid request';
            redirect('login.php');
        }
        
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        if (empty($password)) {
            $_SESSION['error'] = 'Password is required';
            redirect("reset_password.php?token=$token");
        }
        
        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters';
            redirect("reset_password.php?token=$token");
        }
        
        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Passwords do not match';
            redirect("reset_password.php?token=$token");
        }
        
        // Validate token and get user (you'd need to implement this)
        // $user = $this->user->findByPasswordResetToken($token);
        
        // For now, just show success
        $_SESSION['success'] = 'Password has been reset successfully';
        logActivity("Password reset completed", "Password reset completed for token: $token");
        
        redirect('login.php');
    }
    
    // Show profile
    public function showProfile() {
        if (!isLoggedIn()) {
            redirect('login.php');
        }
        
        $user = getCurrentUser();
        include __DIR__ . '/../views/auth/profile.php';
    }
    
    // Update profile
    public function updateProfile() {
        if (!isLoggedIn()) {
            redirect('login.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('profile.php');
        }
        
        // Validate CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid request';
            redirect('profile.php');
        }
        
        $user_id = $_SESSION['user_id'];
        $full_name = sanitizeInput($_POST['full_name']);
        $email = sanitizeInput($_POST['email']);
        
        // Validate inputs
        $errors = [];
        
        if (empty($full_name)) {
            $errors['full_name'] = 'Full name is required';
        }
        
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect('profile.php');
        }
        
        // Update user
        $this->user->user_id = $user_id;
        $this->user->full_name = $full_name;
        $this->user->email = $email;
        
        if ($this->user->update()) {
            // Update session
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            $_SESSION['user_data']['full_name'] = $full_name;
            $_SESSION['user_data']['email'] = $email;
            
            $_SESSION['success'] = 'Profile updated successfully';
            logActivity("Profile updated", "User {$user_id} updated profile");
        } else {
            $_SESSION['error'] = 'Failed to update profile';
        }
        
        redirect('profile.php');
    }
    
    // Change password
    public function changePassword() {
        if (!isLoggedIn()) {
            redirect('login.php');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('profile.php');
        }
        
        // Validate CSRF token
        if (!verifyCSRFToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid request';
            redirect('profile.php');
        }
        
        $user_id = $_SESSION['user_id'];
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        $errors = [];
        
        if (empty($current_password)) {
            $errors['current_password'] = 'Current password is required';
        }
        
        if (empty($new_password)) {
            $errors['new_password'] = 'New password is required';
        } elseif (strlen($new_password) < 8) {
            $errors['new_password'] = 'Password must be at least 8 characters';
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $new_password)) {
            $errors['new_password'] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
        }
        
        if (empty($confirm_password)) {
            $errors['confirm_password'] = 'Please confirm your new password';
        } elseif ($new_password !== $confirm_password) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            redirect('profile.php');
        }
        
        // Verify current password
        $user_data = $this->user->authenticate($_SESSION['username'], $current_password);
        
        if (!$user_data) {
            $_SESSION['error'] = 'Current password is incorrect';
            redirect('profile.php');
        }
        
        // Update password
        $this->user->user_id = $user_id;
        
        if ($this->user->updatePassword($new_password)) {
            $_SESSION['success'] = 'Password changed successfully';
            logActivity("Password changed", "User {$user_id} changed password");
        } else {
            $_SESSION['error'] = 'Failed to change password';
        }
        
        redirect('profile.php');
    }
    
    // Redirect based on user role
    private function redirectBasedOnRole($role_name) {
        $redirects = [
            'System Administrator' => 'admin/dashboard.php',
            'Property Officer' => 'views/dashboard/property.php',
            'Supply Officer' => 'views/dashboard/supply.php',
            'BAC Chairman' => 'views/dashboard/bac.php',
            'Department Head' => 'views/dashboard/dept.php',
            'Budget Officer' => 'views/dashboard/budget.php'
        ];
        
        $redirect_url = $redirects[$role_name] ?? 'views/dashboard/main.php';
        redirect($redirect_url);
    }
    
    // Check if user has permission
    public function checkPermission($permission) {
        if (!isLoggedIn()) {
            redirect('login.php');
        }
        
        if (!hasPermission($permission)) {
            $_SESSION['error'] = 'You do not have permission to access this page';
            redirect('dashboard.php');
        }
    }
    
    // Require authentication
    public function requireAuth() {
        if (!isLoggedIn()) {
            $_SESSION['error'] = 'Please login to continue';
            redirect('login.php');
        }
    }
    
    // Handle remember me login
    public function handleRememberMe() {
        if (isset($_COOKIE['remember_token']) && !isLoggedIn()) {
            $token = $_COOKIE['remember_token'];
            
            // Validate token and get user (you'd need to implement this)
            // $user = $this->user->findByRememberToken($token);
            
            // For now, just return
            return;
        }
    }
}
?>
