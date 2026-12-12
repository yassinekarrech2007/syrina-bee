<?php
/**
 * Shopping Cart Page
 * Syrina Bee - Original Template Design (Auto-update)
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Product.php';

$productModel = new Product();

// Handle AJAX quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_update'])) {
    header('Content-Type: application/json');
    
    $productId = $_POST['product_id'] ?? '';
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    if ($productId && $quantity > 0) {
        updateCartItem($productId, $quantity);
    } elseif ($productId && $quantity <= 0) {
        removeFromCart($productId);
    }
    
    // Recalculate totals
    $cart = getCart();
    $subtotal = 0;
    $itemTotals = [];
    
    foreach ($cart as $pid => $qty) {
        $product = $productModel->getById($pid);
        if ($product) {
            $price = $product['sale_price'] ?? $product['price'];
            $itemTotal = $price * $qty;
            $itemTotals[$pid] = $itemTotal;
            $subtotal += $itemTotal;
        }
    }
    
    $shippingFee = (float)getSetting('shipping_fee', 7);
    $freeShippingMin = (float)getSetting('free_shipping_min', 100);
    $shipping = $subtotal >= $freeShippingMin ? 0 : $shippingFee;
    $total = $subtotal + $shipping;
    $productCount = count($cart);
    
    echo json_encode([
        'success' => true,
        'subtotal' => formatPrice($subtotal),
        'shipping' => $shipping > 0 ? formatPrice($shipping) : 'Gratuit',
        'total' => formatPrice($total),
        'productCount' => str_pad($productCount, 2, '0', STR_PAD_LEFT),
        'itemTotals' => array_map('formatPrice', $itemTotals),
        'showFreeShippingNote' => $subtotal < $freeShippingMin,
        'freeShippingMin' => number_format($freeShippingMin, 0)
    ]);
    exit;
}

// Handle cart actions
$action = isset($_GET['action']) ? sanitize($_GET['action']) : null;
$productId = isset($_GET['id']) ? sanitize($_GET['id']) : null;
$quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

if ($action && $productId) {
    switch ($action) {
        case 'add':
            $product = $productModel->getById($productId);
            if ($product && $product['stock'] > 0) {
                addToCart($productId, $quantity);
                setFlashMessage('success', 'Produit ajouté au panier!');
            } else {
                setFlashMessage('error', 'Produit non disponible.');
            }
            break;
            
        case 'remove':
            removeFromCart($productId);
            setFlashMessage('success', 'Produit retiré du panier.');
            break;
            
        case 'update':
            updateCartItem($productId, $quantity);
            break;
    }
    
    redirect(SITE_URL . '/cart.php');
}

// Handle POST updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $productId => $qty) {
        updateCartItem($productId, (int)$qty);
    }
    setFlashMessage('success', 'Panier mis à jour.');
    redirect(SITE_URL . '/cart.php');
}

$pageTitle = 'Panier';
$cart = getCart();
$cartItems = [];
$subtotal = 0;

// Get product details for cart items
foreach ($cart as $productId => $quantity) {
    $product = $productModel->getById($productId);
    if ($product) {
        $price = $product['sale_price'] ?? $product['price'];
        $itemTotal = $price * $quantity;
        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $itemTotal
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

include 'includes/header.php';
?>

        <!-- start of breadcumb-section -->
        <div class="tp-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tp-breadcumb-wrap">
                            <h2>Panier</h2>
                            <ul>
                                <li><a href="<?php echo SITE_URL; ?>/"><i class="icon-36"></i> Accueil</a></li>
                                <li>Panier</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-shape-img-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
            <div class="hero-shape-img-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
        </div>
        <!-- end of tp-breadcumb-section-->

        <!-- cart-area start -->
        <div class="cart-area section-padding">
            <div class="container">
                <?php displayFlashMessage(); ?>
                
                <?php if (!empty($cartItems)): ?>
                <div class="form">
                    <div class="cart-wrapper">
                        <div class="row">
                            <div class="col-12">
                                <form action="<?php echo SITE_URL; ?>/cart.php" method="POST">
                                    <table class="table-responsive cart-wrap">
                                        <thead>
                                            <tr>
                                                <th class="images images-b">Image</th>
                                                <th class="product-2">Nom du Produit</th>
                                                <th class="pr">Quantité</th>
                                                <th class="ptice">Prix</th>
                                                <th class="stock">Total</th>
                                                <th class="remove remove-b">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cartItems as $item): ?>
                                            <tr>
                                                <td class="images">
                                                    <img src="<?php echo getProductImage($item['product']['image'] ?? null); ?>" alt="<?php echo htmlspecialchars($item['product']['name']); ?>">
                                                </td>
                                                <td class="product">
                                                    <ul>
                                                        <li class="first-cart">
                                                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo (string)$item['product']['_id']; ?>">
                                                                <?php echo htmlspecialchars($item['product']['name']); ?>
                                                            </a>
                                                        </li>
                                                        <li>Marque : Syrina Bee</li>
                                                        <?php if (!empty($item['product']['weight'])): ?>
                                                        <li>Poids : <?php echo htmlspecialchars($item['product']['weight']); ?></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </td>
                                                <td class="stock">
                                                    <ul class="input-style">
                                                        <li class="quantity cart-plus-minus">
                                                            <input type="text" class="qty-input" data-product-id="<?php echo (string)$item['product']['_id']; ?>" data-price="<?php echo $item['price']; ?>" value="<?php echo $item['quantity']; ?>" />
                                                        </li>
                                                    </ul>
                                                </td>
                                                <td class="ptice"><?php echo formatPrice($item['price']); ?></td>
                                                <td class="stock item-total" data-product-id="<?php echo (string)$item['product']['_id']; ?>"><?php echo formatPrice($item['total']); ?></td>
                                                <td class="action">
                                                    <ul>
                                                        <li class="w-btn">
                                                            <a data-bs-toggle="tooltip" data-bs-html="true" title="Supprimer" href="<?php echo SITE_URL; ?>/cart.php?action=remove&id=<?php echo (string)$item['product']['_id']; ?>">
                                                                <i class="fi flaticon-delete"></i>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    
                                    <div class="submit-btn-area">
                                        <ul>
                                            <li><span id="cart-status" style="color: #28a745; display: none;"><i class="fa fa-check"></i> Mis à jour</span></li>
                                        </ul>
                                    </div>
                                </form>
                                
                                <div class="cart-product-list" id="cart-summary">
                                    <ul>
                                        <li>Nombre de produits<span id="product-count">( <?php echo str_pad($productCount, 2, '0', STR_PAD_LEFT); ?> )</span></li>
                                        <li>Sous-total<span id="subtotal"><?php echo formatPrice($subtotal); ?></span></li>
                                        <li>Frais de livraison<span id="shipping"><?php echo $shipping > 0 ? formatPrice($shipping) : 'Gratuit'; ?></span></li>
                                        <li id="free-shipping-note" style="color: #d4a762; <?php echo $subtotal >= $freeShippingMin ? 'display:none;' : ''; ?>"><i class="fa fa-info-circle"></i> Livraison gratuite à partir de <span id="free-shipping-min"><?php echo number_format($freeShippingMin, 0); ?></span> DT</li>
                                        <li class="cart-b">Total<span id="total"><?php echo formatPrice($total); ?></span></li>
                                    </ul>
                                </div>
                                
                                <div class="cart-product-list" style="background: #fff8e7; margin-top: 15px;">
                                    <ul>
                                        <li style="color: #d4a762;"><i class="fa fa-money"></i> Paiement à la livraison uniquement</li>
                                        <li style="color: #d4a762;"><i class="fa fa-truck"></i> Livraison partout en Tunisie</li>
                                    </ul>
                                </div>

                                <div class="submit-btn-area">
                                    <ul>
                                        <li><a class="theme-btn" href="<?php echo SITE_URL; ?>/shop.php" style="background: transparent; border: 2px solid #d4a762; color: #d4a762;"><i class="fa fa-angle-double-left"></i> Continuer vos achats</a></li>
                                        <li><a class="theme-btn" href="<?php echo SITE_URL; ?>/checkout.php">Passer la commande <i class="fa fa-angle-double-right"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- Empty Cart -->
                <div class="text-center" style="padding: 60px 20px;">
                    <div style="font-size: 80px; color: #ddd; margin-bottom: 20px;">
                        <i class="fa fa-shopping-cart"></i>
                    </div>
                    <h2 style="margin-bottom: 15px;">Votre panier est vide</h2>
                    <p style="color: #666; margin-bottom: 30px;">Vous n'avez pas encore ajouté de produits à votre panier.</p>
                    <a class="theme-btn" href="<?php echo SITE_URL; ?>/shop.php">Découvrir nos produits <i class="fa fa-angle-double-right"></i></a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- cart-area end -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    let updateTimeout = null;
    const cartStatus = document.getElementById('cart-status');
    
    // Function to update cart via AJAX
    function updateCart(productId, quantity) {
        // Show updating indicator
        if (cartStatus) {
            cartStatus.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mise à jour...';
            cartStatus.style.color = '#d4a762';
            cartStatus.style.display = 'inline';
        }
        
        fetch('<?php echo SITE_URL; ?>/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'ajax_update=1&product_id=' + encodeURIComponent(productId) + '&quantity=' + encodeURIComponent(quantity)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update item totals
                for (let pid in data.itemTotals) {
                    const itemTotalEl = document.querySelector('.item-total[data-product-id="' + pid + '"]');
                    if (itemTotalEl) {
                        itemTotalEl.textContent = data.itemTotals[pid];
                    }
                }
                
                // Update summary
                document.getElementById('product-count').textContent = '( ' + data.productCount + ' )';
                document.getElementById('subtotal').textContent = data.subtotal;
                document.getElementById('shipping').textContent = data.shipping;
                document.getElementById('total').textContent = data.total;
                
                // Show/hide free shipping note
                const freeShippingNote = document.getElementById('free-shipping-note');
                if (freeShippingNote) {
                    freeShippingNote.style.display = data.showFreeShippingNote ? '' : 'none';
                    document.getElementById('free-shipping-min').textContent = data.freeShippingMin;
                }
                
                // Show success
                if (cartStatus) {
                    cartStatus.innerHTML = '<i class="fa fa-check"></i> Mis à jour';
                    cartStatus.style.color = '#28a745';
                    setTimeout(() => { cartStatus.style.display = 'none'; }, 2000);
                }
                
                // Remove row if quantity is 0
                if (quantity <= 0) {
                    const row = document.querySelector('.qty-input[data-product-id="' + productId + '"]');
                    if (row) {
                        row.closest('tr').remove();
                    }
                }
            }
        })
        .catch(error => {
            console.error('Cart update error:', error);
            if (cartStatus) {
                cartStatus.innerHTML = '<i class="fa fa-times"></i> Erreur';
                cartStatus.style.color = '#dc3545';
            }
        });
    }
    
    // Attach event listeners to quantity inputs
    document.querySelectorAll('.qty-input').forEach(function(input) {
        // Handle plus/minus buttons from cart-plus-minus
        const wrapper = input.closest('.cart-plus-minus');
        
        // Listen for input changes
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const quantity = parseInt(this.value) || 0;
            updateCart(productId, quantity);
        });
        
        // Listen for typing with debounce
        input.addEventListener('input', function() {
            if (updateTimeout) clearTimeout(updateTimeout);
            
            const productId = this.dataset.productId;
            const quantity = parseInt(this.value) || 0;
            
            updateTimeout = setTimeout(() => {
                updateCart(productId, quantity);
            }, 600);
        });
    });
    
    // Override the cart-plus-minus buttons behavior
    document.querySelectorAll('.cart-plus-minus .dec, .cart-plus-minus .inc').forEach(function(btn) {
        btn.addEventListener('click', function() {
            setTimeout(() => {
                const input = this.closest('.cart-plus-minus').querySelector('.qty-input');
                if (input) {
                    const productId = input.dataset.productId;
                    const quantity = parseInt(input.value) || 0;
                    updateCart(productId, quantity);
                }
            }, 100);
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
