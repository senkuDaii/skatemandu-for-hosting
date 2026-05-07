<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $pass === '') {
    $_SESSION['flash_error'] = 'Invalid credentials.';
    header('Location: /ecommerce/skatemandu/frontend/login.php');
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($pass, $user['password_hash'])) {
    $_SESSION['flash_error'] = 'Invalid email or password.';
    header('Location: /ecommerce/skatemandu/frontend/login.php');
    exit;
}

$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_name'] = $user['name'] ?? '';
$_SESSION['flash_success'] = 'Logged in successfully.';
header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
exit;
