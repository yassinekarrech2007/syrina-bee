<?php
/**
 * Admin Products List
 * Syrina Bee
 */

$pageTitle = 'Gestion des produits';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Product.php';
require_once dirname(__DIR__) . '/includes/Category.php';

$productModel = new Product();
$categoryModel = new Category();

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = sanitize($_GET['delete']);
    $product = $productModel->getById($deleteId);
    
    if ($product) {
        // Delete product image if exists
        if ($product['image']) {
            deleteImage($product['image']);
        }
        
        if ($productModel->delete($deleteId)) {
            setFlashMessage('success', 'Produit supprimé avec succès.');
        } else {
            setFlashMessage('error', 'Erreur lors de la suppression.');
        }
    }
    
    redirect(SITE_URL . '/admin/products.php');
}

$products = $productModel->getAll();
$categories = $categoryModel->getAll();
$categoriesById = [];
foreach ($categories as $cat) {
    $categoriesById[(string)$cat['_id']] = $cat['name'];
}
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fa fa-cube"></i> Gestion des produits</h1>
        <a href="<?php echo SITE_URL; ?>/admin/product-add.php" class="btn btn-primary">
            <i class="fa fa-plus"></i> Ajouter un produit
        </a>
    </div>
</div>

<?php displayFlashMessage(); ?>

<!-- Products Table -->
<div class="card">
    <div class="card-body">
        <?php if (!empty($products)): ?>
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <img src="<?php echo getProductImage($product['image'] ?? null); ?>" 
                                 alt="" class="product-thumb">
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                            <?php if ($product['featured']): ?>
                                <span class="badge bg-warning">Vedette</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo isset($categoriesById[$product['category_id']]) ? htmlspecialchars($categoriesById[$product['category_id']]) : '-'; ?>
                        </td>
                        <td>
                            <?php if ($product['sale_price']): ?>
                                <span class="text-decoration-line-through text-muted"><?php echo formatPrice($product['price']); ?></span><br>
                                <span class="text-success"><?php echo formatPrice($product['sale_price']); ?></span>
                            <?php else: ?>
                                <?php echo formatPrice($product['price']); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product['stock'] > 10): ?>
                                <span class="badge bg-success"><?php echo $product['stock']; ?></span>
                            <?php elseif ($product['stock'] > 0): ?>
                                <span class="badge bg-warning"><?php echo $product['stock']; ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rupture</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product['status'] === 'active'): ?>
                                <span class="badge bg-success">Actif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo (string)$product['_id']; ?>" 
                                   class="btn btn-info" title="Voir" target="_blank">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/product-edit.php?id=<?php echo (string)$product['_id']; ?>" 
                                   class="btn btn-primary" title="Modifier">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/products.php?delete=<?php echo (string)$product['_id']; ?>" 
                                   class="btn btn-danger" title="Supprimer"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?');">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fa fa-cube"></i>
            <h3>Aucun produit</h3>
            <p>Commencez par ajouter votre premier produit.</p>
            <a href="<?php echo SITE_URL; ?>/admin/product-add.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Ajouter un produit
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
