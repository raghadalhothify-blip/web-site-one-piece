<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'المدونة | متجر ون بيس';

include 'templates/header.php';
?>
    
    <!-- محتوى المدونة -->
    <section class="blog-page">
        <div class="container">
            <h1 class="page-title">مدونة ون بيس</h1>
            <p class="page-subtitle">أحدث أخبار الموضة والعروض الخاصة</p>
            
            <div class="blog-grid">
                <!-- مقال 1 -->
                <article class="blog-post">
                    <div class="post-image">
                        <img src="img/blog/fashion-trends.jpg" alt="أحدث صيحات الموضة">
                        <div class="post-date">
                            <span class="day">15</span>
                            <span class="month">يناير</span>
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <span><i class="far fa-user"></i> بواسطة: رغد</span>
                            <span><i class="far fa-folder"></i> الموضة</span>
                        </div>
                        <h3><a href="blog-single.php">أحدث صيحات الموضة لعام 2027</a></h3>
                        <p>اكتشف أحدث صيحات الموضة لهذا العام وكيفية دمجها في إطلالاتك اليومية...</p>
                        <a href="blog-single.php" class="read-more">قراءة المزيد <i class="fas fa-arrow-left"></i></a>
                    </div>
                </article>
                
                <!-- مقال 2 -->
                <article class="blog-post">
                    <div class="post-image">
                        <img src="img/blog/care-tips.jpg" alt="نصائح العناية بالملابس">
                        <div class="post-date">
                            <span class="day">10</span>
                            <span class="month">يناير</span>
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <span><i class="far fa-user"></i> بواسطة: سارة</span>
                            <span><i class="far fa-folder"></i> النصائح</span>
                        </div>
                        <h3><a href="blog-single.php">كيف تحافظ على ملابسك أطول فترة ممكنة؟</a></h3>
                        <p>نصائح مهمة للعناية بملابسك والحفاظ على جودتها لفترة أطول...</p>
                        <a href="blog-single.php" class="read-more">قراءة المزيد <i class="fas fa-arrow-left"></i></a>
                    </div>
                </article>
                
                <!-- مقال 3 -->
                <article class="blog-post">
                    <div class="post-image">
                        <img src="img/blog/sale.jpg" alt="عروض التخفيضات">
                        <div class="post-date">
                            <span class="day">05</span>
                            <span class="month">يناير</span>
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <span><i class="far fa-user"></i> بواسطة: إدارة المتجر</span>
                            <span><i class="far fa-folder"></i> العروض</span>
                        </div>
                        <h3><a href="blog-single.php">تخفيضات الشتاء الكبرى تصل إلى 70%</a></h3>
                        <p>استفد من عروض الشتاء الحصرية على جميع المنتجات لفترة محدودة...</p>
                        <a href="blog-single.php" class="read-more">قراءة المزيد <i class="fas fa-arrow-left"></i></a>
                    </div>
                </article>
                
                <!-- مقال 4 -->
                <article class="blog-post">
                    <div class="post-image">
                        <img src="img/blog/accessories.jpg" alt="الإكسسوارات">
                        <div class="post-date">
                            <span class="day">25</span>
                            <span class="month">ديسمبر</span>
                        </div>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <span><i class="far fa-user"></i> بواسطة: بتول</span>
                            <span><i class="far fa-folder"></i> الإكسسوارات</span>
                        </div>
                        <h3><a href="blog-single.php">كيف تختار الإكسسوارات المناسبة لإطلالتك؟</a></h3>
                        <p>دليل شامل لاختيار الإكسسوارات التي تكمل إطلالتك بشكل مثالي...</p>
                        <a href="blog-single.php" class="read-more">قراءة المزيد <i class="fas fa-arrow-left"></i></a>
                    </div>
                </article>
            </div>
            
            <!-- ترقيم الصفحات -->
            <div class="pagination">
                <a href="#" class="page-btn active">1</a>
                <a href="#" class="page-btn">2</a>
                <a href="#" class="page-btn">3</a>
                <a href="#" class="page-btn"><i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </section>
    
<?php
include 'templates/footer.php';
?>