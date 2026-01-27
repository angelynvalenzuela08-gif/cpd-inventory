<?php
/**
 * Helper Functions
 * CPD Inventory System
 */

// Security helpers
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Validation helpers
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateRequired($field, $value) {
    return !empty(trim($value));
}

function validateNumeric($value) {
    return is_numeric($value) && $value >= 0;
}

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

function validatePhone($phone) {
    // Philippine phone number format
    return preg_match('/^(09|\+639)\d{9}$/', $phone) || preg_match('/^\d{7,11}$/', $phone);
}

function validateTIN($tin) {
    // Philippine TIN format (XXX-XXX-XXX-XXX)
    return preg_match('/^\d{3}-\d{3}-\d{3}-\d{3}$/', $tin);
}

// String helpers
function truncate($string, $length = 50, $suffix = '...') {
    if (strlen($string) <= $length) {
        return $string;
    }
    return substr($string, 0, $length) . $suffix;
}

function slugify($text) {
    $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    return empty($text) ? 'n-a' : $text;
}

function generateRandomString($length = 10) {
    return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
}

// Array helpers
function arrayGet($array, $key, $default = null) {
    return isset($array[$key]) ? $array[$key] : $default;
}

function arrayOnly($array, $keys) {
    return array_intersect_key($array, array_flip((array) $keys));
}

function arrayExcept($array, $keys) {
    return array_diff_key($array, array_flip((array) $keys));
}

// File helpers
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

function getFileName($filename) {
    return pathinfo($filename, PATHINFO_FILENAME);
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        return $bytes . ' bytes';
    } elseif ($bytes == 1) {
        return '1 byte';
    } else {
        return '0 bytes';
    }
}

// URL helpers
function baseUrl($path = '') {
    return APP_URL . ltrim($path, '/');
}

function assetUrl($path) {
    return baseUrl('assets/' . ltrim($path, '/'));
}

function uploadUrl($path) {
    return baseUrl('uploads/' . ltrim($path, '/'));
}

// Date helpers
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 2592000) {
        return floor($diff / 86400) . ' days ago';
    } else {
        return date('M j, Y', $time);
    }
}

function getAge($birthdate) {
    $date = new DateTime($birthdate);
    $now = new DateTime();
    return $date->diff($now)->y;
}

// Government form helpers
function formatPRNumber($number) {
    return 'PR-' . $number;
}

function formatPONumber($number) {
    return 'PO-' . $number;
}

function formatRFQNumber($number) {
    return 'RFQ-' . $number;
}

function formatPARNumber($number) {
    return 'PAR-' . $number;
}

function formatICSNumber($number) {
    return 'ICS-' . $number;
}

// Status helpers
function getStatusBadge($status, $type = 'default') {
    $classes = [
        'default' => 'bg-gray-100 text-gray-800',
        'success' => 'bg-green-100 text-green-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'danger' => 'bg-red-100 text-red-800',
        'info' => 'bg-blue-100 text-blue-800'
    ];
    
    $status_colors = [
        'active' => 'success',
        'inactive' => 'default',
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        'cancelled' => 'danger',
        'completed' => 'success',
        'draft' => 'default',
        'submitted' => 'info',
        'processed' => 'success'
    ];
    
    $color_class = $status_colors[$status] ?? $classes[$type] ?? $classes['default'];
    
    return "<span class='px-2 py-1 text-xs font-medium rounded-full $color_class'>" . ucfirst($status) . "</span>";
}

// Table helpers
function sortLink($column, $label, $current_sort = null, $current_order = null) {
    $order = 'asc';
    if ($current_sort === $column && $current_order === 'asc') {
        $order = 'desc';
    }
    
    $url = $_SERVER['REQUEST_URI'];
    $url = preg_replace('/[&?]sort=[^&]*/', '', $url);
    $url = preg_replace('/[&?]order=[^&]*/', '', $url);
    $separator = strpos($url, '?') !== false ? '&' : '?';
    
    return "<a href='$url{$separator}sort=$column&order=$order' class='sort-link'>$label</a>";
}

