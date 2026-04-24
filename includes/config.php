<?php
/**
 * AfriTech Solutions Ltd - Config File
 * Contains Database and SMTP settings
 */

// Database Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'afritech_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// SMTP Settings (for PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com'); // Placeholder
define('SMTP_USER', 'abdulkadirmusajee53@gmail.com'); // Placeholder
define('SMTP_PASS', 'mshwiwjtdzqmjixn'); // Placeholder
define('SMTP_PORT', 587);

// Session Settings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (Change to 0 for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>