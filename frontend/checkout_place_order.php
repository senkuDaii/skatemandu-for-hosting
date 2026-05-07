<?php
// frontend/checkout_place_order.php
require __DIR__ . '/../backend/includes/auth.php';
require __DIR__ . '/../backend/config/db.php';
require_user_login();

$pdo = getPDO();
$userId = current_user_id();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}

// Get delivery address - Compatible with all PHP versions
$province = isset($_POST['province']) ? trim($_POST['province']) : '';
$district = isset($_POST['district']) ? trim($_POST['district']) : '';
$municipality = isset($_POST['municipality']) ? trim($_POST['municipality']) : '';
$ward = isset($_POST['ward']) ? trim($_POST['ward']) : '';
$streetAddress = isset($_POST['street_address']) ? trim($_POST['street_address']) : '';
$paymentMethod = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'cod';

// Validate required fields
if (empty($province) || empty($district) || empty($municipality) || empty($ward)) {
    $_SESSION['flash_error'] = 'Please fill in all required address fields.';
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}

// Get user's cart
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price_npr 
    FROM cart_items c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute(array($userId));
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    $_SESSION['flash_error'] = 'Your cart is empty.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

// Calculate total
$totalAmount = 0;
foreach ($cartItems as $item) {
    $totalAmount += $item['price_npr'] * $item['quantity'];
}

try {
    // Start transaction
    $pdo->beginTransaction();
    
    // Create order
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            user_id, 
            total_amount_npr, 
            payment_method, 
            status, 
            province, 
            district, 
            municipality, 
            ward, 
            street_address, 
            created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $orderStatus = ($paymentMethod === 'cod') ? 'confirmed' : 'pending';
    
    $stmt->execute(array(
        $userId,
        $totalAmount,
        $paymentMethod,
        $orderStatus,
        $province,
        $district,
        $municipality,
        $ward,
        $streetAddress
    ));
    
    $orderId = $pdo->lastInsertId();
    
    // Insert order items
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, unit_price_npr)
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($cartItems as $item) {
        $stmt->execute(array(
            $orderId,
            $item['product_id'],
            $item['quantity'],
            $item['price_npr']
        ));
    }
    
    // Clear cart
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->execute(array($userId));
    
    // Commit transaction
    $pdo->commit();
    
    // Handle payment method
    if ($paymentMethod === 'esewa') {
        // Store order details in session for eSewa payment
        $_SESSION['pending_order_id'] = $orderId;
        
        // Redirect to eSewa payment handler
        header('Location: /ecommerce/skatemandu/backend/handlers/esewa_payment.php');
        exit;
        
    } else {
        // Cash on Delivery
        $_SESSION['flash_success'] = 'Order placed successfully!';
        header('Location: /ecommerce/skatemandu/frontend/order_confirmation.php?order_id=' . $orderId);
        exit;
    }
    
} catch (Exception $e) {
    // Rollback on error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Order placement error: " . $e->getMessage());
    $_SESSION['flash_error'] = 'Failed to place order. Please try again.';
    header('Location: /ecommerce/skatemandu/frontend/checkout.php');
    exit;
}
?>