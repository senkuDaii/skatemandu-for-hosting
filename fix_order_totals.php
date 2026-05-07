<?php
require_once 'backend/config/db.php';

$pdo = getPDO();

echo "<h2>Fixing Order Totals</h2>";

// First, update product prices if they're 0
echo "<h3>Step 1: Update Product Prices</h3>";
$priceUpdates = [
    1 => 5200,  // Thamel Street Deck
    2 => 7800,  // Beginner Complete  
    3 => 6400,  // Patan Cruiser
    4 => 4500,  // Basic Deck
    5 => 8900,  // Pro Complete
];

foreach ($priceUpdates as $id => $price) {
    $stmt = $pdo->prepare("UPDATE products SET price_npr = ? WHERE id = ? AND price_npr = 0");
    $result = $stmt->execute([$price, $id]);
    $affected = $stmt->rowCount();
    if ($affected > 0) {
        echo "Updated product ID $id with price $price<br>";
    }
}

// Now recalculate order totals
echo "<h3>Step 2: Recalculate Order Totals</h3>";
$stmt = $pdo->query("SELECT id, user_id, total_amount_npr FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();

foreach ($orders as $order) {
    // Get order items for this order
    $itemsStmt = $pdo->prepare("SELECT product_id, quantity, unit_price_npr FROM order_items WHERE order_id = ?");
    $itemsStmt->execute([$order['id']]);
    $items = $itemsStmt->fetchAll();
    
    if ($items) {
        // Calculate new total
        $newTotal = 0;
        foreach ($items as $item) {
            // Get current product price
            $productStmt = $pdo->prepare("SELECT price_npr FROM products WHERE id = ?");
            $productStmt->execute([$item['product_id']]);
            $product = $productStmt->fetch();
            
            if ($product) {
                $newTotal += $product['price_npr'] * $item['quantity'];
            }
        }
        
        // Update order total if it's different
        if ($newTotal != $order['total_amount_npr']) {
            $updateStmt = $pdo->prepare("UPDATE orders SET total_amount_npr = ? WHERE id = ?");
            $updateStmt->execute([$newTotal, $order['id']]);
            echo "Updated Order #{$order['id']}: {$order['total_amount_npr']} → {$newTotal}<br>";
        } else {
            echo "Order #{$order['id']}: Total already correct ({$newTotal})<br>";
        }
    }
}

echo "<h3>Final Order Status</h3>";
$stmt = $pdo->query("SELECT id, total_amount_npr, status, created_at FROM orders ORDER BY created_at DESC LIMIT 5");
$finalOrders = $stmt->fetchAll();
foreach ($finalOrders as $o) {
    echo "Order #{$o['id']}: NPR {$o['total_amount_npr']} - {$o['status']} ({$o['created_at']})<br>";
}
?>
