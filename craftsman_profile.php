<?php
// التحقق من أن الملف يُطلب مباشرة وليس عبر include
define('DIRECT_ACCESS', true);

// المسار الصحيح لملف config.php بناءً على هيكل مجلداتك
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';

// جلب جميع الحرفين من قاعدة البيانات
$craftsmen = array();
$error_message = "";

// استعلام بسيط ومباشر
try {
    $stmt = $pdo->query("
        SELECT p.*, u.name, u.email 
        FROM artisan_profiles p 
        LEFT JOIN users u ON p.user_id = u.id 
        ORDER BY p.id DESC
    ");
    $craftsmen = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("خطأ في قاعدة البيانات: " . $e->getMessage());
    $error_message = "حدث خطأ في الخادم. يرجى المحاولة لاحقاً.";
}

// تعيين عنوان الصفحة
$page_title = 'الحرفيين - سوق الصنائع';

// تضمين الهيدر
require_once __DIR__ . '/../inc/header.php';
?>

<style>
    body {
        background: #f8f9fa;
        font-family: 'Tajawal', sans-serif;
        padding-top: 0;
    }
    
    .main-content {
        padding: 20px;
        min-height: calc(100vh - 200px);
    }
    
    .header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: center;
    }
    
    .craftsman-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .craftsman-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    
    .craftsman-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    
    .profile-img-container {
        text-align: center;
        margin-bottom: 15px;
    }
    
    .profile-img {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary);
    }
    
    .craftsman-info {
        flex-grow: 1;
    }
    
    .craftsman-name {
        color: var(--primary-dark);
        font-weight: bold;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .craftsman-details {
        margin-bottom: 15px;
    }
    
    .craftsman-details p {
        margin-bottom: 5px;
        font-size: 0.9rem;
    }
    
    .craftsman-bio {
        color: var(--dark-gray);
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: auto;
    }
    
    .no-craftsmen {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
    }
    
    /* نمط لعرض التفاصيل */
    .craftsman-detail-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease;
        padding: 20px;
    }
    
    .craftsman-detail-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    .craftsman-detail-container {
        background: white;
        border-radius: 15px;
        width: 90%;
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 30px;
        position: relative;
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }
    
    .craftsman-detail-overlay.active .craftsman-detail-container {
        transform: scale(1);
    }
    
    .close-detail {
        position: absolute;
        top: 15px;
        left: 15px;
        font-size: 24px;
        cursor: pointer;
        color: var(--dark-gray);
        z-index: 10;
    }
    
    .close-detail:hover {
        color: var(--danger);
    }
    
    .detail-header {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        flex-direction: column;
        text-align: center;
    }
    
    .detail-profile-img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--primary);
        margin-bottom: 20px;
    }
    
    .detail-name {
        color: var(--primary-dark);
        font-size: 28px;
        margin-bottom: 10px;
    }
    
    .detail-specialization {
        color: var(--primary);
        font-size: 18px;
        margin-bottom: 15px;
    }
    
    .detail-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .detail-section {
        margin-bottom: 20px;
    }
    
    .detail-section h4 {
        color: var(--primary-dark);
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 2px solid var(--light-gray);
    }
    
    .detail-contact {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    
    .contact-btn {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-weight: bold;
    }
    
    .whatsapp-btn {
        background-color: #25D366;
    }
    
    .whatsapp-btn:hover {
        background-color: #128C7E;
        color: white;
    }
    
    .call-btn {
        background-color: var(--primary);
    }
    
    .call-btn:hover {
        background-color: var(--primary-dark);
        color: white;
    }
    
    /* معرض الأعمال */
    .gallery-section {
        margin-top: 30px;
        border-top: 2px solid var(--light-gray);
        padding-top: 20px;
    }
    
    .gallery-title {
        color: var(--primary-dark);
        text-align: center;
        margin-bottom: 20px;
        font-size: 22px;
    }
    
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        margin-top: 15px;
    }
    
    .gallery-item {
        border-radius: 8px;
        overflow: hidden;
        height: 150px;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .gallery-item:hover {
        transform: scale(1.05);
    }
    
    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .no-gallery {
        text-align: center;
        color: var(--dark-gray);
        padding: 20px;
        font-style: italic;
    }
    
    @media (max-width: 768px) {
        .craftsman-grid {
            grid-template-columns: 1fr;
        }
        
        .main-content {
            padding: 15px;
        }
        
        .detail-content {
            grid-template-columns: 1fr;
        }
        
        .craftsman-detail-container {
            padding: 20px;
        }
        
        .detail-profile-img {
            width: 120px;
            height: 120px;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        }
        
        .gallery-item {
            height: 100px;
        }
    }
</style>

<div class="main-content">
    <div class="container">
        <!-- قسم العنوان -->
        <div class="header">
            <h1>الحرفيين المبدعين</h1>
            <p>استعرض الملفات الشخصية لأفضل الحرفيين في سوق الصنائع</p>
        </div>

        <!-- عرض الحرفيين -->
        <div class="craftsman-grid">
            <?php if (!empty($craftsmen)): ?>
                <?php foreach ($craftsmen as $craftsman): ?>
                    <div class="craftsman-card" data-craftsman-id="<?php echo $craftsman['id']; ?>">
                        <div class="profile-img-container">
                            <?php
                            $profileImage = !empty($craftsman['profile_image']) ? getImageUrl($craftsman['profile_image'], 'profile') : SITE_URL . '/public/images/default-profile.jpg';
                            ?>
                            <img src="<?php echo $profileImage; ?>" 
                                 class="profile-img" 
                                 alt="صورة <?php echo htmlspecialchars($craftsman['name'] ?? 'حرفي'); ?>"
                                 onerror="this.src='<?php echo SITE_URL; ?>/public/images/default-profile.jpg'">
                        </div>
                        
                        <div class="craftsman-info">
                            <h4 class="craftsman-name"><?php echo htmlspecialchars($craftsman['name'] ?? 'حرفي'); ?></h4>
                            
                            <div class="craftsman-details">
                                <?php if (!empty($craftsman['specialization'])): ?>
                                    <p class="text-primary">
                                        <i class="fas fa-tools"></i>
                                        <?php echo htmlspecialchars($craftsman['specialization']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($craftsman['experience_years'])): ?>
                                    <p>
                                        <i class="fas fa-briefcase"></i>
                                        <?php echo htmlspecialchars($craftsman['experience_years']); ?> سنة خبرة
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($craftsman['bio'])): ?>
                                    <p class="craftsman-bio">
                                        <?php echo shortenText($craftsman['bio'], 80); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="action-buttons">
                                <button class="btn btn-primary btn-sm view-detail-btn">
                                    <i class="fas fa-eye"></i> عرض الملف
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-craftsmen">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                        <h4>لا يوجد حرفيين مسجلين حالياً</h4>
                        <p>سيتم إضافة الحرفيين قريباً</p>
                        <?php if (!empty($error_message)): ?>
                            <p class="text-danger"><?php echo $error_message; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- نافذة عرض التفاصيل -->
