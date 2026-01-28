<?php
// التحقق من وجود config.php
if (!defined('BASE_URL')) {
    require_once '../config.php';
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME; ?></title>

    <!-- Favicon -->
    <link rel="icon" href="<?php echo IMG_URL; ?>icon.png">
    
    <!-- External CSS Libraries -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <!-- Internal CSS -->
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>about.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>auth-popup.css">
 <link rel="stylesheet" href="<?php echo CSS_URL; ?>blog.css">
 <link rel="stylesheet" href="<?php echo CSS_URL; ?>product.css">
 <link rel="stylesheet" href="<?php echo CSS_URL; ?>products.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>checkout.css">
 <link rel="stylesheet" href="<?php echo CSS_URL; ?>cart.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>style.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>auth.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>responsive.css">
    <link rel="stylesheet" href="/op/assets/css/checkout.css">

    
    <?php if(isset($page_css)): ?>
    <link rel="stylesheet" href="<?php echo CSS_URL . $page_css; ?>">
    <?php endif; ?>
    
    <!-- Preload Important Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    
</head>
<body>
    
<?php 
// في بداية ملف header.php بعد فتح body
if (file_exists('templates/cart-template.php')) {
    include 'templates/cart-template.php';
}
?>  

<!-- ===== نافذة تسجيل الدخول/إنشاء الحساب المنبثقة ===== -->
    <div class="auth-popup" id="authPopup" style="display: none;">
        <div class="auth-container">
            <div class="auth-background"></div>
            
            <div class="auth-form" id="signupForm">
                <div class="close-btn" id="closeAuth">
                    <i class="fas fa-times"></i>
                </div>
                
                <div class="character-image">
                    <img src="<?php echo IMG_URL; ?>luffy.png" alt="لوفي">
                </div>
                
                <h2>إنشاء حساب جديد</h2>
                
                <form id="signupFormElements">
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <img src="<?php echo IMG_URL; ?>user-icon.png" alt="شخصية">
                        </div>
                        <input type="text" placeholder="اسم المستخدم" required>
                    </div>
                    
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" placeholder="البريد الإلكتروني" required>
                    </div>
                    
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" placeholder="كلمة المرور" id="signupPassword" required>
                        <span class="toggle-password" id="toggleSignupPassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" placeholder="تأكيد كلمة المرور" required>
                    </div>
                    
                    <button type="submit" class="auth-btn">إنشاء الحساب</button>
                </form>
                
                <p class="auth-switch">
                    لديك حساب بالفعل؟ <a href="#" id="switchToLogin">تسجيل الدخول</a>
                </p>
            </div>
            
            <div class="auth-form" id="loginForm" style="display: none;">
                <div class="close-btn" id="closeAuth2">
                    <i class="fas fa-times"></i>
                </div>
                
                <div class="character-image">
                    <img src="<?php echo IMG_URL; ?>zoro.png" alt="زورو">
                </div>
                
                <h2>تسجيل الدخول</h2>
                
                <form id="loginFormElements">
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <img src="<?php echo IMG_URL; ?>user-icon2.png" alt="شخصية">
                        </div>
                        <input type="text" placeholder="اسم المستخدم أو البريد الإلكتروني" required>
                    </div>
                    
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" placeholder="كلمة المرور" id="loginPassword" required>
                        <span class="toggle-password" id="toggleLoginPassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <div class="form-options">
                        <label>
                            <input type="checkbox"> تذكرني
                        </label>
                        <a href="#" class="forgot-password">نسيت كلمة المرور؟</a>
                    </div>
                    
                    <button type="submit" class="auth-btn">تسجيل الدخول</button>
                </form>
                
                <p class="auth-switch">
                    ليس لديك حساب؟ <a href="#" id="switchToSignup">إنشاء حساب</a>
                </p>
            </div>
        </div>
    </div>

    <!-- سلة التسوق -->
    <div class="cart" style="display: none;">
        <div class="top_cart">
            <h3>العناصر في السلة: <span class="Count_item_cart">0</span></h3>
            <span onclick="open_close_cart()" class="close_cart"><i class="fa-regular fa-circle-xmark"></i></span>
        </div>

        <div class="items_in_cart" id="cart_items">
            <!-- سيتم إضافة عناصر السلة هنا عبر JavaScript -->
        </div>

        <div class="bottom_cart">
            <div class="total">
                <p>المجموع الفرعي</p>
                <p class="price_cart_toral">$0</p>
            </div>

            <div class="button_cart">
                <a href="checkout.php" class="btn_cart btn">الدفع</a>
                <span onclick="open_close_cart()" class="btn_cart trans_bg btn">مواصلة التسوق</span>
            </div>
        </div>
    </div>

    <!-- الرأس (Header) -->
    <header>
        <div class="top_header">
            <div class="container">
                <!-- الشعار -->
                <a href="index.php" class="logo">
                    <img src="<?php echo IMG_URL; ?>logo.png" alt="شعار المتجر">
                </a>

                <!-- صندوق البحث -->
                <form action="search.php" method="GET" class="search_box">
                    <div class="select_box">
                        <select id="category" name="category">
                            <option value="All Categories">جميع الفئات</option>
                            <option value="Electronics & Digita">الإلكترونيات والرقمية</option>
                            <option value="Phones & Tablet">الهواتف والأجهزة اللوحية</option>
                            <option value="Fashion & Clothings">الموضة والملابس</option>
                            <option value="Telivsion & Monitor">التلفزيونات والشاشات</option>
                            <option value="Jewelry & Watches">المجوهرات والساعات</option>
                            <option value="Washing Machine">الغسالات</option>
                            <option value="Toys & Hobbies">الألعاب والهوايات</option>
                        </select>
                    </div>

                    <input type="text" name="search" id="search" placeholder="ابحث عن المنتجات" required>
                    <button type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <!-- أيقونات الرأس -->
                <div class="header_icons">
                    <div class="icon">
                        <a href="wishlist.php">
                            <i class="fa-regular fa-heart"></i>
                            <span class="count count_favourite">0</span>
                        </a>
                    </div>

                    <div onclick="open_close_cart()" class="icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="count count_item_header">0</span>
                    </div>
                    
                    <!-- زر فتح نافذة التسجيل -->
                    <div class="icon auth-trigger" id="openAuth">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- القائمة السفلية -->
        <div class="bottom_header">
            <div class="container">
                <nav class="nav">
                    <!-- زر فتح القائمة (للأجهزة المحمولة) -->
                    <span onclick="open_Menu()" class="open_menu"><i class="fa-solid fa-bars"></i></span>

                    <!-- فئات التصفح -->
                    <div class="category_nav">
                        <div onclick="Open_Categ_list()" class="category_btn">
                            <i class="fa-solid fa-bars"></i>
                            <p>تصفح الفئات</p>
                            <i class="fa-solid fa-angle-down"></i>
                        </div>
<div class="category_nav_list" id="categoryNavList">
    <a href="pages/categories.php">جميع الأقسام</a>
    <a href="pages/formal-clothes.php">الملابس الرسمية</a>
    <a href="pages/casual-clothes.php">الملابس الكاجوال</a>
    <a href="pages/accessories.php">الإكسسوارات</a>
    <a href="pages/sports.php">الملابس الرياضية</a>
    <a href="pages/blog.php">المدونة</a>
    <a href="pages/about.php">من نحن</a>
</div>
                    </div>

                    <!-- روابط القائمة -->
                    <ul class="nav_links" id="navLinks">
                        <span onclick="open_Menu()" class="close_menu"><i class="fa-regular fa-circle-xmark"></i></span>
                        <li class="<?php echo isActive('index.php'); ?>">
                            <a href="index.php">الرئيسية</a>
                        </li>
                        <li class="<?php echo isActive('categories.php'); ?>">
                                <a href="categories.php">الأقسام</a>
                        </li>
                        <li class="<?php echo isActive('accessories.php'); ?>">
                            <a href="accessories.php">الإكسسوارات</a>
                        </li>
                        <li class="<?php echo isActive('blog.php'); ?>">
                            <a href="blog.php">المدونة</a>
                        </li>
                        <li class="<?php echo isActive('about.php'); ?>">
                            <a href="about.php">من نحن</a>
                        </li>
                        <li class="<?php echo isActive('contact.php'); ?>">
                            <a href="contact.php">اتصل بنا</a>
                        </li>
                        </li>
                        <li class="<?php echo isActive('contact.php'); ?>">
                            <a href="debug.php">فحص الموقع </a>
                        </li>
                    </ul>

                    <!-- أزرار تسجيل الدخول والتسجيل -->
                    <div class="login_signup btns">
                        <a href="categories.php" class="btn departments-btn-header">
                            <i class="fas fa-bars"></i> الأقسام
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">