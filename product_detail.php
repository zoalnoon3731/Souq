<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$product_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit();
}

// جلب المنتجات المشابهة
$related_stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$related_stmt->execute([$product['category'], $product_id]);
$related_products = $related_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $product['name'];
ob_start();
?>

<?php include '../inc/header.php'; ?>

<style>
/* أنماط صفحة تفاصيل المنتج */
.product-detail-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.product-gallery {
    position: relative;
}

.main-image {
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 15px;
}

.thumbnails {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
}

.thumbnail {
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.thumbnail.active {
    border-color: var(--primary);
}

.product-info {
    padding: 20px;
}

.product-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.product-craftsman {
    color: #6c757d;
    font-size: 1.1rem;
    margin-bottom: 15px;
}

.product-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 20px;
}

.product-description {
    color: #495057;
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 25px;
}

.rating-section {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.rating-stars {
    color: #ffc107;
    font-size: 1.2rem;
    margin-right: 10px;
}

.rating-count {
    font-size: 1rem;
    color: #6c757d;
}

.add-to-cart-section {
    margin-bottom: 30px;
}

.quantity-selector {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.quantity-label {
    margin-right: 15px;
    font-weight: 500;
}

.quantity-input {
    width: 80px;
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ced4da;
}

.related-products {
    margin-top: 50px;
}

.related-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 15px;
}

.related-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: var(--primary);
    border-radius: 10px;
}

@media (max-width: 992px) {
    .product-detail-container {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="container py-5">
    <div class="product-detail-container">
        <div class="product-gallery">
            <div class="main-image">
                <?php if (!empty($product['image'])): ?>
                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="img-fluid">
                <?php else: ?>
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="fas fa-image fa-5x text-muted"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="thumbnails">
                <!-- يمكن إضافة صور مصغرة هنا -->
            </div>
        </div>
        
        <div class="product-info">
            <h1 class="product-title"><?= $product['name'] ?></h1>
            <div class="product-craftsman">حرفي: <?= $product['craftsman'] ?></div>
            <div class="product-price"><?= $product['price'] ?> ج.س</div>
            
            <div class="rating-section">
                <div class="rating-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <div class="rating-count">(<?= $product['rating_count'] ?> تقييم)</div>
            </div>
            
            <p class="product-description"><?= $product['description'] ?></p>
            
            <div class="add-to-cart-section">
                <form method="post" action="products.php">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    
                    <div class="quantity-selector">
                        <span class="quantity-label">الكمية:</span>
                        <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                    </div>
                    
                    <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                        <i class="fas fa-shopping-cart"></i> إضافة إلى السلة
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <?php if (!empty($related_products)): ?>
    <div class="related-products">
        <h2 class="related-title">منتجات مشابهة</h2>
        <div class="product-grid">
            <?php foreach ($related_products as $related): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if (!empty($related['image'])): ?>
                    <img src="<?= $related['image'] ?>" alt="<?= $related['name'] ?>">
                    <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center w-100 h-100">
                        <i class="fas fa-image fa-3x text-muted"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="product-body">
                    <h5 class="product-title"><?= $related['name'] ?></h5>
                    <div class="product-craftsman"><?= $related['craftsman'] ?></div>
                    <p class="product-description"><?= $related['description'] ?></p>
                    <div class="price-rating-container">
                        <div class="product-price"><?= $related['price'] ?> ج.س</div>
                        <div class="rating">
                            <span class="rating-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </span>
                            <span class="rating-count">(<?= $related['rating_count'] ?>)</span>
                        </div>
                    </div>
                </div>
                <div class="product-footer">
                    <form method="post" action="products.php">
                        <input type="hidden" name="product_id" value="<?= $related['id'] ?>">
                        <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                            <i class="fas fa-shopping-cart"></i> إضافة للسلة
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>