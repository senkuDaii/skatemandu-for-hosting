<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ecommerce/skatemandu/frontend/register.php');
    exit;
}

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
    $_SESSION['flash_error'] = 'Please fill all fields correctly.';
    header('Location: /ecommerce/skatemandu/frontend/register.php');
    exit;
}

$pdo = getPDO();

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['flash_error'] = 'Email already registered.';
    header('Location: /ecommerce/skatemandu/frontend/register.php');
    exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $hash]);

$userId = (int)$pdo->lastInsertId();
$_SESSION['user_id'] = $userId;
$_SESSION['user_name'] = $name;
$_SESSION['flash_success'] = 'Welcome to Skatemandu!';

header('Location: /ecommerce/skatemandu/frontend/dashboard.php');
exit;
