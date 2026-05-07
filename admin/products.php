<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();
$stmt = $pdo->query('SELECT p.id, p.name, p.stock_qty, p.price_npr, p.image FROM products p ORDER BY p.created_at DESC');
$products = $stmt->fetchAll();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Products – Skatemandu</title>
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
            <a href="users.php">Users</a>
            <a href="/ecommerce/skatemandu/admin/logout.php">Logout</a>
        </nav>
    </header>

    <main class="section">
        <div class="section-header">
            <div style="display:flex;gap:1rem;justify-content:flex-end;margin-bottom:1rem;">
                <a href="product_edit.php" class="btn-primary">+ Add Product</a>
                <a href="categories.php" class="pill-soft">Categories</a>
                <a href="orders.php" class="pill-soft">Orders</a>
                <a href="users.php" class="pill-soft">Users</a>
            </div>
            <h1 class="section-title">Products</h1>
        </div>
        <?php if (!$products): ?>
            <p class="hero-subtitle">No products found.</p>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                    <thead>
                        <tr style="border-bottom:1px solid rgba(148,163,184,0.6);">
                            <th style="text-align:left;padding:0.5rem;">ID</th>
                            <th style="text-align:left;padding:0.5rem;">Product</th>
                            <th style="text-align:left;padding:0.5rem;">Stock</th>
                            <th style="text-align:left;padding:0.5rem;">Price</th>
                            <th style="text-align:left;padding:0.5rem;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $p): ?>
                        <?php
                            $regular = $p['price_npr'];
                            $discount = null;
                            $hasDiscount = false;
                        ?>
                        <tr style="border-bottom:1px solid rgba(30,64,175,0.4);">
                            <td style="padding:0.5rem;">#<?= (int)$p['id'] ?></td>
                            <td style="padding:0.5rem;">
                                <?= htmlspecialchars($p['name']) ?><br>
                            </td>
                            <td style="padding:0.5rem;">
                                <?= (int)$p['stock_qty'] ?>
                            </td>
                            <td style="padding:0.5rem;">
                                <?php if ($hasDiscount): ?>
                                    <span class="price-tag" data-npr="<?= (int)$discount ?>"></span>
                                    <span class="price-old" data-npr="<?= (int)$regular ?>"></span>
                                <?php else: ?>
                                    <span class="price-tag" data-npr="<?= (int)$regular ?>"></span>
                                <?php endif; ?>
                            </td>
                            <td style="padding:0.5rem;">
                                <a href="product_edit.php?id=<?= (int)$p['id'] ?>" class="pill-soft">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>
<script src="/ecommerce/skatemandu/assets/js/app.js"></script>
</body>
</html>
