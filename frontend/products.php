<?php
require __DIR__ . '/../backend/includes/auth.php';
require __DIR__ . '/../backend/config/db.php';

// SEO meta data
$pageTitle = "Shop All Products - Skatemandu";
$pageDescription = "Browse our complete collection of skateboards, decks, and accessories in Kathmandu. Quality products with NPR pricing and local delivery.";

include __DIR__ . '/partials/header.php';

$pdo = getPDO();
$stmt = $pdo->query('SELECT p.id, p.name, p.slug, p.price_npr, p.stock_qty, p.image FROM products p ORDER BY p.created_at DESC');
$products = $stmt->fetchAll();

// Debug: Check if products exist (silent)
if (!$products) {
    echo '<p class="hero-subtitle">No products found. Please import the database.</p>';
}
?>

<main class="section">
    <div class="section-header">
        <h1 class="section-title">Shop All Products</h1>
    </div>
    <?php if (!$products): ?>
        <p class="hero-subtitle">No products found.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($products as $p): ?>
                <?php
                    $regular = $p['price_npr'];
                    $discount = null;
                    $hasDiscount = false;
                    $img = $p['image'] ? $baseUrl . '/assets/img/' . $p['image'] : $baseUrl . '/assets/img/sample-deck-1.jpg';
                ?>
                <article class="card-product" onclick="location.href='product-detail.php?id=<?= (int)$p['id'] ?>'">
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='<?= $baseUrl ?>/assets/img/sample-deck-1.jpg'" />
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <div class="card-meta">
                        <div>
                            <div class="price-tag" data-npr="<?= (int)$regular ?>"></div>
                        </div>
                        <span class="chip">Stock: <?= (int)$p['stock_qty'] ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
