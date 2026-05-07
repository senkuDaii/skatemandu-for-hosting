<?php
require __DIR__ . '/../backend/includes/auth.php';
require_user_login();
require __DIR__ . '/../backend/config/db.php';
include __DIR__ . '/partials/header.php';

$pdo = getPDO();
$userId = current_user_id();
$stmt = $pdo->prepare('SELECT c.id, c.quantity, p.name, p.price_npr FROM cart_items c JOIN products p ON p.id = c.product_id WHERE c.user_id = ?');
$stmt->execute([$userId]);
$items = $stmt->fetchAll();
$total = 0;
foreach ($items as $it) {
    $total += $it['price_npr'] * $it['quantity'];
}
?>

<main class="section">
    <div class="section-header">
        <h1 class="section-title">Your Cart</h1>
        <?php if ($items): ?>
            <a href="checkout.php" class="btn-primary">Checkout</a>
        <?php endif; ?>
    </div>
    <?php if ($err = flash('flash_error')): ?>
        <p class="hero-subtitle" style="color:#fca5a5;"><?= htmlspecialchars($err) ?></p>
    <?php endif; ?>
    <?php if ($ok = flash('flash_success')): ?>
        <p class="hero-subtitle" style="color:#020617; background:rgba(15,23,42,0.03); padding:0.5rem 0.75rem; border-radius:0.5rem; border:1px solid rgba(15,23,42,0.08);">
            <?= htmlspecialchars($ok) ?>
        </p>
    <?php endif; ?>

    <?php if (!$items): ?>
        <p class="hero-subtitle">Your cart is empty.</p>
    <?php else: ?>
        <div class="cart-items">
            <?php foreach ($items as $row): ?>
                <article class="cart-item">
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <div class="card-meta">
                        <div class="price-tag" data-npr="<?= (int)$row['price_npr'] ?>"></div>
                        <span class="pill-soft">Qty: <?= (int)$row['quantity'] ?></span>
                        <button class="btn-delete" onclick="removeFromCart(<?= (int)$row['id'] ?>)">Remove</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p style="margin-top:1rem;font-weight:600;">Total: <span class="price-tag" data-npr="<?= (int)$total ?>"></span></p>
    <?php endif; ?>
</main>

<script>
async function removeFromCart(cartItemId) {
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    try {
        const response = await fetch('/ecommerce/skatemandu/backend/handlers/cart_remove.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                cart_item_id: cartItemId
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Reload the page to show updated cart
            window.location.reload();
        } else {
            alert('Error: ' + (result.error || 'Failed to remove item'));
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
}
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
