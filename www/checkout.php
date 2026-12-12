<?php
/**
 * Checkout Page
 * Syrina Bee - Original Template Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Product.php';
require_once 'includes/Order.php';

$productModel = new Product();
$orderModel = new Order();

$pageTitle = 'Commander';
$cart = getCart();
$cartItems = [];
$subtotal = 0;
$errors = [];

// Check if cart is empty
if (empty($cart)) {
    setFlashMessage('error', 'Votre panier est vide.');
    redirect(SITE_URL . '/shop.php');
}

// Get product details for cart items
foreach ($cart as $productId => $quantity) {
    $product = $productModel->getById($productId);
    if ($product) {
        $price = $product['sale_price'] ?? $product['price'];
        $itemTotal = $price * $quantity;
        $cartItems[] = [
            'product_id' => (string)$product['_id'],
            'name' => $product['name'],
            'price' => $price,
            'quantity' => $quantity,
            'total' => $itemTotal,
            'image' => $product['image'] ?? ''
        ];
        $subtotal += $itemTotal;
    }
}

// Get shipping settings from database
$shippingFee = (float)getSetting('shipping_fee', 7);
$freeShippingMin = (float)getSetting('free_shipping_min', 100);

// Calculate shipping cost
$shipping = $subtotal >= $freeShippingMin ? 0 : $shippingFee;
$total = $subtotal + $shipping;
$productCount = count($cartItems);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Validation
    if (empty($firstName)) {
        $errors['first_name'] = 'Le prénom est requis.';
    }
    
    if (empty($lastName)) {
        $errors['last_name'] = 'Le nom est requis.';
    }
    
    if (empty($phone)) {
        $errors['phone'] = 'Le numéro de téléphone est requis.';
    }
    
    if (empty($address)) {
        $errors['address'] = 'L\'adresse est requise.';
    }
    
    if (empty($city)) {
        $errors['city'] = 'La ville est requise.';
    }
    
    // If no errors, create order
    if (empty($errors)) {
        $customerData = [
            'name' => $firstName . ' ' . $lastName,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'notes' => $notes
        ];
        
        $totals = [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total
        ];
        
        $orderNumber = $orderModel->create($customerData, $cartItems, $totals);
        
        if ($orderNumber) {
            // Update product stock
            foreach ($cart as $productId => $quantity) {
                $productModel->updateStock($productId, $quantity);
            }
            
            // Clear cart
            clearCart();
            
            // Store order number in session for confirmation page
            $_SESSION['last_order'] = $orderNumber;
            
            redirect(SITE_URL . '/order-confirmation.php');
        } else {
            setFlashMessage('error', 'Une erreur est survenue lors de la création de votre commande. Veuillez réessayer.');
        }
    }
}

// Tunisian cities
$tunisianCities = [
    'Tunis', 'Ariana', 'Ben Arous', 'Manouba', 'Nabeul', 'Zaghouan', 'Bizerte', 
    'Béja', 'Jendouba', 'Le Kef', 'Siliana', 'Sousse', 'Monastir', 'Mahdia', 
    'Sfax', 'Kairouan', 'Kasserine', 'Sidi Bouzid', 'Gabès', 'Médenine', 
    'Tataouine', 'Gafsa', 'Tozeur', 'Kébili'
];

include 'includes/header.php';
?>

        <!-- start of breadcumb-section -->
        <div class="tp-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tp-breadcumb-wrap">
                            <h2>Commander</h2>
                            <ul>
                                <li><a href="<?php echo SITE_URL; ?>/"><i class="icon-36"></i> Accueil</a></li>
                                <li><a href="<?php echo SITE_URL; ?>/cart.php">Panier</a></li>
                                <li>Commander</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-shape-img-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
            <div class="hero-shape-img-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
        </div>
        <!-- end of tp-breadcumb-section-->

        <!-- checkout-area start-->
        <div class="checkout-area section-padding">
            <div class="container">
                <?php displayFlashMessage(); ?>
                
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mb-4">
                    <i class="fa fa-exclamation-circle"></i> Veuillez corriger les erreurs ci-dessous.
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="checkout-wrap">
                        <div class="row">
                            <div class="col-lg-8 col-12">
                                <!-- Billing Address -->
                                <div class="caupon-wrap s2">
                                    <div class="biling-item">
                                        <div class="coupon coupon-3">
                                            <label><i class="fa fa-map-marker"></i> Adresse de Livraison</label>
                                        </div>
                                        <div class="billing-adress" id="open2" style="display: block;">
                                            <div class="contact-form form-style">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-12 col-12">
                                                        <label for="first_name">Prénom <span style="color:red;">*</span></label>
                                                        <input type="text" id="first_name" name="first_name" 
                                                               value="<?php echo htmlspecialchars($firstName ?? ''); ?>"
                                                               class="<?php echo isset($errors['first_name']) ? 'error' : ''; ?>">
                                                        <?php if (isset($errors['first_name'])): ?>
                                                            <span class="error-text"><?php echo $errors['first_name']; ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-lg-6 col-md-12 col-12">
                                                        <label for="last_name">Nom <span style="color:red;">*</span></label>
                                                        <input type="text" id="last_name" name="last_name"
                                                               value="<?php echo htmlspecialchars($lastName ?? ''); ?>"
                                                               class="<?php echo isset($errors['last_name']) ? 'error' : ''; ?>">
                                                        <?php if (isset($errors['last_name'])): ?>
                                                            <span class="error-text"><?php echo $errors['last_name']; ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-lg-6 col-md-12 col-12">
                                                        <label for="phone">Numéro de Téléphone <span style="color:red;">*</span></label>
                                                        <input type="tel" id="phone" name="phone"
                                                               value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                                               placeholder="+216 XX XXX XXX"
                                                               class="<?php echo isset($errors['phone']) ? 'error' : ''; ?>">
                                                        <?php if (isset($errors['phone'])): ?>
                                                            <span class="error-text"><?php echo $errors['phone']; ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-lg-6 col-md-12 col-12">
                                                        <label for="city">Gouvernorat <span style="color:red;">*</span></label>
                                                        <select name="city" id="city" class="form-control <?php echo isset($errors['city']) ? 'error' : ''; ?>">
                                                            <option value="">Sélectionnez un gouvernorat</option>
                                                            <?php foreach ($tunisianCities as $cityOption): ?>
                                                                <option value="<?php echo $cityOption; ?>" <?php echo (isset($city) && $city === $cityOption) ? 'selected' : ''; ?>><?php echo $cityOption; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <?php if (isset($errors['city'])): ?>
                                                            <span class="error-text"><?php echo $errors['city']; ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-12">
                                                        <label for="address">Adresse complète <span style="color:red;">*</span></label>
                                                        <input type="text" id="address" name="address"
                                                               value="<?php echo htmlspecialchars($address ?? ''); ?>"
                                                               placeholder="Rue, numéro, appartement..."
                                                               class="<?php echo isset($errors['address']) ? 'error' : ''; ?>">
                                                        <?php if (isset($errors['address'])): ?>
                                                            <span class="error-text"><?php echo $errors['address']; ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="note-area">
                                                <p>Notes de commande (optionnel)</p>
                                                <textarea name="notes" placeholder="Instructions spéciales pour la livraison..."><?php echo htmlspecialchars($notes ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Payment Method -->
                                <div class="caupon-wrap s3">
                                    <div class="payment-area">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="coupon coupon-3">
                                                    <label><i class="fa fa-credit-card"></i> Mode de Paiement</label>
                                                </div>
                                                <div class="payment-option" id="open4" style="display: block;">
                                                    <div class="payment-select">
                                                        <ul>
                                                            <li class="removeToggle">
                                                                <input id="cod" type="radio" name="payment_method" value="cod" checked>
                                                                <label for="cod"><i class="fa fa-money"></i> Paiement à la livraison</label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="cod-info" style="background: #fff8e7; padding: 20px; border-radius: 5px; margin-top: 15px;">
                                                        <p style="margin: 0; color: #d4a762;">
                                                            <i class="fa fa-info-circle"></i> 
                                                            Vous payez en espèces lors de la réception de votre commande. 
                                                            Notre livreur vous contactera avant la livraison.
                                                        </p>
                                                    </div>
                                                    <div class="submit-btn-area text-center" style="margin-top: 30px;">
                                                        <button class="theme-btn" type="submit">
                                                            <i class="fa fa-check"></i> Confirmer la Commande
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Summary -->
                            <div class="col-lg-4 col-12">
                                <div class="cout-order-area">
                                    <div class="oreder-item">
                                        <ul>
                                            <li class="o-header">Votre Commande <span>( <?php echo str_pad($productCount, 2, '0', STR_PAD_LEFT); ?> )</span></li>
                                            <?php foreach ($cartItems as $index => $item): ?>
                                            <li class="order-product-item <?php echo $index === count($cartItems) - 1 ? 'o-middle' : ''; ?>">
                                                <div class="order-product-info">
                                                    <img src="<?php echo !empty($item['image']) ? UPLOADS_URL . 'products/' . $item['image'] : ASSETS_PATH . 'images/product/1.png'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="order-product-img">
                                                    <span class="order-product-name"><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                                                </div>
                                                <span><?php echo formatPrice($item['total']); ?></span>
                                            </li>
                                            <?php endforeach; ?>
                                            <li class="s-total">Sous-total <span><?php echo formatPrice($subtotal); ?></span></li>
                                            <li>
                                                <i class="fa fa-truck"></i> Livraison
                                                <span><?php echo $shipping > 0 ? formatPrice($shipping) : 'Gratuit'; ?></span>
                                            </li>
                                            <?php if ($subtotal < $freeShippingMin): ?>
                                            <li style="color: #d4a762; font-size: 13px;">
                                                <i class="fa fa-info-circle"></i> Livraison gratuite à partir de <?php echo number_format($freeShippingMin, 0); ?> DT
                                            </li>
                                            <?php endif; ?>
                                            <li class="o-bottom">Total <span><?php echo formatPrice($total); ?></span></li>
                                        </ul>
                                    </div>
                                    
                                    <!-- Trust badges -->
                                    <div class="trust-badges" style="margin-top: 20px; padding: 15px; background: #fff8e7; border-radius: 5px;">
                                        <ul style="list-style: none; padding: 0; margin: 0;">
                                            <li style="padding: 8px 0; color: #d4a762; border-bottom: 1px solid #eee;">
                                                <i class="fa fa-money"></i> Paiement à la livraison
                                            </li>
                                            <li style="padding: 8px 0; color: #d4a762; border-bottom: 1px solid #eee;">
                                                <i class="fa fa-truck"></i> Livraison partout en Tunisie
                                            </li>
                                            <li style="padding: 8px 0; color: #d4a762;">
                                                <i class="fa fa-leaf"></i> Produits 100% naturels
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- checkout-area end-->

<style>
/* Additional checkout styles */
.checkout-area .error {
    border-color: #dc3545 !important;
}
.checkout-area .error-text {
    color: #dc3545;
    font-size: 12px;
    display: block;
    margin-top: 5px;
}
.checkout-area .form-style input,
.checkout-area .form-style select {
    width: 100%;
    height: 50px;
    padding: 10px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    margin-bottom: 5px;
}
.checkout-area .form-style label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}
.checkout-area .note-area textarea {
    width: 100%;
    height: 100px;
    padding: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    resize: vertical;
}
.checkout-area .note-area p {
    margin-bottom: 10px;
    font-weight: 500;
    color: #333;
}
.checkout-area .coupon-3 label {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}
.checkout-area .coupon-3 label i {
    color: #d4a762;
}
.checkout-area .payment-select ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.checkout-area .payment-select ul li {
    padding: 15px;
    background: #f9f9f9;
    border-radius: 5px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.checkout-area .payment-select ul li label {
    margin: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
}
.checkout-area .payment-select ul li label i {
    color: #d4a762;
    font-size: 20px;
}
.oreder-item ul li i {
    margin-right: 5px;
}
/* Order product item with image */
.order-product-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.order-product-info {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}
.order-product-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 5px;
    border: 1px solid #eee;
}
.order-product-name {
    font-size: 14px;
    color: #333;
}
</style>

<?php include 'includes/footer.php'; ?>
