<?php
require __DIR__ . '/../includes/auth.php';
require_user_login();
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

$userId = current_user_id();
$productId = (int)($_POST['product_id'] ?? 0);
$qty = max(1, (int)($_POST['qty'] ?? 1));

if ($productId <= 0) {
    $_SESSION['flash_error'] = 'Invalid product.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT id FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$productId]);
if (!$stmt->fetch()) {
    $_SESSION['flash_error'] = 'Product not found.';
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ? LIMIT 1');
$stmt->execute([$userId, $productId]);
$row = $stmt->fetch();

if ($row) {
    $newQty = $row['quantity'] + $qty;
    $upd = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE id = ?');
    $upd->execute([$newQty, $row['id']]);
} else {
    $ins = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)');
    $ins->execute([$userId, $productId, $qty]);
}

$_SESSION['flash_success'] = 'Added to cart.';
header('Location: /ecommerce/skatemandu/frontend/cart.php');
exit;
