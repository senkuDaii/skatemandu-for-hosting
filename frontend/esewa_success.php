<?php
// frontend/esewa_success.php - Works with BOTH old and new API
require __DIR__ . '/../backend/includes/auth.php';
require __DIR__ . '/../backend/config/db.php';
require_user_login();

$pdo = getPDO();
$userId = current_user_id();

// Initialize variables
$transactionUuid = null;
$totalAmount = null;
$refId = null;
$isOldApi = false;

// Read values we stored during redirect to eSewa
$sessionTransactionUuid = isset($_SESSION['esewa_transaction_uuid']) ? $_SESSION['esewa_transaction_uuid'] : null;
$sessionOrderId = isset($_SESSION['esewa_order_id']) ? $_SESSION['esewa_order_id'] : null;
$sessionTotalAmount = isset($_SESSION['esewa_total_amount']) ? $_SESSION['esewa_total_amount'] : null;

// Try NEW API V2 format first (base64 encoded data)
$data = isset($_GET['data']) ? $_GET['data'] : null;
if ($data) {
    $decodedData = base64_decode($data);
    parse_str($decodedData, $params);
    
    $transactionUuid = isset($params['transaction_uuid']) ? $params['transaction_uuid'] : null;
    $totalAmount = isset($params['total_amount']) ? $params['total_amount'] : null;
    $refId = isset($params['ref_id']) ? $params['ref_id'] : null;
}

// Try direct parameters (NEW API V2 alternative)
if (!$transactionUuid) {
    $transactionUuid = isset($_GET['transaction_uuid']) ? $_GET['transaction_uuid'] : null;
}
if (!$totalAmount) {
    $totalAmount = isset($_GET['total_amount']) ? $_GET['total_amount'] : null;
}
if (!$refId) {
    $refId = isset($_GET['ref_id']) ? $_GET['ref_id'] : null;
}

// Try OLD API format (oid, amt, refId)
if (!$transactionUuid) {
    $transactionUuid = isset($_GET['oid']) ? $_GET['oid'] : null;
    $isOldApi = $transactionUuid !== null;
}
if (!$totalAmount) {
    $totalAmount = isset($_GET['amt']) ? $_GET['amt'] : null;
}
if (!$refId) {
    $refId = isset($_GET['refId']) ? $_GET['refId'] : $refId;
}

// Fallback to session values if gateway did not send everything back
if (!$transactionUuid && $sessionTransactionUuid) {
    $transactionUuid = $sessionTransactionUuid;
}
if (!$totalAmount && $sessionTotalAmount) {
    $totalAmount = $sessionTotalAmount;
}

// At minimum we need an order in session and a transaction/amount
if (!$sessionOrderId || !$transactionUuid || !$totalAmount) {
    $_SESSION['flash_error'] = 'Invalid payment response from eSewa.';
    header('Location: /ecommerce/skatemandu/frontend/orders.php');
    exit;
}

// Verify with session data (only if we actually had a UUID stored)
if ($sessionTransactionUuid && $sessionTransactionUuid !== $transactionUuid) {
    $_SESSION['flash_error'] = 'Transaction ID mismatch. Payment verification failed.';
    header('Location: /ecommerce/skatemandu/frontend/orders.php');
    exit;
}

// Verify payment with eSewa
$verificationSuccess = false;

if ($isOldApi) {
    // OLD API VERIFICATION
    $verifyUrl = "https://uat.esewa.com.np/epay/transrec";
    $verifyData = array(
        'amt' => $totalAmount,
        'scd' => 'EPAYTEST',
        'rid' => $refId,
        'pid' => $transactionUuid
    );
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $verifyUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($verifyData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && strpos($response, 'Success') !== false) {
        $verificationSuccess = true;
    }
    
} else {
    // NEW API V2 VERIFICATION
    $verifyUrl = "https://rc-epay.esewa.com.np/api/epay/transaction/status/";
    $verifyParams = array(
        'product_code' => 'EPAYTEST',
        'total_amount' => $totalAmount,
        'transaction_uuid' => $transactionUuid
    );
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $verifyUrl . '?' . http_build_query($verifyParams));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $paymentData = json_decode($response, true);
        if (isset($paymentData['status']) && $paymentData['status'] === 'COMPLETE') {
            $verificationSuccess = true;
            if (isset($paymentData['ref_id'])) {
                $refId = $paymentData['ref_id'];
            }
        }
    }
}

