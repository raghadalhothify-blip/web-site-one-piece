 <?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'الملابس الكاجوال | متجر ون بيس';

include 'templates/header.php';
?>
    
    <!-- مسار التنقل -->
    <nav class="breadcrumb">
        <div class="container">
            <a href="index.php">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="categories.php">الأقسام</a>
            <i class="fas fa-chevron-left"></i>
            <span class="current">الملابس الكاجوال</span>
        </div>
    </nav>
    
    <!-- محتوى صفحة المنتجات -->
    <section class="products-category">
        <div class="container">
            <div class="category-header">
                <h1>الملابس الكاجوال</h1>
                <div class="category-filters">
                    <select class="filter-select">
                        <option>ترتيب حسب: الأكثر شهرة</option>
                        <option>الأحدث</option>
                        <option>الأقل سعراً</option>
                        <option>الأعلى سعراً</option>
                    </select>
                    <button class="filter-btn"><i class="fas fa-filter"></i> فلتر</button>
                </div>
            </div>
            
            <div class="products-grid" id="casualProducts">
                <!-- سيتم إضافة المنتجات عبر JavaScript -->
            </div>
        </div>
    </section>
    
    <!-- نافذة عرض المنتج -->
    <div class="product-modal" id="productModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-body" id="modalBody">
                <!-- محتوى المنتج التفصيلي -->
            </div>
        </div>
    </div>
    
<?php
include 'templates/footer.php';
?>