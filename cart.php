<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'سلة المشتريات | متجر ون بيس';

include 'templates/header.php';
?>
    
    <!-- مسار التنقل -->
    <nav class="breadcrumb">
        <div class="container">
            <a href="index.php">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <span class="current">سلة المشتريات</span>
        </div>
    </nav>
    
    <!-- محتوى سلة المشتريات -->
    <section class="shopping-cart">
        <div class="container">
            <h1 class="page-title">سلة المشتريات</h1>
            
            <div class="cart-wrapper">
                <div class="cart-items" id="cartItems">
                    <!-- سيتم إضافة عناصر السلة عبر JavaScript -->
                    <div class="empty-cart" id="emptyCart">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>سلة المشتريات فارغة</h3>
                        <p>لم تقم بإضافة أي منتجات إلى السلة بعد</p>
                        <a href="categories.php" class="btn">تسوق الآن</a>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <h3>ملخص الطلب</h3>
                    <div class="summary-row">
                        <span>المجموع الفرعي:</span>
                        <span class="subtotal">$0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>التوصيل:</span>
                        <span class="shipping">$10.00</span>
                    </div>
                    <div class="summary-row">
                        <span>الخصم:</span>
                        <span class="discount">$0.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>المجموع الكلي:</span>
                        <span class="grand-total">$0.00</span>
                    </div>
                    
                    <div class="coupon-section">
                        <input type="text" placeholder="أدخل كود الخصم" id="couponCode">
                        <button id="applyCoupon">تطبيق</button>
                    </div>
                    
                    <a href="checkout.php" class="checkout-btn">المتابعة إلى الدفع</a>
                    <a href="categories.php" class="continue-shopping">مواصلة التسوق</a>
                </div>
            </div>
        </div>
    </section>
    
<?php
include 'templates/footer.php';
?>