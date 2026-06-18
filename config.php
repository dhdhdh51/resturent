<?php
/**
 * Core configuration & PDO database connection.
 * Premium Rebrandable Restaurant Website
 */

// ---------------------------------------------------------------------------
// Error reporting (turn off display_errors in production)
// ---------------------------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', '0'); // set to '1' while debugging

// ---------------------------------------------------------------------------
// Database credentials  --  EDIT THESE FOR YOUR HOSTING
// ---------------------------------------------------------------------------
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'restaurant_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---------------------------------------------------------------------------
// Site base URL (auto-detected). You may hard-code it if needed.
// ---------------------------------------------------------------------------
$__scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$__host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
// When inside /admin strip it so SITE_URL always points to web root
$__dir    = preg_replace('#/admin$#', '', $__dir);
if ($__dir === '/' ) { $__dir = ''; }
define('SITE_URL', $__scheme . '://' . $__host . $__dir);

// ---------------------------------------------------------------------------
// Filesystem paths
// ---------------------------------------------------------------------------
define('BASE_PATH', __DIR__);
define('UPLOAD_DIR', BASE_PATH . '/uploads');
define('UPLOAD_URL', SITE_URL . '/uploads');

// ---------------------------------------------------------------------------
// Session
// ---------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------------------
// PDO connection
// ---------------------------------------------------------------------------
try {
    // Optional environment overrides (handy for staging/testing or env-based hosting).
    $envDsn  = getenv('APP_DB_DSN');
    $dsn     = $envDsn ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $dbUser  = getenv('APP_DB_USER') !== false ? getenv('APP_DB_USER') : DB_USER;
    $dbPass  = getenv('APP_DB_PASS') !== false ? getenv('APP_DB_PASS') : DB_PASS;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    // Friendly message; do not expose credentials.
    die('<h2 style="font-family:sans-serif">Database connection failed.</h2>
         <p style="font-family:sans-serif">Please check your <code>config.php</code> settings and that the database has been imported.</p>');
}

// ---------------------------------------------------------------------------
// Load helper functions
// ---------------------------------------------------------------------------
require_once BASE_PATH . '/functions.php';
