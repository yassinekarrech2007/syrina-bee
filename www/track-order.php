<?php
/**
 * Track Order Page
 * Syrina Bee - Enhanced Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Order.php';

$pageTitle = 'Suivre ma commande';
$order = null;
$searchPerformed = false;
$orderNumber = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['order'])) {
    $orderNumber = isset($_POST['order_number']) ? sanitize($_POST['order_number']) : sanitize($_GET['order'] ?? '');
    
    if (!empty($orderNumber)) {
        $searchPerformed = true;
        $orderModel = new Order();
        $order = $orderModel->getByOrderNumber($orderNumber);
    }
}

// Status labels and icons
$statusConfig = [
    'pending' => ['label' => 'En attente', 'icon' => 'clock-o', 'color' => '#ffc107', 'step' => 1],
    'confirmed' => ['label' => 'Confirmée', 'icon' => 'check-circle', 'color' => '#17a2b8', 'step' => 2],
    'processing' => ['label' => 'En préparation', 'icon' => 'cog', 'color' => '#6f42c1', 'step' => 3],
    'shipped' => ['label' => 'En livraison', 'icon' => 'truck', 'color' => '#fd7e14', 'step' => 4],
    'delivered' => ['label' => 'Livrée', 'icon' => 'home', 'color' => '#28a745', 'step' => 5],
    'cancelled' => ['label' => 'Annulée', 'icon' => 'times-circle', 'color' => '#dc3545', 'step' => 0]
];

include 'includes/header.php';
?>

        <!-- start of breadcumb-section -->
        <div class="tp-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tp-breadcumb-wrap">
                            <h2>Suivre ma Commande</h2>
                            <ul>
                                <li><a href="<?php echo SITE_URL; ?>/"><i class="icon-36"></i> Accueil</a></li>
                                <li>Suivi</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-shape-img-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
            <div class="hero-shape-img-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
        </div>
        <!-- end of tp-breadcumb-section-->

        <!-- Track Order Section -->
        <div class="track-order-area section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        
                        <!-- Search Card -->
                        <div class="search-card">
                            <div class="search-card-inner">
                                <div class="search-icon">
                                    <i class="fa fa-search"></i>
                                </div>
                                <h2>Suivez votre commande</h2>
                                <p>Entrez votre numéro de commande pour voir l'état de votre livraison</p>
                                <form action="" method="POST" class="search-form">
                                    <div class="search-input-group">
                                        <div class="input-wrapper">
                                            <i class="fa fa-hashtag"></i>
                                            <input type="text" name="order_number" 
                                                   placeholder="Numéro de commande (ex: ORD-20251210-ABC123)" 
                                                   value="<?php echo htmlspecialchars($orderNumber); ?>" 
                                                   required>
                                        </div>
                                        <button type="submit" class="search-btn">
                                            <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <?php if ($searchPerformed): ?>
                            <?php if ($order): ?>
                            <!-- Order Found -->
                            <div class="order-result">
                                <!-- Order Header -->
                                <div class="order-result-header">
                                    <div class="order-info">
                                        <span class="order-label">Commande</span>
                                        <h3>#<?php echo htmlspecialchars($order['order_number']); ?></h3>
                                        <span class="order-date">
                                            <i class="fa fa-calendar"></i>
                                            <?php 
                                                $date = $order['created_at']->toDateTime();
                                                echo $date->format('d/m/Y à H:i');
                                            ?>
                                        </span>
                                    </div>
                                    <div class="order-status-badge" style="background: <?php echo $statusConfig[$order['status']]['color']; ?>">
                                        <i class="fa fa-<?php echo $statusConfig[$order['status']]['icon']; ?>"></i>
                                        <?php echo $statusConfig[$order['status']]['label']; ?>
                                    </div>
                                </div>

                                <?php if ($order['status'] !== 'cancelled'): ?>
                                <!-- Progress Timeline -->
                                <div class="progress-timeline">
                                    <?php 
                                    $currentStep = $statusConfig[$order['status']]['step'];
                                    $steps = [
                                        1 => ['icon' => 'shopping-cart', 'label' => 'Commande reçue', 'desc' => 'Votre commande est enregistrée'],
                                        2 => ['icon' => 'phone', 'label' => 'Confirmation', 'desc' => 'Nous vérifions votre commande'],
                                        3 => ['icon' => 'gift', 'label' => 'Préparation', 'desc' => 'Votre colis est en cours de préparation'],
                                        4 => ['icon' => 'truck', 'label' => 'En livraison', 'desc' => 'Le livreur est en route'],
                                        5 => ['icon' => 'check-circle', 'label' => 'Livrée', 'desc' => 'Commande livrée avec succès']
                                    ];
                                    ?>
                                    <div class="progress-bar-track">
                                        <div class="progress-bar-fill" style="width: <?php echo (($currentStep - 1) / 4) * 100; ?>%"></div>
                                    </div>
                                    <div class="progress-steps">
                                        <?php foreach ($steps as $stepNum => $step): ?>
                                        <div class="progress-step <?php echo $stepNum <= $currentStep ? 'completed' : ''; ?> <?php echo $stepNum == $currentStep ? 'current' : ''; ?>">
                                            <div class="step-marker">
                                                <i class="fa fa-<?php echo $step['icon']; ?>"></i>
                                            </div>
                                            <div class="step-info">
                                                <span class="step-label"><?php echo $step['label']; ?></span>
                                                <span class="step-desc"><?php echo $step['desc']; ?></span>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php else: ?>
                                <!-- Cancelled Notice -->
                                <div class="cancelled-notice">
                                    <i class="fa fa-times-circle"></i>
                                    <h4>Commande Annulée</h4>
                                    <p>Cette commande a été annulée. Si vous avez des questions, n'hésitez pas à nous contacter.</p>
                                </div>
                                <?php endif; ?>

                                <!-- Order Details -->
                                <div class="order-details-grid">
                                    <!-- Delivery Info -->
                                    <div class="detail-card">
                                        <div class="detail-card-header">
                                            <i class="fa fa-map-marker"></i>
                                            <h4>Adresse de livraison</h4>
                                        </div>
                                        <div class="detail-card-body">
                                            <p class="customer-name"><?php echo htmlspecialchars($order['customer']['name']); ?></p>
                                            <p><i class="fa fa-phone"></i> <?php echo htmlspecialchars($order['customer']['phone']); ?></p>
                                            <p><i class="fa fa-map-pin"></i> <?php echo htmlspecialchars($order['customer']['city']); ?></p>
                                            <p><i class="fa fa-home"></i> <?php echo htmlspecialchars($order['customer']['address']); ?></p>
                                        </div>
                                    </div>

                                    <!-- Order Items -->
                                    <div class="detail-card">
                                        <div class="detail-card-header">
                                            <i class="fa fa-shopping-bag"></i>
                                            <h4>Articles commandés</h4>
                                        </div>
                                        <div class="detail-card-body">
                                            <div class="items-list">
                                                <?php foreach ($order['items'] as $item): ?>
                                                <div class="item-row">
                                                    <div class="item-img">
                                                        <?php if (!empty($item['image'])): ?>
                                                            <img src="<?php echo UPLOADS_URL; ?>products/<?php echo $item['image']; ?>" alt="">
                                                        <?php else: ?>
                                                            <img src="<?php echo ASSETS_PATH; ?>images/product/1.png" alt="">
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="item-info">
                                                        <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                                        <span class="item-qty">× <?php echo $item['quantity']; ?></span>
                                                    </div>
                                                    <div class="item-price"><?php echo formatPrice($item['total']); ?></div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Payment Summary -->
                                    <div class="detail-card payment-summary-card">
                                        <div class="detail-card-header">
                                            <i class="fa fa-credit-card"></i>
                                            <h4>Paiement</h4>
                                        </div>
                                        <div class="detail-card-body">
                                            <div class="payment-method-badge">
                                                <i class="fa fa-money"></i>
                                                Paiement à la livraison
                                            </div>
                                            <div class="payment-rows">
                                                <div class="payment-row">
                                                    <span>Sous-total</span>
                                                    <span><?php echo formatPrice($order['subtotal']); ?></span>
                                                </div>
                                                <div class="payment-row">
                                                    <span>Livraison</span>
                                                    <span class="<?php echo $order['shipping'] == 0 ? 'free' : ''; ?>">
                                                        <?php echo $order['shipping'] > 0 ? formatPrice($order['shipping']) : 'Gratuit'; ?>
                                                    </span>
                                                </div>
                                                <div class="payment-row total">
                                                    <span>Total</span>
                                                    <span><?php echo formatPrice($order['total']); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Help Footer -->
                                <div class="order-help">
                                    <p>
                                        <i class="fa fa-question-circle"></i>
                                        Des questions sur votre commande? Appelez-nous au 
                                        <a href="tel:<?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?>">
                                            <?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?>
                                        </a>
                                    </p>
                                </div>
                            </div>
                            <?php else: ?>
                            <!-- Order Not Found -->
                            <div class="not-found-card">
                                <div class="not-found-icon">
                                    <i class="fa fa-search"></i>
                                </div>
                                <h3>Commande non trouvée</h3>
                                <p>Aucune commande ne correspond au numéro <strong>#<?php echo htmlspecialchars($orderNumber); ?></strong></p>
                                <ul class="not-found-tips">
                                    <li><i class="fa fa-check"></i> Vérifiez que le numéro est correct</li>
                                    <li><i class="fa fa-check"></i> Assurez-vous d'inclure le préfixe "ORD-"</li>
                                    <li><i class="fa fa-check"></i> Contactez-nous si le problème persiste</li>
                                </ul>
                                <a href="<?php echo SITE_URL; ?>/contact.php" class="contact-link">
                                    <i class="fa fa-envelope"></i> Nous contacter
                                </a>
                            </div>
                            <?php endif; ?>
                        <?php else: ?>
                        <!-- Initial State - Tips -->
                        <div class="tips-section">
                            <h4><i class="fa fa-lightbulb-o"></i> Où trouver mon numéro de commande?</h4>
                            <div class="tips-grid">
                                <div class="tip-item">
                                    <div class="tip-icon"><i class="fa fa-check-circle"></i></div>
                                    <div class="tip-content">
                                        <h5>Page de confirmation</h5>
                                        <p>Affiché après avoir passé votre commande</p>
                                    </div>
                                </div>
                                <div class="tip-item">
                                    <div class="tip-icon"><i class="fa fa-phone"></i></div>
                                    <div class="tip-content">
                                        <h5>Appel de confirmation</h5>
                                        <p>Communiqué lors de notre appel de confirmation</p>
                                    </div>
                                </div>
                                <div class="tip-item">
                                    <div class="tip-icon"><i class="fa fa-whatsapp"></i></div>
                                    <div class="tip-content">
                                        <h5>Message WhatsApp</h5>
                                        <p>Envoyé avec les détails de votre commande</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Track Order Section -->

<style>
/* Track Order Enhanced Styles */
.track-order-area {
    background: linear-gradient(180deg, #fefdfb 0%, #fff 100%);
    min-height: 60vh;
}

/* Search Card */
.search-card {
    background: linear-gradient(135deg, #fff 0%, #fff8e7 100%);
    border-radius: 20px;
    padding: 50px;
    text-align: center;
    margin-bottom: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    border: 1px solid rgba(212, 167, 98, 0.2);
}

.search-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 10px 30px rgba(212, 167, 98, 0.3);
}

.search-icon i {
    font-size: 35px;
    color: #fff;
}

.search-card h2 {
    font-size: 28px;
    color: #333;
    margin-bottom: 10px;
}

.search-card p {
    color: #666;
    margin-bottom: 30px;
}

.search-input-group {
    display: flex;
    max-width: 600px;
    margin: 0 auto;
    gap: 10px;
}

.input-wrapper {
    flex: 1;
    position: relative;
}

.input-wrapper i {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #d4a762;
    font-size: 18px;
}

.input-wrapper input {
    width: 100%;
    padding: 18px 20px 18px 50px;
    border: 2px solid #e0e0e0;
    border-radius: 50px;
    font-size: 16px;
    transition: all 0.3s ease;
}

.input-wrapper input:focus {
    border-color: #d4a762;
    outline: none;
    box-shadow: 0 0 0 4px rgba(212, 167, 98, 0.1);
}

.search-btn {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    border: none;
    border-radius: 50%;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 20px rgba(212, 167, 98, 0.4);
}

.search-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(212, 167, 98, 0.5);
}

