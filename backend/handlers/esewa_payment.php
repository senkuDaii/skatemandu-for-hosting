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
    $secretKey = '8gBm/:&EnhH.1/q'; // CRITICAL: No extra characters!
    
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
            background: radial-gradient(circle at top, #0f172a, #020617 55%);
            color: #e5e7eb;
            margin: 0;
            padding: 20px;
        }
        .shell {
            width: 100%;
            max-width: 640px;
        }
        .card {
            background: rgba(15, 23, 42, 0.96);
            border-radius: 16px;
            padding: 1.75rem 1.75rem 1.5rem;
            box-shadow: 0 24px 60px rgba(0,0,0,0.65);
            border: 1px solid rgba(148, 163, 184, 0.18);
        }
        .card-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:1.5rem;
        }
        .brand-mark {
            display:flex;
            align-items:center;
            gap:0.5rem;
            font-size:0.85rem;
            letter-spacing:0.05em;
            text-transform:uppercase;
            color:#9ca3af;
        }
        .brand-dot {
            width:9px;
            height:9px;
            border-radius:999px;
            background:linear-gradient(to bottom right,#22c55e,#4ade80);
            box-shadow:0 0 14px rgba(34,197,94,0.9);
        }
        .status-pill {
            font-size:0.7rem;
            padding:0.25rem 0.6rem;
            border-radius:999px;
            border:1px solid rgba(56,189,248,0.5);
            color:#7dd3fc;
            background:rgba(15,23,42,0.9);
        }
        .loader {
            text-align: center;
        }
        .spinner-ring {
            position:relative;
            width:64px;
            height:64px;
            margin:0 auto 1.5rem;
        }
        .spinner-ring::before,
        .spinner-ring::after {
            content:"";
            position:absolute;
            inset:0;
            border-radius:999px;
            border:3px solid transparent;
        }
        .spinner-ring::before {
            border-top-color:#4ade80;
            border-right-color:#22c55e;
            animation: spin 0.9s linear infinite;
        }
        .spinner-ring::after {
            inset:6px;
            border-bottom-color:rgba(148,163,184,0.5);
            border-left-color:transparent;
            opacity:0.6;
            animation: spin 1.4s linear infinite reverse;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .title {
            font-size:1.1rem;
            font-weight:600;
            margin-bottom:0.25rem;
        }
        .subtitle {
            font-size:0.9rem;
            color:#9ca3af;
            margin-bottom:1.25rem;
        }
        .info {
            background: linear-gradient(to right, rgba(22,163,74,0.08), rgba(34,197,94,0.12));
            border: 1px solid rgba(22,163,74,0.35);
            padding: 0.9rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            display:grid;
            gap:0.4rem;
            text-align:left;
        }
        .info-row {
            display:flex;
            justify-content:space-between;
            gap:0.75rem;
        }
        .info-label {
            color:#9ca3af;
            font-size:0.8rem;
        }
        .info-value {
            font-weight:500;
        }
        .steps {
            display:flex;
            justify-content:space-between;
            margin-top:1.5rem;
            font-size:0.75rem;
            color:#6b7280;
        }
        .steps span {
            flex:1;
            text-align:center;
        }
        .steps span:nth-child(2) {
            color:#bbf7d0;
        }
        .fallback-box {
            margin-top: 1.25rem;
            background: rgba(252, 211, 77, 0.05);
            border: 1px solid rgba(245, 158, 11, 0.4);
            padding: 0.9rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.8rem;
            text-align:left;
        }
        .fallback-link {
            background: #facc15;
            color: #000;
            padding: 9px 14px;
            text-decoration: none;
            border-radius: 999px;
            display: inline-flex;
            align-items:center;
            gap:0.35rem;
            margin-top: 10px;
            font-weight: 600;
            font-size:0.78rem;
        }
        .fallback-link:hover {
            background: #eab308;
        }
    </style>
</head>
<body>
    <div class="shell">
        <div class="card">
            <div class="card-header">
                <div class="brand-mark">
                    <span class="brand-dot"></span>
                    <span>Skatemandu · eSewa</span>
                </div>
                <span class="status-pill">Secure Payment</span>
            </div>

            <div class="loader">
                <div class="spinner-ring"></div>
                <div class="title">Redirecting to eSewa…</div>
                <p class="subtitle">Please wait a moment while we connect you to the payment gateway.</p>

                <div class="info">
                    <div class="info-row">
                        <span class="info-label">Order</span>
                        <span class="info-value">#<?php echo htmlspecialchars($orderId); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Amount</span>
                        <span class="info-value">Rs. <?php echo htmlspecialchars($totalAmount); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Gateway</span>
                        <span class="info-value"><?php echo htmlspecialchars($apiVersion); ?></span>
                    </div>
                </div>

                <div class="steps">
                    <span>1. Order Created</span>
                    <span>2. Connecting to eSewa</span>
                    <span>3. Complete Payment</span>
                    <span>4. Confirmation</span>
                </div>

                <?php if (!$useOldApi): ?>
                <div id="fallbackMessage" class="fallback-box" style="display:none;">
                    <p><strong>Taking longer than expected?</strong></p>
                    <p>If the eSewa page does not open, you can try an alternative payment route.</p>
                    <a href="?fallback=1" class="fallback-link">
                        <span>Try Alternative Payment Method</span>
                    </a>
                </div>

                <script>
                // Show fallback option after 5 seconds
                setTimeout(function() {
                    var box = document.getElementById('fallbackMessage');
                    if (box) box.style.display = 'block';
                }, 5000);
                </script>
                <?php endif; ?>
            </div>
        </div>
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