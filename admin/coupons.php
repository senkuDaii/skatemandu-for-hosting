<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();

// Handle add / edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $code = strtoupper(trim($_POST['code'] ?? ''));
    $description = trim($_POST['description'] ?? '');
    $percent = $_POST['discount_percent'] !== '' ? (int)$_POST['discount_percent'] : null;
    $flat    = $_POST['discount_flat_npr'] !== '' ? (int)$_POST['discount_flat_npr'] : null;
    $min     = $_POST['min_order_npr'] !== '' ? (int)$_POST['min_order_npr'] : null;
    $active  = isset($_POST['active']) ? 1 : 0;
    $validFrom = $_POST['valid_from'] !== '' ? $_POST['valid_from'] : null;
    $validTo   = $_POST['valid_to'] !== '' ? $_POST['valid_to'] : null;

    if ($code === '') {
        $_SESSION['flash_error'] = 'Coupon code is required.';
    } elseif ($percent === null && $flat === null) {
        $_SESSION['flash_error'] = 'Set either discount percent or flat amount.';
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE coupons SET code=?, description=?, discount_percent=?, discount_flat_npr=?, min_order_npr=?, active=?, valid_from=?, valid_to=? WHERE id=?');
            $stmt->execute([$code, $description ?: null, $percent, $flat, $min, $active, $validFrom, $validTo, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO coupons (code, description, discount_percent, discount_flat_npr, min_order_npr, active, valid_from, valid_to) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$code, $description ?: null, $percent, $flat, $min, $active, $validFrom, $validTo]);
        }
        $_SESSION['flash_success'] = 'Coupon saved.';
        header('Location: /ecommerce/skatemandu/admin/coupons.php');
        exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId > 0) {
        $del = $pdo->prepare('DELETE FROM coupons WHERE id = ?');
        $del->execute([$delId]);
        $_SESSION['flash_success'] = 'Coupon deleted.';
    }
    header('Location: /ecommerce/skatemandu/admin/coupons.php');
    exit;
}

// Load coupons
$stmt = $pdo->query('SELECT * FROM coupons ORDER BY created_at DESC');
$coupons = $stmt->fetchAll();

$err = flash('flash_error');
$ok  = flash('flash_success');

