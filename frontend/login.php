<?php
require __DIR__ . '/../backend/includes/auth.php';
include __DIR__ . '/partials/header.php';
?>

<main class="section">
    <div class="section-header">
        <h1 class="section-title">Login</h1>
    </div>
    <?php if ($err = flash('flash_error')): ?>
        <p class="hero-subtitle" style="color:#fca5a5;"><?= htmlspecialchars($err) ?></p>
    <?php endif; ?>
    <?php if ($ok = flash('flash_success')): ?>
        <p class="hero-subtitle" style="color:#020617; background:rgba(15,23,42,0.03); padding:0.5rem 0.75rem; border-radius:0.5rem; border:1px solid rgba(15,23,42,0.08);">
            <?= htmlspecialchars($ok) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="<?= $baseUrl ?>/backend/handlers/user_login.php" style="margin-top:1rem; max-width:420px;">
        <div style="margin-bottom:0.75rem;">
            <label>Email</label>
            <input type="email" name="email" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
        </div>
        <div style="margin-bottom:0.75rem;">
            <label>Password</label>
            <input type="password" name="password" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
        </div>
        <button class="btn-primary" type="submit">Login</button>
    </form>

    <p style="margin-top:1rem;">New here? <a href="register.php">Create an account</a></p>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
