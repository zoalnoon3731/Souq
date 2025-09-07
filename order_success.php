<?php
// public/order_success.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = 'تمت العملية بنجاح';
ob_start();
?>

<?php include '../inc/header.php'; ?>

<main class="container py-5">
    <div class="text-center">
        <i class="fas fa-check-circle text-success mb-4" style="font-size: 5rem;"></i>
        <h1 class="mb-3">تم تأكيد طلبك بنجاح!</h1>
        
        <?php if (isset($_GET['order_id'])): ?>
            <div class="alert alert-success">
                <p class="mb-1">رقم طلبك: #<?= htmlspecialchars($_GET['order_id']) ?></p>
                <p class="mb-0">سيتم التواصل معك قريباً لتأكيد التفاصيل.</p>
            </div>
        <?php endif; ?>
        
        <a href="products.php" class="btn btn-primary mt-3">العودة إلى المتجر</a>
    </div>
</main>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>