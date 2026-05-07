<?php
require __DIR__ . '/../includes/auth.php';
require_user_login();
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

$userId = current_user_id();
$productId = (int)($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT id FROM wishlist WHERE user_id = ? AND product_id = ? LIMIT 1');
$stmt->execute([$userId, $productId]);
$row = $stmt->fetch();

if ($row) {
    $del = $pdo->prepare('DELETE FROM wishlist WHERE id = ?');
    $del->execute([$row['id']]);
    $_SESSION['flash_success'] = 'Removed from wishlist.';
} else {
    $ins = $pdo->prepare('INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)');
    $ins->execute([$userId, $productId]);
    $_SESSION['flash_success'] = 'Saved to wishlist.';
}

header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
exit;
