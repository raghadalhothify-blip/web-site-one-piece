<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'تأكيد الطلب | متجر ون بيس';

include 'templates/header.php';
?>
    
    <!-- مسار التنقل -->
    <nav class="breadcrumb">
        <div class="container">
            <a href="index.php">الرئيسية</a>
            <i class="fas fa-chevron-left"></i>
            <a href="cart.php">سلة المشتريات</a>
            <i class="fas fa-chevron-left"></i>
            <span class="current">تأكيد الطلب</span>
        </div>
    </nav>
    
    <!-- محتوى تأكيد الطلب -->
    <section class="checkout-page">
        <div class="container">
            <h1 class="page-title">تأكيد الطلب</h1>
            
            <div class="checkout-wrapper">
                <div class="checkout-form">
                    <div class="form-section">
                        <h3><i class="fas fa-user"></i> معلومات العميل</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>الاسم الكامل *</label>
                                <input type="text" id="fullName" required>
                            </div>
                            <div class="form-group">
                                <label>البريد الإلكتروني *</label>
                                <input type="email" id="email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>رقم الهاتف *</label>
                                <input type="tel" id="phone" required>
                            </div>
                            <div class="form-group">
                                <label>المدينة *</label>
                                <select id="city" required>
                                    <option value="">اختر المدينة</option>
                                    <option value="riyadh">الرياض</option>
                                    <option value="jeddah">جدة</option>
                                    <option value="dammam">الدمام</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label>العنوان التفصيلي *</label>
                            <textarea id="address" rows="3" required></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3><i class="fas fa-credit-card"></i> طريقة الدفع</h3>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="payment" value="cash" checked>
                                <span class="payment-icon"><i class="fas fa-money-bill-wave"></i></span>
                                <span class="payment-text">الدفع عند الاستلام</span>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="payment" value="card">
                                <span class="payment-icon"><i class="fas fa-credit-card"></i></span>
                                <span class="payment-text">بطاقة ائتمان</span>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="payment" value="knet">
                                <span class="payment-icon"><i class="fas fa-university"></i></span>
                                <span class="payment-text">كي نت</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3><i class="fas fa-money-bill"></i> العملة</h3>
                        <div class="currency-selection">
                            <label class="currency-option">
                                <input type="radio" name="currency" value="sar" checked>
                                <span>ريال سعودي (SAR)</span>
                            </label>
                            <label class="currency-option">
                                <input type="radio" name="currency" value="yer">
                                <span>ريال يمني (YER)</span>
                            </label>
                            <label class="currency-option">
                                <input type="radio" name="currency" value="usd">
                                <span>دولار أمريكي (USD)</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="order-summary">
                    <h3>ملخص الطلب</h3>
                    <div class="order-items" id="orderItems">
                        <!-- سيتم إضافة المنتجات عبر JavaScript -->
                    </div>
                    
                    <div class="summary-details">
                        <div class="summary-row">
                            <span>المجموع الفرعي:</span>
                            <span class="subtotal">$0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>التوصيل:</span>
                            <span class="shipping">$10.00</span>
                        </div>
                        <div class="summary-row">
                            <span>الضريبة:</span>
                            <span class="tax">$0.00</span>
                        </div>
                        <div class="summary-row total">
                            <span>المجموع الكلي:</span>
                            <span class="grand-total">$0.00</span>
                        </div>
                    </div>
                    
                    <div class="terms-agreement">
                        <label>
                            <input type="checkbox" id="termsAgree" required>
                            أوافق على <a href="#">الشروط والأحكام</a> الخاصة بالمتجر
                        </label>
                    </div>
                    
                    <button class="place-order-btn" id="placeOrder">تأكيد الطلب</button>
                </div>
            </div>
        </div>
    </section>
    
    <!-- نافذة تأكيد الطلب -->
    <div class="order-confirmation-modal" id="confirmationModal">
        <div class="modal-content">
            <div class="confirmation-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>تم تأكيد طلبك بنجاح!</h2>
            <p id="orderNumber">رقم الطلب: #12345</p>
            <p>شكراً لاختيارك متجر ون بيس. سنقوم بتوصيل طلبك في أقرب وقت.</p>
            <div class="confirmation-buttons">
                <a href="index.php" class="btn">العودة للرئيسية</a>
                <a href="orders.php" class="btn outline">تتبع طلبي</a>
            </div>
        </div>
    </div>
    
<?php
include 'templates/footer.php';
?>