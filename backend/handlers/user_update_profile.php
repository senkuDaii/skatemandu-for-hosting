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

$name  = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($name === '') {
    $_SESSION['flash_error'] = 'Name is required.';
    header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
    exit;
}

$stmt = $pdo->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
$stmt->execute([$name, $phone !== '' ? $phone : null, $userId]);

$_SESSION['user_name'] = $name;
$_SESSION['flash_success'] = 'Profile updated.';
header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
exit;
