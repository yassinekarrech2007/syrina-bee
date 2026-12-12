<?php
/**
 * Homepage
 * Syrina Bee - Using Original Template Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Product.php';
require_once 'includes/Category.php';

$pageTitle = 'Accueil';

// Get featured products
$productModel = new Product();
$featuredProducts = $productModel->getFeatured(8);

// Get all active products if no featured ones
if (empty($featuredProducts)) {
    $featuredProducts = $productModel->getActive(8);
}

// Get categories
$categoryModel = new Category();
$categories = $categoryModel->getActive();

include 'includes/header-home.php';
?>

        <!-- start of hero -->
        <section class="hero hero-style-1">
            <div class="hero-slider">
                <div class="slide">
                    <img src="<?php echo ASSETS_PATH; ?>images/slider/slide-1.jpg" alt class="slider-bg">
                    <div class="container">
                        <div class="row">
                            <div class="col col-lg-5 slide-caption">
                                <div class="slide-title">
                                    <h2><span>Miel</span> Naturel <span>100% Pur</span></h2>
                                </div>
                                <div class="btns">
                                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn theme-btn">Découvrir <i class="fa fa-angle-double-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="right-image">
                        <div class="simg-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-1.png" alt=""></div>
                        <div class="simg-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
                    </div>
                    <div class="hero-shape-img"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
                </div>
            </div>
        </section>
        <!-- end of hero slider -->

        <!-- category-area-start -->
        <section class="category-area section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="category-wrap">
                            <div class="category-title">
                                <h2>Nos Catégories de Miel</h2>
                                <p>Découvrez notre sélection de miels naturels et biologiques, récoltés avec soin par nos apiculteurs passionnés en Tunisie.</p>
                            </div>
                            <?php if (!empty($categories)): ?>
                                <?php $count = 0; foreach ($categories as $category): if ($count >= 3) break; $count++; ?>
                                <div class="category-item">
                                    <div class="category-icon">
                                        <img src="<?php echo ASSETS_PATH; ?>images/category/icon-<?php echo $count; ?>.png" alt="">
                                    </div>
                                    <div class="category-content">
                                        <h2><a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo (string)$category['_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></h2>
                                        <p><?php echo htmlspecialchars($category['description'] ?? 'Miel de qualité premium'); ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="category-item">
                                    <div class="category-icon">
                                        <img src="<?php echo ASSETS_PATH; ?>images/category/icon-1.png" alt="">
                                    </div>
                                    <div class="category-content">
                                        <h2><a href="<?php echo SITE_URL; ?>/shop.php">Miel de Thym</a></h2>
                                        <p>Miel aux propriétés antiseptiques, idéal pour les maux de gorge.</p>
                                    </div>
                                </div>
                                <div class="category-item">
                                    <div class="category-icon">
                                        <img src="<?php echo ASSETS_PATH; ?>images/category/icon-2.png" alt="">
                                    </div>
                                    <div class="category-content">
                                        <h2><a href="<?php echo SITE_URL; ?>/shop.php">Miel de Jujubier</a></h2>
                                        <p>Le fameux miel Sidr, rare et précieux aux vertus exceptionnelles.</p>
                                    </div>
                                </div>
                                <div class="category-item">
                                    <div class="category-icon">
                                        <img src="<?php echo ASSETS_PATH; ?>images/category/icon-3.png" alt="">
                                    </div>
                                    <div class="category-content">
                                        <h2><a href="<?php echo SITE_URL; ?>/shop.php">Miel d'Eucalyptus</a></h2>
                                        <p>Excellent pour les voies respiratoires et le système immunitaire.</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="category-img">
                            <img src="<?php echo ASSETS_PATH; ?>images/category/category.jpg" alt="">
                            <div class="ct-img"><img src="<?php echo ASSETS_PATH; ?>images/category/icon-4.png" alt=""></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- category-area-end -->

        <!-- product-area-start -->
        <section class="product-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="section-title">
                            <h2>100% Miel <span>Naturel</span></h2>
                            <p>Découvrez nos produits de qualité premium, récoltés de manière traditionnelle.</p>
                        </div>
                    </div>
                </div>
                <div class="product-wrap">
                    <div class="row align-items-center">
                        <?php if (!empty($featuredProducts)): ?>
                            <?php foreach ($featuredProducts as $product): ?>
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="product-item">
                                    <div class="product-img">
                                        <img src="<?php echo getProductImage($product['image'] ?? null); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <ul>
                                            <li><a data-bs-toggle="tooltip" data-bs-html="true" title="Ajouter au panier" href="<?php echo SITE_URL; ?>/cart.php?action=add&id=<?php echo (string)$product['_id']; ?>"><i class="fi flaticon-shopping-cart"></i></a></li>
                                            <li><a data-bs-toggle="tooltip" data-bs-html="true" title="Voir détails" href="<?php echo SITE_URL; ?>/product.php?id=<?php echo (string)$product['_id']; ?>"><i class="fi ti-eye"></i></a></li>
                                        </ul>
                                        <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                        <div class="offer-thumb">
                                            <span>-<?php echo round((($product['price'] - $product['sale_price']) / $product['price']) * 100); ?>%</span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-content">
                                        <h3><a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo (string)$product['_id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                                        <div class="product-btm">
                                            <div class="product-price">
                                                <ul>
                                                    <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                                        <li><?php echo formatPrice($product['sale_price']); ?></li>
                                                        <li><?php echo formatPrice($product['price']); ?></li>
                                                    <?php else: ?>
                                                        <li><?php echo formatPrice($product['price']); ?></li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                            <div class="product-ratting">
                                                <ul>
                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center">
                                <p>Aucun produit disponible pour le moment.</p>
                                <p><a href="<?php echo SITE_URL; ?>/admin/">Visitez le panneau d'administration</a> pour ajouter des produits.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="view-btn text-center mt-4">
                    <a class="theme-btn" href="<?php echo SITE_URL; ?>/shop.php">Voir tout <i class="fa fa-angle-double-right"></i></a>
                </div>
            </div>
        </section>
        <!-- product-area-end -->

        <!-- offer-area-start -->
        <section class="offer-area section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="offer-img">
                            <img src="<?php echo ASSETS_PATH; ?>images/honey.png" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="offer-wrap">
                            <div class="offer-title">
                                <small>Offre Spéciale</small>
                                <h2>Miel 100% Naturel <span>Livraison Gratuite</span> <br> à partir de 200 DT</h2>
                            </div>
                            <p>Profitez de la livraison gratuite pour toute commande supérieure à 200 DT. Paiement à la livraison disponible partout en Tunisie.</p>
                            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn theme-btn" tabindex="0">Commander <i class="fa fa-angle-double-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- offer-area-end -->

        <!-- service-area-start -->
        <div class="service-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="service-item">
                            <div class="service-icon">
                                <span><img draggable="false" src="<?php echo ASSETS_PATH; ?>images/support/1.png" alt=""></span>
                            </div>
                            <div class="service-icon-text">
                                <h2>Livraison Gratuite</h2>
                                <span>Pour commandes +200 DT</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="service-item">
                            <div class="service-icon">
                                <span><img draggable="false" src="<?php echo ASSETS_PATH; ?>images/support/2.png" alt=""></span>
                            </div>
                            <div class="service-icon-text">
                                <h2>Paiement à la Livraison</h2>
                                <span>Payez à la réception</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="service-item">
                            <div class="service-icon">
                                <span><img draggable="false" src="<?php echo ASSETS_PATH; ?>images/support/3.png" alt=""></span>
                            </div>
                            <div class="service-icon-text">
                                <h2>Support Client</h2>
                                <span>Disponible 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- service-area-end -->

        <!-- testimonial-area-start -->
        <section class="testimonial-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="section-title">
                            <h2>Témoignages <span>Clients</span></h2>
                            <p>Découvrez ce que nos clients disent de nos produits et services.</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-wrap">
                    <div class="testimonial-active">
                        <div class="testimonial-item">
                            <div class="testimonial-img">
                                <div class="initials-avatar" style="width: 120px; height: 120px; background: linear-gradient(135deg, #d4a762, #c49652); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <span style="color: #fff; font-size: 36px; font-weight: 600;">AB</span>
                                </div>
                                <div class="t-quote">
                                    <i class="fi flaticon-left-quote"></i>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <p>Excellent miel de qualité! La livraison était rapide et le produit est vraiment authentique. Je recommande vivement Syrina Bee pour tous ceux qui cherchent du vrai miel naturel tunisien.</p>
                                <div class="testimonial-author">
                                    <h3>Ahmed Ben Ali</h3>
                                    <span>Tunis</span>
                                </div>
                                <div class="t-content-quote">
                                    <i class="fi flaticon-left-quote"></i>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-item">
                            <div class="testimonial-img">
                                <div class="initials-avatar" style="width: 120px; height: 120px; background: linear-gradient(135deg, #d4a762, #c49652); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <span style="color: #fff; font-size: 36px; font-weight: 600;">MA</span>
                                </div>
                                <div class="t-quote">
                                    <i class="fi flaticon-left-quote"></i>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <p>Le miel de thym est incroyable! Il a vraiment aidé avec mes problèmes de gorge. Le paiement à la livraison est très pratique. Service client excellent!</p>
                                <div class="testimonial-author">
                                    <h3>Mohamed Amine</h3>
                                    <span>Sfax</span>
                                </div>
                                <div class="t-content-quote">
                                    <i class="fi flaticon-left-quote"></i>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-item">
                            <div class="testimonial-img">
                                <div class="initials-avatar" style="width: 120px; height: 120px; background: linear-gradient(135deg, #d4a762, #c49652); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <span style="color: #fff; font-size: 36px; font-weight: 600;">YT</span>
                                </div>
                                <div class="t-quote">
                                    <i class="fi flaticon-left-quote"></i>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <p>J'ai commandé le miel de jujubier (Sidr) et je suis très satisfait. Le goût est authentique et la qualité est au rendez-vous. Merci Syrina Bee!</p>
                                <div class="testimonial-author">
                                    <h3>Youssef Trabelsi</h3>
                                    <span>Sousse</span>
                                </div>
                                <div class="t-content-quote">
                                    <i class="fi flaticon-left-quote"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- testimonial-area-end -->

<?php include 'includes/footer.php'; ?>
