<?php
require __DIR__ . '/../backend/includes/auth.php';
require __DIR__ . '/../backend/config/db.php';

$pdo = getPDO();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

// SEO meta data
$pageTitle = htmlspecialchars($product['name']) . " - Skatemandu";
$pageDescription = "Buy " . htmlspecialchars($product['name']) . " in Kathmandu. " . htmlspecialchars(substr($product['description'] ?? '', 0, 150)) . "... Quality skateboards with NPR pricing.";

include __DIR__ . '/partials/header.php';

$regular = $product['price_npr'];
$discount = null;
$hasDiscount = false;

$images = [];
if (!empty($product['image'])) {
    $images[] = $baseUrl . '/assets/img/' . $product['image'];
}
if (!$images) {
    $images[] = $baseUrl . '/assets/img/sample-deck-1.jpg';
}

$relStmt = $pdo->prepare('SELECT id,name,price_npr,image FROM products WHERE id <> ? ORDER BY created_at DESC LIMIT 4');
$relStmt->execute([$id]);
$related = $relStmt->fetchAll();

// Fetch reviews for this product
$reviewStmt = $pdo->prepare('SELECT r.rating, r.comment, r.created_at, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC');
$reviewStmt->execute([$id]);
$reviews = $reviewStmt->fetchAll();

// Calculate average rating
$avgRating = 0;
if ($reviews) {
    $total = array_sum(array_column($reviews, 'rating'));
    $count = count($reviews);
    $avgRating = round($total / $count, 1);
}

// Check if current user already reviewed
$userReviewed = false;
if (current_user_id()) {
    $checkStmt = $pdo->prepare('SELECT id FROM reviews WHERE user_id = ? AND product_id = ?');
    $checkStmt->execute([current_user_id(), $id]);
    $userReviewed = $checkStmt->fetch() ? true : false;
}
?>

