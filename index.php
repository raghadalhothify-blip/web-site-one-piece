<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'متجر | ون بيس';

include 'templates/header.php';
?>

<!-- === البانر الترحيبي الجديد === -->
<section class="welcome-banner">
    <div class="banner-background"></div>
    <div class="container">
        <div class="banner-content">
            <h1>مرحباً بكم في متجر One Piece</h1>
            <p>اكتشف عالم القراصنة مع أفضل المنتجات الحصرية!</p>
            <a href="#products-preview" class="explore-btn">استكشف المنتجات</a>
        </div>
    </div>
</section>

<!-- قسم الشرائح (Slider) -->
<div class="slider">
    <div class="container">
        <!-- Swiper -->
        <div class="slide-swp mySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <a href="#"><img src="img/banner_home1.png" alt="إعلان 1"></a>
                </div>
                <div class="swiper-slide">
                    <a href="#"><img src="img/banner_home2.png" alt="إعلان 2"></a>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <!-- بانر إضافي -->
        <div class="banner_2">
            <a href="#"><img src="img/banner_home3.png" alt="إعلان 3"></a>
        </div>
    </div>
</div>

<!-- === لمحة عن المنتجات الجديدة === -->
<section class="products-preview" id="products-preview">
    <div class="container">
        <h2 class="section-title">لمحة عن منتجاتنا</h2>
        
        <div class="preview-cards">
            <div class="preview-card">
                <div class="card-image">
                    <img src="img/products/formal-sample.jpg" alt="الملابس الرسمية">
                </div>
                <h3>الملابس الرسمية</h3>
                <p>أناقة واستايل بحري فاخر</p>
            </div>
            
            <div class="preview-card">
                <div class="card-image">
                    <img src="img/products/casual-sample.jpg" alt="الملابس الكاجوال">
                </div>
                <h3>الملابس الكاجوال</h3>
                <p>راحة وأسلوب بحري يومي</p>
            </div>
            
            <div class="preview-card">
                <div class="card-image">
                    <img src="img/products/accessories-sample.jpg" alt="الإكسسوارات">
                </div>
                <h3>الإكسسوارات</h3>
                <p>لمسات بحرية خاصة لإكمال إطلالتك</p>
            </div>
        </div>
    </div>
</section>

<!-- قسم البانرات الأربعة -->
<div class="banners_4">
    <div class="container">
        <!-- بانر 1 -->
        <div class="box">
            <a href="#" class="link_btn"></a>
            <img src="img/banner3_1.png" alt="عرض خاص 1">
            <div class="text">
                <h5>أقراص الفرامل</h5>
                <h5>عروض عليها</h5>
                <div class="sale">
                    <p>حتى <br> </p>
                    <span>70%</span>
                </div>
                <h6>تسوق الآن</h6>
            </div>
        </div>

        <!-- بانر 2 -->
        <div class="box">
            <a href="#" class="link_btn"></a>
            <img src="img/banner3_2.png" alt="عرض خاص 2">
            <div class="text">
                <h5>أقراص الفرامل</h5>
                <h5>عروض عليها</h5>
                <div class="sale">
                    <p>حتى <br> </p>
                    <span>70%</span>
                </div>
                <h6>تسوق الآن</h6>
            </div>
        </div>

        <!-- بانر 3 -->
        <div class="box">
            <a href="#" class="link_btn"></a>
            <img src="img/banner3_3.png" alt="عرض خاص 3">
            <div class="text">
                <h5>أقراص الفرامل</h5>
                <h5>عروض عليها</h5>
                <div class="sale">
                    <p>حتى <br> </p>
                    <span>70%</span>
                </div>
                <h6>تسوق الآن</h6>
            </div>
        </div>

        <!-- بانر 4 -->
        <div class="box">
            <a href="#" class="link_btn"></a>
            <img src="img/banner3_4.png" alt="عرض خاص 4">
            <div class="text">
                <h5>أقراص الفرامل</h5>
                <h5>عروض عليها</h5>
                <div class="sale">
                    <p>حتى <br> </p>
                    <span>70%</span>
                </div>
                <h6>تسوق الآن</h6>
            </div>
        </div>
    </div>
