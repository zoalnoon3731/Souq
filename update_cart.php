<?php
// public/update_cart.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if (isset($_SESSION['cart'][$product_id]) && $quantity > 0) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        echo json_encode(['success' => true]);
        exit();
    }
}

echo json_encode(['success' => false]);