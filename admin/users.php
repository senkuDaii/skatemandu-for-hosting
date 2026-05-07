<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();

$sql = 'SELECT u.id, u.name, u.email, u.phone, u.created_at,
               (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS order_count
        FROM users u
        ORDER BY u.created_at DESC';
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Users – Skatemandu</title>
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
            <h1 class="section-title">Users</h1>
        </div>
        <?php if (!$users): ?>
            <p class="hero-subtitle">No users found.</p>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                    <thead>
                    <tr style="border-bottom:1px solid rgba(148,163,184,0.6);">
                        <th style="text-align:left;padding:0.5rem;">ID</th>
                        <th style="text-align:left;padding:0.5rem;">Name</th>
                        <th style="text-align:left;padding:0.5rem;">Email</th>
                        <th style="text-align:left;padding:0.5rem;">Phone</th>
                        <th style="text-align:left;padding:0.5rem;">Orders</th>
                        <th style="text-align:left;padding:0.5rem;">Joined</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr style="border-bottom:1px solid rgba(30,64,175,0.4);">
                            <td style="padding:0.5rem;">#<?= (int)$u['id'] ?></td>
                            <td style="padding:0.5rem;"><?= htmlspecialchars($u['name']) ?></td>
                            <td style="padding:0.5rem;"><?= htmlspecialchars($u['email']) ?></td>
                            <td style="padding:0.5rem;"><?= htmlspecialchars($u['phone'] ?? '') ?></td>
                            <td style="padding:0.5rem;"><?= (int)$u['order_count'] ?></td>
                            <td style="padding:0.5rem;"><?= htmlspecialchars($u['created_at']) ?></td>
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
