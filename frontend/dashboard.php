<?php
require __DIR__ . '/../backend/includes/auth.php';
require_user_login();
require __DIR__ . '/../backend/config/db.php';
include __DIR__ . '/partials/header.php';

$pdo = getPDO();
$userId = current_user_id();

$ordersStmt = $pdo->prepare('SELECT id,total_amount_npr,status,created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$ordersStmt->execute([$userId]);
$orders = $ordersStmt->fetchAll();

$wishStmt = $pdo->prepare('SELECT p.name,p.price_npr FROM wishlist w JOIN products p ON p.id = w.product_id WHERE w.user_id = ? ORDER BY w.created_at DESC LIMIT 6');
$wishStmt->execute([$userId]);
$wishlist = $wishStmt->fetchAll();
?>

<main class="section">
    <div class="section-header">
        <h1 class="section-title">My Account</h1>
    </div>
    <?php if ($msg = flash('flash_success')): ?>
        <p class="hero-subtitle" style="color:#020617; background:rgba(15,23,42,0.03); padding:0.5rem 0.75rem; border-radius:0.5rem; border:1px solid rgba(15,23,42,0.08);">
            <?= htmlspecialchars($msg) ?>
        </p>
    <?php endif; ?>
    <?php if ($err = flash('flash_error')): ?>
        <p class="hero-subtitle" style="color:#fca5a5;"><?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <section class="section" style="margin-top:1.5rem;">
        <h2 class="section-title">Profile</h2>
        <?php
        $userStmt = $pdo->prepare('SELECT name,email,phone FROM users WHERE id = ? LIMIT 1');
        $userStmt->execute([$userId]);
        $user = $userStmt->fetch();
        ?>
        <form method="post" action="<?= $baseUrl ?>/backend/handlers/user_update_profile.php" style="margin-top:0.75rem;max-width:480px;">
            <div style="margin-bottom:0.75rem;">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label>Email (login)</label>
                <input type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#6b7280;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label>Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <button type="submit" class="btn-primary">Save profile</button>
        </form>
    </section>

    <section class="section">
        <h2 class="section-title">Change Password</h2>
        <form method="post" action="<?= $baseUrl ?>/backend/handlers/user_change_password.php" style="margin-top:0.75rem;max-width:480px;">
            <div style="margin-bottom:0.75rem;">
                <label>Current password</label>
                <input type="password" name="current_password" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label>New password</label>
                <input type="password" name="new_password" minlength="6" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label>Confirm new password</label>
                <input type="password" name="confirm_password" minlength="6" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
            </div>
            <button type="submit" class="btn-primary">Update password</button>
        </form>
    </section>

    <section class="section" id="orders" style="margin-top:1.5rem;">
        <h2 class="section-title">Recent Orders</h2>
        <?php if (!$orders): ?>
            <p class="hero-subtitle">No orders yet.</p>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($orders as $o): ?>
                    <article class="card-product">
                        <h3>Order #<?= (int)$o['id'] ?></h3>
                        <div class="card-meta">
                            <span class="pill-soft">Status: <?= htmlspecialchars($o['status']) ?></span>
                            <?php if ((int)$o['total_amount_npr'] > 0): ?>
                                <span class="price-tag" data-npr="<?= (int)$o['total_amount_npr'] ?>"></span>
                            <?php endif; ?>
                        </div>
                        <p class="hero-subtitle" style="margin-top:0.5rem;font-size:0.8rem;">Placed: <?= htmlspecialchars($o['created_at']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="section" id="wishlist">
        <h2 class="section-title">Wishlist</h2>
        <?php if (!$wishlist): ?>
            <p class="hero-subtitle">Your wishlist is empty.</p>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($wishlist as $w): ?>
                    <article class="card-product">
                        <h3><?= htmlspecialchars($w['name']) ?></h3>
                        <div class="card-meta">
                            <div class="price-tag" data-npr data-npr="<?= (int)$w['price_npr'] ?>"></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
