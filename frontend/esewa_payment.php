<?php
// backend/handlers/esewa_payment.php - Hybrid version with fallback
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require_user_login();

$pdo = getPDO();
$userId = current_user_id();

// Get pending order ID from session
$orderId = isset($_SESSION['pending_order_id']) ? $_SESSION['pending_order_id'] : null;

if (!$orderId) {
    $_SESSION['flash_error'] = 'No pending order found.';
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute(array($orderId, $userId));
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['flash_error'] = 'Order not found.';
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}

// Prepare payment details
$totalAmount = number_format($order['total_amount_npr'], 2, '.', '');
$transactionUuid = 'ORD_' . $orderId . '_' . time();

// Store in session for verification
$_SESSION['esewa_transaction_uuid'] = $transactionUuid;
$_SESSION['esewa_order_id'] = $orderId;
$_SESSION['esewa_total_amount'] = $totalAmount;

// Determine which API to use based on URL parameter or default
$useOldApi = isset($_GET['fallback']) ? true : false;

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . '://' . $host . '/ecommerce/skatemandu';

$successUrl = $baseUrl . '/frontend/esewa_success.php';
$failureUrl = $baseUrl . '/frontend/esewa_failure.php';

if ($useOldApi) {
    // OLD API (more stable)
    $esewaUrl = 'https://uat.esewa.com.np/epay/main';
    $merchantCode = 'EPAYTEST';
    $apiVersion = 'Old API (UAT)';
} else {
    // NEW API V2 (try first)
    $esewaUrl = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';
    $productCode = 'EPAYTEST';
    $secretKey = '8gBm/:&EnhH.1/q';
    
    // Generate signature for v2
    $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$productCode}";
    $signature = base64_encode(hash_hmac('sha256', $message, $secretKey, true));
    $apiVersion = 'New API v2 (RC)';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to eSewa...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #020617;
            color: #e5e7eb;
            margin: 0;
            padding: 20px;
        }
        .loader {
            text-align: center;
            max-width: 500px;
        }
        .spinner {
            border: 4px solid rgba(96, 187, 70, 0.1);
            border-left-color: #60bb46;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .info {
            background: rgba(96, 187, 70, 0.1);
            border: 1px solid rgba(96, 187, 70, 0.3);
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 14px;
        }
        .fallback-link {
            background: #ffc107;
            color: #000;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 15px;
            font-weight: bold;
        }
        .fallback-link:hover {
            background: #ffb300;
        }
    </style>
</head>
<body>
    <div class="loader">
        <div class="spinner"></div>
        <p>Redirecting to eSewa payment gateway...</p>
        <p style="font-size: 14px; color: #94a3b8;">Order #<?php echo $orderId; ?> - Rs. <?php echo number_format($order['total_amount_npr'], 2); ?></p>
        
        <div class="info">
            <strong>Using:</strong> <?php echo $apiVersion; ?><br>
            <strong>Amount:</strong> Rs. <?php echo $totalAmount; ?>
        </div>
        
        <?php if (!$useOldApi): ?>
        <div id="fallbackMessage" style="display: none; margin-top: 20px; background: rgba(255, 193, 7, 0.1); border: 1px solid rgba(255, 193, 7, 0.3); padding: 15px; border-radius: 8px;">
            <p><strong>⚠️ Taking too long?</strong></p>
            <p style="font-size: 14px; margin: 10px 0;">If the page doesn't load, the new API server might be down.</p>
            <a href="?fallback=1" class="fallback-link">Try Alternative Payment Method</a>
        </div>
        
        <script>
        // Show fallback option after 5 seconds
        setTimeout(function() {
            document.getElementById('fallbackMessage').style.display = 'block';
        }, 5000);
        </script>
        <?php endif; ?>
    </div>
    
    <?php if ($useOldApi): ?>
        <!-- OLD API FORM -->
        <form id="esewaForm" action="<?php echo $esewaUrl; ?>" method="POST">
            <input type="hidden" name="amt" value="<?php echo $totalAmount; ?>">
            <input type="hidden" name="psc" value="0">
            <input type="hidden" name="pdc" value="0">
            <input type="hidden" name="txAmt" value="0">
            <input type="hidden" name="tAmt" value="<?php echo $totalAmount; ?>">
            <input type="hidden" name="pid" value="<?php echo $transactionUuid; ?>">
            <input type="hidden" name="scd" value="<?php echo $merchantCode; ?>">
            <input type="hidden" name="su" value="<?php echo $successUrl; ?>">
            <input type="hidden" name="fu" value="<?php echo $failureUrl; ?>">
        </form>
    <?php else: ?>
        <!-- NEW API V2 FORM -->
        <form id="esewaForm" action="<?php echo $esewaUrl; ?>" method="POST">
            <input type="hidden" name="amount" value="<?php echo $totalAmount; ?>">
            <input type="hidden" name="tax_amount" value="0">
            <input type="hidden" name="total_amount" value="<?php echo $totalAmount; ?>">
            <input type="hidden" name="transaction_uuid" value="<?php echo $transactionUuid; ?>">
            <input type="hidden" name="product_code" value="<?php echo $productCode; ?>">
            <input type="hidden" name="product_service_charge" value="0">
            <input type="hidden" name="product_delivery_charge" value="0">
            <input type="hidden" name="success_url" value="<?php echo $successUrl; ?>">
            <input type="hidden" name="failure_url" value="<?php echo $failureUrl; ?>">
            <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
            <input type="hidden" name="signature" value="<?php echo $signature; ?>">
        </form>
    <?php endif; ?>
    
    <script>
        // Auto-submit form after 1 second
        setTimeout(function() {
            document.getElementById('esewaForm').submit();
        }, 1000);
    </script>
</body>
</html>