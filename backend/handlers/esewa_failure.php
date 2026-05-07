<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the response data from eSewa (Base64 encoded)
$responseData = $_GET['data'] ?? '';
$errorInfo = $_GET['error_info'] ?? '';

if (!empty($responseData)) {
    // Decode the Base64 response
    $decodedResponse = base64_decode($responseData);
    if ($decodedResponse) {
        $response = json_decode($decodedResponse, true);
        if ($response) {
            // Log the failure details for debugging
            error_log('eSewa payment failed: ' . json_encode($response));
        }
    }
}

// Set error message
if (!empty($errorInfo)) {
    $_SESSION['flash_error'] = 'Payment failed: ' . $errorInfo;
} else {
    $_SESSION['flash_error'] = 'Payment was cancelled or failed. Please try again or choose a different payment method.';
}

// Redirect back to cart page
header('Location: /ecommerce/skatemandu/frontend/cart.php');
exit;
?>
