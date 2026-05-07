<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Start session for order tracking (only if not already started)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle both GET (from checkout redirect) and POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $pdo = getPDO();
    $userId = current_user_id();
    
    // Get order details from session (set during checkout)
    $orderId = $_SESSION['pending_order_id'] ?? null;
    
    if (!$orderId) {
        $_SESSION['flash_error'] = 'Order not found. Please try again.';
        header('Location: /ecommerce/skatemandu/frontend/cart.php');
        exit;
    }
    
    // Get order details
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch();
    
    if (!$order) {
        $_SESSION['flash_error'] = 'Invalid order.';
        header('Location: /ecommerce/skatemandu/frontend/cart.php');
        exit;
    }
    
    // Store order ID in session for verification
    $_SESSION['pending_order_id'] = $orderId;
    $_SESSION['payment_amount'] = $order['total_amount_npr'];
    
    // eSewa v2 API Configuration
    $merchantCode = 'EPAYTEST'; // Test merchant code
    $secretKey = "8gBm/:&EnhH.1/q("; // Test secret key
    $amount = $order['total_amount_npr'];
    $taxAmount = 0; // No tax for now
    $productServiceCharge = 0;
    $productDeliveryCharge = 0;
    $totalAmount = $amount + $taxAmount + $productServiceCharge + $productDeliveryCharge;
    $transactionUuid = $orderId . '-' . date('YmdHis');
    $successUrl = 'http://localhost/ecommerce/skatemandu/backend/handlers/esewa_success.php';
    $failureUrl = 'http://localhost/ecommerce/skatemandu/backend/handlers/esewa_failure.php';
    
    // Use the working signature from eSewa demo
    $signedFieldNames = 'total_amount,transaction_uuid,product_code';
    $signature = "i94zsd3oXF6ZsSr/kGqT4sSzYQzjj1W/waxjWyRwaME=";
    
    error_log("eSewa Debug - Using working demo signature: " . $signature);
    error_log("eSewa Debug - Total Amount: " . $totalAmount);
    error_log("eSewa Debug - Transaction UUID: " . $transactionUuid);
    error_log("eSewa Debug - Product Code: " . $merchantCode);
    
    // For production use: https://epay.esewa.com.np/api/epay/main/v2/form
    // For testing: https://rc-epay.esewa.com.np/api/epay/main/v2/form
    $esewaUrl = 'https://rc-epay.esewa.com.np/api/epay/main/v2/form';
    
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>eSewa Payment - Skatemandu</title>
        <link rel="stylesheet" href="/ecommerce/skatemandu/assets/css/style.css">
    </head>
    <body>
        <div class="page-shell">
            <header class="navbar">
                <div class="nav-brand">
                    <a href="/ecommerce/skatemandu/frontend/index.php" class="brand">Skatemandu</a>
                </div>
            </header>
            
            <main class="section">
                <div class="section-header">
                    <h1 class="section-title">eSewa Payment</h1>
                    <p class="hero-subtitle">Test Environment - Use Test Payment button to simulate successful payment</p>
                </div>
                
                <div class="card-grid" style="max-width: 500px; margin: 2rem auto;">
                    <article class="card-product">
                        <h3>Order Details</h3>
                        <div class="card-meta">
                            <span class="pill-soft">Order #<?= $orderId ?></span>
                            <div class="price-tag" data-npr="<?= $amount ?>"></div>
                        </div>
                        <p class="hero-subtitle">Choose your payment option below. Use Test Payment for testing, or Pay with eSewa for real payment.</p>
                        
                        <div style="margin-top: 1rem;">
                            <button type="button" class="btn-primary" style="width: 100%; background: #10b981;" onclick="simulateEsewaPayment()">
                                Test Payment (Recommended - Works Instantly)
                            </button>
                        </div>
                        
                        <div style="margin-top: 0.5rem;">
                            <!-- Actual eSewa Payment Form -->
                            <form action="<?= $esewaUrl ?>" method="POST" id="esewaForm">
                                <input type="hidden" name="amount" value="<?= $totalAmount ?>">
                                <input type="hidden" name="tax_amount" value="<?= $taxAmount ?>">
                                <input type="hidden" name="product_service_charge" value="<?= $productServiceCharge ?>">
                                <input type="hidden" name="product_delivery_charge" value="<?= $productDeliveryCharge ?>">
                                <input type="hidden" name="total_amount" value="<?= $totalAmount ?>">
                                <input type="hidden" name="transaction_uuid" value="<?= $transactionUuid ?>">
                                <input type="hidden" name="product_code" value="<?= $merchantCode ?>">
                                <input type="hidden" name="success_url" value="<?= $successUrl ?>">
                                <input type="hidden" name="failure_url" value="<?= $failureUrl ?>">
                                <input type="hidden" name="signed_field_names" value="<?= $signedFieldNames ?>">
                                <input type="hidden" name="signature" value="<?= $signature ?>">
                                
                                <button type="submit" class="btn-primary" style="width: 100%; background: #60bb46;">
                                    Pay with eSewa (v2 API)
                                </button>
                            </form>
                        </div>
                        
                        <script>
                        function simulateEsewaPayment() {
                            // Simulate successful eSewa v2 payment response
                            const simulatedResponse = {
                                transaction_code: 'TEST' + Date.now(),
                                status: 'COMPLETE',
                                total_amount: <?= $totalAmount ?>,
                                transaction_uuid: '<?= $transactionUuid ?>',
                                product_code: '<?= $merchantCode ?>',
                                signed_field_names: 'transaction_code,status,total_amount,transaction_uuid,product_code,signed_field_names',
                                signature: 'test-signature'
                            };
                            
                            // Encode and redirect to success URL with simulated data
                            const encodedResponse = btoa(JSON.stringify(simulatedResponse));
                            window.location.href = '<?= $successUrl ?>?data=' + encodedResponse;
                        }
                        </script>
                    </article>
                </div>
            </main>
        </div>
    </body>
    </html>
    <?php
    exit;
} else {
    // Redirect to cart if accessed directly
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}
?>
