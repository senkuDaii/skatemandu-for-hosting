<?php
$baseUrl = '/ecommerce/skatemandu';
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../../backend/config/db.php';

$userId = current_user_id();
$userName = $_SESSION['user_name'] ?? null;

$cartCount = 0;
if ($userId) {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT SUM(quantity) as qty FROM cart_items WHERE user_id = ?');
    $stmt->execute([$userId]);
    $row = $stmt->fetch();
    $cartCount = (int)($row['qty'] ?? 0);
}

?><!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Skatemandu – Kathmandu on Wheels' ?></title>
    <meta name="description" content="<?= isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Skatemandu – curated skateboards, decks and streetwear for Nepal with NPR pricing and local delivery.' ?>" />
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css" />
</head>
<body>
<div class="page-shell">
    <header class="navbar">
        <a href="<?= $baseUrl ?>/frontend/index.php" class="navbar-brand">
            <span>🛹</span>
            <span>Skatemandu</span>
            <span class="badge-npr">NPR (रु)</span>
        </a>
        <nav class="navbar-nav">
            <a href="<?= $baseUrl ?>/frontend/products.php">Shop</a>
            <a href="<?= $baseUrl ?>/frontend/about.php">About</a>
            <a href="<?= $baseUrl ?>/frontend/contact.php">Contact</a>
            <?php if ($userId): ?>
                <a href="<?= $baseUrl ?>/frontend/dashboard.php">My Account</a>
                <a href="<?= $baseUrl ?>/frontend/dashboard.php#orders">Orders</a>
                <a href="<?= $baseUrl ?>/frontend/dashboard.php#wishlist">Wishlist</a>
                <a href="<?= $baseUrl ?>/frontend/cart.php">Cart<?= $cartCount ? ' ('.$cartCount.')' : '' ?></a>
                <a href="<?= $baseUrl ?>/backend/handlers/user_logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= $baseUrl ?>/frontend/cart.php">Cart</a>
                <a href="<?= $baseUrl ?>/frontend/login.php">Login</a>
            <?php endif; ?>
        </nav>
        <?php if ($userId && $userName): ?>
            <div class="user-pill">
                <span>Hi, <?= htmlspecialchars($userName) ?></span>
            </div>
        <?php endif; ?>
        <div class="lang-toggle">
            <button type="button" data-lang-toggle="en" data-lang-toggle-label>EN</button>
            <span>/</span>
            <button type="button" data-lang-toggle="ne" data-lang-toggle-label>ने</button>
        </div>
    </header>

    
