<?php
// public/empty_cart.php
require_once __DIR__ . '/../inc/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['cart'] = [];
header('Content-Type: application/json');
echo json_encode(['success' => true]);