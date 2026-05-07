<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = $_POST['status'];
    $allowed = ['pending','processing','shipped','completed','cancelled'];
    if ($orderId > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $orderId]);
        $_SESSION['flash_success'] = 'Order status updated.';
    }
    header('Location: /ecommerce/skatemandu/admin/orders.php');
    exit;
}

// Handle order deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order_id'])) {
    $orderId = (int)$_POST['delete_order_id'];
    if ($orderId > 0) {
        // First delete order items if they exist
        $stmt = $pdo->prepare('DELETE FROM order_items WHERE order_id = ?');
        $stmt->execute([$orderId]);
        
        // Then delete the order
        $stmt = $pdo->prepare('DELETE FROM orders WHERE id = ?');
        $stmt->execute([$orderId]);
        
        $_SESSION['flash_success'] = 'Order deleted successfully.';
    }
    header('Location: /ecommerce/skatemandu/admin/orders.php');
    exit;
}

$sql = 'SELECT o.id, o.user_id, o.total_amount_npr, o.status, o.payment_method, o.created_at, u.name AS user_name, u.email AS user_email
        FROM orders o
        LEFT JOIN users u ON u.id = o.user_id
        ORDER BY o.created_at DESC';
$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll();

$err = flash('flash_error');
$ok  = flash('flash_success');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Orders – Skatemandu</title>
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
            <h1 class="section-title">Orders</h1>
        </div>
        <?php if ($err): ?>
            <p class="hero-subtitle" style="color:#fca5a5;"><?= htmlspecialchars($err) ?></p>
        <?php endif; ?>
        <?php if ($ok): ?>
            <p class="hero-subtitle" style="color:#bbf7d0;"><?= htmlspecialchars($ok) ?></p>
        <?php endif; ?>

        <?php if (!$orders): ?>
            <p class="hero-subtitle">No orders yet.</p>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                    <thead>
                    <tr style="border-bottom:1px solid rgba(148,163,184,0.6);">
                        <th style="text-align:left;padding:0.5rem;">ID</th>
                        <th style="text-align:left;padding:0.5rem;">Customer</th>
                        <th style="text-align:left;padding:0.5rem;">Total (NPR)</th>
                        <th style="text-align:left;padding:0.5rem;">Payment</th>
                        <th style="text-align:left;padding:0.5rem;">Status</th>
                        <th style="text-align:left;padding:0.5rem;">Created</th>
                        <th style="text-align:left;padding:0.5rem;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr style="border-bottom:1px solid rgba(30,64,175,0.4);">
                            <td style="padding:0.5rem;">#<?= (int)$o['id'] ?></td>
                            <td style="padding:0.5rem;">
                                <?= htmlspecialchars($o['user_name'] ?? 'Guest') ?><br>
                                <span style="font-size:0.75rem;color:#9ca3af;">
                                    <?= htmlspecialchars($o['user_email'] ?? '') ?>
                                </span>
                            </td>
                            <td style="padding:0.5rem;">
                                <strong>NPR <?= number_format((int)$o['total_amount_npr']) ?></strong>
                            </td>
                            <td style="padding:0.5rem;">
                                <?= htmlspecialchars(strtoupper($o['payment_method'])) ?>
                            </td>
                            <td style="padding:0.5rem;">
                                <form method="post" style="display:inline-flex;gap:0.25rem;align-items:center;">
                                    <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>" />
                                    <select name="status" style="padding:0.25rem 0.4rem;border-radius:0.4rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;">
                                        <?php foreach (['pending','processing','shipped','completed','cancelled'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="pill-soft">Save</button>
                                </form>
                            </td>
                            <td style="padding:0.5rem;">
                                <?= htmlspecialchars($o['created_at']) ?>
                            </td>
                            <td style="padding:0.5rem;">
                                <a href="order_view.php?id=<?= (int)$o['id'] ?>" class="pill-soft">View</a>
                                <form method="post" style="display:inline-block;margin-left:0.5rem;" onsubmit="return confirm('Are you sure you want to delete this order?')">
                                    <input type="hidden" name="delete_order_id" value="<?= (int)$o['id'] ?>" />
                                    <button type="submit" class="pill-soft" style="background:#ef4444;color:white;border-color:#ef4444;">Delete</button>
                                </form>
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
