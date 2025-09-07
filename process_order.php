<?php
// public/process_order.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON: ' . json_last_error_msg()]);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. حفظ الطلب الرئيسي
    $stmt = $pdo->prepare("INSERT INTO orders 
        (order_number, customer_name, email, phone, address, city, payment_method, total_amount, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'جديد', NOW())");
    
    $stmt->execute([
        $data['order_number'],
        $data['name'],
        $data['email'],
        $data['phone'],
        $data['address'],
        $data['city'],
        $data['payment_method'],
        $data['total_amount']
    ]);
    
    $orderId = $pdo->lastInsertId();

    // 2. حفظ عناصر الطلب مع ربطها بالحرفي
    foreach ($data['items'] as $productId => $item) {
        // الحصول على craftsman_id من جدول المنتجات
        $stmtArtisan = $pdo->prepare("SELECT craftsman_id FROM products WHERE id = ?");
        $stmtArtisan->execute([$productId]);
        $artisanId = $stmtArtisan->fetchColumn();

        $stmtItems = $pdo->prepare("INSERT INTO order_items 
            (order_id, product_id, product_name, quantity, price, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())");
            
        $stmtItems->execute([
            $orderId,
            $productId,
            $item['name'],
            $item['quantity'],
            $item['price']
        ]);
    }

    $pdo->commit();
    
    $_SESSION['last_order'] = [
        'id' => $orderId,
        'number' => $data['order_number'],
        'email' => $data['email']
    ];
    
    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'order_number' => $data['order_number']
    ]);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    error_log("Database Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    error_log("General Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}