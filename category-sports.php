<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملابس الرياضية | متجر ون بيس</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/products.css">
</head>
<body>
    <!-- الهيدر -->
    <header>
        <!-- نفس الهيدر -->
    </header>
    
    <!-- مسار التنقل -->
    <nav class="breadcrumb">
        <div class="container">
            <a href="index.html">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="categories.html">الأقسام</a>
            <i class="fas fa-chevron-left"></i>
            <span class="current">الملابس الرياضية</span>
        </div>
    </nav>
    
    <!-- محتوى صفحة المنتجات -->
    <section class="products-category">
        <div class="container">
            <div class="category-header">
                <h1>الملابس الرياضية</h1>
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
            
            <div class="products-grid" id="sportsProducts">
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
    
    <!-- الفوتر -->
    <footer>
        <!-- نفس الفوتر -->
    </footer>
    
    <script src="JS/products.js"></script>
</body>
</html>