/* Order Result */
.order-result {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

.order-result-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 30px;
    background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
    border-bottom: 1px solid #eee;
}

.order-label {
    font-size: 12px;
    text-transform: uppercase;
    color: #999;
    letter-spacing: 1px;
}

.order-info h3 {
    font-size: 24px;
    color: #333;
    margin: 5px 0;
}

.order-date {
    color: #666;
    font-size: 14px;
}

.order-date i {
    margin-right: 5px;
    color: #d4a762;
}

.order-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 25px;
    border-radius: 50px;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}

/* Progress Timeline */
.progress-timeline {
    padding: 40px 30px;
    position: relative;
}

.progress-bar-track {
    position: absolute;
    top: 70px;
    left: 60px;
    right: 60px;
    height: 4px;
    background: #e0e0e0;
    border-radius: 2px;
    z-index: 1;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #d4a762 0%, #28a745 100%);
    border-radius: 2px;
    transition: width 0.5s ease;
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
    z-index: 2;
}

.progress-step {
    text-align: center;
    flex: 1;
}

.step-marker {
    width: 50px;
    height: 50px;
    background: #e0e0e0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: #999;
    font-size: 18px;
    transition: all 0.3s ease;
    border: 3px solid #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.progress-step.completed .step-marker {
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    color: #fff;
}

