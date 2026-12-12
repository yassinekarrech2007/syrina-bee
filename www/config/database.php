<?php
/**
 * MongoDB Database Configuration
 * Syrina Bee
 */

// Load optional local-only config file (gitignored) when env vars are not set
$_localDbConfig = file_exists(__DIR__ . '/database.local.php')
    ? require __DIR__ . '/database.local.php'
    : [];

// MongoDB connection settings (reads Render/Koyeb env vars first)
define(
    'MONGODB_URI',
    getenv('MONGODB_URI') ?: ($_ENV['MONGODB_URI'] ?? ($_localDbConfig['MONGODB_URI'] ?? ''))
);
define(
    'MONGODB_DATABASE',
    getenv('MONGODB_DATABASE') ?: ($_ENV['MONGODB_DATABASE'] ?? ($_localDbConfig['MONGODB_DATABASE'] ?? 'syrinabee'))
);
unset($_localDbConfig);

// Collections
define('COLLECTION_PRODUCTS', 'products');
define('COLLECTION_ORDERS', 'orders');
define('COLLECTION_CATEGORIES', 'categories');
define('COLLECTION_ADMINS', 'admins');

/**
 * Get MongoDB Client
 */
function getMongoClient() {
    static $client = null;
    if ($client === null) {
        try {
            $client = new MongoDB\Client(MONGODB_URI);
        } catch (Throwable $e) {
            error_log("MongoDB Connection Error: " . $e->getMessage());
            die("MongoDB Connection Error: " . $e->getMessage());
        }
    }
    return $client;
}

/**
 * Get MongoDB connection (database)
 */
function getMongoDBConnection() {
    return getMongoClient()->selectDatabase(MONGODB_DATABASE);
}

/**
 * Get Database
 */
function getDatabase() {
    return getMongoDBConnection();
}

/**
 * Get a specific collection
 */
function getCollection($collectionName) {
    $db = getMongoDBConnection();
    return $db->selectCollection($collectionName);
}
