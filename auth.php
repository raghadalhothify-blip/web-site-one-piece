    <?php
    require_once 'config.php';
    require_once 'functions.php';

    $page_title = 'تسجيل الدخول | متجر ون بيس';
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $page_title; ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="stylesheet" href="CSS/auth.css">
    </head>
    <body>
        <!-- الخلفية -->
        <div class="auth-fullpage-background"></div>
        
        <!-- زر العودة للرئيسية -->
        <a href="index.php" class="back-to-home">
            <i class="fas fa-home"></i> العودة للرئيسية
        </a>
        
        <!-- حاوية التسجيل -->
        <div class="auth-fullpage-container">
            <!-- علامات التبويب -->
            <div class="auth-tabs">
                <button class="auth-tab active" data-tab="login">تسجيل الدخول</button>
                <button class="auth-tab" data-tab="signup">إنشاء حساب</button>
            </div>
            
            <!-- نموذج تسجيل الدخول -->
            <div class="auth-form active" id="loginForm">
                <div class="character-image">
                    <img src="img/zoro.png" alt="زورو">
                </div>
                
                <h2>تسجيل الدخول</h2>
                
                <form id="loginFormElements">
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-user"></i>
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
                
                <div class="auth-divider">
                    <span>أو</span>
                </div>
                
                <div class="social-login">
                    <button class="social-btn facebook">
                        <i class="fab fa-facebook"></i> تسجيل الدخول عبر فيسبوك
                    </button>
                    <button class="social-btn google">
                        <i class="fab fa-google"></i> تسجيل الدخول عبر جوجل
                    </button>
                </div>
            </div>
            
            <!-- نموذج إنشاء حساب -->
            <div class="auth-form" id="signupForm">
                <div class="character-image">
                    <img src="img/luffy.png" alt="لوفي">
                </div>
                
                <h2>إنشاء حساب جديد</h2>
                
                <form id="signupFormElements">
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" placeholder="الاسم الكامل" required>
                    </div>
                    
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" placeholder="البريد الإلكتروني" required>
                    </div>
                    
                    <div class="input-group">
                        <div class="icon-wrapper">
                            <i class="fas fa-phone"></i>
                        </div>
                        <input type="tel" placeholder="رقم الهاتف" required>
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
                    
                    <div class="terms-checkbox">
                        <label>
                            <input type="checkbox" required>
                            أوافق على <a href="#">الشروط والأحكام</a> و <a href="#">سياسة الخصوصية</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="auth-btn">إنشاء الحساب</button>
                </form>
            </div>
        </div>
        
        <script src="JS/auth-pages.js"></script>
    </body>
    </html>