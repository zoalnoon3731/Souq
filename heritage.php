<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/db.php';

$page_title = 'التراث السوداني';
ob_start();
?>

<?php include '../inc/header.php'; ?>

<main class="container py-5">
    <section class="text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">التراث الحرفي السوداني</h1>
        <p class="lead text-muted">رحلة في أعماق التاريخ والفنون التقليدية التي تشكل هويتنا الثقافية</p>
    </section>
    
    <div class="row g-5">
        <div class="col-lg-8">
            <article class="heritage-article">
                <h2 class="mb-4">الفخار السوداني: إرث من الطين والنار</h2>
                
                <div class="heritage-image-container mb-4">
                    <img src="/Souq/public/css/images/fhf.jpg" class="img-fluid heritage-main-image rounded" alt="الفخار السوداني">
                </div>
                
                <p class="lead">
                    تمتد صناعة الفخار في السودان إلى آلاف السنين، حيث تشهد الآثار التاريخية 
                    على براعة السودانيين في تشكيل الطين وتحويله إلى تحف فنية وأدوات يومية.
                </p>
                
                <p>
                    تتميز مناطق شمال السودان بصناعة الفخار التقليدي، خاصة في منطقة مروي 
                    التاريخية. يستخدم الحرفيون تقنيات يدوية قديمة في تشكيل الأواني الفخارية 
                    التي تتنوع بين الجرار الكبيرة لحفظ المياه والأواني المنزلية والأباريق 
                    المزخرفة بزخارف هندسية مميزة.
                </p>
                
                <div class="row g-3 my-4">
                    <div class="col-md-6 heritage-thumbnail">
                        <img src="/Souq/public/css/images/f.jpg" class="img-fluid rounded" alt="الفخار السوداني">
                    </div>
                    <div class="col-md-6 heritage-thumbnail">
                        <img src="/Souq/public/css/images/pf.jpg" class="img-fluid rounded" alt="الفخار السوداني">
                    </div>
                </div>
                
                <h3 class="mt-5 mb-3">مراحل صناعة الفخار</h3>
                <ol class="heritage-steps">
                    <li>
                        <strong>جمع الطين:</strong> يتم جمع الطين من مناطق خاصة معروفة 
                        بنقاوته وملاءمته للصناعة
                    </li>
                    <li>
                        <strong>تنقية الطين:</strong> يخلط الطين بالماء وينقى من الشوائب
                    </li>
                    <li>
                        <strong>تشكيل المنتج:</strong> يستخدم الحرفي الدولاب اليدوي أو 
                        التشكيل اليدوي المباشر
                    </li>
                    <li>
                        <strong>التجفيف:</strong> يجفف المنتج في الظل لعدة أيام
                    </li>
                    <li>
                        <strong>الحرق:</strong> يوضع المنتج في أفران تقليدية تحت درجة حرارة عالية
                    </li>
                    <li>
                        <strong>التزيين:</strong> يزين المنتج بزخارف تقليدية باستخدام أصباغ طبيعية
                    </li>
                </ol>
            </article>
            
            <article class="heritage-article mt-5">
                <h2 class="mb-4">المنتجات الجلدية: فن دباغة الجلود</h2>
                
                <div class="heritage-image-container mb-4">
                    <img src="/Souq/public/css/images/jj.jpg" class="img-fluid heritage-main-image rounded" alt="المنتجات الجلدية">
                </div>
                
                <p>
                    تشتهر السودان بصناعة المنتجات الجلدية الفاخرة التي تعتمد على دباغة الجلود 
                    بطرق تقليدية مستخلصة من النباتات المحلية. توارثت الأجيال هذه الحرفة التي 
                    تزين اليوم الأسواق بمنتجاتها المتنوعة من الحقائب والأحذية والمفروشات.
                </p>
            </article>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">أنواع الحرف التقليدية</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action active">
                        <i class="fas fa-hand-holding-water me-2"></i> صناعة الفخار
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-cut me-2"></i> المنتجات الجلدية
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-basket-shopping me-2"></i> صناعة السلال
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-tshirt me-2"></i> المنسوجات التقليدية
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-tree me-2"></i> النحت على الخشب
                    </a>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">أهم المناطق الحرفية</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <h6>شمال السودان</h6>
                            <p class="mb-0">مراكز الفخار التقليدي في مروي ودنقلا</p>
                        </li>
                        <li class="list-group-item">
                            <h6>غرب السودان</h6>
                            <p class="mb-0">صناعة السلال والخوص في دارفور</p>
                        </li>
                        <li class="list-group-item">
                            <h6>وسط السودان</h6>
                            <p class="mb-0">دباغة الجلود في الخرطوم وأم درمان</p>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">فيديو توثيقي</h5>
                </div>
                <div class="card-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" 
                                title="التراث السوداني" 
                                allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    /* أنماط CSS جديدة لتوحيد أحجام الصور */
    .heritage-image-container {
        height: 400px;
        overflow: hidden;
        position: relative;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .heritage-main-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .heritage-image-container:hover .heritage-main-image {
        transform: scale(1.05);
    }
    
    .heritage-thumbnail {
        height: 200px;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .heritage-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .heritage-thumbnail:hover img {
        transform: scale(1.1);
    }
    
    @media (max-width: 768px) {
        .heritage-image-container {
            height: 300px;
        }
        
        .heritage-thumbnail {
            height: 150px;
        }
    }
</style>

<?php include '../inc/footer.php'; ?>
<?php ob_end_flush(); ?>