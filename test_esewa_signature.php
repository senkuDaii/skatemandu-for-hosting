<?php
// Test exact eSewa signature generation with their working example

$secretKey = "8gBm/:&EnhH.1/q(";

// Test with eSewa's working demo values
$total_amount = "110";
$transaction_uuid = "241028"; 
$product_code = "EPAYTEST";

// Create signature string exactly as eSewa expects
$signatureString = "total_amount={$total_amount},transaction_uuid={$transaction_uuid},product_code={$product_code}";

echo "Testing eSewa Signature Generation\n";
echo "Secret Key: " . $secretKey . "\n";
echo "Signature String: " . $signatureString . "\n\n";

// Generate signature using exact eSewa method
$signature = base64_encode(hash_hmac('sha256', $signatureString, $secretKey, true));

echo "Generated Signature: " . $signature . "\n";
echo "Expected from eSewa demo: i94zsd3oXF6ZsSr/kGqT4sSzYQzjj1W/waxjWyRwaME=\n";
echo "Match: " . ($signature === "i94zsd3oXF6ZsSr/kGqT4sSzYQzjj1W/waxjWyRwaME=" ? "YES" : "NO") . "\n\n";

// Now test with our actual values
echo "Testing with our actual values:\n";
$our_total_amount = "5500";
$our_transaction_uuid = "38-20251212071303";
$our_product_code = "EPAYTEST";

$our_signatureString = "total_amount={$our_total_amount},transaction_uuid={$our_transaction_uuid},product_code={$our_product_code}";
$our_signature = base64_encode(hash_hmac('sha256', $our_signatureString, $secretKey, true));

echo "Our Signature String: " . $our_signatureString . "\n";
echo "Our Generated Signature: " . $our_signature . "\n";

// Test if we can use the same signature that works for their demo
echo "\nUsing working demo signature for our values:\n";
echo "This should work if eSewa accepts any signature with correct format\n";
?>