</div>

<!-- قسم العروض الساخنة -->
<div class="slider_products slide">
    <div class="container">
        <div class="slide_product mySwiper">
            <div class="top_slide">
                <h2><i class="fa-solid fa-tags"></i> عروض ساخنة</h2>
            </div>
            <div class="products swiper-wrapper" id="swiper_items_sale">
                <!-- سيتم إضافة المنتجات عبر JavaScript -->
            </div>
            <div class="swiper-button-next btn_Swip"></div>
            <div class="swiper-button-prev btn_Swip"></div>
        </div>
    </div>
</div>

<!-- === بانر البراندات الجديد === -->
<section class="brands-banner">
    <div class="container">
        <h2 class="section-title">البراندات المتوفرة</h2>
        <div class="brands-logos">
            <img src="img/brands/brand1.png" alt="براند 1">
            <img src="img/brands/brand2.png" alt="براند 2">
            <img src="img/brands/brand3.png" alt="براند 3">
            <img src="img/brands/brand4.png" alt="براند 4">
            <img src="img/brands/brand5.png" alt="براند 5">
        </div>
    </div>
</section>

<!-- قسم البانرات -->
<div class="banners">
    <div class="container">
        <div class="banners_boxs banner_2_img">
            <a href="#" class="box"><img src="img/banner_box4.jpg" alt="بانر 4"></a>
            <a href="#" class="box"><img src="img/banner_box5.jpg" alt="بانر 5"></a>
        </div>
    </div>
</div>

<!-- قسم الإلكترونيات -->
<div class="slider_products slide">
    <div class="container">
        <div class="slide_product mySwiper">
            <div class="top_slide">
                <h2><i class="fa-solid fa-tags"></i> الإلكترونيات</h2>
            </div>
            <div class="products swiper-wrapper" id="swiper_elctronics">
                <!-- سيتم إضافة المنتجات عبر JavaScript -->
            </div>
            <div class="swiper-button-next btn_Swip"></div>
            <div class="swiper-button-prev btn_Swip"></div>
        </div>
    </div>
</div>

<!-- قسم الأجهزة الكهربائية -->
<div class="slider_products slide">
    <div class="container">
        <div class="slide_product mySwiper">
            <div class="top_slide">
                <h2><i class="fa-solid fa-tags"></i> الأجهزة الكهربائية</h2>
            </div>
            <div class="products swiper-wrapper" id="swiper_appliances">
                <!-- سيتم إضافة المنتجات عبر JavaScript -->
            </div>
            <div class="swiper-button-next btn_Swip"></div>
            <div class="swiper-button-prev btn_Swip"></div>
        </div>
    </div>
</div>

<!-- قسم البانرات الثلاثة -->
<div class="banners">
    <div class="container">
        <div class="banners_boxs banner_3_img">
            <a href="#" class="box"><img src="img/banner_box1.jpg" alt="بانر 1"></a>
            <a href="#" class="box"><img src="img/banner_box2.jpg" alt="بانر 2"></a>
            <a href="#" class="box"><img src="img/banner_box3.jpg" alt="بانر 3"></a>
        </div>
    </div>
</div>

<!-- قسم الهواتف المحمولة -->
<div class="slider_products slide">
    <div class="container">
        <div class="slide_product mySwiper">
            <div class="top_slide">
                <h2><i class="fa-solid fa-tags"></i> الهواتف المحمولة</h2>
            </div>
            <div class="products swiper-wrapper" id="swiper_mobiles">
                <!-- سيتم إضافة المنتجات عبر JavaScript -->
            </div>
            <div class="swiper-button-next btn_Swip"></div>
            <div class="swiper-button-prev btn_Swip"></div>
        </div>
    </div>
</div>

<?php
include 'templates/footer.php';
?>