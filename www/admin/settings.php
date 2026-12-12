<?php
/**
 * Admin Settings Page
 * Syrina Bee - All settings saved to database
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/Admin.php';

// Check if logged in
if (!isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Paramètres';
$success = '';
$error = '';

// Get current admin
$admin = getCollection(COLLECTION_ADMINS)->findOne(['_id' => new MongoDB\BSON\ObjectId($_SESSION['admin_id'])]);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_site') {
        setSettings([
            'site_name' => sanitize($_POST['site_name'] ?? 'Syrina Bee'),
            'site_url' => sanitize($_POST['site_url'] ?? SITE_URL),
            'currency' => sanitize($_POST['currency'] ?? 'TND'),
            'currency_symbol' => sanitize($_POST['currency_symbol'] ?? 'DT')
        ]);
        $success = 'Les paramètres du site ont été mis à jour avec succès.';
    }
    
    if ($action === 'update_shipping') {
        setSettings([
            'shipping_fee' => (float)($_POST['shipping_fee'] ?? 7),
            'free_shipping_min' => (float)($_POST['free_shipping_threshold'] ?? 100),
            'delivery_time' => sanitize($_POST['delivery_time'] ?? '2-5 jours ouvrables'),
            'delivery_zones' => sanitize($_POST['delivery_zones'] ?? 'Toute la Tunisie')
        ]);
        $success = 'Les paramètres de livraison ont été mis à jour avec succès.';
    }
    
    if ($action === 'update_contact') {
        setSettings([
            'contact_phone' => sanitize($_POST['phone'] ?? ''),
            'contact_whatsapp' => sanitize($_POST['whatsapp'] ?? ''),
            'contact_email' => sanitize($_POST['email'] ?? ''),
            'contact_address' => sanitize($_POST['address'] ?? '')
        ]);
        $success = 'Les informations de contact ont été mises à jour avec succès.';
    }
    
    if ($action === 'update_social') {
        setSettings([
            'social_facebook' => sanitize($_POST['facebook'] ?? ''),
            'social_instagram' => sanitize($_POST['instagram'] ?? ''),
            'social_twitter' => sanitize($_POST['twitter'] ?? ''),
            'social_youtube' => sanitize($_POST['youtube'] ?? '')
        ]);
        $success = 'Les réseaux sociaux ont été mis à jour avec succès.';
    }
}

include 'includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <h1><i class="fa fa-cog"></i> Paramètres</h1>
</div>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fa fa-check-circle"></i> <?php echo $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row">
    <!-- Site Settings -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-globe"></i> Paramètres du site</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_site">
                    
                    <div class="mb-3">
                        <label class="form-label">Nom du site</label>
                        <input type="text" class="form-control" name="site_name" value="<?php echo htmlspecialchars(getSetting('site_name', SITE_NAME)); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">URL du site</label>
                        <input type="url" class="form-control" name="site_url" value="<?php echo htmlspecialchars(getSetting('site_url', SITE_URL)); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Devise</label>
                        <select class="form-control" name="currency">
                            <option value="TND" <?php echo getSetting('currency', 'TND') === 'TND' ? 'selected' : ''; ?>>TND - Dinar Tunisien</option>
                            <option value="EUR" <?php echo getSetting('currency', 'TND') === 'EUR' ? 'selected' : ''; ?>>EUR - Euro</option>
                            <option value="USD" <?php echo getSetting('currency', 'TND') === 'USD' ? 'selected' : ''; ?>>USD - Dollar US</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Symbole de devise</label>
                        <input type="text" class="form-control" name="currency_symbol" value="<?php echo htmlspecialchars(getSetting('currency_symbol', 'DT')); ?>" maxlength="5">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Shipping Settings -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-truck"></i> Paramètres de livraison</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_shipping">
                    
                    <div class="mb-3">
                        <label class="form-label">Frais de livraison standard (DT)</label>
                        <input type="number" class="form-control" name="shipping_fee" value="<?php echo getSetting('shipping_fee', 7); ?>" step="0.01" min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Livraison gratuite à partir de (DT)</label>
                        <input type="number" class="form-control" name="free_shipping_threshold" value="<?php echo getSetting('free_shipping_min', 100); ?>" step="0.01" min="0">
                        <small class="text-muted">Montant minimum pour la livraison gratuite</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Délai de livraison estimé</label>
                        <input type="text" class="form-control" name="delivery_time" value="<?php echo htmlspecialchars(getSetting('delivery_time', '2-5 jours ouvrables')); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Zones de livraison</label>
                        <textarea class="form-control" name="delivery_zones" rows="3"><?php echo htmlspecialchars(getSetting('delivery_zones', 'Toute la Tunisie')); ?></textarea>
                        <small class="text-muted">Une zone par ligne</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Contact Settings -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-phone"></i> Informations de contact</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_contact">
                    
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" class="form-control" name="whatsapp" value="<?php echo htmlspecialchars(getSetting('contact_whatsapp', '+216 XX XXX XXX')); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars(getSetting('contact_email', 'contact@syrinabee.tn')); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Adresse</label>
                        <textarea class="form-control" name="address" rows="2"><?php echo htmlspecialchars(getSetting('contact_address', 'Tunis, Tunisie')); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Social Media -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-share-alt"></i> Réseaux sociaux</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update_social">
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-facebook text-primary"></i> Facebook</label>
                        <input type="url" class="form-control" name="facebook" value="<?php echo htmlspecialchars(getSetting('social_facebook', '')); ?>" placeholder="https://facebook.com/...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-instagram text-danger"></i> Instagram</label>
                        <input type="url" class="form-control" name="instagram" value="<?php echo htmlspecialchars(getSetting('social_instagram', '')); ?>" placeholder="https://instagram.com/...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-twitter text-info"></i> Twitter</label>
                        <input type="url" class="form-control" name="twitter" value="<?php echo htmlspecialchars(getSetting('social_twitter', '')); ?>" placeholder="https://twitter.com/...">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fa fa-youtube text-danger"></i> YouTube</label>
                        <input type="url" class="form-control" name="youtube" value="<?php echo htmlspecialchars(getSetting('social_youtube', '')); ?>" placeholder="https://youtube.com/...">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- System Information -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fa fa-info-circle"></i> Informations système</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Version PHP</strong></td>
                                <td><?php echo phpversion(); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Extension MongoDB</strong></td>
                                <td>
                                    <?php 
                                    if (extension_loaded('mongodb')) {
                                        echo '<span class="badge bg-success">Installée</span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Non installée</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Base de données</strong></td>
                                <td><?php echo MONGODB_DATABASE; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Fuseau horaire</strong></td>
                                <td><?php echo date_default_timezone_get(); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Chemin racine</strong></td>
                                <td><code><?php echo ROOT_PATH; ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>URL du site</strong></td>
                                <td><code><?php echo SITE_URL; ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>Dossier uploads</strong></td>
                                <td>
                                    <?php 
                                    if (is_writable(UPLOADS_PATH)) {
                                        echo '<span class="badge bg-success">Accessible en écriture</span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Non accessible</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Session</strong></td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-success">
            <i class="fa fa-check-circle"></i>
            <strong>Configuration:</strong> Tous les paramètres sont enregistrés dans la base de données MongoDB et seront appliqués automatiquement.
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
