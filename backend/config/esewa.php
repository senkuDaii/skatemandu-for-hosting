<?php
// esewa.php - Place this in backend/includes/

// eSewa Payment Configuration - NEW API V2

// For Development/Testing
define('ESEWA_MERCHANT_CODE', 'EPAYTEST'); // Test merchant code
define('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q'); // Test secret key
define('ESEWA_API_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');
define('ESEWA_VERIFICATION_URL', 'https://rc-epay.esewa.com.np/api/epay/transaction/status/');

// Callback URLs - Update these to match your project structure
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $protocol . '://' . $host . '/ecommerce/skatemandu';

define('ESEWA_SUCCESS_URL', $baseUrl . '/frontend/esewa_success.php');
define('ESEWA_FAILURE_URL', $baseUrl . '/frontend/esewa_failure.php');

// For Production (uncomment and update when going live)
/*
define('ESEWA_MERCHANT_CODE', 'YOUR_PRODUCTION_MERCHANT_CODE');
define('ESEWA_SECRET_KEY', 'YOUR_PRODUCTION_SECRET_KEY');
define('ESEWA_API_URL', 'https://epay.esewa.com.np/api/epay/main/v2/form');
define('ESEWA_VERIFICATION_URL', 'https://epay.esewa.com.np/api/epay/transaction/status/');
define('ESEWA_SUCCESS_URL', 'https://yourdomain.com/frontend/esewa_success.php');
define('ESEWA_FAILURE_URL', 'https://yourdomain.com/frontend/esewa_failure.php');
*/

/**
 * Generate signature for eSewa payment
 */
function generateEsewaSignature($totalAmount, $transactionUuid, $productCode) {
    $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$productCode}";
    $signature = base64_encode(hash_hmac('sha256', $message, ESEWA_SECRET_KEY, true));
    return $signature;
}

/**
 * Prepare eSewa payment data
 */
function prepareEsewaPayment($amount, $orderId) {
    // Generate unique transaction UUID
    $transactionUuid = 'ORD_' . $orderId . '_' . time();
    
    // Amount in rupees (eSewa v2 accepts rupees)
    $totalAmount = number_format($amount, 2, '.', '');
    $taxAmount = '0';
    $productServiceCharge = '0';
    $productDeliveryCharge = '0';
    
    // Generate signature
    $signature = generateEsewaSignature($totalAmount, $transactionUuid, ESEWA_MERCHANT_CODE);
    
    return [
        'amount' => $totalAmount,
        'tax_amount' => $taxAmount,
        'total_amount' => $totalAmount,
        'transaction_uuid' => $transactionUuid,
        'product_code' => ESEWA_MERCHANT_CODE,
        'product_service_charge' => $productServiceCharge,
        'product_delivery_charge' => $productDeliveryCharge,
        'success_url' => ESEWA_SUCCESS_URL,
        'failure_url' => ESEWA_FAILURE_URL,
        'signed_field_names' => 'total_amount,transaction_uuid,product_code',
        'signature' => $signature
    ];
}

/**
 * Verify eSewa payment after callback
 */
function verifyEsewaPayment($transactionUuid, $totalAmount) {
    $url = ESEWA_VERIFICATION_URL . "?product_code=" . ESEWA_MERCHANT_CODE . "&total_amount={$totalAmount}&transaction_uuid={$transactionUuid}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if (isset($data['status']) && $data['status'] === 'COMPLETE') {
            return [
                'success' => true,
                'data' => $data
            ];
        }
    }
    
    return [
        'success' => false,
        'message' => 'Payment verification failed',
        'response' => $response
    ];
}
?>