.progress-step.current .step-marker {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: #fff;
    transform: scale(1.15);
    box-shadow: 0 5px 20px rgba(40, 167, 69, 0.3);
}

.step-label {
    display: block;
    font-weight: 600;
    color: #333;
    font-size: 13px;
    margin-bottom: 3px;
}

.step-desc {
    display: block;
    font-size: 11px;
    color: #999;
}

.progress-step.completed .step-label,
.progress-step.current .step-label {
    color: #333;
}

/* Cancelled Notice */
.cancelled-notice {
    text-align: center;
    padding: 40px;
    background: #fff5f5;
    margin: 0 30px;
    border-radius: 15px;
    border: 1px solid #ffcccc;
}

.cancelled-notice i {
    font-size: 50px;
    color: #dc3545;
    margin-bottom: 15px;
}

.cancelled-notice h4 {
    color: #dc3545;
    margin-bottom: 10px;
}

.cancelled-notice p {
    color: #666;
    margin: 0;
}

/* Order Details Grid */
.order-details-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0;
    border-top: 1px solid #eee;
}

.detail-card {
    padding: 25px;
    border-right: 1px solid #eee;
}

.detail-card:last-child {
    border-right: none;
}

.detail-card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f5f5f5;
}

.detail-card-header i {
    color: #d4a762;
    font-size: 20px;
}

