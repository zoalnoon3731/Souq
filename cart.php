<?php
// public/cart.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = 'سلة التسوق';
ob_start();
?>

<?php include '../inc/header.php'; ?>

<main class="container py-5">
    <h1 class="mb-4">سلة التسوق</h1>
    
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-info">
            سلة التسوق فارغة.
            <a href="products.php" class="btn btn-sm btn-outline-primary ms-2">تصفح المنتجات</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>الصورة</th>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الإجمالي</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $id => $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" width="50"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= $item['price'] ?> ج.س</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <input type="number" value="<?= $item['quantity'] ?>" min="1" 
                                       class="form-control quantity-input" 
                                       style="width: 70px;"
                                       data-id="<?= $id ?>">
                                <button class="btn btn-sm btn-success update-quantity ms-2" 
                                        data-id="<?= $id ?>">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </td>
                        <td><?= $subtotal ?> ج.س</td>
                        <td>
                            <button class="btn btn-sm btn-danger remove-item" data-id="<?= $id ?>">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-group-divider">
                    <tr>
                        <th colspan="4" class="text-end">المجموع الكلي:</th>
                        <th colspan="2"><?= $total ?> ج.س</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex justify-content-between mt-4">
            <a href="products.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> مواصلة التسوق
            </a>
            <a href="checkout.php" class="btn btn-primary">
                إتمام الشراء <i class="fas fa-arrow-right me-1"></i>
            </a>
        </div>
    <?php endif; ?>
</main>

<script>
// كود JavaScript لإدارة السلة
document.querySelectorAll('.remove-item').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-id');
        
        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.closest('tr').remove();
                location.reload();
            }
        });
    });
});

// تحديث الكمية
document.querySelectorAll('.update-quantity').forEach(button => {
    button.addEventListener('click', function() {
        const productId = this.getAttribute('data-id');
        const quantityInput = document.querySelector(`.quantity-input[data-id="${productId}"]`);
        const newQuantity = quantityInput.value;
        
        fetch('update_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=${newQuantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    });
});
</script>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>