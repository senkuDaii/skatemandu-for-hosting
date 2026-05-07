<?php
require __DIR__ . '/../includes/auth.php';

session_unset();
session_destroy();

header('Location: /ecommerce/skatemandu/frontend/index.php');
exit;
