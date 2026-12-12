<?php
/**
 * Admin Categories List
 * Syrina Bee
 */

$pageTitle = 'Gestion des catégories';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Category.php';

$categoryModel = new Category();

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = sanitize($_GET['delete']);
    $category = $categoryModel->getById($deleteId);
    
    if ($category) {
        // Delete category image if exists
        if (isset($category['image']) && $category['image']) {
            deleteImage($category['image']);
        }
        
        if ($categoryModel->delete($deleteId)) {
            setFlashMessage('success', 'Catégorie supprimée avec succès.');
        } else {
            setFlashMessage('error', 'Erreur lors de la suppression.');
        }
    }
    
    redirect(SITE_URL . '/admin/categories.php');
}

$categories = $categoryModel->getAll();
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fa fa-folder"></i> Gestion des catégories</h1>
        <a href="<?php echo SITE_URL; ?>/admin/category-add.php" class="btn btn-primary">
            <i class="fa fa-plus"></i> Ajouter une catégorie
        </a>
    </div>
</div>

<?php displayFlashMessage(); ?>

<!-- Categories Table -->
<div class="card">
    <div class="card-body">
        <?php if (!empty($categories)): ?>
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td>
                            <img src="<?php echo getCategoryImage($category['image'] ?? null); ?>" 
                                 alt="" class="product-thumb">
                        </td>
                        <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                        <td><?php echo truncateText($category['description'] ?? '', 80); ?></td>
                        <td>
                            <?php if ($category['status'] === 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo (string)$category['_id']; ?>" 
                                   class="btn btn-info" title="Voir" target="_blank">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/category-edit.php?id=<?php echo (string)$category['_id']; ?>" 
                                   class="btn btn-primary" title="Modifier">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/admin/categories.php?delete=<?php echo (string)$category['_id']; ?>" 
                                   class="btn btn-danger" title="Supprimer"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie?');">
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
            <i class="fa fa-folder-open"></i>
            <h3>Aucune catégorie</h3>
            <p>Commencez par ajouter votre première catégorie.</p>
            <a href="<?php echo SITE_URL; ?>/admin/category-add.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Ajouter une catégorie
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
