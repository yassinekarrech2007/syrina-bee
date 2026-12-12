<?php
/**
 * Header Include for Inner Pages
 * Syrina Bee - Original Template Design
 */

// Get cart data
$cart = getCart();
$cartCount = 0;
$cartTotal = 0;

// Cart is stored as [productId => quantity]
if (!empty($cart)) {
    $cartCount = array_sum($cart);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Syrina Bee">
    <link rel="shortcut icon" type="image/png" href="<?php echo ASSETS_PATH; ?>images/favicon.png">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- CSS Files -->
    <link href="<?php echo ASSETS_PATH; ?>css/themify-icons.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/flaticon.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/animate.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/owl.carousel.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/owl.theme.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/slick.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/slick-theme.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/owl.transitions.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/odometer-theme-default.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/jquery.fancybox.css" rel="stylesheet">
    <link href="<?php echo ASSETS_PATH; ?>css/style.css" rel="stylesheet">
    <!-- Custom styles -->
    <style>
        /* Logo styles - match original template */
        .site-header .navigation .navbar-header .navbar-brand img {
            margin-right: 10px;
            margin-top: -10px;
            height: 80px;
            width: auto;
        }
        
        .shop-section .product-list .product-wrap .product-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        .shop-section .product-list .product-wrap .product-item .product-img {
            float: left;
            width: 250px;
            min-width: 250px;
            padding: 30px;
        }
        .shop-section .product-list .product-wrap .product-item .product-img img {
            max-width: 100%;
            height: auto;
        }
        .shop-section .product-list .product-wrap .product-item .product-content {
            overflow: hidden;
            flex: 1;
            padding: 20px;
        }
        @media (max-width: 767px) {
            .shop-section .product-list .product-wrap .product-item {
                flex-direction: column;
            }
            .shop-section .product-list .product-wrap .product-item .product-img {
                width: 100%;
                min-width: auto;
            }
        }
    </style>
    <!-- Fallback preloader hide script -->
    <script>
        // Ensure preloader hides even if other JS fails
        window.addEventListener('load', function() {
            setTimeout(function() {
                var preloader = document.querySelector('.preloader');
                if (preloader) {
                    preloader.style.display = 'none';
                }
            }, 1000);
        });
    </script>
</head>

<body>
    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <!-- start preloader -->
        <div class="preloader">
            <div class="inner">
                <span class="icon"><i><img src="<?php echo ASSETS_PATH; ?>images/bee.png" alt=""></i></span>
            </div>
        </div>
        <!-- end preloader -->

        <!-- Start header -->
        <header id="header" class="site-header header-style-2">
            <nav class="navigation navbar navbar-expand-lg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggler open-btn">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar first-angle"></span>
                                    <span class="icon-bar middle-angle"></span>
                                    <span class="icon-bar last-angle"></span>
                                </button>
                                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/">
                                    <img src="<?php echo ASSETS_PATH; ?>images/annahl-logo.png" alt="<?php echo htmlspecialchars(getSetting('site_name', SITE_NAME)); ?>"><?php echo htmlspecialchars(getSetting('site_name', SITE_NAME)); ?>
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div id="navbar" class="collapse navbar-collapse navigation-holder">
                                <a class="menu-close" href="#"><i class="fi flaticon-cancel"></i></a>
                                <ul class="nav navbar-nav me-auto mb-2 mb-lg-0">
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/">Accueil</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/shop.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'shop.php' || basename($_SERVER['PHP_SELF']) == 'product.php' ? 'active' : ''; ?>">Boutique</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">À propos</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="header-right d-flex">
                                <div class="header-profile-form-wrapper">
                                    <button class="profile-toggle-btn"><i class="fi flaticon-user"></i></button>
                                    <div class="header-profile-content">
                                        <ul>
                                            <li><a href="<?php echo SITE_URL; ?>/track-order.php">Suivre commande</a></li>
                                            <li><a href="<?php echo SITE_URL; ?>/cart.php">Panier</a></li>
                                            <li><a href="<?php echo SITE_URL; ?>/checkout.php">Commander</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="mini-cart">
                                    <button class="cart-toggle-btn">
                                        <i class="fi flaticon-bag"></i>
                                        <span class="cart-count"><?php echo $cartCount; ?></span>
                                    </button>
                                    <div class="mini-cart-content">
                                        <button class="mini-cart-close"><i class="ti-close"></i></button>
                                        <div class="mini-cart-items">
                                            <?php if (empty($cart)): ?>
                                                <p class="text-center py-4">Votre panier est vide</p>
                                            <?php else: ?>
                                                <?php 
                                                $productModel = new Product();
                                                $miniCartTotal = 0;
                                                foreach ($cart as $productId => $quantity): 
                                                    $product = $productModel->getById($productId);
                                                    if ($product):
                                                        $price = !empty($product['sale_price']) ? $product['sale_price'] : $product['price'];
                                                        $miniCartTotal += $price * $quantity;
                                                ?>
                                                <div class="mini-cart-item clearfix">
                                                    <div class="mini-cart-item-image">
                                                        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $productId; ?>">
                                                            <?php if (!empty($product['image'])): ?>
                                                                <img src="<?php echo UPLOADS_URL; ?>products/<?php echo $product['image']; ?>" alt="">
                                                            <?php else: ?>
                                                                <img src="<?php echo ASSETS_PATH; ?>images/product/1.png" alt="">
                                                            <?php endif; ?>
                                                        </a>
                                                    </div>
                                                    <div class="mini-cart-item-des">
                                                        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $productId; ?>">
                                                            <?php echo htmlspecialchars($product['name']); ?>
                                                        </a>
                                                        <span class="mini-cart-item-price"><?php echo formatPrice($price); ?></span>
                                                        <span class="mini-cart-item-quantity">x <?php echo $quantity; ?></span>
                                                    </div>
                                                </div>
                                                <?php 
                                                    endif;
                                                endforeach; 
                                                ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="mini-cart-action clearfix">
                                            <span class="mini-checkout-price">Total: <?php echo formatPrice($miniCartTotal ?? 0); ?></span>
                                            <div class="mini-btn">
                                                <a href="<?php echo SITE_URL; ?>/checkout.php" class="view-cart-btn s1">Commander</a>
                                                <a href="<?php echo SITE_URL; ?>/cart.php" class="view-cart-btn">Voir Panier</a>
                                            </div>
                                        </div>
                                        <div class="visible-icon">
                                            <img src="<?php echo ASSETS_PATH; ?>images/shop/mini-cart/bee2.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header>
        <!-- end of header -->
