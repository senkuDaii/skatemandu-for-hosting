<?php
require __DIR__ . '/../backend/includes/auth.php';
include __DIR__ . '/partials/header.php';
?>

<main class="section">
    <div class="section-header">
        <h1 class="section-title">Create Account</h1>
    </div>
    <?php if ($err = flash('flash_error')): ?>
        <p class="hero-subtitle" style="color:#fca5a5;"><?= htmlspecialchars($err) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= $baseUrl ?>/backend/handlers/user_register.php" style="margin-top:1rem; max-width:420px;">
        <div style="margin-bottom:0.75rem;">
            <label>Full name</label>
            <input type="text" name="name" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
        </div>
        <div style="margin-bottom:0.75rem;">
            <label>Email</label>
            <input type="email" name="email" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
        </div>
        <div style="margin-bottom:0.75rem;">
            <label>Password</label>
            <input type="password" name="password" minlength="6" required style="width:100%;padding:0.5rem;border-radius:0.5rem;border:1px solid rgba(148,163,184,0.6);background:#020617;color:#e5e7eb;" />
        </div>
        <button class="btn-primary" type="submit">Create account</button>
    </form>

    <p style="margin-top:1rem;">Already have an account? <a href="login.php">Login</a></p>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
