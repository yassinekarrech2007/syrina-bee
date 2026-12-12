<?php
/**
 * Order Confirmation Page
 * Syrina Bee - Enhanced Design
 */

require_once 'vendor/autoload.php';
require_once 'config/config.php';
require_once 'includes/Order.php';

$pageTitle = 'Commande confirmée';

// Get order number from session
$orderNumber = $_SESSION['last_order'] ?? null;

if (!$orderNumber) {
    redirect(SITE_URL);
}

// Get order details
$orderModel = new Order();
$order = $orderModel->getByOrderNumber($orderNumber);

// Clear the last_order from session after displaying
unset($_SESSION['last_order']);

include 'includes/header.php';
?>

        <!-- start of breadcumb-section -->
        <div class="tp-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tp-breadcumb-wrap">
                            <h2>Commande Confirmée</h2>
                            <ul>
                                <li><a href="<?php echo SITE_URL; ?>/"><i class="icon-36"></i> Accueil</a></li>
                                <li>Confirmation</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-shape-img-1"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-2.png" alt=""></div>
            <div class="hero-shape-img-2"><img src="<?php echo ASSETS_PATH; ?>images/slider/img-3.png" alt=""></div>
        </div>
        <!-- end of tp-breadcumb-section-->

        <!-- confirmation-area start -->
        <div class="confirmation-area section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        
                        <!-- Success Hero -->
                        <div class="confirmation-hero">
                            <div class="success-animation">
                                <div class="checkmark-circle">
                                    <div class="checkmark"></div>
                                </div>
                            </div>
                            <h1>Merci pour votre commande!</h1>
                            <p class="lead">Votre commande <span class="order-badge">#<?php echo htmlspecialchars($orderNumber); ?></span> a été enregistrée avec succès</p>
                        </div>

                        <!-- Order Timeline -->
                        <div class="order-timeline">
                            <div class="timeline-step active">
                                <div class="step-icon"><i class="fa fa-shopping-cart"></i></div>
                                <div class="step-label">Commande reçue</div>
                            </div>
                            <div class="timeline-connector"></div>
                            <div class="timeline-step">
                                <div class="step-icon"><i class="fa fa-phone"></i></div>
                                <div class="step-label">Confirmation</div>
                            </div>
                            <div class="timeline-connector"></div>
                            <div class="timeline-step">
                                <div class="step-icon"><i class="fa fa-truck"></i></div>
                                <div class="step-label">En livraison</div>
                            </div>
                            <div class="timeline-connector"></div>
                            <div class="timeline-step">
                                <div class="step-icon"><i class="fa fa-home"></i></div>
                                <div class="step-label">Livré</div>
                            </div>
                        </div>

                        <?php if ($order): ?>
                        <!-- Main Content -->
                        <div class="row g-4">
                            <!-- Left: Order Items -->
                            <div class="col-lg-7">
                                <div class="confirmation-card">
                                    <div class="card-header-custom">
                                        <h3><i class="fa fa-box"></i> Articles commandés</h3>
                                    </div>
                                    <div class="order-items-list">
                                        <?php foreach ($order['items'] as $item): ?>
                                        <div class="order-item-row">
                                            <div class="item-image">
                                                <?php if (!empty($item['image'])): ?>
                                                    <img src="<?php echo UPLOADS_URL; ?>products/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                <?php else: ?>
                                                    <img src="<?php echo ASSETS_PATH; ?>images/product/1.png" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                <?php endif; ?>
                                                <span class="item-qty-badge"><?php echo $item['quantity']; ?></span>
                                            </div>
                                            <div class="item-details">
                                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                                <p class="item-price"><?php echo formatPrice($item['price']); ?> / unité</p>
                                            </div>
                                            <div class="item-total">
                                                <?php echo formatPrice($item['total']); ?>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <!-- Totals -->
                                    <div class="order-totals-section">
                                        <div class="total-row">
                                            <span>Sous-total</span>
                                            <span><?php echo formatPrice($order['subtotal']); ?></span>
                                        </div>
                                        <div class="total-row">
                                            <span><i class="fa fa-truck"></i> Livraison</span>
                                            <span class="<?php echo $order['shipping'] == 0 ? 'free-shipping' : ''; ?>">
                                                <?php echo $order['shipping'] > 0 ? formatPrice($order['shipping']) : 'GRATUIT'; ?>
                                            </span>
                                        </div>
                                        <div class="total-row grand-total">
                                            <span>Total à payer</span>
                                            <span><?php echo formatPrice($order['total']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Info Cards -->
                            <div class="col-lg-5">
                                <!-- Payment Info -->
                                <div class="confirmation-card payment-card">
                                    <div class="payment-icon">
                                        <i class="fa fa-money"></i>
                                    </div>
                                    <h3>Paiement à la livraison</h3>
                                    <p>Montant à préparer:</p>
                                    <div class="payment-amount"><?php echo formatPrice($order['total']); ?></div>
                                    <small>Payez en espèces à la réception</small>
                                </div>

                                <!-- Delivery Info -->
                                <div class="confirmation-card delivery-card">
                                    <div class="card-header-custom">
                                        <h3><i class="fa fa-map-marker"></i> Adresse de livraison</h3>
                                    </div>
                                    <div class="delivery-info">
                                        <p class="customer-name"><?php echo htmlspecialchars($order['customer']['name']); ?></p>
                                        <p><i class="fa fa-phone"></i> <?php echo htmlspecialchars($order['customer']['phone']); ?></p>
                                        <p><i class="fa fa-map-pin"></i> <?php echo htmlspecialchars($order['customer']['city']); ?></p>
                                        <p><i class="fa fa-home"></i> <?php echo htmlspecialchars($order['customer']['address']); ?></p>
                                        <?php if (!empty($order['customer']['notes'])): ?>
                                        <div class="order-notes">
                                            <i class="fa fa-comment"></i> <?php echo htmlspecialchars($order['customer']['notes']); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Delivery Time -->
                                <div class="confirmation-card time-card">
                                    <i class="fa fa-clock-o"></i>
                                    <p>Livraison estimée</p>
                                    <strong>2-5 jours ouvrables</strong>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Actions -->
                        <div class="confirmation-actions">
                            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn-action btn-primary-action">
                                <i class="fa fa-shopping-bag"></i> Continuer mes achats
                            </a>
                            <a href="<?php echo SITE_URL; ?>/track-order.php?order=<?php echo urlencode($orderNumber); ?>" class="btn-action btn-secondary-action">
                                <i class="fa fa-search"></i> Suivre ma commande
                            </a>
                        </div>

                        <!-- Help Section -->
                        <div class="help-section">
                            <div class="help-icon">
                                <i class="fa fa-headphones"></i>
                            </div>
                            <div class="help-content">
                                <h4>Besoin d'aide?</h4>
                                <p>Notre équipe est disponible pour répondre à vos questions</p>
                                <a href="tel:<?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?>" class="help-phone">
                                    <i class="fa fa-phone"></i> <?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- confirmation-area end -->

<style>
/* Confirmation Page Enhanced Styles */
.confirmation-area {
    background: linear-gradient(180deg, #fefdfb 0%, #fff 100%);
}

/* Success Hero */
.confirmation-hero {
    text-align: center;
    padding: 50px 20px;
    margin-bottom: 40px;
}

.confirmation-hero h1 {
    font-size: 36px;
    color: #333;
    margin: 25px 0 15px;
    font-weight: 700;
}

.confirmation-hero .lead {
    font-size: 18px;
    color: #666;
}

.order-badge {
    display: inline-block;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    color: #fff;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
}

/* Checkmark Animation */
.success-animation {
    display: inline-block;
}

.checkmark-circle {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 10px 40px rgba(40, 167, 69, 0.3);
    animation: scaleIn 0.5s ease-out;
}

.checkmark {
    width: 40px;
    height: 20px;
    border-left: 4px solid #fff;
    border-bottom: 4px solid #fff;
    transform: rotate(-45deg);
    margin-bottom: 10px;
}

@keyframes scaleIn {
    0% { transform: scale(0); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Order Timeline */
.order-timeline {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 0;
    margin-bottom: 40px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.timeline-step {
    text-align: center;
    position: relative;
}

.step-icon {
    width: 50px;
    height: 50px;
    background: #f0f0f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    color: #999;
    font-size: 18px;
    transition: all 0.3s ease;
}

.timeline-step.active .step-icon {
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    color: #fff;
    box-shadow: 0 5px 15px rgba(212, 167, 98, 0.4);
}

.step-label {
    font-size: 13px;
    color: #999;
    font-weight: 500;
}

.timeline-step.active .step-label {
    color: #d4a762;
    font-weight: 600;
}

.timeline-connector {
    width: 60px;
    height: 3px;
    background: #e0e0e0;
    margin: 0 10px;
    margin-bottom: 25px;
}

/* Confirmation Cards */
.confirmation-card {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    border: 1px solid #f0f0f0;
}

.card-header-custom {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f5f5f5;
}

.card-header-custom h3 {
    font-size: 18px;
    color: #333;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header-custom h3 i {
    color: #d4a762;
}

/* Order Items */
.order-items-list {
    margin-bottom: 20px;
}

.order-item-row {
    display: flex;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f5f5f5;
}

.order-item-row:last-child {
    border-bottom: none;
}

.item-image {
    position: relative;
    width: 70px;
    height: 70px;
    margin-right: 15px;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #f5f5f5;
}

.item-qty-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #d4a762;
    color: #fff;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}

.item-details {
    flex: 1;
}

.item-details h4 {
    font-size: 16px;
    color: #333;
    margin: 0 0 5px;
}

.item-price {
    font-size: 14px;
    color: #999;
    margin: 0;
}

.item-total {
    font-size: 16px;
    font-weight: 600;
    color: #d4a762;
}

/* Order Totals */
.order-totals-section {
    background: #fafafa;
    margin: 0 -25px -25px;
    padding: 20px 25px;
    border-radius: 0 0 15px 15px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 15px;
    color: #666;
}

.total-row.grand-total {
    border-top: 2px solid #e0e0e0;
    margin-top: 10px;
    padding-top: 15px;
    font-size: 20px;
    font-weight: 700;
    color: #333;
}

.total-row.grand-total span:last-child {
    color: #d4a762;
}

.free-shipping {
    color: #28a745;
    font-weight: 600;
}

/* Payment Card */
.payment-card {
    background: linear-gradient(135deg, #fff8e7 0%, #fff 100%);
    text-align: center;
    border: 2px solid #d4a762;
}

.payment-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.payment-icon i {
    font-size: 30px;
    color: #fff;
}

.payment-card h3 {
    font-size: 18px;
    color: #333;
    margin-bottom: 10px;
}

.payment-card p {
    color: #666;
    margin-bottom: 5px;
}

.payment-amount {
    font-size: 32px;
    font-weight: 700;
    color: #d4a762;
    margin: 10px 0;
}

.payment-card small {
    color: #999;
}

/* Delivery Card */
.delivery-info p {
    margin: 10px 0;
    color: #666;
    display: flex;
    align-items: center;
    gap: 10px;
}

.delivery-info p i {
    color: #d4a762;
    width: 20px;
}

.customer-name {
    font-size: 18px;
    font-weight: 600;
    color: #333 !important;
}

.order-notes {
    background: #fff8e7;
    padding: 12px 15px;
    border-radius: 8px;
    margin-top: 15px;
    font-style: italic;
    color: #666;
}

/* Time Card */
.time-card {
    text-align: center;
    background: linear-gradient(135deg, #e8f5e9 0%, #fff 100%);
    border: 1px solid #c8e6c9;
}

.time-card i {
    font-size: 40px;
    color: #28a745;
    margin-bottom: 10px;
}

.time-card p {
    color: #666;
    margin: 0;
}

.time-card strong {
    font-size: 18px;
    color: #28a745;
}

/* Actions */
.confirmation-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 40px 0;
    flex-wrap: wrap;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 35px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-primary-action {
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    color: #fff;
    box-shadow: 0 5px 20px rgba(212, 167, 98, 0.4);
}

.btn-primary-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(212, 167, 98, 0.5);
    color: #fff;
}

.btn-secondary-action {
    background: #fff;
    color: #d4a762;
    border: 2px solid #d4a762;
}

.btn-secondary-action:hover {
    background: #d4a762;
    color: #fff;
}

/* Help Section */
.help-section {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.help-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #d4a762 0%, #c9963a 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.help-icon i {
    font-size: 25px;
    color: #fff;
}

.help-content h4 {
    margin: 0 0 5px;
    color: #333;
}

.help-content p {
    margin: 0 0 10px;
    color: #666;
}

.help-phone {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #d4a762;
    font-weight: 600;
    font-size: 18px;
    text-decoration: none;
}

.help-phone:hover {
    color: #c9963a;
}

/* Responsive */
@media (max-width: 768px) {
    .confirmation-hero h1 {
        font-size: 28px;
    }
    
    .order-timeline {
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .timeline-connector {
        display: none;
    }
    
    .payment-amount {
        font-size: 26px;
    }
    
    .help-section {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
