<?php
require_once 'backend/config/db.php';

$pdo = getPDO();

echo "<h2>Products and Prices</h2>";
$stmt = $pdo->query("SELECT id, name, price_npr FROM products LIMIT 5");
$products = $stmt->fetchAll();
foreach ($products as $p) {
    echo "Product ID: {$p['id']}, Name: {$p['name']}, Price: {$p['price_npr']}<br>";
}

echo "<h2>Orders</h2>";
$stmt = $pdo->query("SELECT id, total_amount_npr, status, created_at FROM orders ORDER BY created_at DESC LIMIT 5");
$orders = $stmt->fetchAll();
foreach ($orders as $o) {
    echo "Order ID: {$o['id']}, Total: {$o['total_amount_npr']}, Status: {$o['status']}, Date: {$o['created_at']}<br>";
}

echo "<h2>Order Items</h2>";
$stmt = $pdo->query("SELECT * FROM order_items LIMIT 5");
$items = $stmt->fetchAll();
foreach ($items as $i) {
    echo "Order ID: {$i['order_id']}, Product ID: {$i['product_id']}, Quantity: {$i['quantity']}, Unit Price: {$i['unit_price_npr']}<br>";
}

echo "<h2>Cart Items</h2>";
$stmt = $pdo->query("SELECT * FROM cart_items LIMIT 5");
$cart = $stmt->fetchAll();
foreach ($cart as $c) {
    echo "User ID: {$c['user_id']}, Product ID: {$c['product_id']}, Quantity: {$c['quantity']}<br>";
}
?>
