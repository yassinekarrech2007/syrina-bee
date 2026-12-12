<?php
/**
 * Main Configuration File
 * Syrina Bee
 */

// Buffer output so header() redirects and session cookies never fail
if (!ob_get_level()) {
    ob_start();
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site settings (auto-detects Render/Koyeb preview URL or Cloudflare custom domain unless SITE_URL env var is set)
$_envSiteUrl = getenv('SITE_URL') ?: ($_ENV['SITE_URL'] ?? '');
if (!empty($_envSiteUrl)) {
    $_detectedSiteUrl = rtrim($_envSiteUrl, '/');
} elseif (!empty($_SERVER['HTTP_HOST'])) {
    $_forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
    $_isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower(explode(',', $_forwardedProto)[0]) === 'https';
    $_safeHost = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $_SERVER['HTTP_HOST']);
    $_detectedSiteUrl = ($_isHttps ? 'https://' : 'http://') . $_safeHost;
} else {
    $_detectedSiteUrl = 'https://syrina-bee.tn';
}
define('SITE_NAME', 'Syrina Bee');
define('SITE_URL', $_detectedSiteUrl);
unset($_envSiteUrl, $_detectedSiteUrl, $_forwardedProto, $_isHttps, $_safeHost);
define('ADMIN_EMAIL', 'admin@syrinabee.tn');

// Currency
define('CURRENCY', 'TND');
define('ANNAHL_CURRENCY_SYMBOL', 'DT');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('ASSETS_PATH', '/assets/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');
define('UPLOADS_URL', '/uploads/');

// Include database configuration
require_once ROOT_PATH . 'config/database.php';

// Include helper functions
require_once ROOT_PATH . 'includes/functions.php';

// Error reporting (set to 0 in production; stream logs to stderr on container hosts like Render)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', getenv('RENDER') ? 'php://stderr' : ROOT_PATH . 'logs/error.log');

// Default timezone
date_default_timezone_set('Africa/Tunis');
