<?php
require __DIR__ . '/../backend/includes/auth.php';
require_user_login();
require __DIR__ . '/../backend/config/db.php';
include __DIR__ . '/partials/header.php';

$pdo = getPDO();
$userId = current_user_id();

// Get user's cart items
$stmt = $pdo->prepare('SELECT c.id, c.quantity, p.name, p.price_npr FROM cart_items c JOIN products p ON p.id = c.product_id WHERE c.user_id = ?');
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

if (!$items) {
    header('Location: /ecommerce/skatemandu/frontend/cart.php');
    exit;
}

$total = 0;
foreach ($items as $it) {
    $total += $it['price_npr'] * $it['quantity'];
}
?>

<main class="section">
    <div class="section-header" style="align-items: flex-start;">
        <div>
            <h1 class="section-title">Checkout</h1>
            <p class="hero-subtitle">Complete your details and choose a payment method to place your order.</p>
        </div>
        <a href="cart.php" class="btn-secondary">Back to Cart</a>
    </div>

    <!-- Step indicator -->
    <div style="max-width: 900px; margin: 0 auto 1.5rem;">
        <div style="display:flex; justify-content:space-between; gap:1rem; font-size:0.875rem;">
            <div style="flex:1; display:flex; align-items:center; gap:0.5rem;">
                <div style="width:24px;height:24px;border-radius:999px;background:#22c55e;color:white;display:flex;align-items:center;justify-content:center;font-size:0.75rem;">1</div>
                <span>Cart</span>
            </div>
            <div style="flex:1; display:flex; align-items:center; gap:0.5rem;">
                <div style="width:24px;height:24px;border-radius:999px;background:#22c55e;color:white;display:flex;align-items:center;justify-content:center;font-size:0.75rem;">2</div>
                <span>Checkout</span>
            </div>
            <div style="flex:1; display:flex; align-items:center; gap:0.5rem; opacity:0.6;">
                <div style="width:24px;height:24px;border-radius:999px;border:2px solid #e5e7eb;display:flex;align-items:center;justify-content:center;font-size:0.75rem;">3</div>
                <span>Payment</span>
            </div>
            <div style="flex:1; display:flex; align-items:center; gap:0.5rem; opacity:0.6;">
                <div style="width:24px;height:24px;border-radius:999px;border:2px solid #e5e7eb;display:flex;align-items:center;justify-content:center;font-size:0.75rem;">4</div>
                <span>Confirmation</span>
            </div>
        </div>
        <div style="margin-top:0.75rem;height:4px;border-radius:999px;background:#e5e7eb;overflow:hidden;">
            <div style="width:50%;height:4px;background:linear-gradient(to right,#22c55e,#4ade80);"></div>
        </div>
    </div>

    <?php if ($err = flash('flash_error')): ?>
        <div class="hero-subtitle" style="max-width: 900px; margin: 0 auto 1rem; padding:0.75rem 1rem; border-radius:0.5rem; background:rgba(248,113,113,0.08); color:#fecaca; border:1px solid rgba(248,113,113,0.3);">
            <?= htmlspecialchars($err) ?>
        </div>
    <?php endif; ?>
    <?php if ($ok = flash('flash_success')): ?>
        <div class="hero-subtitle" style="max-width: 900px; margin: 0 auto 1rem; padding:0.75rem 1rem; border-radius:0.5rem; background:rgba(15,23,42,0.03); color:#020617; border:1px solid rgba(15,23,42,0.08);">
            <?= htmlspecialchars($ok) ?>
        </div>
    <?php endif; ?>

    <div class="card-grid" style="max-width: 1000px; margin: 2rem auto; display:grid; grid-template-columns:minmax(0,2fr) minmax(0,1.4fr); gap:1.5rem; align-items:flex-start;">
        <!-- Delivery Address & Payment Form -->
        <article class="card-product" style="padding:1.5rem 1.75rem;">
            <h3 style="margin-bottom:0.5rem;">Delivery Details</h3>
            <p class="hero-subtitle" style="font-size:0.875rem; margin-bottom:1.5rem;">We&#39;ll use this information to deliver your order safely and on time.</p>

            <form action="checkout_place_order.php" method="POST" style="margin-top: 0.5rem;">
                <div style="display:flex; flex-wrap:wrap; gap:1rem;">
                    <div style="flex:1 1 180px;">
                        <label for="province" style="display:block; margin-bottom:0.5rem; font-weight:600;">Province *</label>
                        <select name="province" id="province" required style="width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background-color:#0b1120; color:#e5e7eb;">
                            <option value="">Select Province</option>
                            <option value="1">Province 1</option>
                            <option value="2">Province 2</option>
                            <option value="3">Bagmati Province</option>
                            <option value="4">Gandaki Province</option>
                            <option value="5">Lumbini Province</option>
                            <option value="6">Karnali Province</option>
                            <option value="7">Sudurpaschim Province</option>
                        </select>
                    </div>

                    <div style="flex:1 1 180px;">
                        <label for="district" style="display:block; margin-bottom:0.5rem; font-weight:600;">District *</label>
                        <input type="text" name="district" id="district" required style="width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background-color:#0b1120; color:#e5e7eb;" placeholder="e.g. Kathmandu">
                    </div>

                    <div style="flex:1 1 180px;">
                        <label for="municipality" style="display:block; margin-bottom:0.5rem; font-weight:600;">Municipality *</label>
                        <input type="text" name="municipality" id="municipality" required style="width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background-color:#0b1120; color:#e5e7eb;" placeholder="e.g. KMC">
                    </div>

                    <div style="flex:0 0 120px;">
                        <label for="ward" style="display:block; margin-bottom:0.5rem; font-weight:600;">Ward No. *</label>
                        <input type="number" name="ward" id="ward" required min="1" max="99" style="width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background-color:#0b1120; color:#e5e7eb;" placeholder="e.g. 5">
                    </div>

                    <div style="flex:1 1 100%;">
                        <label for="street_address" style="display:block; margin-bottom:0.5rem; font-weight:600;">Street Address</label>
                        <textarea name="street_address" id="street_address" rows="3" style="width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background-color:#0b1120; color:#e5e7eb;" placeholder="Street, landmark, building (optional)"></textarea>
                    </div>

                    <div style="flex:1 1 220px;">
                        <label for="payment_method" style="display:block; margin-bottom:0.5rem; font-weight:600;">Payment Method *</label>
                        <select name="payment_method" id="payment_method" required style="width: 100%; padding: 0.5rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background-color:#0b1120; color:#e5e7eb;">
                            <option value="cod">Cash on Delivery (COD)</option>
                            <option value="esewa">eSewa (Online Payment)</option>
                        </select>
                        <p class="hero-subtitle" style="font-size:0.75rem; color:#9ca3af; margin-top:0.35rem;">You&#39;ll be redirected to eSewa for secure payment.</p>
                    </div>
                </div>

                <div style="margin-top: 2rem; display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn-primary" style="min-width: 220px;">
                        Place Order &amp; Continue to Payment
                    </button>
                </div>
            </form>
        </article>

        <!-- Order Summary -->
        <article class="card-product" style="padding:1.5rem 1.75rem; position:relative;">
            <h3 style="margin-bottom:0.5rem;">Order Summary</h3>
            <p class="hero-subtitle" style="font-size:0.8rem; margin-bottom:1rem; color:#9ca3af;">Review your items before confirming the order.</p>

            <div style="max-height: 260px; overflow-y:auto; margin-right:-0.5rem; padding-right:0.5rem;">
                <?php foreach ($items as $row): ?>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 0.6rem 0; border-bottom: 1px solid #111827;">
                        <div>
                            <h4 style="font-size:0.95rem; margin-bottom:0.1rem;"><?= htmlspecialchars($row['name']) ?></h4>
                            <div style="display:flex; gap:0.4rem; align-items:center; font-size:0.75rem; color:#9ca3af;">
                                <span class="pill-soft">Qty: <?= (int)$row['quantity'] ?></span>
                            </div>
                        </div>
                        <div class="price-tag" data-npr="<?= (int)$row['price_npr'] ?>"></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #111827;">
                <div style="display:flex; justify-content:space-between; font-size:0.9rem; margin-bottom:0.35rem;">
                    <span style="color:#9ca3af;">Items (<?= count($items) ?>)</span>
                    <span class="price-tag" data-npr="<?= (int)$total ?>"></span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:0.9rem; margin-bottom:0.35rem;">
                    <span style="color:#9ca3af;">Delivery</span>
                    <span style="color:#bbf7d0;">FREE</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.75rem;">
                    <span style="font-weight:600;">Total Payable</span>
                    <span class="price-tag" data-npr="<?= (int)$total ?>" style="font-size:1.1rem;"></span>
                </div>
            </div>
        </article>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
