<?php
/**
 * Single Product Page
 * Syrina Bee - Using Original Template Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Product.php';
require_once 'includes/Category.php';

$productModel = new Product();
$categoryModel = new Category();

// Get product ID
$productId = isset($_GET['id']) ? sanitize($_GET['id']) : null;

if (!$productId) {
    redirect(SITE_URL . '/shop.php');
}

$product = $productModel->getById($productId);

if (!$product) {
    setFlashMessage('error', 'Produit non trouvé.');
    redirect(SITE_URL . '/shop.php');
}

$pageTitle = $product['name'];

// Get category name
$categoryName = 'Produits';
if (!empty($product['category_id'])) {
    $category = $categoryModel->getById($product['category_id']);
    if ($category) {
        $categoryName = $category['name'];
    }
}

// Get related products from same category
$relatedProducts = [];
if (!empty($product['category_id'])) {
    $allCategoryProducts = $productModel->getByCategory($product['category_id']);
    foreach ($allCategoryProducts as $p) {
        if ((string)$p['_id'] !== (string)$product['_id'] && count($relatedProducts) < 4) {
            $relatedProducts[] = $p;
        }
    }
}
// If not enough related products, get other active products
if (count($relatedProducts) < 4) {
    $otherProducts = $productModel->getActive(8);
    foreach ($otherProducts as $p) {
        if ((string)$p['_id'] !== (string)$product['_id'] && count($relatedProducts) < 4) {
            $found = false;
            foreach ($relatedProducts as $rp) {
                if ((string)$rp['_id'] === (string)$p['_id']) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $relatedProducts[] = $p;
            }
        }
    }
}

include 'includes/header.php';
?>

        <!-- tp-breadcumb-area start -->
        <section class="tp-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tp-breadcumb-wrap">
                            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                            <ul>
                                <li><a href="<?php echo SITE_URL; ?>/">Accueil</a></li>
                                <li><a href="<?php echo SITE_URL; ?>/shop.php">Boutique</a></li>
                                <li><span><?php echo htmlspecialchars($product['name']); ?></span></li>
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

        <!-- product-single-section start -->
        <div class="product-single-section section-padding">
            <div class="container">
                <?php displayFlashMessage(); ?>
                
                <div class="product-details">
                    <div class="row align-items-center">
                        <div class="col-lg-5">
                            <div class="product-single-img">
                                <?php 
                                $hasGallery = !empty($product['gallery']) && count($product['gallery']) > 0;
                                $mainImage = getProductImage($product['image'] ?? null, 'images/product-details/1.jpg');
                                ?>
                                
                                <?php if ($hasGallery): ?>
                                <!-- Multiple images - use carousel -->
                                <div class="product-active owl-carousel">
                                    <div class="item">
                                        <img src="<?php echo $mainImage; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <?php foreach ($product['gallery'] as $galleryImage): ?>
                                    <div class="item">
                                        <img src="<?php echo UPLOADS_URL; ?>products/<?php echo $galleryImage; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="product-thumbnil-active owl-carousel">
                                    <div class="item">
                                        <img src="<?php echo $mainImage; ?>" alt="">
                                    </div>
                                    <?php foreach ($product['gallery'] as $galleryImage): ?>
                                    <div class="item">
                                        <img src="<?php echo UPLOADS_URL; ?>products/<?php echo $galleryImage; ?>" alt="">
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php else: ?>
                                <!-- Single image - no carousel -->
                                <div class="single-product-image">
                                    <img src="<?php echo $mainImage; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; border-radius: 8px;">
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="product-single-content">
                                <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                <h6>
                                    <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                        <span style="text-decoration: line-through; color: #999; font-size: 0.85em; margin-right: 10px;"><?php echo formatPrice($product['price']); ?></span>
                                        <?php echo formatPrice($product['sale_price']); ?>
                                    <?php else: ?>
                                        <?php echo formatPrice($product['price']); ?>
                                    <?php endif; ?>
                                </h6>
                                <ul class="rating">
                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                    <li><i class="fa fa-star" aria-hidden="true"></i></li>
                                </ul>
                                <div class="product-short-desc">
                                    <?php 
                                    $shortDesc = $product['short_description'] ?? '';
                                    if (empty($shortDesc) && !empty($product['description'])) {
                                        // Get first 200 chars of description, strip HTML for short preview
                                        $shortDesc = strip_tags($product['description']);
                                        $shortDesc = strlen($shortDesc) > 200 ? substr($shortDesc, 0, 200) . '...' : $shortDesc;
                                    }
                                    if (empty($shortDesc)) {
                                        $shortDesc = 'Découvrez notre miel de qualité supérieure, 100% naturel et récolté avec soin en Tunisie.';
                                    }
                                    echo '<p>' . htmlspecialchars($shortDesc) . '</p>';
                                    ?>
                                </div>
                                
                                <?php if (!empty($product['weight'])): ?>
                                <div class="product-filter-item color filter-size">
                                    <div class="color-name">
                                        <span>Poids :</span>
                                        <ul>
                                            <li class="color"><input id="wa1" type="radio" name="size" value="<?php echo htmlspecialchars($product['weight']); ?>" checked>
                                                <label for="wa1"><?php echo htmlspecialchars($product['weight']); ?></label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <div class="product-stock-info" style="margin-bottom: 20px;">
                                    <?php if ($product['stock'] > 0): ?>
                                        <span style="color: #28a745;"><i class="fa fa-check-circle"></i> En stock (<?php echo $product['stock']; ?> disponibles)</span>
                                    <?php else: ?>
                                        <span style="color: #dc3545;"><i class="fa fa-times-circle"></i> Rupture de stock</span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($product['stock'] > 0): ?>
                                <div class="pro-single-btn">
                                    <form action="<?php echo SITE_URL; ?>/cart.php" method="GET" style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="id" value="<?php echo (string)$product['_id']; ?>">
                                        <div class="quantity cart-plus-minus">
                                            <input type="text" name="quantity" value="1" class="qty-input">
                                            <div class="dec qtybutton">-</div>
                                            <div class="inc qtybutton">+</div>
                                        </div>
                                        <button type="submit" class="theme-btn"><i class="fi flaticon-shopping-cart"></i> Ajouter au panier</button>
                                    </form>
                                </div>
                                <?php else: ?>
                                <div class="pro-single-btn">
                                    <span class="theme-btn" style="background: #ccc; cursor: not-allowed;">Produit indisponible</span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="product-features" style="margin-top: 25px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                                    <div class="row">
                                        <div class="col-md-4 col-6 mb-2">
                                            <div style="text-align: center;">
                                                <i class="fa fa-truck" style="font-size: 24px; color: #d4a762; margin-bottom: 5px;"></i>
                                                <p style="font-size: 12px; margin: 0;">Livraison Tunisie</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-6 mb-2">
                                            <div style="text-align: center;">
                                                <i class="fa fa-money" style="font-size: 24px; color: #d4a762; margin-bottom: 5px;"></i>
                                                <p style="font-size: 12px; margin: 0;">Paiement à la livraison</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-6 mb-2">
                                            <div style="text-align: center;">
                                                <i class="fa fa-leaf" style="font-size: 24px; color: #d4a762; margin-bottom: 5px;"></i>
                                                <p style="font-size: 12px; margin: 0;">100% Naturel</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="social-share">
                                    <span>Partager : </span>
                                    <ul class="socialLinks">
                                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/product.php?id=' . (string)$product['_id']); ?>" target="_blank"><i class="fa fa-facebook"></i></a></li>
                                        <li><a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/product.php?id=' . (string)$product['_id']); ?>&text=<?php echo urlencode($product['name']); ?>" target="_blank"><i class="fa fa-twitter"></i></a></li>
                                        <li><a href="https://wa.me/?text=<?php echo urlencode($product['name'] . ' - ' . SITE_URL . '/product.php?id=' . (string)$product['_id']); ?>" target="_blank"><i class="fa fa-whatsapp"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product Tabs -->
                <div class="product-tab-area">
                    <ul class="nav nav-mb-3 main-tab" id="tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="descripton-tab" data-bs-toggle="pill"
                                data-bs-target="#descripton" type="button" role="tab" aria-controls="descripton"
                                aria-selected="true">Description</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="Information-tab" data-bs-toggle="pill"
                                data-bs-target="#Information" type="button" role="tab" aria-controls="Information"
                                aria-selected="false">Informations</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="descripton" role="tabpanel"
                            aria-labelledby="descripton-tab">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="Descriptions-item">
                                            <?php echo $product['description'] ?? '<p>Aucune description disponible pour ce produit.</p>'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Information" role="tabpanel" aria-labelledby="Information-tab">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="Descriptions-item">
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <th>Catégorie</th>
                                                        <td><?php echo htmlspecialchars($categoryName); ?></td>
                                                    </tr>
                                                    <?php if (!empty($product['weight'])): ?>
                                                    <tr>
                                                        <th>Poids</th>
                                                        <td><?php echo htmlspecialchars($product['weight']); ?></td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <tr>
                                                        <th>Disponibilité</th>
                                                        <td><?php echo $product['stock'] > 0 ? 'En stock' : 'Rupture de stock'; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Origine</th>
                                                        <td>Tunisie</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Qualité</th>
                                                        <td>100% Naturel</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- product-single-section end -->

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
        <section class="product-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <span>Notre Sélection</span>
                            <h2>Produits Similaires</h2>
                        </div>
                    </div>
                </div>
                <div class="product-wrap">
                    <div class="row align-items-center">
                        <?php foreach ($relatedProducts as $relatedProduct): ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="product-item">
                                <div class="product-img">
                                    <img src="<?php echo getProductImage($relatedProduct['image'] ?? null); ?>" alt="<?php echo htmlspecialchars($relatedProduct['name']); ?>">
                                    <ul>
                                        <li><a data-bs-toggle="tooltip" data-bs-html="true" title="Ajouter au panier" href="<?php echo SITE_URL; ?>/cart.php?action=add&id=<?php echo (string)$relatedProduct['_id']; ?>"><i class="fi flaticon-shopping-cart"></i></a></li>
                                        <li><a data-bs-toggle="tooltip" data-bs-html="true" title="Voir détails" href="<?php echo SITE_URL; ?>/product.php?id=<?php echo (string)$relatedProduct['_id']; ?>"><i class="fi ti-eye"></i></a></li>
                                    </ul>
                                    <?php if (!empty($relatedProduct['sale_price']) && $relatedProduct['sale_price'] < $relatedProduct['price']): ?>
                                    <div class="offer-thumb">
                                        <span>-<?php echo round((($relatedProduct['price'] - $relatedProduct['sale_price']) / $relatedProduct['price']) * 100); ?>%</span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-content">
                                    <h3><a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo (string)$relatedProduct['_id']; ?>"><?php echo htmlspecialchars($relatedProduct['name']); ?></a></h3>
                                    <div class="product-btm">
                                        <div class="product-price">
                                            <ul>
                                                <?php if (!empty($relatedProduct['sale_price']) && $relatedProduct['sale_price'] < $relatedProduct['price']): ?>
                                                    <li><?php echo formatPrice($relatedProduct['sale_price']); ?></li>
                                                    <li><?php echo formatPrice($relatedProduct['price']); ?></li>
                                                <?php else: ?>
                                                    <li><?php echo formatPrice($relatedProduct['price']); ?></li>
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
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <!-- Related Products end -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity buttons for cart-plus-minus
    var cartPlusMinus = document.querySelectorAll('.cart-plus-minus');
    cartPlusMinus.forEach(function(element) {
        var input = element.querySelector('input');
        var dec = element.querySelector('.dec');
        var inc = element.querySelector('.inc');
        
        if (dec) {
            dec.addEventListener('click', function() {
                var value = parseInt(input.value) || 1;
                if (value > 1) {
                    input.value = value - 1;
                }
            });
        }
        
        if (inc) {
            inc.addEventListener('click', function() {
                var value = parseInt(input.value) || 1;
                input.value = value + 1;
            });
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
