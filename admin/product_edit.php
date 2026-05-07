<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Load categories for dropdown
$catStmt = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC');
$categories = $catStmt->fetchAll();

$product = [
    'id' => 0,
    'name' => '',
    'brand' => '',
    'category_id' => null,
    'slug' => '',
    'sku' => '',
    'description' => '',
    'regular_price_npr' => null,
    'discount_price_npr' => null,
    'price_npr' => null,
    'stock_qty' => 0,
    'main_image' => '',
    'image_2' => '',
    'image_3' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $product = array_merge($product, $row);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $brand  = trim($_POST['brand'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $sku    = trim($_POST['sku'] ?? '');
    $slug   = trim($_POST['slug'] ?? '');
    $desc   = trim($_POST['description'] ?? '');
    $price = (int)($_POST['price_npr'] ?? 0);
    $stock  = (int)($_POST['stock_qty'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    
    // Handle file upload
    if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../assets/img/';
        $fileName = basename($_FILES['image_upload']['name']);
        $targetPath = $uploadDir . $fileName;
        
        // Create upload directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $targetPath)) {
            $image = $fileName;
        }
    }

    if ($name === '') {
        $_SESSION['flash_error'] = 'Name is required.';
    } else {
        if ($slug === '') {
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        }

        if ($id > 0) {
            // Check if slug already exists for another product
            $checkStmt = $pdo->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
            $checkStmt->execute([$slug, $id]);
            if ($checkStmt->fetch()) {
                // Slug exists, append number to make it unique
                $slug .= '-' . time();
            }
            
            $stmt = $pdo->prepare('UPDATE products SET category_id=?, name=?, slug=?, description=?, price_npr=?, stock_qty=?, image=? WHERE id=?');
            $stmt->execute([
                $categoryId ?: null,
                $name,
                $slug,
                $desc,
                $price,
                $stock,
                $image,
                $id,
            ]);
        } else {
            // Check if slug already exists
            $checkStmt = $pdo->prepare('SELECT id FROM products WHERE slug = ?');
            $checkStmt->execute([$slug]);
            if ($checkStmt->fetch()) {
                // Slug exists, append number to make it unique
                $slug .= '-' . time();
            }
            
            $stmt = $pdo->prepare('INSERT INTO products (category_id,name,slug,description,price_npr,stock_qty,image) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([
                $categoryId ?: null,
                $name,
                $slug,
                $desc,
                $price,
                $stock,
                $image,
            ]);
            $id = (int)$pdo->lastInsertId();
        }

        $_SESSION['flash_success'] = 'Product saved.';
        header('Location: /ecommerce/skatemandu/admin/products.php');
        exit;
    }
}

$err = flash('flash_error');
$ok  = flash('flash_success');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $id > 0 ? 'Edit' : 'Add' ?> Product – Skatemandu</title>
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
            <h1 class="section-title"><?= $id > 0 ? 'Edit' : 'Add' ?> Product</h1>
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

        <form method="post" enctype="multipart/form-data" style="margin-top:1rem;max-width:720px;display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;">
            <div style="grid-column:1/3;">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
                        <div>
                <label>Category</label>
                <select name="category_id" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;">
                    <option value="">-- None --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Slug</label>
                <input type="text" name="slug" value="<?= htmlspecialchars($product['slug']) ?>" placeholder="Auto from name if empty" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <div>
                <label>Price (NPR)</label>
                <input type="number" name="price_npr" value="<?= htmlspecialchars((string)($product['price_npr'])) ?>" min="0" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <div>
                <label>Stock Qty</label>
                <input type="number" name="stock_qty" value="<?= (int)$product['stock_qty'] ?>" min="0" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <div style="grid-column:1/3;">
                <label>Description</label>
                <textarea name="description" rows="4" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            <div style="grid-column:1/3;">
                <label>Product Image</label>
                <input type="text" name="image" value="<?= htmlspecialchars($product['image'] ?? '') ?>" placeholder="filename.jpg" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                <div style="margin-top:0.5rem;">
                    <label>Or Upload Image</label>
                    <input type="file" name="image_upload" accept="image/*" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                </div>
            </div>
            <div style="grid-column:1/3;margin-top:1rem;">
                <button type="submit" class="btn-primary">Save Product</button>
                <a href="products.php" class="pill-soft" style="margin-left:0.75rem;">Back to list</a>
            </div>
        </form>
    </main>
</div>
<script src="/ecommerce/skatemandu/assets/js/app.js"></script>
</body>
</html>
