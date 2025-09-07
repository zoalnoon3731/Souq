<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';

$page_title = 'كن حرفياً';
include __DIR__ . '/../inc/header.php';
?>

<style>
    .hero-section {
        background: linear-gradient(rgba(142, 68, 173, 0.85), rgba(108, 52, 131, 0.85)), url('../images/artisans-bg.jpg') center/cover no-repeat;
        color: white;
        padding: 100px 0;
        text-align: center;
    }
    
    /* إذا لم توجد الصورة، استخدم لون خلفية بنفسجي */
    .hero-section {
        background-color: #8e44ad;
    }
    
    .benefit-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border-radius: 12px;
        overflow: hidden;
        border: none;
        height: 100%;
        background: white;
    }
    
    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .benefit-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        color: #8e44ad; /* اللون البنفسجي للموقع */
    }
    
    .step-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        padding: 30px;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #eee;
    }
    
    .step-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .step-number {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 3rem;
        font-weight: bold;
        color: rgba(142, 68, 173, 0.1); /* بنفسجي شفاف */
        line-height: 1;
    }
    
    .testimonial-card {
        border-radius: 12px;
        border: 1px solid #eee;
        transition: all 0.3s ease;
        height: 100%;
        background: white;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    
    .cta-section {
        background: linear-gradient(135deg, #8e44ad 0%, #6c3483 100%); /* تدرج بنفسجي */
        color: white;
        border-radius: 16px;
        overflow: hidden;
    }
    
    /* ألوان الأزرار في البطل */
    .btn-primary-artisan {
        background-color: #8e44ad;
        border-color: #8e44ad;
        color: white;
    }
    
    .btn-outline-light-artisan {
        border-color: white;
        color: white;
    }
    
    .btn-primary-artisan:hover {
        background-color: #6c3483;
        border-color: #6c3483;
    }
    
    .btn-outline-light-artisan:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    /* تحسينات للأسئلة الشائعة */
    .accordion-button {
        font-weight: bold;
        color: #8e44ad;
    }
    
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: #8e44ad;
    }
    
    .accordion-body {
        color: #555;
    }
</style>

<!-- قسم البطل -->
<section class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">انضم إلى مجتمع الحرفيين السودانيين</h1>
        <p class="lead mb-5">بيع منتجاتك اليدوية مباشرة للعملاء وارفع من مستوى دخلك مع الحفاظ على تراثنا السوداني الأصيل</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="register.php?type=artisan" class="btn btn-primary-artisan btn-lg px-5 py-3">
                <i class="fas fa-user-plus me-2"></i> انضم كحرفي
            </a>
            <a href="#benefits" class="btn btn-outline-light-artisan btn-lg px-5 py-3">
                <i class="fas fa-info-circle me-2"></i> تعرف أكثر
            </a>
        </div>
    </div>
</section>

<!-- فوائد الانضمام -->
<section id="benefits" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">فوائد الانضمام كحرفي</h2>
            <p class="text-muted lead">استفد من مزايا خاصة بالحرفيين في سوق الصنائع</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="benefit-card card text-center p-4">
                    <div class="benefit-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h4>متجرك الخاص</h4>
                    <p class="text-muted">أنشئ متجرك الخاص لعرض منتجاتك مع وصف وصور عالية الجودة</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="benefit-card card text-center p-4">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>وصول مباشر للعملاء</h4>
                    <p class="text-muted">تواصل مباشرة مع العملاء المهتمين بمنتجاتك دون وسيط</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="benefit-card card text-center p-4">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>إحصائيات متقدمة</h4>
                    <p class="text-muted">احصل على تحليلات وأرقام مبيعات لمساعدتك في تطوير أعمالك</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="benefit-card card text-center p-4">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>حماية الدفع</h4>
                    <p class="text-muted">نضمن لك وصول أموالك بطرق دفع آمنة ومحمية</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="benefit-card card text-center p-4">
                    <div class="benefit-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h4>حلول شحن متكاملة</h4>
                    <p class="text-muted">نسهل لك عملية الشحن والتوصيل بشراكاتنا مع شركات الشحن</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="benefit-card card text-center p-4">
                    <div class="benefit-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>دورات تدريبية</h4>
                    <p class="text-muted">احصل على فرص تدريبية لتطوير مهاراتك في الحرف والتسويق</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- خطوات الانضمام -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">كيف تنضم كحرفي</h2>
            <p class="text-muted lead">4 خطوات بسيطة تفصلك عن بدء رحلتك معنا</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="step-card">
                    <span class="step-number">1</span>
                    <h4 class="mb-3">التسجيل</h4>
                    <p>قم بإنشاء حساب جديد على المنصة واختر "حرفي" كنوع الحساب</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="step-card">
                    <span class="step-number">2</span>
                    <h4 class="mb-3">تقديم الطلب</h4>
                    <p>املأ نموذج طلب الانضمام مع معلومات عن حرفتك وخبراتك</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="step-card">
                    <span class="step-number">3</span>
                    <h4 class="mb-3">المراجعة</h4>
                    <p>سنراجع طلبك خلال 48 ساعة ونتواصل معك لتأكيد القبول</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="step-card">
                    <span class="step-number">4</span>
                    <h4 class="mb-3">بدء البيع</h4>
                    <p>بعد الموافقة، يمكنك إضافة منتجاتك وبدء البيع مباشرة</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- شهادات الحرفيين -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">ماذا يقول الحرفيون عنا</h2>
            <p class="text-muted lead">انضم أكثر من 500 حرفي سوداني إلى منصتنا</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card card p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img src="../images/artisan1.jpg" class="rounded-circle me-3" width="60" height="60" alt="الحرفي محمد أحمد">
                        <div>
                            <h5 class="mb-0">محمد أحمد</h5>
                            <p class="text-muted mb-0">حرفي فخار</p>
                        </div>
                    </div>
                    <p class="mb-0">"انضممت للمنصة قبل عام، وزادت مبيعاتي بنسبة 200%. المنصة ساعدتني في الوصول لعملاء جدد من كل أنحاء السودان."</p>
                    <div class="rating mt-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="testimonial-card card p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img src="../images/artisan2.jpg" class="rounded-circle me-3" width="60" height="60" alt="الحرفية فاطمة عمر">
                        <div>
                            <h5 class="mb-0">فاطمة عمر</h5>
                            <p class="text-muted mb-0">حرفية نسيج</p>
                        </div>
                    </div>
                    <p class="mb-0">"المنصة وفرت لي مساحة لعرض إبداعاتي بطريقة احترافية. نظام الدفع الآمن والشحن الموحد جعل تجربة البيع سهلة ومريحة."</p>
                    <div class="rating mt-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="testimonial-card card p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img src="../images/artisan3.jpg" class="rounded-circle me-3" width="60" height="60" alt="الحرفي سليمان حسن">
                        <div>
                            <h5 class="mb-0">سليمان حسن</h5>
                            <p class="text-muted mb-0">حرفي جلود</p>
                        </div>
                    </div>
                    <p class="mb-0">"دورات التسويق الرقمي التي تقدمها المنصة ساعدتني في تطوير مهاراتي التسويقية. الآن أستطيع الوصول لعملاء خارج السودان."</p>
                    <div class="rating mt-3">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="far fa-star text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- قسم الدعوة للعمل -->
<section class="py-5">
    <div class="container">
        <div class="cta-section p-5 text-center">
            <h2 class="mb-4">جاهز لبدء رحلتك كحرفي محترف؟</h2>
            <p class="lead mb-5">انضم الآن إلى مجتمع الحرفيين السودانيين وابدأ بيع منتجاتك بثقة</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="register.php?type=artisan" class="btn btn-light btn-lg px-5 py-3">
                    <i class="fas fa-user-plus me-2"></i> سجل كحرفي
                </a>
                <a href="contact.php" class="btn btn-outline-light btn-lg px-5 py-3">
                    <i class="fas fa-question-circle me-2"></i> تواصل معنا
                </a>
            </div>
        </div>
    </div>
</section>

<!-- الأسئلة الشائعة -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">أسئلة شائعة</h2>
            <p class="text-muted lead">إجابات على أكثر الأسئلة شيوعاً من الحرفيين</p>
        </div>
        
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        ما هي تكلفة الانضمام كحرفي؟
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        الانضمام إلى منصة سوق الصنائع مجاني تماماً. نحن نقتطع عمولة صغيرة فقط عند كل عملية بيع ناجحة.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        كيف يتم شحن المنتجات للعملاء؟
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        يمكنك اختيار إما أن تتولى عملية الشحن بنفسك، أو الاستفادة من خدمة الشحن الموحد التي نقدمها عبر شركائنا بأسعار مخفضة.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        ما هي أنواع الحرف المقبولة؟
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        نقبل جميع الحرف اليدوية السودانية الأصيلة مثل الفخار، الجلود، النسيج، الخوص، الخشب، المعادن، والحرف التقليدية الأخرى.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        كم تستغرق عملية مراجعة الطلب؟
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        عادةً ما تستغرق عملية مراجعة طلب الانضمام من 24 إلى 48 ساعة عمل. سنتواصل معك عبر البريد الإلكتروني أو الهاتف عند اتخاذ القرار.
                    </div>
                </div>
            </div>
            
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFive">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        كيف أحصل على أموالي من المبيعات؟
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        يتم تحويل أموالك إلى حسابك البنكي أو عبر محافظ رقمية بعد 7 أيام من استلام العميل للمنتج. يمكنك متابعة المدفوعات من لوحة التحكم.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../inc/footer.php'; ?>