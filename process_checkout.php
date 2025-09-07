<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

session_start();

// استقبال بيانات الطلب
$data = json_decode(file_get_contents('php://input'), true);

try {
    // بدء transaction
    $pdo->beginTransaction();

    // حفظ معلومات العميل والطلب
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, email, phone, address, city, payment_method, total_amount, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'جديد')");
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

    // حفظ تفاصيل المنتجات المطلوبة
    foreach ($data['items'] as $productId => $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $orderId,
            $productId,
            $item['name'],
            $item['quantity'],
            $item['price']
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}