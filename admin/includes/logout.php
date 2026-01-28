<?php
require_once '../includes/init.php';

// تسجيل نشاط الخروج
if (isset($_SESSION['user_id'])) {
    log_activity('logout', 'تسجيل خروج المدير');
}

// إنهاء الجلسة
session_destroy();

// التوجيه لصفحة تسجيل الدخول
redirect('login.php');
?>