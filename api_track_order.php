<?php
// public/api_track_order.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON']);
    exit;
}

try {
    // التحقق من الطلب
    $stmt = $pdo->prepare("SELECT * FROM orders 
                          WHERE order_number = ? AND email = ?");
    $stmt->execute([
        $data['order_number'],
        $data['email']
    ]);
    
    $order = $stmt->fetch();
    
    if (!$order) {
        echo json_encode(['success' => false, 'error' => 'لم يتم العثور على الطلب']);
        exit;
    }
    
    // جلب عناصر الطلب
    $stmtItems = $pdo->prepare("SELECT * FROM order_items 
                              WHERE order_id = ?");
    $stmtItems->execute([$order['id']]);
    $items = $stmtItems->fetchAll();
    
    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $items
    ]);
    
} catch (PDOException $e) {
    error_log("Tracking Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'حدث خطأ في النظام'
    ]);
}