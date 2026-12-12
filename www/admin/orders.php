<?php
/**
 * Admin Orders List
 * Syrina Bee
 */

$pageTitle = 'Gestion des commandes';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Order.php';

$orderModel = new Order();

// Filter by status
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : null;

if ($statusFilter) {
    $orders = $orderModel->getByStatus($statusFilter);
} else {
    $orders = $orderModel->getAll();
}
?>

<div class="page-header">
    <h1><i class="fa fa-shopping-bag"></i> Gestion des commandes</h1>
</div>

<?php displayFlashMessage(); ?>

<!-- Status Filter -->
<div class="filter-bar mb-4">
    <div class="btn-group">
        <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn <?php echo !$statusFilter ? 'btn-primary' : 'btn-outline-primary'; ?>">
            Toutes
        </a>
        <a href="?status=pending" class="btn <?php echo $statusFilter === 'pending' ? 'btn-primary' : 'btn-outline-primary'; ?>">
            En attente
        </a>
        <a href="?status=confirmed" class="btn <?php echo $statusFilter === 'confirmed' ? 'btn-primary' : 'btn-outline-primary'; ?>">
            Confirmées
        </a>
        <a href="?status=processing" class="btn <?php echo $statusFilter === 'processing' ? 'btn-primary' : 'btn-outline-primary'; ?>">
            En traitement
        </a>
        <a href="?status=shipped" class="btn <?php echo $statusFilter === 'shipped' ? 'btn-primary' : 'btn-outline-primary'; ?>">
            Expédiées
        </a>
        <a href="?status=delivered" class="btn <?php echo $statusFilter === 'delivered' ? 'btn-primary' : 'btn-outline-primary'; ?>">
            Livrées
        </a>
        <a href="?status=cancelled" class="btn <?php echo $statusFilter === 'cancelled' ? 'btn-primary' : 'btn-outline-primary'; ?>">
            Annulées
        </a>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-body">
        <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/admin/order-view.php?id=<?php echo (string)$order['_id']; ?>">
                                <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($order['customer']['name']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer']['phone']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer']['city']); ?></td>
                        <td><strong><?php echo formatPrice($order['total']); ?></strong></td>
                        <td><?php echo getOrderStatusBadge($order['status']); ?></td>
                        <td><?php echo $order['created_at']->toDateTime()->format('d/m/Y H:i'); ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo SITE_URL; ?>/admin/order-view.php?id=<?php echo (string)$order['_id']; ?>" 
                                   class="btn btn-info" title="Voir">
                                    <i class="fa fa-eye"></i>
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
            <i class="fa fa-inbox"></i>
            <h3>Aucune commande</h3>
            <p>Aucune commande trouvée<?php echo $statusFilter ? ' avec ce statut' : ''; ?>.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