<main class="section">
    <div class="section-header">
        <h1 class="section-title">Product Detail</h1>
    </div>
    <div class="hero" style="margin-top:0;">
        <section class="hero-orbit">
            <figure class="product-gallery">
                <img class="product-main-image" src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                <?php if (count($images) > 1): ?>
                    <div class="product-thumbs">
                        <?php foreach ($images as $src): ?>
                            <img src="<?= htmlspecialchars($src) ?>" alt="thumb" onclick="document.querySelector('.product-main-image').src=this.src" />
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </figure>
        </section>
        <section class="hero-main">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p class="hero-subtitle">
                <?= nl2br(htmlspecialchars($product['description'] ?? '')) ?>
            </p>
            <div class="hero-cta">
                <div>
                    <?php if ($hasDiscount): ?>
                        <div class="price-discount-wrapper">
                            <span class="price-tag" data-npr="<?= (int)$discount ?>"></span>
                            <span class="price-old" data-npr="<?= (int)$regular ?>"></span>
                        </div>
                        <span class="badge-discount">Offer</span>
                    <?php else: ?>
                        <div class="price-tag" data-npr="<?= (int)$regular ?>"></div>
                    <?php endif; ?>
                    <div class="chip-row">
                                                <span class="chip">Stock: <?= (int)$product['stock_qty'] ?></span>
                        <?php if ($avgRating > 0): ?><span class="chip">Rating: <?= htmlspecialchars($avgRating) ?>★ (<?= count($reviews) ?> reviews)</span><?php endif; ?>
                    </div>
                </div>
                <?php if (current_user_id()): ?>
                    <form method="post" action="<?= $baseUrl ?>/backend/handlers/size_variation_add.php" style="display:inline-flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
                        <div class="size-selection" style="display:flex;flex-direction:column;gap:0.3rem;">
                            <label for="size">Size:</label>
                            <select id="size" name="size" required style="padding:0.3rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;">
                                <option value="">Select size</option>
                                <option value="7.5">7.5"</option>
                                <option value="8.0">8.0"</option>
                                <option value="8.25">8.25"</option>
                                <option value="8.5">8.5"</option>
                                <option value="9.0">9.0"</option>
                            </select>
                        </div>
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>" />
                        <div style="display:flex;flex-direction:column;gap:0.3rem;">
                            <label for="qty">Qty:</label>
                            <input type="number" id="qty" name="qty" value="1" min="1" max="<?= (int)$product['stock_qty'] ?>" style="width:60px;padding:0.3rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
                        </div>
                        <button class="btn-primary" type="submit">Add to Cart</button>
                    </form>
                    <form method="post" action="<?= $baseUrl ?>/backend/handlers/wishlist_toggle.php" style="display:inline-flex;">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>" />
                        <button type="submit" class="pill-soft">♥ Wishlist</button>
                    </form>
                <?php else: ?>
                    <a href="<?= $baseUrl ?>/frontend/login.php" class="btn-primary">Login to buy</a>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Reviews Section -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Customer Reviews</h2>
            <?php if ($avgRating > 0): ?>
                <div class="rating-summary">
                    <div class="rating-stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <span class="star <?= $i <= round($avgRating) ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <span class="rating-number"><?= $avgRating ?>/5</span>
                    <span class="review-count">(<?= count($reviews) ?> reviews)</span>
                </div>
            <?php endif; ?>
        </div>

        <?php if (current_user_id() && !$userReviewed): ?>
            <div class="review-form">
                <h3>Write a Review</h3>
                <form method="post" action="<?= $baseUrl ?>/backend/handlers/review_submit.php">
                    <input type="hidden" name="product_id" value="<?= (int)$id ?>" />
                    <div class="form-group">
                        <label>Rating</label>
                        <div class="rating-input">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" required>
                                <label for="star<?= $i ?>" class="star-label">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="comment">Your Review</label>
                        <textarea id="comment" name="comment" rows="4" required placeholder="Share your experience with this product..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary">Submit Review</button>
                </form>
            </div>
        <?php elseif (current_user_id() && $userReviewed): ?>
            <p class="review-notice">You have already reviewed this product.</p>
        <?php else: ?>
            <p class="review-notice"><a href="<?= $baseUrl ?>/frontend/login.php">Login</a> to write a review.</p>
        <?php endif; ?>

        <div class="reviews-list">
            <?php if ($reviews): ?>
                <?php foreach ($reviews as $review): ?>
                    <article class="review-item">
                        <div class="review-header">
                            <div class="review-author">
                                <strong><?= htmlspecialchars($review['name']) ?></strong>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="star <?= $i <= (int)$review['rating'] ? 'filled' : '' ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="review-date"><?= date('M j, Y', strtotime($review['created_at'])) ?></div>
                        </div>
                        <div class="review-text"><?= nl2br(htmlspecialchars($review['comment'])) ?></div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($related): ?>
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Related Products</h2>
            </div>
            <div class="card-grid">
                <?php foreach ($related as $rp): ?>
                    <?php
                        $rRegular = $rp['price_npr'];
                        $rDiscount = null;
                        $rHasDiscount = false;
                        $rImg = $rp['image'] ? $baseUrl . '/assets/img/' . $rp['image'] : $baseUrl . '/assets/img/sample-deck-1.jpg';
                    ?>
                    <article class="card-product" onclick="location.href='product-detail.php?id=<?= (int)$rp['id'] ?>'">
                        <img src="<?= htmlspecialchars($rImg) ?>" alt="<?= htmlspecialchars($rp['name']) ?>" />
                        <h3><?= htmlspecialchars($rp['name']) ?></h3>
                        <div class="card-meta">
                            <?php if ($rHasDiscount): ?>
                                <div class="price-discount-wrapper">
                                    <span class="price-tag" data-npr="<?= (int)$rDiscount ?>"></span>
                                    <span class="price-old" data-npr="<?= (int)$rRegular ?>"></span>
                                </div>
                                <span class="badge-discount">Offer</span>
                            <?php else: ?>
                                <div class="price-tag" data-npr="<?= (int)$rRegular ?>"></div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
