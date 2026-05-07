<?php
// Test HMAC SHA256 implementation with eSewa example
$testSignatureString = "total_amount=100,transaction_uuid=11-201-13,product_code=EPAYTEST";
$testSecretKey = "8gBm/:&EnhH.1/q(";

echo "Testing HMAC SHA256 Implementation\n";
echo "Signature String: " . $testSignatureString . "\n";
echo "Secret Key: " . $testSecretKey . "\n";

// Method 1: With binary output (as per documentation)
$signature1 = base64_encode(hash_hmac('sha256', $testSignatureString, $testSecretKey, true));
echo "Method 1 (binary): " . $signature1 . "\n";

// Method 2: Without binary output
$signature2 = base64_encode(hash_hmac('sha256', $testSignatureString, $testSecretKey, false));
echo "Method 2 (no binary): " . $signature2 . "\n";

// Expected from eSewa documentation
$expected = "4Ov7pCI1zIOdwtV2BRMUNjz1upIlT/COTxfLhWvVurE=";
echo "Expected: " . $expected . "\n";

echo "Method 1 matches: " . ($signature1 === $expected ? "YES" : "NO") . "\n";
echo "Method 2 matches: " . ($signature2 === $expected ? "YES" : "NO") . "\n";
?>
