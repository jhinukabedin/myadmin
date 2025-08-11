<?php
// Security functions for Certificate Management System

// Prevent direct access
if (!defined('APP_NAME')) {
    die('Direct access not allowed');
}

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    if (is_array($data)) {
        return array_map('sanitize_input', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate file upload
 */
function validate_file_upload($file, $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'], $max_size = 2097152) {
    $errors = [];
    
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload failed';
        return $errors;
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        $errors[] = 'File size exceeds maximum allowed size (' . ($max_size / 1024 / 1024) . 'MB)';
    }
    
    // Check file type
    $file_type = $file['type'];
    if (!in_array($file_type, $allowed_types)) {
        $errors[] = 'Invalid file type. Allowed types: ' . implode(', ', $allowed_types);
    }
    
    // Additional security check - verify file content
    $file_info = finfo_open(FILEINFO_MIME_TYPE);
    $detected_type = finfo_file($file_info, $file['tmp_name']);
    finfo_close($file_info);
    
    if (!in_array($detected_type, $allowed_types)) {
        $errors[] = 'File content does not match file extension';
    }
    
    // Check for PHP code in uploaded files
    $file_content = file_get_contents($file['tmp_name']);
    if (strpos($file_content, '<?php') !== false || strpos($file_content, '<?=') !== false) {
        $errors[] = 'File contains potentially dangerous content';
    }
    
    return $errors;
}

/**
 * Generate secure filename
 */
function generate_secure_filename($original_name, $prefix = '') {
    $extension = pathinfo($original_name, PATHINFO_EXTENSION);
    $safe_name = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($original_name, PATHINFO_FILENAME));
    $safe_name = substr($safe_name, 0, 50); // Limit length
    
    return $prefix . time() . '_' . uniqid() . '_' . $safe_name . '.' . $extension;
}

/**
 * Check if user has permission for specific action
 */
function check_permission($required_permission) {
    if (!isset($_SESSION['admin_role'])) {
        return false;
    }
    
    $user_role = $_SESSION['admin_role'];
    $permissions = [
        'super_admin' => ['view', 'create', 'edit', 'delete', 'admin_manage', 'system_config'],
        'admin' => ['view', 'create', 'edit', 'delete'],
        'editor' => ['view', 'create', 'edit']
    ];
    
    return isset($permissions[$user_role]) && in_array($required_permission, $permissions[$user_role]);
}

/**
 * Log security events
 */
function log_security_event($event, $details = '') {
    $log_entry = date('Y-m-d H:i:s') . ' - ' . $event;
    if (!empty($details)) {
        $log_entry .= ' - ' . $details;
    }
    $log_entry .= ' - IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $log_entry .= ' - User: ' . ($_SESSION['admin_username'] ?? 'anonymous');
    $log_entry .= PHP_EOL;
    
    error_log($log_entry, 3, __DIR__ . '/../logs/security.log');
}

/**
 * Rate limiting for login attempts
 */
function check_rate_limit($identifier, $max_attempts = 5, $time_window = 900) { // 15 minutes
    $cache_file = __DIR__ . '/../cache/rate_limit_' . md5($identifier) . '.txt';
    
    if (!file_exists($cache_file)) {
        return true;
    }
    
    $attempts = json_decode(file_get_contents($cache_file), true);
    if (!$attempts) {
        return true;
    }
    
    // Clean old attempts
    $current_time = time();
    $attempts = array_filter($attempts, function($timestamp) use ($current_time, $time_window) {
        return ($current_time - $timestamp) < $time_window;
    });
    
    return count($attempts) < $max_attempts;
}

/**
 * Record failed login attempt
 */
function record_failed_attempt($identifier) {
    $cache_dir = __DIR__ . '/../cache';
    if (!is_dir($cache_dir)) {
        mkdir($cache_dir, 0755, true);
    }
    
    $cache_file = $cache_dir . '/rate_limit_' . md5($identifier) . '.txt';
    
    $attempts = [];
    if (file_exists($cache_file)) {
        $attempts = json_decode(file_get_contents($cache_file), true) ?: [];
    }
    
    $attempts[] = time();
    file_put_contents($cache_file, json_encode($attempts));
}

/**
 * Clear rate limit for successful login
 */
function clear_rate_limit($identifier) {
    $cache_file = __DIR__ . '/../cache/rate_limit_' . md5($identifier) . '.txt';
    if (file_exists($cache_file)) {
        unlink($cache_file);
    }
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Clean old temporary files
 */
function cleanup_temp_files() {
    $temp_dirs = [
        __DIR__ . '/../export',
        __DIR__ . '/../cache'
    ];
    
    foreach ($temp_dirs as $dir) {
        if (!is_dir($dir)) continue;
        
        $files = glob($dir . '/*');
        foreach ($files as $file) {
            if (is_file($file) && (time() - filemtime($file)) > 3600) { // 1 hour old
                unlink($file);
            }
        }
    }
}

// Initialize security measures
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}

if (!is_dir(__DIR__ . '/../cache')) {
    mkdir(__DIR__ . '/../cache', 0755, true);
}

// Clean up old files periodically
if (rand(1, 100) === 1) { // 1% chance
    cleanup_temp_files();
}
?>

