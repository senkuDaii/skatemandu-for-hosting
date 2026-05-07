<?php
// frontend/esewa_failure.php
require __DIR__ . '/../backend/includes/auth.php';
require_user_login();

// Clear session data
unset($_SESSION['esewa_transaction_uuid']);
unset($_SESSION['esewa_order_id']);
unset($_SESSION['esewa_total_amount']);

include __DIR__ . '/partials/header.php';
?>

<main class="section">
    <div style="max-width: 600px; margin: 0 auto; text-align: center; padding: 2rem;">
        <div style="width: 80px; height: 80px; border-radius: 50%; background: #ef4444; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </div>
        
        <h1 class="section-title" style="color: #ef4444; margin-bottom: 1rem;">Payment Failed</h1>
        <p class="hero-subtitle" style="margin-bottom: 1.5rem;">
            Your payment could not be processed. This could be due to:
        </p>
        
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 1.5rem; border-radius: 0.75rem; margin-bottom: 2rem; text-align: left;">
            <ul style="list-style: none; padding: 0; margin: 0; display: grid; gap: 0.5rem;">
                <li>• Payment cancellation</li>
                <li>• Insufficient balance</li>
                <li>• Incorrect PIN/Password</li>
                <li>• Network issues</li>
            </ul>
        </div>
        
        <p style="margin-bottom: 2rem; color: #94a3b8;">
            Your order has been cancelled. No payment was charged.
        </p>
        
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo $baseUrl; ?>/frontend/checkout.php" class="btn-primary">Try Again</a>
            <a href="<?php echo $baseUrl; ?>/frontend/cart.php" class="btn-secondary">Back to Cart</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>