<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سوق الصنائع | الرئيسية</title>
    
    <!-- CSS مضمن -->
    <style>
    /* الأساسيات */
    :root {
        --primary: #8e44ad;
        --primary-dark: #6c3483;
        --secondary: #3498db;
        --dark: #2c3e50;
        --light: #ecf0f1;
        --light-gray: #f5f5f5;
        --gray: #ddd;
        --dark-gray: #777;
        --success: #27ae60;
        --danger: #e74c3c;
        --warning: #f39c12;
        --gold: #ffd700;
        --nav-bg: linear-gradient(rgba(142, 68, 173, 0.9), rgba(108, 52, 131, 0.9));
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: var(--dark);
        background-color: #f9f9f9;
        direction: rtl;
        text-align: right;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }

    /* الهيدر */
    header {
        background-color: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 1rem 0;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary);
    }

    .logo a {
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* خلفية جديدة لقائمة التنقل */
    nav {
        background: var(--nav-bg), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%238e44ad" opacity="0.2"/><path d="M0 0 L100 100 M100 0 L0 100" stroke="white" stroke-width="1" stroke-opacity="0.1"/></svg>');
        background-size: cover;
        padding: 0.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    nav ul {
        display: flex;
        list-style: none;
    }

    nav ul li a {
        text-decoration: none;
        color: white; /* تغيير لون النص إلى الأبيض */
        padding: 0.5rem 1.5rem;
        display: block;
        transition: all 0.3s ease;
        font-weight: 500;
        border-radius: 5px;
        margin: 0 3px;
        position: relative;
        overflow: hidden;
    }

    nav ul li a:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-3px);
    }

    nav ul li a::before {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 0;
        height: 3px;
        background-color: white;
        transition: width 0.3s ease;
    }

    nav ul li a:hover::before {
        width: 100%;
    }

    /* الصفحة الرئيسية */
    .hero {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%236c3483" opacity="0.6"/><path d="M0 0 L100 100 M100 0 L0 100" stroke="white" stroke-width="1" stroke-opacity="0.1"/></svg>');
        height: 60vh;
        display: flex;
        align-items: center;
        color: white;
        text-align: center;
        margin-bottom: 3rem;
        background-size: cover;
        border-radius: 10px;
    }

    .hero-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }

    .hero h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    .hero p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        text-shadow: 0 1px 3px rgba(0,0,0,0.5);
    }

    /* الأقسام */
    section {
        padding: 4rem 0;
    }

    section h2 {
        text-align: center;
        margin-bottom: 2rem;
        color: var(--dark);
        font-size: 2rem;
        position: relative;
        padding-bottom: 15px;
    }

    section h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--primary);
    }

    /* شبكة الحرف والصناع */
    .crafts-grid, .artisans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 1.5rem;
    }

    .craft-card, .artisan-card {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(123, 155, 28, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .craft-card:hover, .artisan-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    .craft-image {
        height: 200px;
        background-color: var(--light-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark-gray);
        font-weight: bold;
        overflow: hidden;
    }

    .craft-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .craft-card:hover .craft-image img {
        transform: scale(1.1);
    }

    .artisan-card .artisan-image {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .artisan-card .artisan-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        transition: transform 0.5s ease;
    }

    .artisan-card:hover .artisan-image img {
        transform: scale(1.05);
    }

    .craft-card h3, .artisan-card h3 {
        padding: 1rem 1rem 0.5rem;
        color: var(--dark);
    }

    .craft-card p, .artisan-card p {
        padding: 0 1rem;
        color: var(--dark-gray);
        min-height: 60px;
    }

    .craft-card .btn, .artisan-card .btn {
        margin: 1rem;
        display: block;
        text-align: center;
    }

    .rating {
        padding: 0 1rem 1rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .rating i {
        color: var(--gold);
    }

    .rating span {
        font-weight: bold;
        margin-right: 5px;
    }

    /* أزرار */
    .btn {
        display: inline-block;
        background-color: var(--primary);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-align: center;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 0;
        height: 100%;
        background-color: var(--primary-dark);
        transition: width 0.3s ease;
        z-index: -1;
    }

    .btn:hover::before {
        width: 100%;
    }

    .btn:hover {
        background-color: var(--primary-dark);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn.small {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .btn.outline {
        background: transparent;
        border: 2px solid white;
        color: white;
    }

    .btn.outline:hover {
        background: white;
        color: var(--primary);
    }

    /* قسم التراث */
    .heritage-section {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.9)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%232c3e50" opacity="0.8"/><path d="M0 0 L100 100 M100 0 L0 100" stroke="white" stroke-width="1" stroke-opacity="0.1"/></svg>');
        color: white;
        text-align: center;
        padding: 5rem 0;
        margin-top: 3rem;
        border-radius: 10px;
        background-size: cover;
    }

    .heritage-content {
        max-width: 800px;
        margin: 0 auto;
    }

    .heritage-content h2 {
        color: white;
        font-size: 2.2rem;
    }

    .heritage-content p {
        font-size: 1.1rem;
        margin: 1rem 0 2rem;
    }

    /* الفوتر - خلفية جديدة */
    footer {
        background: linear-gradient(rgba(44, 62, 80, 0.95), rgba(26, 37, 48, 0.95)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%232c3e50" opacity="0.7"/><path d="M0 0 L100 100 M100 0 L0 100" stroke="white" stroke-width="1" stroke-opacity="0.1"/></svg>');
        color: white;
        padding: 3rem 0 0;
        margin-top: 4rem;
        background-size: cover;
        border-top: 5px solid var(--primary);
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .footer-section h3 {
        margin-bottom: 1rem;
        font-size: 1.3rem;
        position: relative;
        padding-bottom: 10px;
        color: white;
    }

    .footer-section h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 50px;
        height: 2px;
        background: var(--primary);
    }

    .footer-section p, .footer-section ul {
        margin-bottom: 1rem;
        color: var(--light);
    }

    .footer-section ul {
        list-style: none;
    }

    .footer-section ul li {
        margin-bottom: 0.5rem;
    }

    .footer-section ul li a {
        color: var(--light);
        text-decoration: none;
        transition: color 0.3s;
        position: relative;
        padding: 0.2rem 0;
    }

    .footer-section ul li a::before {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 0;
        height: 1px;
        background-color: var(--primary);
        transition: width 0.3s ease;
    }

    .footer-section ul li a:hover {
        color: var(--primary);
    }

    .footer-section ul li a:hover::before {
        width: 100%;
    }

    .copyright {
        text-align: center;
        padding: 1.5rem 0;
        border-top: 1px solid rgba(255,255,255,0.1);
        color: var(--light);
        font-size: 0.9rem;
        background-color: rgba(0,0,0,0.2);
    }

    /* تصميم متجاوب */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 1rem;
        }
        
        nav ul {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        nav ul li a {
            margin: 0.2rem;
            padding: 0.5rem 1rem;
        }
        
        .hero h1 {
            font-size: 2rem;
        }
        
        .hero p {
            font-size: 1rem;
        }
        
        section {
            padding: 2rem 0;
        }
        
        section h2 {
            font-size: 1.8rem;
        }
    }
    </style>
    
    <!-- Font Awesome من CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-hands"></i>
                    سوق الصنائع
                </a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="products.php"><i class="fas fa-gift"></i> المنتجات</a></li>
                    <li><a href="craftsman_profile.php"><i class="fas fa-user-cog"></i> الحرفيون</a></li>
                    <li><a href="register.php"><i class="fas fa-user-plus"></i> تسجيل حرفي</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
        <section class="hero">
            <div class="hero-content">
                <h1>سوق الصنائع - تراث سوداني بأيدٍ حرفية</h1>
                <p>اكتشف أجمل الحرف اليدوية السودانية واشتري مباشرة من الحرفيين</p>
                <a href="products.php" class="btn">تصفح المنتجات</a>
            </div>
        </section>

        <section class="featured-crafts">
            <h2>حرف مميزة</h2>
            <div class="crafts-grid">
                <div class="craft-card">
                    <div class="craft-image">
                    <img src="http://localhost/Souq/public/css/images/fh.jpg" class="img-fluid rounded" alt="الفخار السوداني">
                    </div>
                    <h3>الفخار</h3>
                    <p>صناعة تقليدية تميزت بها مناطق السودان المختلفة</p>
                    <a href="products.php?category=pottery" class="btn small">استكشاف</a>
                </div>
                <div class="craft-card">
                    <div class="craft-image">
                    <img src="http://localhost/Souq/public/css/images/mr.webp" class="img-fluid rounded" alt="المراكيب الجلديةل">
                    </div>
                    <h3>المراكيب الجلدية</h3>
                    <p>منتجات جلدية يدوية الصنع</p>
                    <a href="products.php?category=leather" class="btn small">استكشاف</a>
                </div>
                <div class="craft-card">
                    <div class="craft-image">
                    <img src="http://localhost/Souq/public/css/images/mo.jpg" class="img-fluid rounded" alt="صناعة السلال">
                    </div>
                    <h3>صناعة السلال</h3>
                    <p>سلال من الخوص والنخيل</p>
                    <a href="products.php?category=basketry" class="btn small">استكشاف</a>
                </div>
            </div>
        </section>

        <section class="featured-artisans">
            <h2>حرفيون متميزون</h2>
            <div class="artisans-grid">
                <div class="artisan-card">
                    <div class="artisan-image">
                        <img src="http://localhost/Souq/public/css/images/pf2.jpg" alt="محمد أحمد - حرفي فخار">
                    </div>
                    <h3>محمد أحمد</h3>
                    <p>فخار</p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span>4.5</span>
                    </div>
                    <a href="craftsman_profile.php?id=1" class="btn small">زيارة المتجر</a>
                </div>
                <div class="artisan-card">
                    <div class="artisan-image">
                        <img src="http://localhost/Souq/public/css/images/fff.jpg" alt="فاطمة عمر - حرفية منتجات جلدية">
                    </div>
                    <h3>فاطمة عمر</h3>
                    <p>منتجات جلدية</p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span>5.0</span>
                    </div>
                    <a href="craftsman_profile.php?id=2" class="btn small">زيارة المتجر</a>
                </div>
                <div class="artisan-card">
                    <div class="artisan-image">
                        <img src="http://localhost/Souq/public/css/images/ph.jpg" alt="علوية أحمد">
                    </div>
                    <h3>علوية أحمد</h3>
                    <p>سلال</p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <span>4.0</span>
                    </div>
                    <a href="craftsman_profile.php?id=3" class="btn small">زيارة المتجر</a>
                </div>
            </div>
        </section>

        <section class="heritage-section">
            <div class="heritage-content">
                <h2>اكتشف التراث السوداني</h2>
                <p>تعرف على الحرف اليدوية التقليدية التي تمثل هوية وثقافة السودان</p>
                <a href="heritage.php" class="btn outline">استكشف التراث</a>
            </div>
        </section>
    </main>
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>عن سوق الصنائع</h3>
                    <p>منصة سودانية تهدف إلى الحفاظ على التراث الحرفي ونشره عالمياً ودعم الحرفيين المحليين.</p>
                </div>
                <div class="footer-section">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="products.php">المنتجات</a></li>
                        <li><a href="craftsman_profile.php">الحرفيون</a></li>
                        <li><a href="register.php">تسجيل حرفي</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>تواصل معنا</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-phone"></i> +249 123 456 789</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@souq.com</a></li>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> الخرطوم، السودان</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>جميع الحقوق محفوظة &copy; 2023 سوق الصنائع</p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript مضمن -->
    <script>
    // وظائف التنقل
    document.addEventListener('DOMContentLoaded', function() {
        // إضافة تأثير التنقل
        const navLinks = document.querySelectorAll('nav ul li a');
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
            });
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // إضافة تأثير للأزرار
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
        
        // وظيفة البحث (سيتم تطويرها لاحقاً)
        const searchForm = document.getElementById('search-form');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const searchTerm = document.getElementById('search-input').value;
                if (searchTerm.trim() !== '') {
                    alert('سيتم تنفيذ البحث عن: ' + searchTerm);
                    // window.location.href = `products.php?search=${encodeURIComponent(searchTerm)}`;
                }
            });
        }
    });
    </script>
</body>
</html>