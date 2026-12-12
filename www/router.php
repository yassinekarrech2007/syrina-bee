<?php
/**
 * PHP Router for handling 404 errors
 * Use: php -S localhost:8080 router.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$filePath = __DIR__ . $uri;

// If file exists, let PHP serve it directly
if ($uri !== '/' && file_exists($filePath) && is_file($filePath)) {
    // For CSS, JS, images - return false to let PHP serve them
    return false;
}

// If it's the root, serve index.php
if ($uri === '/' || $uri === '/index.php') {
    include __DIR__ . '/index.php';
    return;
}

// Check if it's a PHP file request that exists
if (preg_match('/\.php$/', $uri)) {
    if (file_exists($filePath)) {
        include $filePath;
        return;
    }
}

// Check if directory with index.php
if (is_dir($filePath) && file_exists($filePath . '/index.php')) {
    include $filePath . '/index.php';
    return;
}

// Otherwise, show 404 for anything else
http_response_code(404);
include __DIR__ . '/404.php';
