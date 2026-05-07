<?php
require __DIR__ . '/../backend/includes/auth.php';
require_user_login();
require __DIR__ . '/../backend/config/db.php';
include __DIR__ . '/partials/header.php';

$pdo = getPDO();
$userId = current_user_id();

// Get user's orders
$stmt = $pdo->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();
?>

<main class="section" style="background: radial-gradient(circle at top, #0f172a, #020617 60%);">
    <div class="section-header" style="max-width: 960px; margin: 0 auto 0.5rem; align-items:flex-start;">
        <div>
            <h1 class="section-title">Your Orders</h1>
            <p class="hero-subtitle" style="font-size:0.9rem; color:#9ca3af;">Track your previous purchases and view order details.</p>
        </div>
        <a href="products.php" class="btn-primary">Continue Shopping</a>
    </div>

    <?php if ($err = $_SESSION['flash_error'] ?? null): ?>
        <div class="hero-subtitle" style="max-width: 960px; margin: 0 auto 1rem; padding:0.75rem 1rem; border-radius:0.5rem; background:rgba(239,68,68,0.08); color:#fecaca; border:1px solid rgba(248,113,113,0.5);">
            <?= htmlspecialchars($err) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
    <?php if ($ok = $_SESSION['flash_success'] ?? null): ?>
        <div class="hero-subtitle" style="max-width: 960px; margin: 0 auto 1rem; padding:0.75rem 1rem; border-radius:0.5rem; background:rgba(15,23,42,0.15); color:#f3f4f6; border:1px solid rgba(148,163,184,0.5);">
            <?= htmlspecialchars($ok) ?>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <div style="max-width: 960px; margin: 1.5rem auto 0;">
        <?php if (!$orders): ?>
            <div class="card-product" style="padding:1.75rem 1.75rem 1.5rem; background:rgba(15,23,42,0.96); border-radius:1rem; border:1px solid rgba(148,163,184,0.25); box-shadow:0 24px 60px rgba(0,0,0,0.8); text-align:center;">
                <p class="hero-subtitle" style="margin-bottom:1rem;">You haven&#39;t placed any orders yet.</p>
                <a href="products.php" class="btn-primary" style="min-width:200px;">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="card-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:1.25rem;">
                <?php foreach ($orders as $order): ?>
                    <article class="card-product" style="padding:1.5rem 1.5rem 1.25rem; background:rgba(15,23,42,0.96); border-radius:1rem; border:1px solid rgba(31,41,55,0.9);">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:0.75rem;">
                            <div>
                                <h3 style="margin-bottom:0.15rem;">Order #<?= $order['id'] ?></h3>
                                <p class="hero-subtitle" style="font-size:0.8rem; color:#9ca3af;"><?= date('M j, Y', strtotime($order['created_at'])) ?></p>
                            </div>
                            <span class="pill-soft" style="font-size:0.75rem; background:rgba(22,163,74,0.15); border:1px solid rgba(22,163,74,0.5); color:#bbf7d0;">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
                            <span class="hero-subtitle" style="font-size:0.8rem; color:#9ca3af;">Items: <?= $order['item_count'] ?></span>
                            <span class="price-tag" data-npr="<?= (int)$order['total_amount_npr'] ?>"></span>
                        </div>

                        <div style="margin-top:0.5rem; font-size:0.8rem; color:#9ca3af;">
                            <div style="margin-bottom:0.25rem;"><strong style="color:#e5e7eb;">Payment:</strong> <?= ucfirst($order['payment_method']) ?></div>
                            <div>
                                <strong style="color:#e5e7eb;">Delivery:</strong><br>
                                <?= htmlspecialchars($order['province']) ?>,
                                <?= htmlspecialchars($order['district']) ?>,
                                <?= htmlspecialchars($order['municipality']) ?>,
                                Ward <?= htmlspecialchars($order['ward']) ?>
                                <?php if ($order['street_address']): ?>
                                    <br><?= htmlspecialchars($order['street_address']) ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="margin-top:0.9rem; display:flex; justify-content:flex-end;">
                            <a href="order_confirmation.php?order_id=<?= $order['id'] ?>" class="btn-secondary" style="font-size:0.8rem; padding:0.4rem 0.8rem;">View Details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