<div class="craftsman-detail-overlay" id="detailOverlay">
    <div class="craftsman-detail-container">
        <span class="close-detail" id="closeDetail">&times;</span>
        <div id="craftsmanDetailContent">
            <!-- سيتم ملء المحتوى هنا بواسطة JavaScript -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('detailOverlay');
    const closeBtn = document.getElementById('closeDetail');
    const contentContainer = document.getElementById('craftsmanDetailContent');
    
    // بيانات الحرفيين من PHP إلى JavaScript
    const craftsmenData = <?php echo json_encode($craftsmen); ?>;
    
    // إضافة حدث النقر لكل بطاقة حرفي
    document.querySelectorAll('.craftsman-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.closest('.view-detail-btn')) {
                const craftsmanId = this.getAttribute('data-craftsman-id');
                showCraftsmanDetail(craftsmanId);
            }
        });
    });
    
    // إغلاق نافذة التفاصيل
    closeBtn.addEventListener('click', function() {
        overlay.classList.remove('active');
    });
    
    // إغلاق النافذة عند النقر خارج المحتوى
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.classList.remove('active');
        }
    });
    
    // وظيفة لعرض تفاصيل الحرفي
    function showCraftsmanDetail(craftsmanId) {
        const craftsman = craftsmenData.find(c => c.id == craftsmanId);
        
        if (!craftsman) return;
        
        // معالجة معرض الأعمال
        let galleryContent = '';
        let hasGalleryImages = false;
        
        // تحقق من وجود معرض أعمال
        if (craftsman.gallery_images && craftsman.gallery_images !== 'null' && craftsman.gallery_images.trim() !== '') {
            console.log('معرض الأعمال موجود:', craftsman.gallery_images);
            
            try {
                // محاولة تحليل JSON إذا كانت الصور مخزنة كمصفوفة JSON
                const galleryImages = JSON.parse(craftsman.gallery_images);
                if (Array.isArray(galleryImages) && galleryImages.length > 0 && galleryImages[0] !== '') {
                    hasGalleryImages = true;
                    const validImages = galleryImages.filter(img => img && img.trim() !== '');
                    
                    if (validImages.length > 0) {
                        galleryContent = `
                            <div class="gallery-section">
                                <h3 class="gallery-title"><i class="fas fa-images"></i> معرض الأعمال</h3>
                                <div class="gallery-grid">
                                    ${validImages.map(image => {
                                        const imageUrl = getImageUrl(image, 'gallery');
                                        console.log('تحميل صورة المعرض:', imageUrl);
                                        return `
                                            <div class="gallery-item">
                                                <img src="${imageUrl}" 
                                                     class="gallery-img" 
                                                     alt="عمل من أعمال ${craftsman.name || 'حرفي'}"
                                                     onerror="console.error('فشل تحميل الصورة:', this.src); this.style.display='none'">
                                            </div>
                                        `;
                                    }).join('')}
                                </div>
                            </div>
                        `;
                    }
                }
            } catch (e) {
                console.log('ليست بصيغة JSON، جرب الفواصل:', e);
                
                // إذا فشل التحليل، قد تكون الصور مخزنة كنص مفصول بفواصل
                const imageNames = craftsman.gallery_images.split(',');
                const validImages = imageNames.filter(img => img && img.trim() !== '');
                
                if (validImages.length > 0) {
                    hasGalleryImages = true;
                    galleryContent = `
                        <div class="gallery-section">
                            <h3 class="gallery-title"><i class="fas fa-images"></i> معرض الأعمال</h3>
                            <div class="gallery-grid">
                                ${validImages.map(image => {
                                    const imageUrl = getImageUrl(image.trim(), 'gallery');
                                    console.log('تحميل صورة المعرض (فواصل):', imageUrl);
                                    return `
                                        <div class="gallery-item">
                                            <img src="${imageUrl}" 
                                                 class="gallery-img" 
                                                 alt="عمل من أعمال ${craftsman.name || 'حرفي'}"
                                                 onerror="console.error('فشل تحميل الصورة:', this.src); this.style.display='none'">
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        </div>
                    `;
                }
            }
        } else {
            console.log('لا يوجد معرض أعمال أو هو فارغ');
        }
        
        // إذا لم يكن هناك معرض أعمال
        if (!hasGalleryImages) {
            galleryContent = `
                <div class="gallery-section">
                    <h3 class="gallery-title"><i class="fas fa-images"></i> معرض الأعمال</h3>
                    <div class="no-gallery">
                        <p>لا توجد أعمال معروضة حالياً</p>
                    </div>
                </div>
            `;
        }
        
        // الحصول على رابط الصورة الشخصية
        const profileImageUrl = craftsman.profile_image && craftsman.profile_image !== 'null' 
            ? getImageUrl(craftsman.profile_image, 'profile') 
            : '<?php echo SITE_URL; ?>/public/images/default-profile.jpg';
        
        console.log('تحميل الصورة الشخصية:', profileImageUrl);
        
        // إنشاء محتوى التفاصيل
        const content = `
            <div class="detail-header">
                <img src="${profileImageUrl}" 
                     class="detail-profile-img" 
                     alt="صورة ${craftsman.name || 'حرفي'}"
                     onerror="this.src='<?php echo SITE_URL; ?>/public/images/default-profile.jpg'">
                
                <h2 class="detail-name">${craftsman.name || 'حرفي'}</h2>
                
                ${craftsman.specialization ? `
                    <p class="detail-specialization">
                        <i class="fas fa-tools"></i> ${craftsman.specialization}
                    </p>
                ` : ''}
            </div>
            
            <div class="detail-content">
                <div class="detail-left">
                    ${craftsman.experience_years ? `
                        <div class="detail-section">
                            <h4><i class="fas fa-briefcase"></i> الخبرة</h4>
                            <p>${craftsman.experience_years} سنة خبرة</p>
                        </div>
                    ` : ''}
                    
                    ${craftsman.bio ? `
                        <div class="detail-section">
                            <h4><i class="fas fa-info-circle"></i> عن الحرفي</h4>
                            <p>${craftsman.bio}</p>
                        </div>
                    ` : ''}
                </div>
                
                <div class="detail-right">
                    ${craftsman.phone ? `
                        <div class="detail-section">
                            <h4><i class="fas fa-phone"></i> معلومات الاتصال</h4>
                            <p>${craftsman.phone}</p>
                        </div>
                    ` : ''}
                    
                    ${craftsman.email ? `
                        <div class="detail-section">
                            <h4><i class="fas fa-envelope"></i> البريد الإلكتروني</h4>
                            <p>${craftsman.email}</p>
                        </div>
                    ` : ''}
                    
                    ${craftsman.workshop_address ? `
                        <div class="detail-section">
                            <h4><i class="fas fa-map-marker-alt"></i> عنوان الورشة</h4>
                            <p>${craftsman.workshop_address}</p>
                        </div>
                    ` : ''}
                </div>
            </div>
            
            <div class="detail-contact">
                ${craftsman.whatsapp ? `
                    <a href="https://wa.me/${craftsman.whatsapp}" class="contact-btn whatsapp-btn" target="_blank">
                        <i class="fab fa-whatsapp"></i> واتساب
                    </a>
                ` : ''}
                
                ${craftsman.phone ? `
                    <a href="tel:${craftsman.phone}" class="contact-btn call-btn">
                        <i class="fas fa-phone"></i> اتصل الآن
                    </a>
                ` : ''}
            </div>
            
            ${galleryContent}
        `;
        
        // تعبئة المحتوى وعرض النافذة
        contentContainer.innerHTML = content;
        overlay.classList.add('active');
    }
    
    // دالة مساعدة للحصول على رابط الصورة (مثل الدالة PHP)
    function getImageUrl(image, type) {
        if (!image || image === 'null' || image === '' || image === 'undefined') {
            return '<?php echo SITE_URL; ?>/public/images/default-image.jpg';
        }
        
        // إذا كانت الصورة تحتوي على مسار كامل
        if (image.startsWith('http')) {
            return image;
        }
        
        // إذا كانت الصورة تحتوي على مسار مطلق
        if (image.startsWith('/')) {
            return '<?php echo SITE_URL; ?>' + image;
        }
        
        // المسار الافتراضي للملفات المرفوعة
        return '<?php echo SITE_URL; ?>/uploads/' + type + '/' + image;
    }
});
</script>

<?php
// تضمين الفوتر
require_once __DIR__ . '/../inc/footer.php';
?>