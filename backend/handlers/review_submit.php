<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Only logged-in users can submit reviews
require_user_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $baseUrl . '../frontend/products.php');
    exit;
}

$product_id = (int)($_POST['product_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
$review_text = trim($_POST['review_text'] ?? '');

if ($product_id <= 0 || $rating < 1 || $rating > 5 || empty($review_text)) {
    flash('Invalid review submission.', 'error');
    header('Location: ' . $baseUrl . '../frontend/product-detail.php?id=' . $product_id);
    exit;
}

$user_id = current_user_id();

try {
    $pdo = getPDO();
    
    // Check if user already reviewed this product
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    if ($stmt->fetch()) {
        flash('You have already reviewed this product.', 'error');
        header('Location: ' . $baseUrl . '../frontend/product-detail.php?id=' . $product_id);
        exit;
    }
    
    // Insert review
    $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, review_text, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$product_id, $user_id, $rating, $review_text]);
    
    flash('Review submitted successfully!', 'success');
    header('Location: ' . $baseUrl . '../frontend/product-detail.php?id=' . $product_id);
    exit;
    
} catch (PDOException $e) {
    error_log("Review submit error: " . $e->getMessage());
    flash('Failed to submit review. Please try again.', 'error');
    header('Location: ' . $baseUrl . '../frontend/product-detail.php?id=' . $product_id);
    exit;
}
