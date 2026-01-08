<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && isset($_SESSION['user']['id']);
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /ecommerce/user/login.php');
        exit;
    }
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['user']['role'] ?? 'user') === 'admin');
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: /ecommerce/admin/admin_login.php');
        exit;
    }
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
