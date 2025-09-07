<?php
// public/track_order.php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$order_id = $_GET['order_id'] ?? null;
$email = $_SESSION['last_order']['email'] ?? '';

$page_title = 'تتبع الطلب';
ob_start();
?>

<?php include '../inc/header.php'; ?>

<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">تتبع حالة الطلب</h4>
        </div>
        <div class="card-body">
            <form id="track-order-form">
                <div class="mb-3">
                    <label for="order-number" class="form-label">رقم الطلب</label>
                    <input type="text" class="form-control" id="order-number" 
                           value="<?= htmlspecialchars($order_id) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control" id="email" 
                           value="<?= htmlspecialchars($email) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">تتبع الطلب</button>
                <a href="<?= SITE_URL ?>" class="btn btn-secondary">العودة للرئيسية</a>
            </form>
            
            <div id="order-details" class="mt-4" style="display: none;">
            <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>رقم الطلب:</strong> <span id="track-order-number"></span></p>
                                <p><strong>حالة الطلب:</strong> <span id="track-order-status" class="badge"></span></p>
                                <p><strong>تاريخ الطلب:</strong> <span id="track-order-date"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>المجموع:</strong> <span id="track-order-total"></span> ج.س</p>
                                <p><strong>طريقة الدفع:</strong> <span id="track-order-payment"></span></p>
                            </div>
                        </div>
                        
                        <h6 class="mt-4">المنتجات:</h6>
                        <ul id="track-order-items" class="list-group"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('track-order-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const orderNumber = document.getElementById('order-number').value;
    const email = document.getElementById('email').value;
    
    fetch('api_track_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            order_number: orderNumber,
            email: email
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const order = data.order;
            const items = data.items;
            
            document.getElementById('track-order-number').textContent = order.order_number;
            document.getElementById('track-order-status').textContent = order.status;
            document.getElementById('track-order-date').textContent = new Date(order.created_at).toLocaleDateString();
            document.getElementById('track-order-total').textContent = order.total_amount;
            document.getElementById('track-order-payment').textContent = order.payment_method;
            
            // تحديث لون حالة الطلب
            const statusBadge = document.getElementById('track-order-status');
            statusBadge.className = 'badge bg-' + 
                (order.status === 'جديد' ? 'info' : 
                 order.status === 'مكتمل' ? 'success' : 'warning');
            
            // عرض المنتجات
            const itemsList = document.getElementById('track-order-items');
            itemsList.innerHTML = '';
            
            items.forEach(item => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between';
                li.innerHTML = `
                    <div>
                        ${item.product_name} 
                        <small class="text-muted">× ${item.quantity}</small>
                    </div>
                    <span>${item.price * item.quantity} ج.س</span>
                `;
                itemsList.appendChild(li);
            });
            
            document.getElementById('order-details').style.display = 'block';
        } else {
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: data.error || 'لم يتم العثور على الطلب'
            });
        }
    });
});
</script>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>