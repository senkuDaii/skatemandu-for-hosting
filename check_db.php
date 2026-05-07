<?php
require_once 'backend/config/db.php';

$pdo = getPDO();

echo "<h2>Check Products Table Columns</h2>";
$stmt = $pdo->query("SHOW COLUMNS FROM products");
$columns = $stmt->fetchAll();
foreach ($columns as $col) {
    echo "Column: {$col['Field']} - Type: {$col['Type']}<br>";
}

echo "<h2>Check Products Data</h2>";
$stmt = $pdo->query("SELECT id, name, price_npr, regular_price_npr, discount_price_npr FROM products LIMIT 5");
$products = $stmt->fetchAll();
foreach ($products as $p) {
    echo "ID: {$p['id']}, Name: {$p['name']}, Price: {$p['price_npr']}, Regular: {$p['regular_price_npr']}, Discount: {$p['discount_price_npr']}<br>";
}

echo "<h2>Check Cart Items</h2>";
$stmt = $pdo->query("SELECT * FROM cart_items LIMIT 5");
$cart = $stmt->fetchAll();
foreach ($cart as $c) {
    echo "User: {$c['user_id']}, Product: {$c['product_id']}, Qty: {$c['quantity']}<br>";
}

echo "<h2>Check Orders</h2>";
$stmt = $pdo->query("SELECT id, total_amount_npr, status FROM orders ORDER BY created_at DESC LIMIT 3");
$orders = $stmt->fetchAll();
foreach ($orders as $o) {
    echo "Order ID: {$o['id']}, Total: {$o['total_amount_npr']}, Status: {$o['status']}<br>";
}
?>
