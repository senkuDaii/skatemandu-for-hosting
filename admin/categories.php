<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();

// Handle add / edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');

    if ($name === '') {
        $_SESSION['flash_error'] = 'Name is required.';
    } else {
        if ($slug === '') {
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ?');
            $stmt->execute([$name, $slug, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)');
            $stmt->execute([$name, $slug]);
        }

        $_SESSION['flash_success'] = 'Category saved.';
        header('Location: /ecommerce/skatemandu/admin/categories.php');
        exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId > 0) {
        // Optional: check if products exist for this category
        $check = $pdo->prepare('SELECT COUNT(*) AS c FROM products WHERE category_id = ?');
        $check->execute([$delId]);
        $cnt = (int)$check->fetch()['c'];
        if ($cnt > 0) {
            $_SESSION['flash_error'] = 'Cannot delete category with products.';
        } else {
            $del = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $del->execute([$delId]);
            $_SESSION['flash_success'] = 'Category deleted.';
        }
    }
    header('Location: /ecommerce/skatemandu/admin/categories.php');
    exit;
}

// Load categories
$stmt = $pdo->query('SELECT id, name, slug, created_at FROM categories ORDER BY name ASC');
$categories = $stmt->fetchAll();

$err = flash('flash_error');
$ok  = flash('flash_success');

$edit = null;
if (isset($_GET['id'])) {
    $editId = (int)$_GET['id'];
    foreach ($categories as $c) {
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
    <title>Admin Categories – Skatemandu</title>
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
            <h1 class="section-title">Categories</h1>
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
            <h2 class="section-title">Add / Edit Category</h2>
            <form method="post" style="margin-top:0.75rem;max-width:480px;">
                <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>" />
                <div style="margin-bottom:0.75rem;">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= $edit ? htmlspecialchars($edit['name']) : '' ?>" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <div style="margin-bottom:0.75rem;">
                    <label>Slug</label>
                    <input type="text" name="slug" value="<?= $edit ? htmlspecialchars($edit['slug']) : '' ?>" placeholder="Auto from name if empty" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
                <button type="submit" class="btn-primary">Save Category</button>
                <?php if ($edit): ?>
                    <a href="categories.php" class="pill-soft" style="margin-left:0.75rem;">Cancel</a>
                <?php endif; ?>
            </form>
        </section>

        <section class="section">
            <h2 class="section-title">All Categories</h2>
            <?php if (!$categories): ?>
                <p class="hero-subtitle">No categories found.</p>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;">
                        <thead>
                        <tr style="border-bottom:1px solid rgba(148,163,184,0.6);">
                            <th style="text-align:left;padding:0.5rem;">ID</th>
                            <th style="text-align:left;padding:0.5rem;">Name</th>
                            <th style="text-align:left;padding:0.5rem;">Slug</th>
                            <th style="text-align:left;padding:0.5rem;">Created</th>
                            <th style="text-align:left;padding:0.5rem;">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr style="border-bottom:1px solid rgba(30,64,175,0.4);">
                                <td style="padding:0.5rem;">#<?= (int)$c['id'] ?></td>
                                <td style="padding:0.5rem;"><?= htmlspecialchars($c['name']) ?></td>
                                <td style="padding:0.5rem;"><?= htmlspecialchars($c['slug']) ?></td>
                                <td style="padding:0.5rem;"><?= htmlspecialchars($c['created_at']) ?></td>
                                <td style="padding:0.5rem;">
                                    <a href="categories.php?id=<?= (int)$c['id'] ?>" class="pill-soft">Edit</a>
                                    <a href="categories.php?delete=<?= (int)$c['id'] ?>" class="pill-soft" onclick="return confirm('Delete this category?');" style="margin-left:0.5rem;">Delete</a>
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
