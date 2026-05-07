<?php
require __DIR__ . '/../includes/auth.php';
require_user_login();
require __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$cartItemId = (int)($data['cart_item_id'] ?? 0);

if ($cartItemId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid cart item ID']);
    exit;
}

$pdo = getPDO();
$userId = current_user_id();

// Verify the cart item belongs to the current user
$verifyStmt = $pdo->prepare('SELECT id FROM cart_items WHERE id = ? AND user_id = ?');
$verifyStmt->execute([$cartItemId, $userId]);
if (!$verifyStmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Cart item not found']);
    exit;
}

// Delete the cart item
$deleteStmt = $pdo->prepare('DELETE FROM cart_items WHERE id = ? AND user_id = ?');
$success = $deleteStmt->execute([$cartItemId, $userId]);

if ($success) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to remove item']);
}
?>
