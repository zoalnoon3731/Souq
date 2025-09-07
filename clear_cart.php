<?php
// public/clear_cart.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['cart']);
    echo json_encode(['success' => true]);
    exit();
}

echo json_encode(['success' => false]);