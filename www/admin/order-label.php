<?php
/**
 * Order Label Print Page
 * Syrina Bee - Étiquette à coller sur le colis
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/Order.php';

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
}

$orderModel = new Order();

// Get order ID
$orderId = isset($_GET['id']) ? sanitize($_GET['id']) : null;

if (!$orderId) {
    die('Commande non trouvée.');
}

$order = $orderModel->getById($orderId);

if (!$order) {
    die('Commande non trouvée.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Étiquette - Commande #<?php echo htmlspecialchars($order['order_number']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            padding: 10px;
        }
        
        .label-container {
            width: 12cm;
            border: 3px solid #000;
            padding: 15px;
            margin: 0 auto;
        }
        
        .label-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .label-header .order-number {
            font-size: 18px;
            font-weight: bold;
            margin-top: 5px;
        }
        
        .label-header .order-datetime {
            font-size: 12px;
            color: #666;
        }
        
        .two-columns {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .two-columns > div {
            flex: 1;
        }
        
        .label-section {
            margin-bottom: 10px;
            border: 1px solid #ccc;
            padding: 8px;
        }
        
        .label-section h3 {
            font-size: 11px;
            text-transform: uppercase;
            background: #000;
            color: #fff;
            padding: 3px 8px;
            margin: -8px -8px 8px -8px;
        }
        
        .label-section p {
            margin-bottom: 3px;
            font-size: 12px;
        }
        
        .label-section .name {
            font-size: 16px;
            font-weight: bold;
        }
        
        .label-section .phone {
            font-size: 14px;
            font-weight: bold;
        }
        
        .label-section .city {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .label-section.sender {
            background: #f9f9f9;
        }
        
        .items-list {
            font-size: 11px;
        }
        
        .items-list table {
            width: 100%;
        }
        
        .items-list td {
            padding: 2px 0;
            border-bottom: 1px dotted #ccc;
        }
        
        .items-list .qty {
            width: 30px;
            text-align: center;
            font-weight: bold;
        }
        
        .package-info {
            display: flex;
            justify-content: space-between;
            background: #f0f0f0;
            padding: 8px;
            margin: 10px 0;
            font-size: 12px;
        }
        
        .package-info div {
            text-align: center;
        }
        
        .package-info strong {
            display: block;
            font-size: 14px;
        }
        
        .total-section {
            border: 3px solid #000;
            padding: 10px;
            text-align: center;
            background: #fffde7;
        }
        
        .total-section .total {
            font-size: 24px;
            font-weight: bold;
        }
        
        .total-section .payment-method {
            font-size: 12px;
            margin-top: 5px;
            background: #fff3e0;
            padding: 5px;
            border: 1px dashed #f5a623;
        }
        
        .customer-notes {
            background: #fff9c4;
            border: 1px solid #fbc02d;
            padding: 8px;
            margin: 10px 0;
            font-size: 11px;
        }
        
        .customer-notes h4 {
            font-size: 10px;
            margin-bottom: 5px;
            color: #f57f17;
        }
        
        .shipping-options {
            display: flex;
            gap: 15px;
            margin: 10px 0;
            font-size: 11px;
        }
        
        .shipping-options label {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .shipping-options input[type="checkbox"] {
            width: 18px;
            height: 18px;
        }
        
        .qr-section {
            text-align: center;
            margin: 10px 0;
        }
        
        .qr-section img {
            width: 80px;
            height: 80px;
        }
        
        .barcode {
            text-align: center;
            font-family: 'Libre Barcode 39', monospace;
            font-size: 40px;
            letter-spacing: 5px;
            margin: 10px 0;
        }
        
        .barcode-text {
            font-size: 10px;
            text-align: center;
            font-family: monospace;
        }
        
        .notes-area {
            border: 1px dashed #999;
            padding: 10px;
            margin: 10px 0;
            min-height: 50px;
        }
        
        .notes-area h4 {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .signature-area {
            display: flex;
            gap: 20px;
            margin-top: 10px;
            font-size: 10px;
        }
        
        .signature-area > div {
            flex: 1;
            border-bottom: 1px solid #000;
            padding-top: 30px;
            text-align: center;
        }
        
        .label-footer {
            text-align: center;
            margin-top: 10px;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
        
        .label-footer a {
            color: #666;
            text-decoration: none;
        }
        
        .print-btn {
            display: block;
            width: 12cm;
            margin: 20px auto;
            padding: 15px;
            font-size: 18px;
            background: #f5a623;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        
        .print-btn:hover {
            background: #e09000;
        }
        
        @media print {
            .print-btn, .no-print {
                display: none !important;
            }
            
            body {
                padding: 0;
            }
            
            .label-container {
                border: 3px solid #000;
            }
        }
    </style>
</head>
<body>
    <?php
    // Calculate total items
    $totalItems = 0;
    foreach ($order['items'] as $item) {
        $totalItems += $item['quantity'];
    }
    ?>
    
    <div class="label-container">
        <!-- Header with Logo -->
        <div class="label-header">
            <img src="<?php echo ASSETS_PATH; ?>images/annahl-logo.png" alt="Annahl" style="height: 50px;">
            <div class="order-number">📦 #<?php echo htmlspecialchars($order['order_number']); ?></div>
            <div class="order-datetime">
                <?php echo $order['created_at']->toDateTime()->format('d/m/Y à H:i'); ?>
            </div>
        </div>
        
        <!-- Two columns: Sender & Recipient -->
        <div class="two-columns">
            <!-- Sender -->
            <div class="label-section sender">
                <h3>📤 Expéditeur</h3>
                <p class="name"><?php echo SITE_NAME; ?></p>
                <p>📞 <?php echo htmlspecialchars(getSetting('contact_phone', '+216 XX XXX XXX')); ?></p>
                <p>📍 <?php echo htmlspecialchars(getSetting('contact_address', 'Tunisie')); ?></p>
            </div>
            
            <!-- Recipient -->
            <div class="label-section">
                <h3>📥 Destinataire</h3>
                <p class="name"><?php echo htmlspecialchars($order['customer']['name']); ?></p>
                <p class="phone">📞 <?php echo htmlspecialchars($order['customer']['phone']); ?></p>
                <p><?php echo htmlspecialchars($order['customer']['address']); ?></p>
                <p class="city">📍 <?php echo htmlspecialchars($order['customer']['city']); ?></p>
            </div>
        </div>
        
        <!-- Package Info -->
        <div class="package-info">
            <div>
                <span>Colis</span>
                <strong>1/1</strong>
            </div>
            <div>
                <span>Articles</span>
                <strong><?php echo $totalItems; ?></strong>
            </div>
            <div>
                <span>Poids</span>
                <strong>~<?php echo ceil($totalItems * 0.5); ?> kg</strong>
            </div>
            <div>
                <span>Livraison</span>
                <strong><?php echo $order['shipping'] > 0 ? formatPrice($order['shipping']) : 'Gratuite'; ?></strong>
            </div>
        </div>
        
        <!-- Shipping Options (checkboxes) -->
        <div class="shipping-options">
            <label><input type="checkbox"> 🔴 Fragile</label>
            <label><input type="checkbox"> ⬆️ Haut</label>
            <label><input type="checkbox"> ✍️ Signature requise</label>
            <label><input type="checkbox"> 🚫 Ne pas plier</label>
        </div>
        
        <!-- Items List -->
        <div class="label-section items-list">
            <h3>📦 Contenu du colis</h3>
            <table>
                <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td class="qty"><?php echo $item['quantity']; ?>x</td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td style="text-align: right;"><?php echo formatPrice($item['total']); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <!-- Customer Notes (if any) -->
        <?php if (!empty($order['customer']['notes'])): ?>
        <div class="customer-notes">
            <h4>📝 Notes du client:</h4>
            <?php echo nl2br(htmlspecialchars($order['customer']['notes'])); ?>
        </div>
        <?php endif; ?>
        
        <!-- Total Section -->
        <div class="total-section">
            <div class="total">💰 <?php echo formatPrice($order['total']); ?></div>
            <div class="payment-method">💵 PAIEMENT À LA LIVRAISON</div>
        </div>
        
        <!-- Barcode -->
        <div style="text-align: center; margin: 10px 0; display: flex; flex-direction: column; align-items: center;">
            <svg id="barcode"></svg>
            <div class="barcode-text"><?php echo htmlspecialchars($order['order_number']); ?></div>
        </div>
        
        <!-- Notes Area (handwritten) -->
        <div class="notes-area">
            <h4>📝 Notes / Instructions de livraison:</h4>
        </div>
        
        <!-- Signature Area -->
        <div class="signature-area">
            <div>Date de réception</div>
            <div>Signature du client</div>
        </div>
        
        <!-- Footer -->
        <div class="label-footer">
            <p>Merci pour votre commande! 🍯</p>
            <p><a href="<?php echo SITE_URL; ?>"><?php echo SITE_URL; ?></a> | <?php echo htmlspecialchars(getSetting('contact_email', 'contact@syrinabee.tn')); ?></p>
        </div>
    </div>
    
    <button class="print-btn" onclick="window.print()">
        🖨️ Imprimer l'étiquette
    </button>
    
    <!-- Barcode JS Library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        JsBarcode("#barcode", "<?php echo htmlspecialchars($order['order_number']); ?>", {
            format: "CODE128",
            width: 1.2,
            height: 30,
            displayValue: false
        });
    </script>
</body>
</html>
