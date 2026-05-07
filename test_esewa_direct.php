<?php
// frontend/test_esewa.php
// Direct test file - Access at: http://localhost/ecommerce/skatemandu/frontend/test_esewa.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>eSewa Integration Test Tool</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .test-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #60bb46;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #60bb46;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 200px 1fr 100px;
            gap: 10px;
            margin: 10px 0;
            font-size: 14px;
        }
        .info-grid strong {
            color: #666;
        }
        .status-ok { color: #28a745; font-weight: bold; }
        .status-error { color: #dc3545; font-weight: bold; }
        .status-warning { color: #ffc107; font-weight: bold; }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 13px;
        }
        .btn {
            background: #60bb46;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover { background: #4fa838; }
        .btn-blue { background: #007bff; }
        .btn-blue:hover { background: #0056b3; }
        .btn-orange { background: #ff9800; }
        .btn-orange:hover { background: #e68900; }
        pre {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 13px;
            line-height: 1.5;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .alert-info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
        }
        .test-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .test-card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }
        .test-card h3 {
            color: #333;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f8f8f8;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 eSewa Integration Test Tool</h1>

        <!-- Server Status Check -->
        <div class="test-box">
            <h2>1. eSewa Server Status Check</h2>
            <p style="margin-bottom: 15px;">Checking if eSewa test servers are reachable...</p>
            
            <?php
            function checkUrl($url, $name) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_NOBODY, true);
                
                $result = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $error = curl_error($ch);
                curl_close($ch);
                
                echo '<div class="info-grid">';
                echo '<strong>' . $name . ':</strong>';
                echo '<code>' . $url . '</code>';
                if ($httpCode >= 200 && $httpCode < 400) {
                    echo '<span class="status-ok">✓ Online</span>';
                } else {
                    echo '<span class="status-error">✗ ' . ($error ? $error : 'HTTP ' . $httpCode) . '</span>';
                }
                echo '</div>';
                
                return ($httpCode >= 200 && $httpCode < 400);
            }
            
            $oldApiStatus = checkUrl('https://uat.esewa.com.np/epay/main', 'Old API (UAT)');
            $newApiStatus = checkUrl('https://rc-epay.esewa.com.np/api/epay/main/v2/form', 'New API (RC)');
            $prodApiStatus = checkUrl('https://esewa.com.np', 'Production');
            ?>
            
            <div class="alert alert-info" style="margin-top: 15px;">
                <strong>Note:</strong> If servers show as offline, eSewa's test environment might be down. You can still test with the forms below - they'll redirect when servers come back online.
            </div>
        </div>

        <!-- Test Payment Options -->
        <div class="test-box">
            <h2>2. Quick Test Payment Forms</h2>
            <p style="margin-bottom: 20px;">Try these different eSewa API versions. Click each button to test:</p>

            <div class="test-options">
                <!-- Option 1: Old API (Most Stable) -->
                <div class="test-card">
                    <h3>Option 1: Old API (UAT) ⭐ Recommended</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 15px;">
                        Traditional eSewa integration - Most stable and widely used
                    </p>
                    
                    <?php
                    $amount1 = 100;
                    $pid1 = 'TEST_OLD_' . time();
                    $successUrl1 = 'http://localhost/ecommerce/skatemandu/frontend/test_success.php';
                    $failureUrl1 = 'http://localhost/ecommerce/skatemandu/frontend/test_failure.php';
                    ?>
                    
                    <form action="https://uat.esewa.com.np/epay/main" method="POST" target="_blank">
                        <input type="hidden" name="amt" value="<?php echo $amount1; ?>">
                        <input type="hidden" name="psc" value="0">
                        <input type="hidden" name="pdc" value="0">
                        <input type="hidden" name="txAmt" value="0">
                        <input type="hidden" name="tAmt" value="<?php echo $amount1; ?>">
                        <input type="hidden" name="pid" value="<?php echo $pid1; ?>">
                        <input type="hidden" name="scd" value="EPAYTEST">
                        <input type="hidden" name="su" value="<?php echo $successUrl1; ?>">
                        <input type="hidden" name="fu" value="<?php echo $failureUrl1; ?>">
                        
                        <button type="submit" class="btn">Test Old API</button>
                    </form>
                    
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; color: #007bff;">View POST data</summary>
                        <pre>URL: https://uat.esewa.com.np/epay/main
amt: <?php echo $amount1; ?>

psc: 0
pdc: 0
txAmt: 0
tAmt: <?php echo $amount1; ?>

pid: <?php echo $pid1; ?>

scd: EPAYTEST
su: <?php echo $successUrl1; ?>

fu: <?php echo $failureUrl1; ?></pre>
                    </details>
                </div>

                <!-- Option 2: New API v2 with Signature -->
                <div class="test-card">
                    <h3>Option 2: New API v2 (RC)</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 15px;">
                        Latest eSewa API with HMAC signature
                    </p>
                    
                    <?php
                    $amount2 = 100;
                    $uuid2 = 'TEST_NEW_' . time();
                    $productCode2 = 'EPAYTEST';
                    $secretKey2 = '8gBm/:&EnhH.1/q';
                    
                    $message2 = "total_amount={$amount2},transaction_uuid={$uuid2},product_code={$productCode2}";
                    $signature2 = base64_encode(hash_hmac('sha256', $message2, $secretKey2, true));
                    ?>
                    
                    <form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST" target="_blank">
                        <input type="hidden" name="amount" value="<?php echo $amount2; ?>">
                        <input type="hidden" name="tax_amount" value="0">
                        <input type="hidden" name="total_amount" value="<?php echo $amount2; ?>">
                        <input type="hidden" name="transaction_uuid" value="<?php echo $uuid2; ?>">
                        <input type="hidden" name="product_code" value="<?php echo $productCode2; ?>">
                        <input type="hidden" name="product_service_charge" value="0">
                        <input type="hidden" name="product_delivery_charge" value="0">
                        <input type="hidden" name="success_url" value="<?php echo $successUrl1; ?>">
                        <input type="hidden" name="failure_url" value="<?php echo $failureUrl1; ?>">
                        <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
                        <input type="hidden" name="signature" value="<?php echo $signature2; ?>">
                        
                        <button type="submit" class="btn btn-blue">Test New API v2</button>
                    </form>
                    
                    <details style="margin-top: 10px;">
                        <summary style="cursor: pointer; color: #007bff;">View POST data</summary>
                        <pre>URL: https://rc-epay.esewa.com.np/api/epay/main/v2/form
total_amount: <?php echo $amount2; ?>

transaction_uuid: <?php echo $uuid2; ?>

product_code: <?php echo $productCode2; ?>

signature: <?php echo substr($signature2, 0, 30); ?>...</pre>
                    </details>
                </div>

                <!-- Option 3: Alternative Test Server -->
                <div class="test-card">
                    <h3>Option 3: Merchant Portal Test</h3>
                    <p style="font-size: 14px; color: #666; margin-bottom: 15px;">
                        Direct link to eSewa's merchant test portal
                    </p>
                    
                    <a href="https://developer.esewa.com.np/#/login" target="_blank" class="btn btn-orange">
                        Open Developer Portal
                    </a>
                    
                    <p style="font-size: 12px; color: #666; margin-top: 10px;">
                        Login and test payments directly on eSewa's dashboard
                    </p>
                </div>
            </div>
        </div>

        <!-- Test Credentials -->
        <div class="test-box">
            <h2>3. Test Credentials</h2>
            <table>
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Value</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>eSewa ID</strong></td>
                        <td><code>9806800001</code> or <code>9806800002</code></td>
                        <td>Test mobile number</td>
                    </tr>
                    <tr>
                        <td><strong>Password</strong></td>
                        <td><code>Nepal@123</code></td>
                        <td>Test account password</td>
                    </tr>
                    <tr>
                        <td><strong>MPIN</strong></td>
                        <td><code>1122</code> or <code>1234</code></td>
                        <td>Transaction PIN</td>
                    </tr>
                    <tr>
                        <td><strong>Merchant Code</strong></td>
                        <td><code>EPAYTEST</code></td>
                        <td>For test environment</td>
                    </tr>
                    <tr>
                        <td><strong>Secret Key</strong></td>
                        <td><code>8gBm/:&EnhH.1/q</code></td>
                        <td>For API v2 signature</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Troubleshooting Guide -->
        <div class="test-box">
            <h2>4. Troubleshooting "Service Unavailable" Error</h2>
            
            <div class="alert alert-warning">
                <strong>⚠️ Common Causes:</strong>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 30%;">Issue</th>
                        <th>Solution</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>1. eSewa server down</strong></td>
                        <td>
                            eSewa test servers go down occasionally. Check status above. 
                            <br>Try again in 10-15 minutes or contact eSewa support.
                        </td>
                    </tr>
                    <tr>
                        <td><strong>2. Wrong API endpoint</strong></td>
                        <td>
                            Use <code>uat.esewa.com.np</code> for old API<br>
                            Use <code>rc-epay.esewa.com.np</code> for new API v2<br>
                            NOT <code>esewa.com.np</code> (that's production)
                        </td>
                    </tr>
                    <tr>
                        <td><strong>3. Invalid merchant code</strong></td>
                        <td>
                            Must be <code>EPAYTEST</code> for testing<br>
                            NOT <code>NP-ANT-ESWAI</code> or production codes
                        </td>
                    </tr>
                    <tr>
                        <td><strong>4. Network/Firewall block</strong></td>
                        <td>
                            Check if your ISP/firewall blocks eSewa domains<br>
                            Try using mobile hotspot or different network
                        </td>
                    </tr>
                    <tr>
                        <td><strong>5. cURL/SSL issues</strong></td>
                        <td>
                            Enable PHP cURL extension<br>
                            Set <code>CURLOPT_SSL_VERIFYPEER</code> to false for testing
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Implementation Code -->
        <div class="test-box">
            <h2>5. Working Implementation Code</h2>
            <p style="margin-bottom: 15px;">If the tests above work, use this code in your project:</p>
            
            <h3 style="margin-top: 20px; color: #333;">Recommended: Old API Implementation</h3>
            <pre>&lt;?php
// backend/handlers/esewa_payment.php
$amount = 100; // Your order amount
$txnId = 'ORD_' . time();
$merchantCode = 'EPAYTEST';
$successUrl = 'http://localhost/your-project/frontend/esewa_success.php';
$failureUrl = 'http://localhost/your-project/frontend/esewa_failure.php';
?&gt;

&lt;form action="https://uat.esewa.com.np/epay/main" method="POST"&gt;
    &lt;input type="hidden" name="amt" value="&lt;?php echo $amount; ?&gt;"&gt;
    &lt;input type="hidden" name="psc" value="0"&gt;
    &lt;input type="hidden" name="pdc" value="0"&gt;
    &lt;input type="hidden" name="txAmt" value="0"&gt;
    &lt;input type="hidden" name="tAmt" value="&lt;?php echo $amount; ?&gt;"&gt;
    &lt;input type="hidden" name="pid" value="&lt;?php echo $txnId; ?&gt;"&gt;
    &lt;input type="hidden" name="scd" value="&lt;?php echo $merchantCode; ?&gt;"&gt;
    &lt;input type="hidden" name="su" value="&lt;?php echo $successUrl; ?&gt;"&gt;
    &lt;input type="hidden" name="fu" value="&lt;?php echo $failureUrl; ?&gt;"&gt;
    &lt;button type="submit"&gt;Pay with eSewa&lt;/button&gt;
&lt;/form&gt;</pre>
        </div>

        <!-- Next Steps -->
        <div class="test-box">
            <h2>6. Next Steps</h2>
            <ol style="line-height: 2; padding-left: 20px;">
                <li><strong>Test each form above</strong> - See which one works for you</li>
                <li><strong>If "Service Unavailable" persists</strong> - eSewa's test server is likely down, try again later</li>
                <li><strong>If forms work in test</strong> - Replace your integration code with the working version</li>
                <li><strong>Create callback handlers</strong> - Create test_success.php and test_failure.php to handle responses</li>
                <li><strong>Contact eSewa</strong> - If nothing works, email support@esewa.com.np or call 01-5970019</li>
            </ol>
        </div>
    </div>
</body>
</html