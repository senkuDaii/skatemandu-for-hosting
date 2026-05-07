<?php
// Basic auth helper functions (user + admin)

session_start();

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function current_admin_id(): ?int
{
    return isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null;
}

function require_user_login(): void
{
    if (!current_user_id()) {
        header('Location: /ecommerce/skatemandu/frontend/login.php');
        exit;
    }
}

function require_admin_login(): void
{
    if (!current_admin_id()) {
        header('Location: /ecommerce/skatemandu/admin/login.php');
        exit;
    }
}

function flash(string $key): ?string
{
    if (!isset($_SESSION[$key])) {
        return null;
    }
    $msg = (string)$_SESSION[$key];
    unset($_SESSION[$key]);
    return $msg;
}
