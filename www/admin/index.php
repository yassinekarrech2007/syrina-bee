<?php
/**
 * Admin Dashboard
 * Syrina Bee
 */

$pageTitle = 'Tableau de bord';

require_once __DIR__ . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/Order.php';
require_once dirname(__DIR__) . '/includes/Product.php';

$orderModel = new Order();
$productModel = new Product();

// Get stats
$orderStats = $orderModel->getStats();
$productCount = $productModel->count(['status' => 'active']);
$recentOrders = $orderModel->getRecent(5);
?>

<div class="dashboard-header">
    <h1><i class="fa fa-dashboard"></i> Tableau de bord</h1>
</div>

<!-- Stats Cards -->
<div class="row stats-cards">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card bg-primary">
            <div class="stat-icon">
                <i class="fa fa-shopping-bag"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $orderStats['total']; ?></h3>
                <p>Commandes totales</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card bg-warning">
            <div class="stat-icon">
                <i class="fa fa-clock-o"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $orderStats['pending']; ?></h3>
                <p>En attente</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card bg-success">
            <div class="stat-icon">
                <i class="fa fa-money"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo formatPrice($orderStats['revenue']); ?></h3>
                <p>Revenus (livrés)</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card bg-info">
            <div class="stat-icon">
                <i class="fa fa-cube"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo $productCount; ?></h3>
                <p>Produits actifs</p>
            </div>
        </div>
    </div>
</div>

<!-- Order Status Summary -->
<div class="row mt-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-pie-chart"></i> État des commandes</h4>
            </div>
            <div class="card-body">
                <ul class="status-list">
                    <li>
                        <span class="status-label">En attente</span>
                        <span class="badge bg-warning"><?php echo $orderStats['pending']; ?></span>
                    </li>
                    <li>
                        <span class="status-label">Confirmées</span>
                        <span class="badge bg-info"><?php echo $orderStats['confirmed']; ?></span>
                    </li>
                    <li>
                        <span class="status-label">En traitement</span>
                        <span class="badge bg-primary"><?php echo $orderStats['processing']; ?></span>
                    </li>
                    <li>
                        <span class="status-label">Expédiées</span>
                        <span class="badge bg-secondary"><?php echo $orderStats['shipped']; ?></span>
                    </li>
                    <li>
                        <span class="status-label">Livrées</span>
                        <span class="badge bg-success"><?php echo $orderStats['delivered']; ?></span>
                    </li>
                    <li>
                        <span class="status-label">Annulées</span>
                        <span class="badge bg-danger"><?php echo $orderStats['cancelled']; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-list"></i> Commandes récentes</h4>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-sm btn-primary">Voir tout</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recentOrders)): ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Client</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>
                                <a href="<?php echo SITE_URL; ?>/admin/order-view.php?id=<?php echo (string)$order['_id']; ?>">
                                    <?php echo htmlspecialchars($order['order_number']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($order['customer']['name']); ?></td>
                            <td><?php echo formatPrice($order['total']); ?></td>
                            <td><?php echo getOrderStatusBadge($order['status']); ?></td>
                            <td><?php echo $order['created_at']->toDateTime()->format('d/m/Y H:i'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted text-center">Aucune commande pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4><i class="fa fa-bolt"></i> Actions rapides</h4>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <a href="<?php echo SITE_URL; ?>/admin/product-add.php" class="quick-action-btn">
                        <i class="fa fa-plus"></i>
                        <span>Ajouter un produit</span>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/admin/category-add.php" class="quick-action-btn">
                        <i class="fa fa-folder-open"></i>
                        <span>Ajouter une catégorie</span>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/admin/orders.php?status=pending" class="quick-action-btn">
                        <i class="fa fa-clock-o"></i>
                        <span>Commandes en attente</span>
                    </a>
                    <a href="<?php echo SITE_URL; ?>" target="_blank" class="quick-action-btn">
                        <i class="fa fa-external-link"></i>
                        <span>Voir le site</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
