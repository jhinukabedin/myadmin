<?php
// Database configuration
define('DB_HOST', 'localhost');
define("DB_NAME", "myadmin");
define('DB_USER', 'root');
define('DB_PASS', '');

// Application configuration
define('APP_NAME', 'Certificate Generator System');
define('UPLOAD_PATH', '../uploads/');
define('EXPORT_PATH', '../export/');
define('MAX_FILE_SIZE', 2097152); // 2MB in bytes

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
session_start();
?>

