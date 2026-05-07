<?php
require __DIR__ . '/../includes/auth.php';
require_user_login();
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

$pdo = getPDO();
$userId = current_user_id();

$current = $_POST['current_password'] ?? '';
$new     = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($new === '' || strlen($new) < 6) {
    $_SESSION['flash_error'] = 'New password must be at least 6 characters.';
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

if ($new !== $confirm) {
    $_SESSION['flash_error'] = 'New password and confirmation do not match.';
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$userId]);
$row = $stmt->fetch();

if (!$row || !password_verify($current, $row['password_hash'])) {
    $_SESSION['flash_error'] = 'Current password is incorrect.';
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

$newHash = password_hash($new, PASSWORD_DEFAULT);
$upd = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
$upd->execute([$newHash, $userId]);

$_SESSION['flash_success'] = 'Password updated.';
header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
exit;
