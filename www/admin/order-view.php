<?php
/**
 * Admin Order View
 * Syrina Bee
 */

$pageTitle = 'Détails de la commande';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Order.php';

$orderModel = new Order();

// Get order ID
$orderId = isset($_GET['id']) ? sanitize($_GET['id']) : null;

if (!$orderId) {
    setFlashMessage('error', 'Commande non trouvée.');
    redirect(SITE_URL . '/admin/orders.php');
}

$order = $orderModel->getById($orderId);

if (!$order) {
    setFlashMessage('error', 'Commande non trouvée.');
    redirect(SITE_URL . '/admin/orders.php');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = sanitize($_POST['status']);
    
    if ($orderModel->updateStatus($orderId, $newStatus)) {
        setFlashMessage('success', 'Statut de la commande mis à jour.');
        redirect(SITE_URL . '/admin/order-view.php?id=' . $orderId);
    } else {
        setFlashMessage('error', 'Erreur lors de la mise à jour du statut.');
    }
}

// Handle add note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
    $note = sanitize($_POST['note']);
    
    if (!empty($note)) {
        if ($orderModel->addNote($orderId, $note)) {
            setFlashMessage('success', 'Note ajoutée.');
            redirect(SITE_URL . '/admin/order-view.php?id=' . $orderId);
        }
    }
}
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fa fa-shopping-bag"></i> Commande #<?php echo htmlspecialchars($order['order_number']); ?></h1>
        <div>
            <a href="<?php echo SITE_URL; ?>/admin/order-label.php?id=<?php echo $orderId; ?>" class="btn btn-warning" target="_blank">
                <i class="fa fa-print"></i> Imprimer étiquette
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Retour aux commandes
            </a>
        </div>
    </div>
</div>

<?php displayFlashMessage(); ?>

<div class="row">
    <!-- Order Details -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-info-circle"></i> Détails de la commande</h4>
            </div>
            <div class="card-body">
                <div class="order-meta mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>N° Commande:</strong><br>
                            <?php echo htmlspecialchars($order['order_number']); ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Date:</strong><br>
                            <?php echo $order['created_at']->toDateTime()->format('d/m/Y à H:i'); ?>
                        </div>
                        <div class="col-md-4">
                            <strong>Statut:</strong><br>
                            <?php echo getOrderStatusBadge($order['status']); ?>
                        </div>
                    </div>
                </div>
                
                <h5>Articles commandés</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo formatPrice($item['price']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo formatPrice($item['total']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Sous-total:</th>
                            <td><?php echo formatPrice($order['subtotal']); ?></td>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">Livraison:</th>
                            <td><?php echo $order['shipping'] > 0 ? formatPrice($order['shipping']) : 'Gratuite'; ?></td>
                        </tr>
                        <tr class="table-primary">
                            <th colspan="3" class="text-end">Total:</th>
                            <td><strong><?php echo formatPrice($order['total']); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="payment-info mt-4">
                    <i class="fa fa-money"></i>
                    <strong>Mode de paiement:</strong> Paiement à la livraison
                </div>
            </div>
        </div>
        
        <!-- Customer Info -->
        <div class="card mt-4">
            <div class="card-header">
                <h4><i class="fa fa-user"></i> Informations client</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nom:</strong> <?php echo htmlspecialchars($order['customer']['name']); ?></p>
                        <p><strong>Téléphone:</strong> 
                            <a href="tel:<?php echo htmlspecialchars($order['customer']['phone']); ?>">
                                <?php echo htmlspecialchars($order['customer']['phone']); ?>
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Ville:</strong> <?php echo htmlspecialchars($order['customer']['city']); ?></p>
                        <p><strong>Adresse:</strong><br>
                        <?php echo nl2br(htmlspecialchars($order['customer']['address'])); ?></p>
                    </div>
                </div>
                <?php if (!empty($order['customer']['notes'])): ?>
                <div class="mt-3">
                    <p><strong>Notes du client:</strong></p>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($order['customer']['notes'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar Actions -->
    <div class="col-lg-4">
        <!-- Update Status -->
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-refresh"></i> Mettre à jour le statut</h4>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="form-group mb-3">
                        <select name="status" class="form-control">
                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>En attente</option>
                            <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmée</option>
                            <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>En traitement</option>
                            <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Expédiée</option>
                            <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Livrée</option>
                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Annulée</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary w-100">
                        <i class="fa fa-save"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Add Note -->
        <div class="card mt-4">
            <div class="card-header">
                <h4><i class="fa fa-sticky-note"></i> Ajouter une note</h4>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="form-group mb-3">
                        <textarea name="note" class="form-control" rows="3" placeholder="Ajouter une note..."></textarea>
                    </div>
                    <button type="submit" name="add_note" class="btn btn-secondary w-100">
                        <i class="fa fa-plus"></i> Ajouter
                    </button>
                </form>
                
                <?php if (!empty($order['admin_notes'])): ?>
                <div class="notes-list mt-3">
                    <h6>Notes précédentes:</h6>
                    <?php foreach ($order['admin_notes'] as $note): ?>
                    <div class="note-item">
                        <small class="text-muted">
                            <?php echo $note['created_at']->toDateTime()->format('d/m/Y H:i'); ?>
                        </small>
                        <p><?php echo htmlspecialchars($note['note']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Contact -->
        <div class="card mt-4">
            <div class="card-header">
                <h4><i class="fa fa-phone"></i> Contacter le client</h4>
            </div>
            <div class="card-body">
                <a href="tel:<?php echo htmlspecialchars($order['customer']['phone']); ?>" class="btn btn-success w-100 mb-2">
                    <i class="fa fa-phone"></i> Appeler
                </a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $order['customer']['phone']); ?>" 
                   class="btn btn-success w-100" target="_blank">
                    <i class="fa fa-whatsapp"></i> WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
