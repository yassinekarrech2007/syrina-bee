<?php
/**
 * Admin Add Product
 * Syrina Bee
 */

$pageTitle = 'Ajouter Produit';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Product.php';
require_once dirname(__DIR__) . '/includes/Category.php';

$productModel = new Product();
$categoryModel = new Category();

$categories = $categoryModel->getActive();
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $short_description = sanitize($_POST['short_description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $sale_price = (float)($_POST['sale_price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $weight = sanitize($_POST['weight'] ?? '');
    $category_id = sanitize($_POST['category_id'] ?? '');
    $featured = isset($_POST['featured']) ? true : false;
    $status = sanitize($_POST['status'] ?? 'active');
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Le nom est requis.';
    }
    
    if ($price <= 0) {
        $errors['price'] = 'Le prix doit être supérieur à 0.';
    }
    
    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], 'products');
        if (isset($uploadResult['error'])) {
            $errors['image'] = $uploadResult['error'];
        } else {
            $imagePath = $uploadResult['filename'];
        }
    }
    
    // If no errors, create product
    if (empty($errors)) {
        $productData = [
            'name' => $name,
            'description' => $description,
            'short_description' => $short_description,
            'price' => $price,
            'sale_price' => $sale_price > 0 ? $sale_price : null,
            'stock' => $stock,
            'weight' => $weight,
            'category_id' => $category_id,
            'featured' => $featured,
            'status' => $status,
            'image' => $imagePath
        ];
        
        if ($productModel->create($productData)) {
            setFlashMessage('success', 'Produit créé avec succès.');
            redirect(SITE_URL . '/admin/products.php');
        } else {
            setFlashMessage('error', 'Erreur lors de la création du produit.');
        }
    }
}
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fa fa-plus"></i> Ajouter un produit</h1>
        <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<?php displayFlashMessage(); ?>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4>Informations du produit</h4>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="name">Nom du produit <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                               value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="short_description">Description courte</label>
                        <textarea id="short_description" name="short_description" class="form-control" rows="2"><?php echo isset($short_description) ? htmlspecialchars($short_description) : ''; ?></textarea>
                        <small class="text-muted">Affichée dans les listes de produits</small>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="description">Description complète</label>
                        <textarea id="description" name="description" class="form-control" rows="6"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Prix et stock</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="price">Prix (<?php echo ANNAHL_CURRENCY_SYMBOL; ?>) <span class="text-danger">*</span></label>
                                <input type="number" id="price" name="price" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" 
                                       value="<?php echo isset($price) ? $price : ''; ?>" step="0.01" min="0" required>
                                <?php if (isset($errors['price'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['price']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="sale_price">Prix promo (<?php echo ANNAHL_CURRENCY_SYMBOL; ?>)</label>
                                <input type="number" id="sale_price" name="sale_price" class="form-control" 
                                       value="<?php echo isset($sale_price) ? $sale_price : ''; ?>" step="0.01" min="0">
                                <small class="text-muted">Laisser vide si pas de promo</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="stock">Stock</label>
                                <input type="number" id="stock" name="stock" class="form-control" 
                                       value="<?php echo isset($stock) ? $stock : 0; ?>" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="weight">Poids</label>
                        <input type="text" id="weight" name="weight" class="form-control" 
                               value="<?php echo isset($weight) ? htmlspecialchars($weight) : ''; ?>" placeholder="Ex: 500g, 1kg">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4>Publication</h4>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="status">Statut</label>
                        <select id="status" name="status" class="form-control">
                            <option value="active" <?php echo (isset($status) && $status === 'active') ? 'selected' : ''; ?>>Actif</option>
                            <option value="inactive" <?php echo (isset($status) && $status === 'inactive') ? 'selected' : ''; ?>>Inactif</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="category_id">Catégorie</label>
                        <select id="category_id" name="category_id" class="form-control">
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo (string)$cat['_id']; ?>" <?php echo (isset($category_id) && $category_id === (string)$cat['_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" id="featured" name="featured" class="form-check-input" <?php echo (isset($featured) && $featured) ? 'checked' : ''; ?>>
                        <label for="featured" class="form-check-label">Produit vedette</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Image du produit</h4>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <input type="file" id="image" name="image" class="form-control <?php echo isset($errors['image']) ? 'is-invalid' : ''; ?>" accept="image/*">
                        <?php if (isset($errors['image'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['image']; ?></div>
                        <?php endif; ?>
                        <small class="text-muted">JPG, PNG, GIF, WebP. Max 5MB.</small>
                    </div>
                    <div id="imagePreview" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    var preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" class="img-fluid">';
        }
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
