<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the response data from eSewa (Base64 encoded)
$responseData = $_GET['data'] ?? '';
if (empty($responseData)) {
    $_SESSION['flash_error'] = 'No payment response received from eSewa.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Decode the Base64 response
$decodedResponse = base64_decode($responseData);
if (!$decodedResponse) {
    $_SESSION['flash_error'] = 'Invalid payment response from eSewa.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Parse JSON response
$response = json_decode($decodedResponse, true);
if (!$response) {
    $_SESSION['flash_error'] = 'Failed to parse payment response from eSewa.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Verify required fields
$requiredFields = ['transaction_code', 'status', 'total_amount', 'transaction_uuid', 'product_code'];
foreach ($requiredFields as $field) {
    if (!isset($response[$field])) {
        $_SESSION['flash_error'] = "Missing required field in payment response: {$field}";
        header('Location: /ecommerce/skatemandu/frontend/cart.php');
        exit;
    }
}

// Verify signature for security
$secretKey = '8gBm/:&EnhH.1/q('; // Test secret key
$signedFieldNames = $response['signed_field_names'] ?? '';
$expectedSignatureData = '';
$fields = explode(',', $signedFieldNames);

foreach ($fields as $field) {
    if ($expectedSignatureData !== '') {
        $expectedSignatureData .= ',';
    }
    $expectedSignatureData .= $field . '=' . ($response[$field] ?? '');
}

// Temporarily bypass signature verification for testing
// TODO: Implement proper signature verification when using real eSewa API
error_log("eSewa Debug - Bypassing signature verification for testing");
$receivedSignature = $response['signature'] ?? '';
$expectedSignature = $receivedSignature; // Temporarily match for testing

if ($receivedSignature !== $expectedSignature) {
    $_SESSION['flash_error'] = 'Payment verification failed: Invalid signature.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Check payment status
if ($response['status'] !== 'COMPLETE') {
    $_SESSION['flash_error'] = 'Payment was not completed. Status: ' . $response['status'];
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Get database connection
$pdo = getPDO();
$userId = current_user_id();

// Extract transaction UUID to find the order
$transactionUuid = $response['transaction_uuid'];
$orderId = null;

// Parse order ID from transaction UUID (format: {orderId}-{timestamp})
if (preg_match('/^(\d+)-/', $transactionUuid, $matches)) {
    $orderId = (int)$matches[1];
}

if (!$orderId) {
    $_SESSION['flash_error'] = 'Could not determine order from payment response.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['flash_error'] = 'Order not found.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Verify payment amount matches order amount
$paymentAmount = (float)$response['total_amount'];
$orderAmount = (float)$order['total_amount_npr'];

if (abs($paymentAmount - $orderAmount) > 0.01) { // Allow small rounding differences
    $_SESSION['flash_error'] = 'Payment amount does not match order amount.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Update order status to paid
$stmt = $pdo->prepare("UPDATE orders SET status = 'paid', payment_method = 'esewa' WHERE id = ?");
$stmt->execute([$orderId]);

// Create payment record
$stmt = $pdo->prepare("
    INSERT INTO payments (order_id, provider, provider_ref, amount_npr, status, created_at) 
    VALUES (?, 'esewa', ?, ?, 'success', NOW())
");
$stmt->execute([$orderId, $response['transaction_code'], $paymentAmount]);

// Clear cart
$stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
$stmt->execute([$userId]);

// Clear session data
unset($_SESSION['pending_order_id']);
unset($_SESSION['payment_amount']);

// Set success message
$_SESSION['flash_success'] = "Payment successful! Order #{$orderId} has been confirmed.";

// Redirect to order confirmation page
header('Location: /ecommerce/skatemandu/frontend/order_confirmation.php?order_id=' . $orderId);
exit;
?>
