<?php
require __DIR__ . '/../backend/includes/auth.php';

// Clear only admin session data but keep user session separate
unset($_SESSION['admin_id']);

header('Location: /ecommerce/skatemandu/admin/login.php');
exit;
