<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// معالجة إضافة المنتج للسلة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    
    // استرجاع بيانات المنتج الحقيقية من قاعدة البيانات
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'quantity' => 1,
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'craftsman' => $product['craftsman']
            ];
        }
        
        // إعادة توجيه لمنع إعادة إرسال النموذج
        header("Location: products.php?added=1");
        exit();
    }
}

// بناء استعلام المنتجات مع الفلاتر
$category = isset($_GET['category']) ? $_GET['category'] : null;
$where = [];
$params = [];

if ($category) {
    $where[] = "category = ?";
    $params[] = $category;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// جلب المنتجات من قاعدة البيانات (10 منتجات للصفحة)
$perPage = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// استعلام أكثر أماناً
$stmt = $pdo->prepare("SELECT * FROM products $whereClause ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
if ($category) {
    $stmt->bindValue(1, $category);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// حساب العدد الكلي للمنتجات
$totalQuery = "SELECT COUNT(*) FROM products $whereClause";
$stmt = $pdo->prepare($totalQuery);
if ($category) {
    $stmt->bindValue(1, $category);
}
$stmt->execute();
$totalProducts = $stmt->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

$page_title = 'المنتجات';
ob_start();
?>


<?php include '../inc/header.php'; ?>

<style>
/* أنماط جديدة للتصميم الحديث */
:root {
    --primary: #4361ee;
    --secondary: #3f37c9;
    --light: #f8f9fa;
    --dark: #212529;
    --success: #4cc9f0;
    --warning: #f72585;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.product-card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    background: white;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.product-image {
    height: 220px;
    overflow: hidden;
    position: relative;
    background-color: #f8f9fa; /* خلفية إذا لم توجد صورة */
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--warning);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.product-body {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-title {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 8px;
    color: var(--dark);
}

.product-craftsman {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 10px;
}

.product-description {
    color: #495057;
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 15px;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}

.price-rating-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}

.product-price {
    font-weight: 700;
    font-size: 1.25rem;
    color: var(--primary);
}

.rating {
    display: flex;
    align-items: center;
}

.rating-stars {
    color: #ffc107;
    margin-right: 5px;
}

.rating-count {
    font-size: 0.85rem;
    color: #6c757d;
}

.product-footer {
    padding: 0 20px 20px;
}

.add-to-cart-btn {
    background: var(--primary);
    border: none;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.add-to-cart-btn:hover {
    background: var(--secondary);
    transform: translateY(-2px);
}

.add-to-cart-btn i {
    margin-left: 8px;
}

.filter-bar {
    background: white;
    border-radius: 12px;
    padding: 15px 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.sidebar-card {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    border: none;
}

.sidebar-card .card-header {
    border-radius: 0 !important;
}

.category-list .list-group-item {
    border: none;
    padding: 12px 20px;
    transition: all 0.2s;
}

.category-list .list-group-item:hover {
    background: #f1f3ff;
    padding-left: 25px;
}

.category-list .list-group-item a {
    text-decoration: none;
    color: var(--dark);
    display: block;
    width: 100%;
}

.pagination .page-item .page-link {
    border-radius: 8px;
    margin: 0 5px;
    border: none;
    color: var(--primary);
}

.pagination .page-item.active .page-link {
    background: var(--primary);
    border-color: var(--primary);
}

.page-title {
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 15px;
}

.page-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 70px;
    height: 4px;
    background: var(--primary);
    border-radius: 10px;
}

@media (max-width: 768px) {
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
    
    .filter-bar {
        flex-direction: column;
        gap: 15px;
    }
    
    .filter-bar .input-group {
        width: 100% !important;
    }
}

.empty-state {
    text-align: center;
    padding: 50px 20px;
    grid-column: 1 / -1;
}

.empty-state i {
    font-size: 5rem;
    color: #dee2e6;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #6c757d;
    margin-bottom: 15px;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 25px;
}
</style>

<main class="container py-4">
    <h1 class="page-title">جميع المنتجات</h1>
    
    <!-- رسالة تأكيد الإضافة للسلة -->
    <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        تمت إضافة المنتج إلى سلة التسوق بنجاح!
        <a href="cart.php" class="btn btn-sm btn-outline-success ms-3">عرض السلة</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-lg-3">
            <!-- قسم التصنيفات -->
            <div class="card sidebar-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">التصنيفات</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group category-list">
                        <li class="list-group-item">
                            <a href="products.php?category=pottery">الفخاريات</a>
                        </li>
                        <li class="list-group-item">
                            <a href="products.php?category=leather">المنتجات الجلدية</a>
                        </li>
                        <li class="list-group-item">
                            <a href="products.php?category=basketry">السلال والخوص</a>
                        </li>
                        <li class="list-group-item">
                            <a href="products.php?category=textiles">المنسوجات</a>
                        </li>
                        <li class="list-group-item">
                            <a href="products.php?category=wood">المنتجات الخشبية</a>
                        </li>
                        <li class="list-group-item">
                            <a href="products.php?category=metal">المنتجات المعدنية</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- قسم التصفية -->
            <div class="card sidebar-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">التصفية</h5>
                </div>
                <div class="card-body">
                    <h6>السعر</h6>
                    <div class="mb-3">
                        <input type="range" class="form-range" min="0" max="1000" step="50">
                        <div class="d-flex justify-content-between">
                            <span>0 ج.س</span>
                            <span>1000 ج.س</span>
                        </div>
                    </div>
                    
                    <h6>التقييم</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="rating5">
                        <label class="form-check-label" for="rating5">
                            <span class="rating-stars">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </span>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="rating4">
                        <label class="form-check-label" for="rating4">
                            <span class="rating-stars">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="far fa-star text-warning"></i>
                            </span>
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="rating3">
                        <label class="form-check-label" for="rating3">
                            <span class="rating-stars">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="far fa-star text-warning"></i>
                                <i class="far fa-star text-warning"></i>
                            </span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- المنتجات المميزة -->
            <div class="card sidebar-card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">الأكثر مبيعاً</h5>
                </div>
                <div class="card-body">
                    <?php 
                    // استعلام أكثر أماناً للمنتجات المميزة
                    $featured = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (!empty($featured)):
                        foreach ($featured as $product): 
                    ?>
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <?php if (!empty($product['image'])): ?>
                            <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" width="60" height="60" class="rounded">
                            <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0"><?= $product['name'] ?></h6>
                            <div class="rating small">
                                <span class="rating-stars">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </span>
                                <span class="rating-count ms-1">(<?= $product['rating_count'] ?>)</span>
                            </div>
                            <div class="text-primary fw-bold"><?= $product['price'] ?> ج.س</div>
                        </div>
                    </div>
                    <?php 
                        endforeach;
                    else: 
                    ?>
                    <div class="text-center py-3">
                        <p class="text-muted">لا توجد منتجات مميزة حالياً</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-9">
            <!-- شريط البحث والترتيب -->
            <div class="filter-bar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <span class="me-2">ترتيب حسب:</span>
                    <select class="form-select form-select-sm w-auto">
                        <option>الأحدث</option>
                        <option>الأعلى تقييماً</option>
                        <option>الأقل سعراً</option>
                        <option>الأعلى سعراً</option>
                    </select>
                </div>
                
                <div class="d-flex align-items-center">
                    <span class="me-2">عرض:</span>
                    <select class="form-select form-select-sm w-auto">
                        <option>10 منتجات</option>
                        <option>20 منتج</option>
                        <option>30 منتج</option>
                        <option>الكل</option>
                    </select>
                </div>
                
                <div class="input-group w-50">
                    <input type="text" class="form-control" placeholder="ابحث عن منتج...">
                    <button class="btn btn-primary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <!-- قائمة المنتجات -->
            <div class="product-grid">
                <?php 
                // جلب المنتجات من قاعدة البيانات (10 منتجات للصفحة)
                $perPage = 10;
                $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
                $offset = ($page - 1) * $perPage;
                
                // استعلام أكثر أماناً
                $stmt = $pdo->prepare("SELECT * FROM products LIMIT :limit OFFSET :offset");
                $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
                $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
                $stmt->execute();
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // حساب العدد الكلي للمنتجات
                $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
                $totalPages = ceil($totalProducts / $perPage);
                
                if (!empty($products)):
                    foreach ($products as $product):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= SITE_URL . '/' . $product['image'] ?>" alt="<?= $product['name'] ?>">
                        <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center w-100 h-100">
                            <i class="fas fa-image fa-3x text-muted"></i>
                        </div>
                        <?php endif; ?>
                        <span class="product-badge">جديد</span>
                    </div>
                    <div class="product-body">
                        <h5 class="product-title"><?= $product['name'] ?></h5>
                        <div class="product-craftsman"><?= $product['craftsman'] ?? 'حرفي سوداني' ?></div>
                        <p class="product-description"><?= $product['description'] ?></p>
                        <div class="price-rating-container">
                            <div class="product-price"><?= $product['price'] ?> ج.س</div>
                            <div class="rating">
                                <span class="rating-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </span>
                                <span class="rating-count">(<?= $product['rating_count'] ?>)</span>
                            </div>
                        </div>
                    </div>
                    <div class="product-footer">
                        <form method="post" action="products.php">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                <i class="fas fa-shopping-cart"></i> إضافة للسلة
                            </button>
                        </form>
                    </div>
                </div>
                <?php 
                    endforeach;
                else:
                ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>لا توجد منتجات متاحة حالياً</h3>
                    <p>لم يتم إضافة أي منتجات بعد. يرجى العودة لاحقاً.</p>
                    <a href="index.php" class="btn btn-primary">العودة للصفحة الرئيسية</a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- الترقيم -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="products.php?page=<?= $page-1 ?>" tabindex="-1">السابق</a>
                    </li>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="products.php?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="products.php?page=<?= $page+1 ?>">التالي</a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>