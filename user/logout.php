<?php
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_destroy();
session_start();
flash_set('info', 'Logged out successfully.');
header('Location: /ecommerce/index.php');
exit;
