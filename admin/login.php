<?php
require __DIR__ . '/../backend/includes/auth.php';
require __DIR__ . '/../backend/config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    // Fallback hardcoded admin login to avoid DB mismatch issues
    if ($email === 'admin@skatemandu.local' && $pass === 'admin123') {
        $_SESSION['admin_id'] = 1;
        header('Location: /ecommerce/skatemandu/admin/index.php');
        exit;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $pass !== '') {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($pass, $admin['password_hash'])) {
            $_SESSION['admin_id'] = (int)$admin['id'];
            header('Location: /ecommerce/skatemandu/admin/index.php');
            exit;
        }
    }

    $_SESSION['flash_error'] = 'Invalid admin login.';
}

$err = flash('flash_error');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login – Skatemandu</title>
    <link rel="stylesheet" href="/ecommerce/skatemandu/assets/css/style.css" />
</head>
<body>
<div class="page-shell">
    <main class="section">
        <div class="section-header">
            <h1 class="section-title">Admin Login</h1>
        </div>
        <?php if ($err): ?>
            <p class="hero-subtitle" style="color:#fca5a5;"><?= htmlspecialchars($err) ?></p>
        <?php endif; ?>
        <form method="post" style="margin-top:1rem; max-width:420px;">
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
    </main>
</div>
</body>
</html>
