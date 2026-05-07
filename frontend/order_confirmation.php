<?php
require __DIR__ . '/../backend/includes/auth.php';
require_user_login();
require __DIR__ . '/../backend/config/db.php';
include __DIR__ . '/partials/header.php';

$pdo = getPDO();
$userId = current_user_id();

// Get order ID from URL
$orderId = $_GET['order_id'] ?? null;

if (!$orderId) {
    header('Location: /ecommerce/skatemandu/frontend/orders.php');
    exit;
}

// Get order details
$stmt = $pdo->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['flash_error'] = 'Order not found.';
    header('Location: /ecommerce/skatemandu/frontend/orders.php');
    exit;
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name 
    FROM order_items oi 
    JOIN products p ON p.id = oi.product_id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll();
?>

<main class="section" style="background: radial-gradient(circle at top, #0f172a, #020617 60%);">
    <div class="section-header" style="max-width: 960px; margin: 0 auto 0.5rem; align-items:flex-start;">
        <div>
            <h1 class="section-title">Order Confirmation</h1>
            <p class="hero-subtitle" style="font-size:0.9rem; color:#9ca3af;">Thank you for your purchase. Here are the details of your order.</p>
        </div>
        <a href="orders.php" class="btn-secondary">View All Orders</a>
    </div>

    <?php if ($ok = $_SESSION['flash_success'] ?? null): ?>
        <div class="hero-subtitle" style="max-width: 960px; margin: 0 auto 1rem; padding:0.75rem 1rem; border-radius:0.5rem; background:rgba(15,23,42,0.6); color:#f9fafb; border:1px solid rgba(148,163,184,0.7);">
            <?= htmlspecialchars($ok) ?>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <section style="max-width: 960px; margin: 2rem auto; display:grid; grid-template-columns:minmax(0,1.6fr) minmax(0,1.2fr); gap:1.5rem; align-items:flex-start;">
        <!-- Left: Order meta & delivery -->
        <article class="card-product" style="padding:1.75rem 1.75rem 1.5rem; background:rgba(15,23,42,0.96); border-radius:1rem; border:1px solid rgba(148,163,184,0.25); box-shadow:0 24px 60px rgba(0,0,0,0.8);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
                <div>
                    <h2 style="margin-bottom:0.25rem;">Order #<?= $order['id'] ?></h2>
                    <p class="hero-subtitle" style="font-size:0.8rem; color:#9ca3af;">Placed on <?= date('M j, Y g:i A', strtotime($order['created_at'])) ?></p>
                </div>
                <span class="pill-soft" style="background:rgba(22,163,74,0.15); border:1px solid rgba(22,163,74,0.5); color:#bbf7d0;">Status: <?= ucfirst($order['status']) ?></span>
            </div>

            <div style="margin-bottom:1.5rem;">
                <h3 style="margin-bottom:0.5rem;">Order Summary</h3>
                <div style="display:flex; justify-content:space-between; font-size:0.9rem; margin-bottom:0.25rem;">
                    <span style="color:#9ca3af;">Items</span>
                    <span><?= (int)$order['item_count'] ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:0.9rem; margin-bottom:0.25rem;">
                    <span style="color:#9ca3af;">Delivery</span>
                    <span style="color:#bbf7d0;">FREE</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.5rem;">
                    <span style="font-weight:600;">Total Paid</span>
                    <span class="price-tag" style="font-size: 1.4rem;" data-npr="<?= (int)$order['total_amount_npr'] ?>"></span>
                </div>
                <div style="margin-top:0.75rem; font-size:0.85rem; color:#9ca3af;">
                    <span>Payment: <strong style="color:#e5e7eb;"><?= ucfirst($order['payment_method']) ?></strong></span>
                </div>
            </div>

            <div style="margin-top: 0.75rem;">
                <h3 style="margin-bottom:0.5rem;">Delivery Address</h3>
                <div style="font-size:0.9rem; color:#e5e7eb;">
                    <?= htmlspecialchars($order['province']) ?>,
                    <?= htmlspecialchars($order['district']) ?>,
                    <?= htmlspecialchars($order['municipality']) ?>,
                    Ward <?= htmlspecialchars($order['ward']) ?>
                    <?php if ($order['street_address']): ?>
                        <br><?= htmlspecialchars($order['street_address']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div style="margin-top: 1.75rem;">
                <a href="products.php" class="btn-primary" style="min-width: 200px; text-align:center;">Continue Shopping</a>
            </div>
        </article>

        <!-- Right: Items list -->
        <article class="card-product" style="padding:1.75rem 1.75rem 1.5rem; max-height:420px; overflow-y:auto; background:rgba(15,23,42,0.96); border-radius:1rem; border:1px solid rgba(31,41,55,0.8);">
            <h3 style="margin-bottom:0.75rem;">Items in this Order</h3>
            <?php foreach ($orderItems as $item): ?>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 0.6rem 0; border-bottom: 1px solid #111827;">
                    <div>
                        <h4 style="font-size:0.95rem; margin-bottom:0.15rem;">&<?= htmlspecialchars($item['name']) ?></h4>
                        <span class="pill-soft" style="font-size:0.8rem;">Qty: <?= (int)$item['quantity'] ?></span>
                    </div>
                    <div class="price-tag" data-npr="<?= (int)$item['unit_price_npr'] ?>"></div>
                </div>
            <?php endforeach; ?>
        </article>
    </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