.detail-card-header h4 {
    margin: 0;
    font-size: 16px;
    color: #333;
}

.detail-card-body p {
    margin: 8px 0;
    color: #666;
    display: flex;
    align-items: center;
    gap: 8px;
}

.detail-card-body p i {
    color: #d4a762;
    width: 16px;
}

.customer-name {
    font-size: 18px;
    font-weight: 600;
    color: #333 !important;
}

/* Items List */
.items-list {
    max-height: 200px;
    overflow-y: auto;
}

.item-row {
    display: flex;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #f5f5f5;
}

.item-row:last-child {
    border-bottom: none;
}

.item-img {
    width: 45px;
    height: 45px;
    margin-right: 12px;
}

.item-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

.item-info {
    flex: 1;
}

.item-name {
    display: block;
    font-size: 14px;
    color: #333;
}

.item-qty {
    font-size: 12px;
    color: #999;
}

.item-price {
    font-weight: 600;
    color: #d4a762;
}

/* Payment Summary */
.payment-method-badge {
    background: #fff8e7;
    padding: 12px 15px;
    border-radius: 8px;
    color: #d4a762;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
}

.payment-rows {
    border-top: 1px solid #f0f0f0;
    padding-top: 15px;
}

.payment-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    color: #666;
}

.payment-row.total {
    border-top: 2px solid #eee;
    margin-top: 10px;
    padding-top: 15px;
    font-size: 18px;
    font-weight: 700;
    color: #333;
}

.payment-row.total span:last-child {
    color: #d4a762;
}

.payment-row .free {
    color: #28a745;
    font-weight: 600;
}

/* Order Help */
.order-help {
    padding: 20px 30px;
    background: #f8f9fa;
    text-align: center;
}

.order-help p {
    margin: 0;
    color: #666;
}

.order-help a {
    color: #d4a762;
    font-weight: 600;
    text-decoration: none;
}

.order-help a:hover {
    text-decoration: underline;
}

/* Not Found Card */
.not-found-card {
    background: #fff;
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

.not-found-icon {
    width: 100px;
    height: 100px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
}

.not-found-icon i {
    font-size: 45px;
    color: #ccc;
}

.not-found-card h3 {
    font-size: 24px;
    color: #333;
    margin-bottom: 10px;
}

.not-found-card p {
    color: #666;
    margin-bottom: 25px;
}

.not-found-tips {
    list-style: none;
    padding: 0;
    text-align: left;
    max-width: 350px;
    margin: 0 auto 25px;
}

.not-found-tips li {
    padding: 10px 0;
    color: #666;
    border-bottom: 1px solid #f0f0f0;
}

.not-found-tips li i {
    color: #28a745;
    margin-right: 10px;
}

.contact-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 30px;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    color: #fff;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.contact-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(212, 167, 98, 0.4);
    color: #fff;
}

/* Tips Section */
.tips-section {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

.tips-section h4 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
}

.tips-section h4 i {
    color: #d4a762;
    margin-right: 10px;
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.tip-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.tip-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.tip-icon i {
    font-size: 22px;
    color: #fff;
}

.tip-content h5 {
    margin: 0 0 5px;
    color: #333;
    font-size: 15px;
}

.tip-content p {
    margin: 0;
    color: #666;
    font-size: 13px;
}

/* Responsive */
@media (max-width: 991px) {
    .order-details-grid {
        grid-template-columns: 1fr;
    }
    
    .detail-card {
        border-right: none;
        border-bottom: 1px solid #eee;
    }
    
    .detail-card:last-child {
        border-bottom: none;
    }
    
    .tips-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .search-card {
        padding: 30px 20px;
    }
    
    .search-input-group {
        flex-direction: column;
    }
    
    .search-btn {
        width: 100%;
        border-radius: 50px;
        height: 55px;
    }
    
    .order-result-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .progress-steps {
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .progress-step {
        flex: 0 0 calc(50% - 10px);
    }
    
    .progress-bar-track {
        display: none;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
