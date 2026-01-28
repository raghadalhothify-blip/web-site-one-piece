<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'الأقسام | متجر ون بيس';

include 'templates/header.php';
?>

    <!-- محتوى صفحة الأقسام -->
    <section class="categories-page">
        <div class="container">
            <h1 class="page-title">أقسام المتجر</h1>
            <p class="page-subtitle">اختر القسم الذي تريده لاستعراض المنتجات</p>
            
            <div class="categories-grid">
                <!-- القسم 1 -->
                <div class="category-card">
                    <div class="category-image">
                        <img src="img/categories/formal.jpg" alt="الملابس الرسمية">
                        <div class="category-overlay">
                            <a href="formal-clothes.php" class="category-btn">استعراض المنتجات</a>
                        </div>
                    </div>
                    <div class="category-info">
                        <h3><i class="fas fa-suitcase"></i> الملابس الرسمية</h3>
                        <p>بدلات وملابس رسمية للرجال والنساء</p>
                        <span class="products-count">25 منتج</span>
                    </div>
                </div>
                
                <!-- القسم 2 -->
                <div class="category-card">
                    <div class="category-image">
                        <img src="img/categories/casual.jpg" alt="الملابس الكاجوال">
                        <div class="category-overlay">
                            <a href="casual-clothes.php" class="category-btn">استعراض المنتجات</a>
                        </div>
                    </div>
                    <div class="category-info">
                        <h3><i class="fas fa-tshirt"></i> الملابس الكاجوال</h3>
                        <p>ملابس يومية مريحة وعصرية</p>
                        <span class="products-count">30 منتج</span>
                    </div>
                </div>
                
                <!-- القسم 3 -->
                <div class="category-card">
                    <div class="category-image">
                        <img src="img/categories/sports.jpg" alt="الملابس الرياضية">
                        <div class="category-overlay">
                            <a href="sports.php" class="category-btn">استعراض المنتجات</a>
                        </div>
                    </div>
                    <div class="category-info">
                        <h3><i class="fas fa-running"></i> الملابس الرياضية</h3>
                        <p>ملابس رياضية للتدريب والرياضة</p>
                        <span class="products-count">20 منتج</span>
                    </div>
                </div>
                
                <!-- القسم 4 -->
                <div class="category-card">
                    <div class="category-image">
                        <img src="img/categories/accessories.jpg" alt="الإكسسوارات">
                        <div class="category-overlay">
                            <a href="accessories.php" class="category-btn">استعراض المنتجات</a>
                        </div>
                    </div>
                    <div class="category-info">
                        <h3><i class="fas fa-gem"></i> الإكسسوارات</h3>
                        <p>ساعات، نظارات، أحزمة وإكسسوارات أخرى</p>
                        <span class="products-count">40 منتج</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
include 'templates/footer.php';
?>