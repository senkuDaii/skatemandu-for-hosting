<?php
require __DIR__ . '/../includes/auth.php';
require_user_login();
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}

$pdo = getPDO();
$userId = current_user_id();

// Load cart
$stmt = $pdo->prepare('SELECT c.product_id, c.quantity, p.price_npr FROM cart_items c JOIN products p ON p.id = c.product_id WHERE c.user_id = ?');
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

if (!$items) {
    $_SESSION['flash_error'] = 'Your cart is empty.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

$province  = trim($_POST['province'] ?? '');
$district  = trim($_POST['district'] ?? '');
$municipality = trim($_POST['municipality'] ?? '');
$ward      = trim($_POST['ward'] ?? '');
$street    = trim($_POST['street_address'] ?? '');
$method    = $_POST['payment_method'] ?? 'cod';

if ($province === '' || $district === '' || $municipality === '' || $ward === '') {
    $_SESSION['flash_error'] = 'Please fill required address fields.';
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}

if (!in_array($method, ['cod','esewa'], true)) {
    $method = 'cod';
}

$total = 0;
foreach ($items as $it) {
    $total += $it['price_npr'] * $it['quantity'];
}

$pdo->beginTransaction();

try {
    $insOrder = $pdo->prepare('INSERT INTO orders (user_id,total_amount_npr,payment_method,status,province,district,municipality,ward,street_address) VALUES (?,?,?,?,?,?,?,?,?)');
    $insOrder->execute([$userId, $total, $method, 'pending', $province, $district, $municipality, $ward, $street]);
    $orderId = (int)$pdo->lastInsertId();

    $insItem = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,unit_price_npr) VALUES (?,?,?,?)');
    foreach ($items as $it) {
        $insItem->execute([$orderId, $it['product_id'], $it['quantity'], $it['price_npr']]);
    }

    // For eSewa, create payment record and redirect
    if ($method === 'esewa') {
        $insPay = $pdo->prepare('INSERT INTO payments (order_id,provider,provider_ref,amount_npr,status) VALUES (?,?,?,?,?)');
        $insPay->execute([$orderId, 'esewa', 'pending', $total, 'pending']);
        
        $pdo->commit();
        
        // Store order info and redirect to eSewa
        $_SESSION['pending_order_id'] = $orderId;
        $_SESSION['payment_method'] = 'esewa';
        
        header('Location: /ecommerce/skatemandu/backend/handlers/esewa_payment.php');
        exit;
    }

    // For COD, create payment record and complete
    $insPay = $pdo->prepare('INSERT INTO payments (order_id,provider,provider_ref,amount_npr,status) VALUES (?,?,?,?,?)');
    $providerRef = 'COD-' . time();
    $insPay->execute([$orderId, $method, $providerRef, $total, 'pending']);

    // Clear cart for COD
    $delCart = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
    $delCart->execute([$userId]);

    $pdo->commit();

    $_SESSION['flash_success'] = 'Order placed successfully. Payment is handled as a stub for now.';
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    $_SESSION['flash_error'] = 'Could not place order.';
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}
