<?php
/**
 * Admin Add Category
 * Syrina Bee
 */

$pageTitle = 'Ajouter Catégorie';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Category.php';

$categoryModel = new Category();
$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Le nom est requis.';
    }
    
    // Handle image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], 'categories');
        if (isset($uploadResult['error'])) {
            $errors['image'] = $uploadResult['error'];
        } else {
            $imagePath = $uploadResult['filename'];
        }
    }
    
    // If no errors, create category
    if (empty($errors)) {
        $categoryData = [
            'name' => $name,
            'description' => $description,
            'status' => $status,
            'image' => $imagePath
        ];
        
        if ($categoryModel->create($categoryData)) {
            setFlashMessage('success', 'Catégorie créée avec succès.');
            redirect(SITE_URL . '/admin/categories.php');
        } else {
            setFlashMessage('error', 'Erreur lors de la création de la catégorie.');
        }
    }
}
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fa fa-plus"></i> Ajouter une catégorie</h1>
        <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="btn btn-secondary">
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
                    <h4>Informations de la catégorie</h4>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="name">Nom de la catégorie <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                               value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="4"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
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
                            <option value="active" <?php echo (isset($status) && $status === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($status) && $status === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Image de la catégorie</h4>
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
