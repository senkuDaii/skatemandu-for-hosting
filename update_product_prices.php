<?php
require_once 'backend/config/db.php';

$pdo = getPDO();

// Update product prices to have actual values
echo "<h2>Updating Product Prices</h2>";

// Sample price updates for existing products
$updates = [
    1 => 5200,  // Thamel Street Deck
    2 => 7800,  // Beginner Complete  
    3 => 6400,  // Patan Cruiser
    4 => 4500,  // Basic Deck
    5 => 8900,  // Pro Complete
];

foreach ($updates as $id => $price) {
    $stmt = $pdo->prepare("UPDATE products SET price_npr = ? WHERE id = ?");
    $result = $stmt->execute([$price, $id]);
    echo "Updated product ID $id with price $price: " . ($result ? "SUCCESS" : "FAILED") . "<br>";
}

echo "<h2>Updated Products</h2>";
$stmt = $pdo->query("SELECT id, name, price_npr FROM products ORDER BY id LIMIT 10");
$products = $stmt->fetchAll();
foreach ($products as $p) {
    echo "ID: {$p['id']}, Name: {$p['name']}, Price: {$p['price_npr']}<br>";
}

echo "<h2>Current Orders</h2>";
$stmt = $pdo->query("SELECT id, total_amount_npr, status, created_at FROM orders ORDER BY created_at DESC LIMIT 5");
$orders = $stmt->fetchAll();
foreach ($orders as $o) {
    echo "Order ID: {$o['id']}, Total: {$o['total_amount_npr']}, Status: {$o['status']}, Date: {$o['created_at']}<br>";
}

echo "<h2>Cart Items</h2>";
$stmt = $pdo->query("SELECT user_id, product_id, quantity FROM cart_items LIMIT 5");
$cart = $stmt->fetchAll();
foreach ($cart as $c) {
    echo "User: {$c['user_id']}, Product: {$c['product_id']}, Qty: {$c['quantity']}<br>";
}
?>
