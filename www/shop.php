<?php
/**
 * Shop Page
 * Syrina Bee - Using Original Template Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Product.php';
require_once 'includes/Category.php';

$pageTitle = 'Boutique';

$productModel = new Product();
$categoryModel = new Category();

// Get categories for filter
$categories = $categoryModel->getActive();

// Filter by category if specified
$categoryFilter = isset($_GET['category']) ? sanitize($_GET['category']) : null;
$searchQuery = isset($_GET['search']) ? sanitize($_GET['search']) : null;

if ($searchQuery) {
    $products = $productModel->search($searchQuery);
    $pageTitle = 'Recherche: ' . $searchQuery;
} elseif ($categoryFilter) {
    $products = $productModel->getByCategory($categoryFilter);
    $category = $categoryModel->getById($categoryFilter);
    if ($category) {
        $pageTitle = $category['name'];
    }
} else {
    $products = $productModel->getActive();
}

$totalProducts = count($products);

include 'includes/header.php';
?>

        <!-- tp-breadcumb-area start -->
        <section class="tp-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tp-breadcumb-wrap">
                            <h2><?php echo htmlspecialchars($pageTitle); ?></h2>
                            <ul>
                                <li><a href="<?php echo SITE_URL; ?>/">Accueil</a></li>
                                <li><span><?php echo htmlspecialchars($pageTitle); ?></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-shape">
                <img src="<?php echo ASSETS_PATH; ?>images/slider/hero-shape.png" alt="">
            </div>
        </section>
        <!-- tp-breadcumb-area end -->

        <!-- shop-section start -->
        <div class="shop-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="shop-filter-wrap">
                            <div class="filter-item">
                                <div class="shop-filter-item">
                                    <h2>Recherche</h2>
                                    <div class="shop-filter-search">
                                        <form action="<?php echo SITE_URL; ?>/shop.php" method="GET">
                                            <input type="text" name="search" placeholder="Rechercher..." value="<?php echo htmlspecialchars($searchQuery ?? ''); ?>">
                                            <button type="submit"><i class="ti-search"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="filter-item">
                                <div class="shop-filter-item">
                                    <h2>Catégories</h2>
                                    <ul>
                                        <li>
                                            <label class="topcoat-radio-button__label">
                                                Tous les produits
                                                <input type="radio" name="category" value="" <?php echo !$categoryFilter ? 'checked' : ''; ?> onchange="window.location.href='<?php echo SITE_URL; ?>/shop.php'">
                                                <span class="topcoat-radio-button"></span>
                                            </label>
                                        </li>
                                        <?php foreach ($categories as $cat): ?>
                                        <li>
                                            <label class="topcoat-radio-button__label">
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                                <input type="radio" name="category" value="<?php echo (string)$cat['_id']; ?>" <?php echo $categoryFilter === (string)$cat['_id'] ? 'checked' : ''; ?> onchange="window.location.href='<?php echo SITE_URL; ?>/shop.php?category=<?php echo (string)$cat['_id']; ?>'">
                                                <span class="topcoat-radio-button"></span>
                                            </label>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="filter-item">
                                <div class="shop-filter-item">
                                    <h2>Paiement</h2>
                                    <div class="payment-info-box" style="background: #f9f9f9; padding: 15px; border-radius: 5px;">
                                        <p><i class="fa fa-money" style="color: #d4a762; margin-right: 8px;"></i> Paiement à la livraison</p>
                                        <p><i class="fa fa-truck" style="color: #d4a762; margin-right: 8px;"></i> Livraison partout en Tunisie</p>
                                        <p><i class="fa fa-check-circle" style="color: #d4a762; margin-right: 8px;"></i> Livraison gratuite +50 DT</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="shop-section-top-inner">
                            <div class="shoping-list">
                                <ul class="nav nav-mb-3 main-tab" id="tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="grid-tab" data-bs-toggle="pill" data-bs-target="#grid" type="button" role="tab" aria-controls="grid" aria-selected="true"><i class="fa fa-th"></i></button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="list-tab" data-bs-toggle="pill" data-bs-target="#list" type="button" role="tab" aria-controls="list" aria-selected="false"><i class="fa fa-list"></i></button>
                                    </li>
                                </ul>
                            </div>
                            <div class="shoping-product">
                                <span>Affichage de <?php echo $totalProducts; ?> Produit(s)</span>
                            </div>
                        </div>
                        
                        <?php displayFlashMessage(); ?>
                        
                        <div class="tab-content">
                            <!-- Grid View -->
                            <div class="tab-pane fade show active" id="grid" role="tabpanel" aria-labelledby="grid-tab">
                                <div class="product-wrap">
                                    <div class="row align-items-center">
                                        <?php if (!empty($products)): ?>
                                            <?php foreach ($products as $product): ?>
                                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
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
                                                        <?php elseif (isset($product['is_new']) && $product['is_new']): ?>
                                                        <div class="offer-thumb">
                                                            <span>Nouveau</span>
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
                                            <div class="col-12 text-center py-5">
                                                <div class="no-products">
                                                    <i class="fa fa-shopping-basket fa-3x mb-3" style="color: #ccc;"></i>
                                                    <h3>Aucun produit trouvé</h3>
                                                    <?php if ($searchQuery): ?>
                                                        <p>Aucun résultat pour "<?php echo htmlspecialchars($searchQuery); ?>"</p>
                                                    <?php else: ?>
                                                        <p>Aucun produit disponible dans cette catégorie.</p>
                                                    <?php endif; ?>
                                                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn theme-btn mt-3">Voir tous les produits</a>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- List View -->
                            <div class="tab-pane fade product-list" id="list" role="tabpanel" aria-labelledby="list-tab">
                                <div class="product-wrap">
                                    <div class="row align-items-center">
                                        <?php if (!empty($products)): ?>
                                            <?php foreach ($products as $product): ?>
                                            <div class="col-xl-12 col-12">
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
                                                        <?php elseif (isset($product['is_new']) && $product['is_new']): ?>
                                                        <div class="offer-thumb">
                                                            <span>Nouveau</span>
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
                                                        <?php 
                                                        $desc = $product['description'] ?? '';
                                                        $plainDesc = strip_tags($desc);
                                                        $shortDesc = substr($plainDesc, 0, 150);
                                                        if (strlen($plainDesc) > 150) $shortDesc .= '...';
                                                        ?>
                                                        <p><?php echo htmlspecialchars($shortDesc); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="col-12 text-center py-5">
                                                <div class="no-products">
                                                    <i class="fa fa-shopping-basket fa-3x mb-3" style="color: #ccc;"></i>
                                                    <h3>Aucun produit trouvé</h3>
                                                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn theme-btn mt-3">Voir tous les produits</a>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- shop-section end -->

<?php include 'includes/footer.php'; ?>
