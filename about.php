<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'من نحن | متجر ون بيس';

include 'templates/header.php';
?>
    
    <!-- محتوى صفحة من نحن -->
    <section class="about-page">
        <div class="container">
            <h1 class="page-title">من نحن</h1>
            
            <div class="about-content">
                <div class="about-image">
                <img src="<?php echo IMG_URL; ?>store.jpg" alt="متجر ون بيس">
                </div>
                
                <div class="about-text">
                    <h2>مرحباً بكم في متجر ون بيس</h2>
                    <p>نحن متجر متخصص في بيع الملابس والإكسسوارات المستوحاة من عالم ون بيس الشهير. بدأنا رحلتنا عام 2027 بهدف تقديم منتجات عالية الجودة لعشاق السلسلة.</p>
                    
                    <div class="mission-vision">
                        <div class="mission">
                            <h3><i class="fas fa-bullseye"></i> مهمتنا</h3>
                            <p>تقديم تجربة تسوق فريدة لعشاق ون بيس من خلال منتجات عالية الجودة وخدمة عملاء متميزة.</p>
                        </div>
                        
                        <div class="vision">
                            <h3><i class="fas fa-eye"></i> رؤيتنا</h3>
                            <p>أن نكون الوجهة الأولى لعشاق ون بيس في العالم العربي للحصول على منتجات حصرية وعالية الجودة.</p>
                        </div>
                    </div>
                    
                    <div class="values">
                        <h3><i class="fas fa-heart"></i> قيمنا</h3>
                        <div class="values-list">
                            <div class="value-item">
                                <i class="fas fa-gem"></i>
                                <h4>الجودة</h4>
                                <p>نحرص على تقديم منتجات عالية الجودة فقط</p>
                            </div>
                            <div class="value-item">
                                <i class="fas fa-users"></i>
                                <h4>رضا العملاء</h4>
                                <p>عميلنا هو أهم ما لدينا</p>
                            </div>
                            <div class="value-item">
                                <i class="fas fa-shipping-fast"></i>
                                <h4>سرعة التوصيل</h4>
                                <p>نوصل طلباتك في أسرع وقت ممكن</p>
                            </div>
                            <div class="value-item">
                                <i class="fas fa-handshake"></i>
                                <h4>الثقة</h4>
                                <p>نحن نعمل بشفافية ووضوح مع عملائنا</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- فريق العمل -->
            <div class="team-section">
                <h2>فريق العمل</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <img src="img/team/monkey-d-luffy.jpg" alt="مونكي دي لوفي">
                        <h4>مونكي دي لوفي</h4>
                        <p>المؤسس والرئيس التنفيذي</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                    
                    <div class="team-member">
                        <img src="img/team/roronoa-zoro.jpg" alt="رورونوا زورو">
                        <h4>رورونوا زورو</h4>
                        <p>مدير العمليات</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                    
                    <div class="team-member">
                        <img src="img/team/nami.jpg" alt="نامي">
                        <h4>نامي</h4>
                        <p>مديرة التسويق</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- إحصائيات -->
            <div class="stats-section">
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <h3>+10,000</h3>
                    <p>عميل راضٍ</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-box"></i>
                    <h3>+5,000</h3>
                    <p>طلب مكتمل</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-star"></i>
                    <h3>4.9/5</h3>
                    <p>تقييم العملاء</p>
                </div>
                <div class="stat-item">
                    <i class="fas fa-truck"></i>
                    <h3>24 ساعة</h3>
                    <p>سرعة التوصيل</p>
                </div>
            </div>
        </div>
    </section>
    
<?php
include 'templates/footer.php';
?>