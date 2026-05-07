<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Only logged-in users can add to cart
require_user_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/products.php');
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
$qty = (int)($_POST['qty'] ?? 1);
$size = trim($_POST['size'] ?? '');

if ($product_id <= 0 || $qty <= 0 || empty($size)) {
    $_SESSION['flash_error'] = 'Invalid selection.';
    header('Location: /ecommerce/skatemandu/frontend/product-detail.php?id=' . $product_id);
    exit;
}

$user_id = current_user_id();

try {
    $pdo = getPDO();
    
    // First, let's check if cart_items table has the required columns
    $columns = $pdo->query("SHOW COLUMNS FROM cart_items")->fetchAll(PDO::FETCH_COLUMN);
    error_log("Cart items columns: " . implode(", ", $columns));
    
    // Verify product exists and get stock info
    $stmt = $pdo->prepare("SELECT name, stock_qty FROM products WHERE id = ? LIMIT 1");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        $_SESSION['flash_error'] = 'Product not found.';
        header('Location: /ecommerce/skatemandu/frontend/products.php');
        exit;
    }
    
    // Check if requested quantity exceeds available stock
    if ($qty > $product['stock_qty']) {
        $_SESSION['flash_error'] = 'Only ' . $product['stock_qty'] . ' items available in stock. Cannot order ' . $qty . ' items.';
        header('Location: /ecommerce/skatemandu/frontend/product-detail.php?id=' . $product_id);
        exit;
    }
    
    // Check if this size/variation already exists in cart for this user
    // First try with size column
    try {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ? AND size = ? LIMIT 1");
        $stmt->execute([$user_id, $product_id, $size]);
        $existing = $stmt->fetch();
    } catch (PDOException $e) {
        // If size column doesn't exist, try without it
        error_log("Size column might not exist, trying without size: " . $e->getMessage());
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ? LIMIT 1");
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();
        $size = null; // Don't use size if column doesn't exist
    }
    
    if ($existing) {
        // Calculate new total quantity
        $newQty = $existing['quantity'] + $qty;
        
        // Check if new quantity exceeds available stock
        if ($newQty > $product['stock_qty']) {
            $_SESSION['flash_error'] = 'Cannot add ' . $qty . ' more items. You already have ' . $existing['quantity'] . ' in cart. Only ' . $product['stock_qty'] . ' available in total.';
            header('Location: /ecommerce/skatemandu/frontend/product-detail.php?id=' . $product_id);
            exit;
        }
        
        // Update quantity
        $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $stmt->execute([$newQty, $existing['id']]);
    } else {
        // Insert new cart item with or without size
        if ($size !== null) {
            $stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity, size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $product_id, $qty, $size]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $product_id, $qty]);
        }
    }
    
    $_SESSION['flash_success'] = 'Added to cart!';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
    
} catch (PDOException $e) {
    error_log("Cart add error: " . $e->getMessage());
    error_log("SQL Error Info: " . print_r($e->errorInfo, true));
    $_SESSION['flash_error'] = 'Failed to add to cart. Please try again. Error: ' . $e->getMessage();
    header('Location: /ecommerce/skatemandu/frontend/product-detail.php?id=' . $product_id);
    exit;
}