// Pagination helpers
function paginationLinks($current_page, $total_pages, $url_pattern = '?page=%d') {
    if ($total_pages <= 1) {
        return '';
    }
    
    $links = [];
    
    // Previous link
    if ($current_page > 1) {
        $links[] = "<a href='" . sprintf($url_pattern, $current_page - 1) . "' class='pagination-link'>« Previous</a>";
    }
    
    // Page numbers
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    if ($start > 1) {
        $links[] = "<a href='" . sprintf($url_pattern, 1) . "' class='pagination-link'>1</a>";
        if ($start > 2) {
            $links[] = "<span class='pagination-ellipsis'>...</span>";
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $class = $i == $current_page ? 'pagination-link active' : 'pagination-link';
        $links[] = "<a href='" . sprintf($url_pattern, $i) . "' class='$class'>$i</a>";
    }
    
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            $links[] = "<span class='pagination-ellipsis'>...</span>";
        }
        $links[] = "<a href='" . sprintf($url_pattern, $total_pages) . "' class='pagination-link'>$total_pages</a>";
    }
    
    // Next link
    if ($current_page < $total_pages) {
        $links[] = "<a href='" . sprintf($url_pattern, $current_page + 1) . "' class='pagination-link'>Next »</a>";
    }
    
    return implode('', $links);
}

// Form helpers
function old($field, $default = '') {
    return isset($_POST[$field]) ? $_POST[$field] : $default;
}

function error($field) {
    global $errors;
    return isset($errors[$field]) ? $errors[$field] : '';
}

function hasError($field) {
    global $errors;
    return isset($errors[$field]);
}

function selected($value, $selected) {
    return $value == $selected ? 'selected' : '';
}

function checked($value, $checked) {
    return $value == $checked ? 'checked' : '';
}

// Debug helpers
function dd($var) {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    die();
}

function dump($var) {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
}

// API helpers
function jsonResponse($data, $status_code = 200) {
    header('Content-Type: application/json');
    http_response_code($status_code);
    echo json_encode($data);
    exit();
}

function successResponse($message, $data = []) {
    jsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}

function errorResponse($message, $data = []) {
    jsonResponse([
        'success' => false,
        'message' => $message,
        'data' => $data
    ], 400);
}

// Government compliance helpers
function isRA9184Compliant($procurement_type, $amount) {
    // Simplified RA 9184 compliance check
    if ($amount >= 50000) {
        return in_array($procurement_type, ['Public Bidding', 'Competitive Bidding']);
    } elseif ($amount >= 50000) {
        return in_array($procurement_type, ['Shopping', 'Small Value Procurement']);
    }
    return true;
}

function generateAuditTrail($user_id, $action, $table_name, $record_id, $old_values = null, $new_values = null) {
    try {
        $database = new Database();
        $conn = $database->getConnection();
        
        $query = "INSERT INTO audit_trail (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
                  VALUES (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent)";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':table_name', $table_name);
        $stmt->bindParam(':record_id', $record_id);
        $stmt->bindParam(':old_values', $old_values);
        $stmt->bindParam(':new_values', $new_values);
        $stmt->bindParam(':ip_address', $_SERVER['REMOTE_ADDR']);
        $stmt->bindParam(':user_agent', $_SERVER['HTTP_USER_AGENT']);
        
        return $stmt->execute();
    } catch (Exception $e) {
        error_log("Audit trail error: " . $e->getMessage());
        return false;
    }
}

// Barcode/QR code helpers (placeholder functions)
function generateBarcode($text) {
    // This would integrate with a barcode library
    return "barcode_placeholder_$text";
}

function generateQRCode($text) {
    // This would integrate with a QR code library
    return "qrcode_placeholder_$text";
}

// Email helpers (placeholder)
function sendEmail($to, $subject, $message, $attachments = []) {
    // This would integrate with PHPMailer or similar
    // For now, just log the email
    logActivity("Email sent to: $to, Subject: $subject");
    return true;
}

// PDF generation helpers (placeholder)
function generatePDF($template, $data, $filename) {
    // This would integrate with TCPDF or similar
    // For now, just return a placeholder
    return "pdf_placeholder_$filename";
}

// Excel export helpers (placeholder)
function exportToExcel($data, $filename) {
    // This would integrate with PHPExcel or similar
    // For now, just return a placeholder
    return "excel_placeholder_$filename";
}
?>
