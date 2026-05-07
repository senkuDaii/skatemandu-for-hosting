<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: /ecommerce/skatemandu/admin/orders.php');
    exit;
}

$stmt = $pdo->prepare('SELECT o.*, u.name AS user_name, u.email AS user_email FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE o.id = ? LIMIT 1');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: /ecommerce/skatemandu/admin/orders.php');
    exit;
}

$itemStmt = $pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?');
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

$payStmt = $pdo->prepare('SELECT * FROM payments WHERE order_id = ? LIMIT 1');
$payStmt->execute([$id]);
$payment = $payStmt->fetch();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order #<?= (int)$order['id'] ?> – Skatemandu Admin</title>
    <link rel="stylesheet" href="/ecommerce/skatemandu/assets/css/style.css" />
</head>
<body>
<div class="page-shell">
    <header class="navbar">
        <div class="navbar-brand">🛹 Skatemandu Admin</div>
        <nav class="navbar-nav">
            <a href="index.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="categories.php">Categories</a>
            <a href="orders.php">Orders</a>
            <a href="#">Users</a>
            <a href="/ecommerce/skatemandu/admin/logout.php">Logout</a>
        </nav>
    </header>

    <main class="section">
        <div class="section-header">
            <h1 class="section-title">Order #<?= (int)$order['id'] ?></h1>
            <a href="orders.php" class="pill-soft">Back to orders</a>
        </div>

        <section class="section" style="margin-top:1rem;">
            <h2 class="section-title">Customer</h2>
            <p class="hero-subtitle">
                <?= htmlspecialchars($order['user_name'] ?? 'Guest') ?><br>
                <span style="font-size:0.8rem;"><?= htmlspecialchars($order['user_email'] ?? '') ?></span>
            </p>
        </section>

        <section class="section">
            <h2 class="section-title">Shipping Address</h2>
            <p class="hero-subtitle">
                Province: <?= htmlspecialchars($order['province']) ?><br>
                District: <?= htmlspecialchars($order['district']) ?><br>
                Municipality: <?= htmlspecialchars($order['municipality']) ?><br>
                Ward: <?= htmlspecialchars($order['ward']) ?><br>
                Street: <?= htmlspecialchars($order['street_address'] ?? '') ?>
            </p>
        </section>

        <section class="section">
            <h2 class="section-title">Items</h2>
            <?php if (!$items): ?>
                <p class="hero-subtitle">No items.</p>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                        <thead>
                        <tr style="border-bottom:1px solid rgba(148,163,184,0.6);">
                            <th style="text-align:left;padding:0.5rem;">Product</th>
                            <th style="text-align:left;padding:0.5rem;">Qty</th>
                            <th style="text-align:left;padding:0.5rem;">Unit Price</th>
                            <th style="text-align:left;padding:0.5rem;">Line Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $it): ?>
                            <?php $lineTotal = $it['unit_price_npr'] * $it['quantity']; ?>
                            <tr style="border-bottom:1px solid rgba(30,64,175,0.4);">
                                <td style="padding:0.5rem;"><?= htmlspecialchars($it['name']) ?></td>
                                <td style="padding:0.5rem;"><?= (int)$it['quantity'] ?></td>
                                <td style="padding:0.5rem;" class="price-tag" data-npr data-npr="<?= (int)$it['unit_price_npr'] ?>"></td>
                                <td style="padding:0.5rem;" class="price-tag" data-npr data-npr="<?= (int)$lineTotal ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="section">
            <h2 class="section-title">Payment</h2>
            <?php if ($payment): ?>
                <p class="hero-subtitle">
                    Provider: <?= htmlspecialchars(strtoupper($payment['provider'])) ?><br>
                    Amount: <span class="price-tag" data-npr data-npr="<?= (int)$payment['amount_npr'] ?>"></span><br>
                    Status: <?= htmlspecialchars($payment['status']) ?><br>
                    Ref: <?= htmlspecialchars($payment['provider_ref'] ?? '') ?><br>
                    Created: <?= htmlspecialchars($payment['created_at']) ?>
                </p>
            <?php else: ?>
                <p class="hero-subtitle">No payment record.</p>
            <?php endif; ?>
        </section>

        <section class="section">
            <h2 class="section-title">Totals</h2>
            <p class="hero-subtitle">
                Order Total: <span class="price-tag" data-npr data-npr="<?= (int)$order['total_amount_npr'] ?>"></span><br>
                Status: <?= htmlspecialchars($order['status']) ?><br>
                Payment Method: <?= htmlspecialchars(strtoupper($order['payment_method'])) ?><br>
                Placed At: <?= htmlspecialchars($order['created_at']) ?>
            </p>
        </section>
    </main>
</div>
<script src="/ecommerce/skatemandu/assets/js/app.js"></script>
</body>
</html>
