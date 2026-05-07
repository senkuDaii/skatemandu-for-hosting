<?php
// test_signature_correct.php
// Place in frontend/ folder and run to verify signature generation

echo "<h1>eSewa Signature Verification Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
    .box { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .success { background: #d4edda; border-left: 4px solid #28a745; padding: 15px; margin: 10px 0; }
    .error { background: #f8d7da; border-left: 4px solid #dc3545; padding: 15px; margin: 10px 0; }
    .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 10px 0; }
    pre { background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto; }
    code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
    table { width: 100%; border-collapse: collapse; margin: 15px 0; }
    th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #f8f8f8; font-weight: bold; }
</style>";

// Test 1: Official eSewa documentation example
echo "<div class='box'>";
echo "<h2>Test 1: Official eSewa Example</h2>";

$correctSecretKey = "8gBm/:&EnhH.1/q";  // CORRECT - No extra characters
$wrongSecretKey = "8gBm/:&EnhH.1/q(";    // WRONG - Extra "(" at the end

$signatureString = "total_amount=100,transaction_uuid=11-201-13,product_code=EPAYTEST";
$expectedSignature = "4Ov7pCI1zIOdwtV2BRMUNjz1upIlT/COTxfLhWvVurE=";

// Generate with correct key
$generatedCorrect = base64_encode(hash_hmac('sha256', $signatureString, $correctSecretKey, true));

// Generate with wrong key (extra character)
$generatedWrong = base64_encode(hash_hmac('sha256', $signatureString, $wrongSecretKey, true));

echo "<table>";
echo "<tr><th>Item</th><th>Value</th></tr>";
echo "<tr><td>Signature String</td><td><code>$signatureString</code></td></tr>";
echo "<tr><td>Correct Secret Key</td><td><code>$correctSecretKey</code></td></tr>";
echo "<tr><td>Wrong Secret Key</td><td><code>$wrongSecretKey</code> ← Has extra '('</td></tr>";
echo "<tr><td>Expected Signature</td><td><code>$expectedSignature</code></td></tr>";
echo "<tr><td>Generated (Correct Key)</td><td><code>$generatedCorrect</code></td></tr>";
echo "<tr><td>Generated (Wrong Key)</td><td><code>$generatedWrong</code></td></tr>";
echo "</table>";

if ($generatedCorrect === $expectedSignature) {
    echo "<div class='success'><strong>✓ SUCCESS!</strong> Signature matches eSewa documentation when using CORRECT secret key.</div>";
} else {
    echo "<div class='error'><strong>✗ FAILED!</strong> Signature doesn't match. Check your implementation.</div>";
}

if ($generatedWrong === $expectedSignature) {
    echo "<div class='success'>Wrong key matches (shouldn't happen)</div>";
} else {
    echo "<div class='warning'><strong>⚠️ As expected:</strong> Wrong secret key produces different signature.</div>";
}

echo "</div>";

// Test 2: Your current implementation
echo "<div class='box'>";
echo "<h2>Test 2: Your Implementation Check</h2>";

// Simulate your order
$orderAmount = 100.00;
$orderTxnId = "TEST_" . time();
$productCode = "EPAYTEST";

// Test with CORRECT key
$messageCorrect = "total_amount=" . number_format($orderAmount, 2, '.', '') . ",transaction_uuid=$orderTxnId,product_code=$productCode";
$signatureCorrect = base64_encode(hash_hmac('sha256', $messageCorrect, $correctSecretKey, true));

// Test with WRONG key
$messageWrong = "total_amount=" . number_format($orderAmount, 2, '.', '') . ",transaction_uuid=$orderTxnId,product_code=$productCode";
$signatureWrong = base64_encode(hash_hmac('sha256', $messageWrong, $wrongSecretKey, true));

echo "<table>";
echo "<tr><th>Parameter</th><th>Value</th></tr>";
echo "<tr><td>Amount</td><td>" . number_format($orderAmount, 2) . "</td></tr>";
echo "<tr><td>Transaction UUID</td><td>$orderTxnId</td></tr>";
echo "<tr><td>Product Code</td><td>$productCode</td></tr>";
echo "<tr><td>Message String</td><td><code>$messageCorrect</code></td></tr>";
echo "<tr><td>Signature (Correct Key)</td><td><code style='font-size: 11px;'>$signatureCorrect</code></td></tr>";
echo "<tr><td>Signature (Wrong Key)</td><td><code style='font-size: 11px;'>$signatureWrong</code></td></tr>";
echo "</table>";

echo "<div class='warning'>";
echo "<strong>⚠️ CRITICAL:</strong> If your <code>esewa_payment.php</code> file has the wrong secret key with extra '(', ";
echo "eSewa will reject it with 'Invalid payload signature' error!";
echo "</div>";

echo "</div>";

// Test 3: Common mistakes
echo "<div class='box'>";
echo "<h2>Test 3: Common Signature Mistakes</h2>";

$testAmount = "100.00";
$testUuid = "TEST123";
$testCode = "EPAYTEST";

echo "<table>";
echo "<tr><th>Issue</th><th>Message String</th><th>Result</th></tr>";

// Correct
$msg1 = "total_amount=$testAmount,transaction_uuid=$testUuid,product_code=$testCode";
$sig1 = base64_encode(hash_hmac('sha256', $msg1, $correctSecretKey, true));
echo "<tr><td>✓ Correct</td><td><code>$msg1</code></td><td>Works</td></tr>";

// Wrong: Extra spaces
$msg2 = "total_amount=$testAmount, transaction_uuid=$testUuid, product_code=$testCode";
$sig2 = base64_encode(hash_hmac('sha256', $msg2, $correctSecretKey, true));
echo "<tr><td>✗ Extra spaces</td><td><code>$msg2</code></td><td style='color: red;'>FAILS</td></tr>";

// Wrong: Wrong order
$msg3 = "transaction_uuid=$testUuid,total_amount=$testAmount,product_code=$testCode";
$sig3 = base64_encode(hash_hmac('sha256', $msg3, $correctSecretKey, true));
echo "<tr><td>✗ Wrong order</td><td><code>$msg3</code></td><td style='color: red;'>FAILS</td></tr>";

// Wrong: Missing decimal
$msg4 = "total_amount=100,transaction_uuid=$testUuid,product_code=$testCode";
$sig4 = base64_encode(hash_hmac('sha256', $msg4, $correctSecretKey, true));
echo "<tr><td>⚠️ No decimal</td><td><code>$msg4</code></td><td style='color: orange;'>May fail</td></tr>";

echo "</table>";

echo "<div class='success'>";
echo "<strong>✓ Rule:</strong> Message must be EXACTLY: <code>total_amount={amount},transaction_uuid={uuid},product_code={code}</code><br>";
echo "No spaces, correct order, proper formatting.";
echo "</div>";

echo "</div>";

// Test 4: File check
echo "<div class='box'>";
echo "<h2>Test 4: Check Your Files</h2>";

$filesToCheck = array(
    array('path' => __DIR__ . '/../backend/handlers/esewa_payment.php', 'name' => 'esewa_payment.php'),
    array('path' => __DIR__ . '/esewa_success.php', 'name' => 'esewa_success.php')
);

echo "<table>";
echo "<tr><th>File</th><th>Status</th><th>Action Needed</th></tr>";

foreach ($filesToCheck as $file) {
    $exists = file_exists($file['path']);
    echo "<tr>";
    echo "<td><code>{$file['name']}</code></td>";
    
    if ($exists) {
        $content = file_get_contents($file['path']);
        
        // Check for wrong secret key
        $hasWrongKey = strpos($content, '8gBm/:&EnhH.1/q(') !== false;
        $hasCorrectKey = strpos($content, "8gBm/:&EnhH.1/q") !== false;
        
        if ($hasWrongKey) {
            echo "<td style='color: red;'>✗ Has WRONG secret key</td>";
            echo "<td style='color: red;'>FIX: Remove extra '(' from secret key!</td>";
        } elseif ($hasCorrectKey) {
            echo "<td style='color: green;'>✓ Correct secret key</td>";
            echo "<td>Good!</td>";
        } else {
            echo "<td style='color: orange;'>⚠️ Secret key not found</td>";
            echo "<td>Verify manually</td>";
        }
    } else {
        echo "<td style='color: red;'>✗ File not found</td>";
        echo "<td>Create this file</td>";
    }
    
    echo "</tr>";
}

echo "</table>";
echo "</div>";

// Summary
echo "<div class='box'>";
echo "<h2>Summary & Next Steps</h2>";

$allGood = ($generatedCorrect === $expectedSignature);

if ($allGood) {
    echo "<div class='success'>";
    echo "<h3>✓ Signature generation is working correctly!</h3>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ol>";
    echo "<li>Make sure <code>backend/handlers/esewa_payment.php</code> uses: <code>\$secretKey = '8gBm/:&EnhH.1/q';</code> (no extra characters)</li>";
    echo "<li>Make sure message format is: <code>total_amount=X,transaction_uuid=Y,product_code=Z</code></li>";
    echo "<li>Use <code>base64_encode(hash_hmac('sha256', \$message, \$secretKey, true))</code></li>";
    echo "<li>Test payment again</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<h3>✗ Signature generation failed</h3>";
    echo "<p>Something is wrong with the implementation. Check the tests above.</p>";
    echo "</div>";
}

echo "</div>";

?>