if ($verificationSuccess) {
    // Payment verified - Update order status
    try {
        // Check if columns exist before updating
        $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'payment_verified'");
        $stmt->execute();
        $hasPaymentVerified = $stmt->rowCount() > 0;
        
        $stmt = $pdo->prepare("SHOW COLUMNS FROM orders LIKE 'payment_reference'");
        $stmt->execute();
        $hasPaymentReference = $stmt->rowCount() > 0;
        
        // Build UPDATE query based on available columns
        if ($hasPaymentVerified && $hasPaymentReference) {
            $sql = "UPDATE orders SET status = 'confirmed', payment_verified = 1, payment_reference = ? WHERE id = ? AND user_id = ?";
        } elseif ($hasPaymentReference) {
            $sql = "UPDATE orders SET status = 'confirmed', payment_reference = ? WHERE id = ? AND user_id = ?";
        } else {
            $sql = "UPDATE orders SET status = 'confirmed' WHERE id = ? AND user_id = ?";
        }
        
        $stmt = $pdo->prepare($sql);
        
        if ($hasPaymentReference) {
            $stmt->execute(array($refId, $sessionOrderId, $userId));
        } else {
            $stmt->execute(array($sessionOrderId, $userId));
        }
        
        // Clear session data
        unset($_SESSION['esewa_transaction_uuid']);
        unset($_SESSION['esewa_order_id']);
        unset($_SESSION['esewa_total_amount']);
        unset($_SESSION['pending_order_id']);
        
        // Show success page
        include __DIR__ . '/partials/header.php';
        ?>
        
        <main class="section" style="background: radial-gradient(circle at top, #0f172a, #020617 60%);">
            <div style="max-width: 720px; margin: 0 auto; padding: 3rem 1.5rem 2.5rem;">
                <div style="background: rgba(15,23,42,0.96); border-radius: 1rem; border: 1px solid rgba(148,163,184,0.25); box-shadow: 0 24px 60px rgba(0,0,0,0.8); padding: 2rem 1.75rem 1.75rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                        <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; letter-spacing:0.08em; text-transform:uppercase; color:#9ca3af;">
                            <span style="width:9px;height:9px;border-radius:999px;background:linear-gradient(to bottom right,#22c55e,#4ade80);box-shadow:0 0 14px rgba(34,197,94,0.9);"></span>
                            <span>Skatemandu · Order Paid</span>
                        </div>
                        <span style="font-size:0.75rem;padding:0.2rem 0.6rem;border-radius:999px;border:1px solid rgba(34,197,94,0.6);color:#bbf7d0;background:rgba(22,163,74,0.1);">Payment Successful</span>
                    </div>

                    <div style="text-align:center; margin-bottom:1.5rem;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(to bottom right,#22c55e,#4ade80); display: inline-flex; align-items: center; justify-content: center; box-shadow:0 18px 45px rgba(22,163,74,0.55); margin-bottom: 1.25rem;">
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        
                        <h1 class="section-title" style="color: #bbf7d0; margin-bottom: 0.5rem;">Payment Successful!</h1>
                        <p class="hero-subtitle" style="margin-bottom: 0.25rem;">Your order has been confirmed and your payment is complete.</p>
                        <p class="hero-subtitle" style="font-size:0.85rem; color:#9ca3af;">We&#39;ve also sent a confirmation to your account email.</p>
                    </div>
                    
                    <div style="background: radial-gradient(circle at top left, rgba(34,197,94,0.16), rgba(15,23,42,0.9)); border: 1px solid rgba(34,197,94,0.45); padding: 1.5rem; border-radius: 0.9rem; margin-bottom: 2rem;">
                        <div style="display: grid; gap: 0.75rem; text-align: left; font-size:0.9rem;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #94a3b8;">Order ID</span>
                                <strong><?php echo htmlspecialchars($sessionOrderId); ?></strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #94a3b8;">Transaction ID</span>
                                <strong style="font-size: 0.8rem; word-break: break-all;"><?php echo htmlspecialchars($transactionUuid); ?></strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #94a3b8;">Amount Paid</span>
                                <strong>Rs. <?php echo number_format($totalAmount, 2); ?></strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #94a3b8;">eSewa Ref ID</span>
                                <strong><?php echo htmlspecialchars($refId); ?></strong>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="/ecommerce/skatemandu/frontend/order_confirmation.php?order_id=<?php echo $sessionOrderId; ?>" class="btn-primary" style="min-width: 200px; text-align:center;">View Order Details</a>
                        <a href="/ecommerce/skatemandu/frontend/products.php" class="btn-secondary" style="min-width: 200px; text-align:center;">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </main>
        
        <?php
        include __DIR__ . '/partials/footer.php';
        exit;
        
    } catch (Exception $e) {
        error_log("Order update error: " . $e->getMessage());
        $_SESSION['flash_error'] = 'Payment received but failed to update order. Please contact support with Transaction ID: ' . $transactionUuid;
        header('Location: /ecommerce/skatemandu/frontend/orders.php');
        exit;
    }
    
} else {
    // Payment verification failed
    error_log("eSewa verification failed. Response: " . (isset($response) ? $response : 'No response'));
    $_SESSION['flash_error'] = 'Payment verification failed. Please contact support with Transaction ID: ' . $transactionUuid . ' and Ref ID: ' . $refId;
    header('Location: /ecommerce/skatemandu/frontend/orders.php');
    exit;
}
?>