<?php
// public/checkout.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = 'إتمام الشراء';
ob_start();
?>

<?php include '../inc/header.php'; ?>

<main class="container py-5">
    <h1 class="mb-4">إتمام الشراء</h1>
    
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="alert alert-warning">
            سلة التسوق فارغة. لا يمكن إتمام الشراء.
            <a href="products.php" class="btn btn-sm btn-outline-primary ms-2">تصفح المنتجات</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-7">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">معلومات العميل</h5>
                    </div>
                    <div class="card-body">
                        <form id="checkout-form">
                            <div class="mb-3">
                                <label for="fullname" class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" id="fullname" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">العنوان</label>
                                <textarea class="form-control" id="address" rows="3" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="city" class="form-label">المدينة</label>
                                    <input type="text" class="form-control" id="city" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="zip" class="form-label">الرمز البريدي</label>
                                    <input type="text" class="form-control" id="zip">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">طريقة الدفع</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment" id="cash" value="cash" checked>
                            <label class="form-check-label" for="cash">
                                الدفع عند الاستلام
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment" id="card" value="card">
                            <label class="form-check-label" for="card">
                                بطاقة ائتمان
                            </label>
                        </div>
                        <div id="card-details" class="border p-3 rounded mb-3" style="display: none;">
                            <div class="mb-3">
                                <label for="card-number" class="form-label">رقم البطاقة</label>
                                <input type="text" class="form-control" id="card-number" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry" class="form-label">تاريخ الانتهاء</label>
                                    <input type="text" class="form-control" id="expiry" placeholder="MM/YY">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control" id="cvv" placeholder="123">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">ملخص الطلب</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php
                            $total = 0;
                            foreach ($_SESSION['cart'] as $id => $item):
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6><?= htmlspecialchars($item['name']) ?></h6>
                                    <small class="text-muted">الكمية: <?= $item['quantity'] ?></small>
                                </div>
                                <span><?= $subtotal ?> ج.س</span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div class="d-flex justify-content-between mt-3 fw-bold fs-5">
                            <span>المجموع الكلي:</span>
                            <span><?= $total ?> ج.س</span>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" form="checkout-form" class="btn btn-primary btn-lg">
                        <i class="fas fa-check-circle me-2"></i> تأكيد الطلب
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<!-- إضافة مكتبة SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// تبديل تفاصيل بطاقة الائتمان عند اختيار طريقة الدفع
document.querySelectorAll('input[name="payment"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('card-details').style.display = 
            this.value === 'card' ? 'block' : 'none';
    });
});

document.getElementById('checkout-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // التحقق من صحة البيانات قبل الإرسال
    const requiredFields = ['fullname', 'email', 'phone', 'address', 'city'];
    for (const field of requiredFields) {
        if (!document.getElementById(field).value.trim()) {
            await Swal.fire({
                title: 'حقل مطلوب',
                text: `يرجى ملء حقل ${document.querySelector(`label[for="${field}"]`).textContent}`,
                icon: 'warning',
                confirmButtonText: 'حسناً'
            });
            document.getElementById(field).focus();
            return;
        }
    }

    // إنشاء رقم طلب عشوائي
    const orderNumber = 'ORD-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
    
    // تجهيز بيانات العميل
    const customerData = {
        name: document.getElementById('fullname').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        address: document.getElementById('address').value.trim(),
        city: document.getElementById('city').value.trim(),
        payment_method: document.querySelector('input[name="payment"]:checked').value === 'card' ? 
                       'بطاقة ائتمان' : 'الدفع عند الاستلام',
        order_number: orderNumber,
        total_amount: <?= $total ?>,
        items: <?= json_encode($_SESSION['cart']) ?>
    };

    try {
        // إظهار مؤشر تحميل
        Swal.fire({
            title: 'جاري معالجة طلبك',
            html: 'يرجى الانتظار...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // 1. حفظ الطلب في قاعدة البيانات
        const saveResponse = await fetch('process_order.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(customerData)
        });
        
        const saveResult = await saveResponse.json();
        
        if (!saveResult.success) {
            throw new Error(saveResult.error || 'فشل في حفظ الطلب');
        }

        // إخفاء مؤشر التحمل
        Swal.close();

        // 2. عرض رسالة النجاح
        await Swal.fire({
            title: 'تم تأكيد الطلب!',
            html: `شكراً لشرائك من متجرنا. رقم طلبك: <strong>${orderNumber}</strong>`,
            icon: 'success',
            confirmButtonText: 'حسناً'
        });

        // 3. تفريغ السلة والتوجيه
        await fetch('empty_cart.php', { method: 'POST' });
        window.location.href = 'order_success.php?order_id=' + orderNumber;

    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            title: 'حدث خطأ',
            text: error.message || 'حدث خطأ أثناء معالجة طلبك',
            icon: 'error',
            confirmButtonText: 'حسناً'
        });
    }
});
</script>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>