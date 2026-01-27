<?php
/**
 * System Configuration
 * CPD Inventory System
 */

// Load Database class first
require_once __DIR__ . '/database.php';

// System Constants
define('SYSTEM_NAME', 'CPD-NIR');
define('SYSTEM_VERSION', '1.0.0');
define('AGENCY_NAME', 'Inventory System');
define('AGENCY_ADDRESS', 'Door 6,East 4 Bldg, Burgos Avenue, Brgy. Villamonte, Bacolod City');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'cpd_inventory_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_URL', 'http://localhost/cpd/');
define('APP_PATH', __DIR__ . '/..');
define('UPLOAD_PATH', APP_PATH . '/uploads/');
define('LOG_PATH', APP_PATH . '/logs/');

// Session Configuration
define('SESSION_NAME', 'cpd_session');
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_PATH', '/');

// Security Configuration
define('HASH_ALGO', PASSWORD_DEFAULT);
define('HASH_COST', 12);
define('ENCRYPTION_KEY', 'your-secret-encryption-key-here');
define('SALT', 'your-salt-here');

// Pagination
define('ITEMS_PER_PAGE', 20);
define('MAX_ITEMS_PER_PAGE', 100);

// File Upload Configuration
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Email Configuration (if needed)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_ENCRYPTION', 'tls');

// Government Compliance
define('RA_9184_COMPLIANT', true);
define('COA_COMPLIANT', true);
define('DATA_PRIVACY_COMPLIANT', true);

// Debug Mode (set to false in production)
define('DEBUG_MODE', true);
define('ERROR_REPORTING', E_ALL);

// Timezone
define('TIMEZONE', 'Asia/Manila');
date_default_timezone_set(TIMEZONE);

// Error Reporting
if (DEBUG_MODE) {
    error_reporting(ERROR_REPORTING);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Custom Error Handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error_message = date('Y-m-d H:i:s') . " - Error: [$errno] $errstr in $errfile on line $errline\n";
    error_log($error_message, 3, LOG_PATH . 'error.log');
    
    if (DEBUG_MODE) {
        echo $error_message;
    }
}

set_error_handler('customErrorHandler');

// Session Security
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// CORS Headers (if needed for API)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Auto-load helper functions
require_once APP_PATH . '/includes/helpers.php';

// Initialize application
function initializeApp() {
    // Check if database exists
    $database = new Database();
    if (!$database->testConnection()) {
        die('Database connection failed. Please check your configuration.');
    }
    
    // Start secure session
    if (session_status() == PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start([
            'cookie_lifetime' => SESSION_LIFETIME,
            'cookie_path' => SESSION_PATH,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Strict'
        ]);
    }
    
    // Set security headers
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user data
function getCurrentUser() {
    if (isLoggedIn()) {
        return $_SESSION['user_data'];
    }
    return null;
}

// Check user permissions
function hasPermission($permission) {
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }
    
    $permissions = json_decode($user['permissions'], true) ?: [];
    return in_array($permission, $permissions);
}

// Redirect with message
function redirect($url, $message = '', $type = 'info') {
    if (!empty($message)) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit();
}

// Flash message functions
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// CSRF Protection
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Input sanitization
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function sanitizeArray($array) {
    return array_map('sanitizeInput', $array);
}

// File upload validation
function validateFileUpload($file) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error occurred';
        return $errors;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = 'File size exceeds maximum limit';
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_extension, ALLOWED_FILE_TYPES)) {
        $errors[] = 'File type not allowed';
    }
    
    return $errors;
}

// Logging function
function logActivity($action, $details = '') {
    $log_entry = date('Y-m-d H:i:s') . " - $action - $details\n";
    error_log($log_entry, 3, LOG_PATH . 'activity.log');
}

// Generate unique identifiers
function generateUniqueNumber($prefix, $table, $field) {
    $database = new Database();
    $conn = $database->getConnection();
    
    $year = date('Y');
    $query = "SELECT COUNT(*) as count FROM $table WHERE YEAR(created_at) = :year";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':year', $year);
    $stmt->execute();
    $result = $stmt->fetch();
    
    $sequence = str_pad($result['count'] + 1, 4, '0', STR_PAD_LEFT);
    return "$prefix-$year-$sequence";
}

// Format currency
function formatCurrency($amount) {
    return '₱' . number_format($amount, 2);
}

// Format date
function formatDate($date, $format = 'Y-m-d') {
    return date($format, strtotime($date));
}

// Pagination helper
function getPaginationData($page, $total_items, $items_per_page = ITEMS_PER_PAGE) {
    $total_pages = ceil($total_items / $items_per_page);
    $offset = ($page - 1) * $items_per_page;
    
    return [
        'current_page' => $page,
        'total_pages' => $total_pages,
        'items_per_page' => $items_per_page,
        'offset' => $offset,
        'total_items' => $total_items
    ];
}
?>
