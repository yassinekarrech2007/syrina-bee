<?php
/**
 * Helper Functions
 * Syrina Bee
 */

/**
 * Get product image URL
 * Handles both uploaded images and asset images
 */
function getProductImage($image, $default = 'images/product/1.png') {
    if (empty($image)) {
        return ASSETS_PATH . $default;
    }
    // If image starts with 'images/', it's from assets
    if (strpos($image, 'images/') === 0) {
        return ASSETS_PATH . $image;
    }
    // Otherwise it's an uploaded image
    return UPLOADS_URL . 'products/' . $image;
}

/**
 * Get category image URL
 * Handles both uploaded images and asset images
 */
function getCategoryImage($image, $default = 'images/category/icon-1.png') {
    if (empty($image)) {
        return ASSETS_PATH . $default;
    }
    // If image starts with 'images/', it's from assets
    if (strpos($image, 'images/') === 0) {
        return ASSETS_PATH . $image;
    }
    // Otherwise it's an uploaded image
    return UPLOADS_URL . 'categories/' . $image;
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Format price with currency
 */
function formatPrice($price) {
    return number_format($price, 2) . ' ' . ANNAHL_CURRENCY_SYMBOL;
}

/**
 * Generate a unique order number
 */
function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message HTML
 */
function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $class = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        echo $flash['message'];
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

/**
 * Check if user is logged in as admin
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin login
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

/**
 * Get cart from session
 */
function getCart() {
    return $_SESSION['cart'] ?? [];
}

/**
 * Add item to cart
 */
function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

/**
 * Update cart item quantity
 */
function updateCartItem($productId, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($productId);
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

/**
 * Remove item from cart
 */
function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

/**
 * Clear cart
 */
function clearCart() {
    $_SESSION['cart'] = [];
}

/**
 * Get cart count
 */
function getCartCount() {
    $cart = getCart();
    return array_sum($cart);
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number (Tunisia format)
 */
function isValidPhone($phone) {
    // Accept Tunisian phone formats: +216 XX XXX XXX or 0X XXX XXX
    return preg_match('/^(\+216|0)[2-9][0-9]{7}$/', str_replace(' ', '', $phone));
}

/**
 * Upload image
 */
function uploadImage($file, $folder = 'products') {
    $uploadDir = UPLOADS_PATH . $folder . '/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['error' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'];
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'File is too large. Maximum size is 5MB.'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Return just the filename, not the folder path
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['error' => 'Failed to upload file.'];
}

/**
 * Delete image
 */
function deleteImage($filename, $folder = 'products') {
    $filepath = UPLOADS_PATH . $folder . '/' . $filename;
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}

/**
 * Get order status badge
 */
function getOrderStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning">En attente</span>',
        'confirmed' => '<span class="badge bg-info">Confirmée</span>',
        'processing' => '<span class="badge bg-primary">En traitement</span>',
        'shipped' => '<span class="badge bg-secondary">Expédiée</span>',
        'delivered' => '<span class="badge bg-success">Livrée</span>',
        'cancelled' => '<span class="badge bg-danger">Annulée</span>'
    ];
    
    return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Get site setting from database
 */
function getSetting($key, $default = null) {
    static $settings = null;
    
    if ($settings === null) {
        $settingsDoc = getCollection('settings')->findOne(['_id' => 'site_settings']);
        $settings = $settingsDoc ? iterator_to_array($settingsDoc) : [];
    }
    
    return $settings[$key] ?? $default;
}

/**
 * Set site setting in database
 */
function setSetting($key, $value) {
    getCollection('settings')->updateOne(
        ['_id' => 'site_settings'],
        ['$set' => [$key => $value]],
        ['upsert' => true]
    );
}

/**
 * Set multiple settings at once
 */
function setSettings($settings) {
    getCollection('settings')->updateOne(
        ['_id' => 'site_settings'],
        ['$set' => $settings],
        ['upsert' => true]
    );
}

/**
 * Get shipping cost based on subtotal
 */
function getShippingCost($subtotal) {
    $shippingFee = (float)getSetting('shipping_fee', 7);
    $freeShippingMin = (float)getSetting('free_shipping_min', 100);
    
    if ($subtotal >= $freeShippingMin) {
        return 0;
    }
    return $shippingFee;
}
