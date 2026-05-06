<?php
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vertex Reviews | المستقبل الرقمي يبدأ هنا</title>
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/landing.css">
</head>

<body>
    <nav class="d-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php" class="d-logo">
                <i class="fas fa-rocket"></i> VertexReviews
            </a>
            <a href="login.php" class="d-btn-glass d-none d-md-block">
                <?php echo isLoggedIn() ? 'لوحة التحكم' : 'دخول الأعضاء'; ?>
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="d-hero">
        <div class="container text-center">
            <div data-aos="zoom-in" data-aos-duration="1000">
                <span
                    class="badge rounded-pill bg-primary bg-opacity-25 text-primary px-3 py-2 mb-4 border border-primary border-opacity-25">
                    🚀 الحل رقم #1 للنمو الرقمي
                </span>
                <h1 class="hero-title mb-4">
                    انطلق بمشروعك نحو<br>
                    <span class="gradient-text">القمة الرقمية</span>
                </h1>
                <p class="lead text-gray mb-5 mx-auto" style="max-width: 700px;">
                    نحول الزوار إلى عملاء دائمين من خلال استراتيجيات تقييم ذكية تعزز ثقة علامتك التجارية وتضمن لك
                    الصدارة في نتائج البحث.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="https://wa.me/201069649629?text=أريد%20الاستفسار%20عن%20خدمة%20تقييمات%20جوجل"
                        class="d-btn-glow">
                        <i class="fab fa-whatsapp me-2"></i> ابدأ رحلة الصعود
                    </a>
                    <a href="#features" class="d-btn-glass">
                        اكتشف المزيد
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="d-section pt-0">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="d-card text-center">
                        <div class="d-stat-num">+500</div>
                        <p class="text-gray mb-0">عميل سعيد</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="d-card text-center">
                        <div class="d-stat-num">98%</div>
                        <p class="text-gray mb-0">نسبة رضا العملاء</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="d-card text-center">
                        <div class="d-stat-num">#1</div>
                        <p class="text-gray mb-0">في نتائج البحث</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="d-section">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 mb-3">لماذا <span class="gradient-text-alt">VertexReviews</span>؟</h2>
                <p class="text-gray">تقنيات متطورة لنتائج استثنائية</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4" data-aos="flip-left" data-aos-delay="100">
                    <div class="d-card">
                        <div class="d-icon-box">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h4>مصداقية 100%</h4>
                        <p class="text-gray">تقييمات من حسابات حقيقية ونشطة (Local Guides) لضمان أقصى درجات الثقة
                            والاستدامة.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="flip-left" data-aos-delay="200">
                    <div class="d-card">
                        <div class="d-icon-box">
                            <i class="fas fa-shield-virus"></i>
                        </div>
                        <h4>حماية ذكية</h4>
                        <p class="text-gray">خوارزميات متقدمة لتوزيع التقييمات زمنياً وجغرافياً لتجنب أي نشاط مشبوه.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="flip-left" data-aos-delay="300">
                    <div class="d-card">
                        <div class="d-icon-box">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>نمو صاروخي</h4>
                        <p class="text-gray">شاهد ترتيبك يقفز للصفحة الأولى وتضاعف عدد الاتصالات والزيارات لموقعك.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="d-section">
        <div class="container">
            <div class="d-card p-5" data-aos="zoom-in-up">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-4">
                        <h2 class="mb-4">كيف نصنع <span class="gradient-text">النجاح</span>؟</h2>
                        <p class="text-gray mb-4">منهجية علمية مدروسة تضمن لك النتائج من اليوم الأول.</p>
                        <a href="https://wa.me/201069649629" class="d-btn-glow">تواصل معنا</a>
                    </div>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-4 d-step">
                                <div class="d-step-badge">1</div>
                                <h5>التحليل</h5>
                                <p class="small text-gray">فحص شامل لحالتك الرقمية.</p>
                            </div>
                            <div class="col-md-4 d-step">
                                <div class="d-step-badge">2</div>
                                <h5>التنفيذ</h5>
                                <p class="small text-gray">بدء الحملة بحسابات موثقة.</p>
                            </div>
                            <div class="col-md-4 d-step">
                                <div class="d-step-badge">3</div>
                                <h5>النتائج</h5>
                                <p class="small text-gray">تقارير أداء وارتفاع في الترتيب.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="d-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6" data-aos="zoom-in" data-aos-duration="1200">
                    <div class="d-pricing popular">
                        <div class="position-absolute top-0 start-50 translate-middle">
                            <span class="badge bg-primary px-4 py-2 rounded-pill shadow-lg">الأكثر مبيعاً 🔥</span>
                        </div>
                        <h3 class="mb-4">باقة الانطلاق</h3>
                        <div class="d-price-tag">1000 <span>ج.م</span></div>
                        <p class="text-gray mb-5">الاستثمار الأمثل للشركات الناشئة والمطاعم</p>

                        <ul class="list-unstyled text-start mx-auto mb-5" style="max-width: 300px;">
                            <li class="mb-3 d-flex align-items-center text-white">
                                <i class="fas fa-check-circle text-primary me-3"></i> 50 تقييم 5 نجوم
                            </li>
                            <li class="mb-3 d-flex align-items-center text-white">
                                <i class="fas fa-check-circle text-primary me-3"></i> ضمان عدم الحذف
                            </li>
                            <li class="mb-3 d-flex align-items-center text-white">
                                <i class="fas fa-check-circle text-primary me-3"></i> دعم فني VIP
                            </li>
                        </ul>

                        <a href="https://wa.me/201069649629?text=أريد%20الاستفسار%20عن%20خدمة%20تقييمات%20جوجل"
                            class="d-btn-glow w-100">
                            احجز مكانك الآن
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 border-top border-secondary border-opacity-25 text-center">
        <div class="container">
            <a href="#" class="d-logo justify-content-center mb-4">
                <i class="fas fa-rocket"></i> VertexReviews
            </a>
            <p class="text-gray small">© 2025 جميع الحقوق محفوظة. صنع بكل حب 💙</p>
        </div>
    </footer>

    <a href="https://wa.me/201069649629?text=أريد%20الاستفسار%20عن%20خدمة%20تقييمات%20جوجل" class="d-wa-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 100,
            duration: 800,
            easing: 'ease-out-cubic'
        });
    </script>
</body>

</html>