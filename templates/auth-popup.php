<!-- ===== نافذة تسجيل الدخول/إنشاء الحساب المنبثقة ===== -->
<div class="auth-popup" id="authPopup">
    <div class="auth-container">
        <!-- خلفية سفينة القراصنة -->
        <div class="auth-background"></div>
        
        <!-- نموذج إنشاء حساب -->
        <div class="auth-form" id="signupForm">
            <div class="close-btn" id="closeAuth">
                <i class="fas fa-times"></i>
            </div>
            
            <!-- صورة لوفي في الأعلى -->
            <div class="character-image">
                <img src="<?php echo IMG_PATH; ?>/luffy.png" alt="لوفي">
            </div>
            
            <h2>إنشاء حساب جديد</h2>
            
            <form id="signupFormElements">
                <div class="input-group">
                    <div class="icon-wrapper">
                        <img src="<?php echo IMG_PATH; ?>/user-icon.png" alt="شخصية" style="width: 24px; height: 24px; border-radius: 50%;">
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
        
        <!-- نموذج تسجيل الدخول -->
        <div class="auth-form" id="loginForm" style="display: none;">
            <div class="close-btn" id="closeAuth2">
                <i class="fas fa-times"></i>
            </div>
            
            <!-- صورة زورو في الأعلى -->
            <div class="character-image">
                <img src="<?php echo IMG_PATH; ?>/zoro.png" alt="زورو">
            </div>
            
            <h2>تسجيل الدخول</h2>
            
            <form id="loginFormElements">
                <div class="input-group">
                    <div class="icon-wrapper">
                        <img src="<?php echo IMG_PATH; ?>/user-icon2.png" alt="شخصية" style="width: 24px; height: 24px; border-radius: 50%;">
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