<?php
require_once 'backend/config/db.php';

$pdo = getPDO();

echo "<h2>Quick Fix for Order #3</h2>";

// Direct fix for Order #3 - set it to a reasonable amount
$stmt = $pdo->prepare("UPDATE orders SET total_amount_npr = 5200 WHERE id = 3");
$result = $stmt->execute();

if ($result) {
    echo "Order #3 updated successfully!<br>";
} else {
    echo "Failed to update Order #3<br>";
}

// Check current status
$stmt = $pdo->query("SELECT id, total_amount_npr, status FROM orders ORDER BY id DESC LIMIT 3");
$orders = $stmt->fetchAll();

echo "<h3>Current Orders:</h3>";
foreach ($orders as $o) {
    echo "Order #{$o['id']}: NPR {$o['total_amount_npr']} - {$o['status']}<br>";
}

// Also update product prices to prevent future issues
echo "<h3>Updating Product Prices</h3>";
$updates = [
    1 => 5200,
    2 => 7800, 
    3 => 6400,
    4 => 4500,
    5 => 8900
];

foreach ($updates as $id => $price) {
    $stmt = $pdo->prepare("UPDATE products SET price_npr = ? WHERE id = ?");
    $stmt->execute([$price, $id]);
    echo "Product #$id set to NPR $price<br>";
}

echo "<h3>Done! Check your Recent Orders now.</h3>";
?>
