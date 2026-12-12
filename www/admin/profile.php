<?php
/**
 * Admin Profile Page
 * Syrina Bee
 */

$pageTitle = 'Mon Profil';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Admin.php';

$adminModel = new Admin();
$admin = $adminModel->getById($_SESSION['admin_id']);

// If admin not found, use session data as fallback
if (!$admin) {
    $admin = [
        'name' => $_SESSION['admin_name'] ?? '',
        'email' => $_SESSION['admin_email'] ?? '',
        'role' => 'admin',
        'status' => 'active',
        'created_at' => null,
        'last_login' => null,
        'password' => ''
    ];
}

$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name)) {
        $errors['name'] = 'Le nom est requis.';
    }
    
    if (empty($email) || !isValidEmail($email)) {
        $errors['email'] = 'Email invalide.';
    }
    
    // Check if changing password
    if (!empty($newPassword)) {
        if (empty($currentPassword)) {
            $errors['current_password'] = 'Le mot de passe actuel est requis.';
        } elseif (empty($admin['password']) || !password_verify($currentPassword, $admin['password'])) {
            $errors['current_password'] = 'Mot de passe actuel incorrect.';
        }
        
        if (strlen($newPassword) < 6) {
            $errors['new_password'] = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Les mots de passe ne correspondent pas.';
        }
    }
    
    // If no errors, update profile
    if (empty($errors)) {
        $updateData = [
            'name' => $name,
            'email' => $email
        ];
        
        if (!empty($newPassword)) {
            $updateData['password'] = $newPassword;
        }
        
        if ($adminModel->update($_SESSION['admin_id'], $updateData)) {
            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_email'] = $email;
            setFlashMessage('success', 'Profil mis à jour avec succès.');
            redirect(SITE_URL . '/admin/profile.php');
        } else {
            setFlashMessage('error', 'Erreur lors de la mise à jour du profil.');
        }
    }
}
?>

<div class="page-header">
    <h1><i class="fa fa-user"></i> Mon profil</h1>
</div>

<?php displayFlashMessage(); ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Informations du compte</h4>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="form-group mb-3">
                        <label for="name">Nom complet</label>
                        <input type="text" id="name" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                               value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                               value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    <h5>Changer le mot de passe</h5>
                    <p class="text-muted small">Laissez vide si vous ne souhaitez pas changer le mot de passe.</p>
                    
                    <div class="form-group mb-3">
                        <label for="current_password">Mot de passe actuel</label>
                        <input type="password" id="current_password" name="current_password" class="form-control <?php echo isset($errors['current_password']) ? 'is-invalid' : ''; ?>">
                        <?php if (isset($errors['current_password'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['current_password']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="new_password">Nouveau mot de passe</label>
                        <input type="password" id="new_password" name="new_password" class="form-control <?php echo isset($errors['new_password']) ? 'is-invalid' : ''; ?>">
                        <?php if (isset($errors['new_password'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['new_password']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="confirm_password">Confirmer le mot de passe</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>">
                        <?php if (isset($errors['confirm_password'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4>Informations du compte</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Rôle</th>
                        <td>
                            <?php if ($admin['role'] === 'super_admin'): ?>
                                <span class="badge bg-danger">Super Admin</span>
                            <?php else: ?>
                                <span class="badge bg-primary">Administrateur</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td>
                            <?php if ($admin['status'] === 'active'): ?>
                                <span class="badge bg-success">Actif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactif</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Dernière connexion</th>
                        <td>
                            <?php 
                            if (isset($admin['last_login'])) {
                                echo $admin['last_login']->toDateTime()->format('d/m/Y à H:i');
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Compte créé le</th>
                        <td><?php echo isset($admin['created_at']) && $admin['created_at'] ? $admin['created_at']->toDateTime()->format('d/m/Y') : '-'; ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