$edit = null;
if (isset($_GET['id'])) {
    $editId = (int)$_GET['id'];
    foreach ($coupons as $c) {
        if ((int)$c['id'] === $editId) {
            $edit = $c;
            break;
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Coupons – Skatemandu</title>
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
            <a href="coupons.php">Coupons</a>
            <a href="/ecommerce/skatemandu/admin/logout.php">Logout</a>
        </nav>
    </header>

    <main class="section">
        <div class="section-header">
            <h1 class="section-title">Coupons</h1>
        </div>
        <?php if ($err): ?>
            <p class="hero-subtitle" style="color:#fca5a5;">
                <?= htmlspecialchars($err) ?>
            </p>
        <?php endif; ?>
        <?php if ($ok): ?>
            <p class="hero-subtitle" style="color:#bbf7d0;">
                <?= htmlspecialchars($ok) ?>
            </p>
        <?php endif; ?>

        <section class="section" style="margin-top:1rem;">
            <h2 class="section-title">Add / Edit Coupon</h2>
            <form method="post" style="margin-top:0.75rem;max-width:640px;display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
                <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>" />
                <div>
                    <label>Code</label>
                    <input type="text" name="code" value="<?= $edit ? htmlspecialchars($edit['code']) : '' ?>" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div>
                    <label>Active</label><br>
                    <label class="pill-soft"><input type="checkbox" name="active" <?= $edit && !$edit['active'] ? '' : 'checked' ?> /> Active</label>
                </div>
                <div style="grid-column:1/3;">
                    <label>Description</label>
                    <input type="text" name="description" value="<?= $edit ? htmlspecialchars($edit['description'] ?? '') : '' ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div>
                    <label>Discount Percent (%)</label>
                    <input type="number" name="discount_percent" min="0" max="100" value="<?= $edit && $edit['discount_percent'] !== null ? (int)$edit['discount_percent'] : '' ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div>
                    <label>Discount Flat (NPR)</label>
                    <input type="number" name="discount_flat_npr" min="0" value="<?= $edit && $edit['discount_flat_npr'] !== null ? (int)$edit['discount_flat_npr'] : '' ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div>
                    <label>Minimum Order (NPR)</label>
                    <input type="number" name="min_order_npr" min="0" value="<?= $edit && $edit['min_order_npr'] !== null ? (int)$edit['min_order_npr'] : '' ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div>
                    <label>Valid From</label>
                    <input type="date" name="valid_from" value="<?= $edit && $edit['valid_from'] ? htmlspecialchars($edit['valid_from']) : '' ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div>
                    <label>Valid To</label>
                    <input type="date" name="valid_to" value="<?= $edit && $edit['valid_to'] ? htmlspecialchars($edit['valid_to']) : '' ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div style="grid-column:1/3;margin-top:0.5rem;">
                    <button type="submit" class="btn-primary">Save Coupon</button>
                    <?php if ($edit): ?>
                        <a href="coupons.php" class="pill-soft" style="margin-left:0.75rem;">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="section">
            <h2 class="section-title">All Coupons</h2>
            <?php if (!$coupons): ?>
                <p class="hero-subtitle">No coupons found.</p>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                        <thead>
                        <tr style="border-bottom:1px solid rgba(148,163,184,0.6);">
                            <th style="text-align:left;padding:0.5rem;">ID</th>
                            <th style="text-align:left;padding:0.5rem;">Code</th>
                            <th style="text-align:left;padding:0.5rem;">Description</th>
                            <th style="text-align:left;padding:0.5rem;">Discount</th>
                            <th style="text-align:left;padding:0.5rem;">Min Order</th>
                            <th style="text-align:left;padding:0.5rem;">Active</th>
                            <th style="text-align:left;padding:0.5rem;">Valid</th>
                            <th style="text-align:left;padding:0.5rem;">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($coupons as $c): ?>
                            <tr style="border-bottom:1px solid rgba(30,64,175,0.4);">
                                <td style="padding:0.5rem;">#<?= (int)$c['id'] ?></td>
                                <td style="padding:0.5rem;"><?= htmlspecialchars($c['code']) ?></td>
                                <td style="padding:0.5rem;"><?= htmlspecialchars($c['description'] ?? '') ?></td>
                                <td style="padding:0.5rem;">
                                    <?php if ($c['discount_percent'] !== null): ?>
                                        <?= (int)$c['discount_percent'] ?>%
                                    <?php endif; ?>
                                    <?php if ($c['discount_flat_npr'] !== null): ?>
                                        <?= $c['discount_percent'] !== null ? ' / ' : '' ?>
                                        <span class="price-tag" data-npr data-npr="<?= (int)$c['discount_flat_npr'] ?>"></span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:0.5rem;">
                                    <?php if ($c['min_order_npr'] !== null): ?>
                                        <span class="price-tag" data-npr data-npr="<?= (int)$c['min_order_npr'] ?>"></span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:0.5rem;">
                                    <?= $c['active'] ? 'Yes' : 'No' ?>
                                </td>
                                <td style="padding:0.5rem;">
                                    <?= htmlspecialchars($c['valid_from'] ?? '') ?>
                                    <?php if ($c['valid_to']): ?> - <?= htmlspecialchars($c['valid_to']) ?><?php endif; ?>
                                </td>
                                <td style="padding:0.5rem;">
                                    <a href="coupons.php?id=<?= (int)$c['id'] ?>" class="pill-soft">Edit</a>
                                    <a href="coupons.php?delete=<?= (int)$c['id'] ?>" class="pill-soft" onclick="return confirm('Delete this coupon?');" style="margin-left:0.5rem;">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<script src="/ecommerce/skatemandu/assets/js/app.js"></script>
</body>
</html>
