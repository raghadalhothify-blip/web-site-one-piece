<?php
/**
 * ملف التهيئة الرئيسي
 * يتم استدعاؤه في بداية كل صفحة إدارية
 */

// منع الوصول المباشر
if (!defined('INIT_LOADED')) {
    define('INIT_LOADED', true);
}

// بدء الجلسة إذا لم تكن بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إعدادات الأخطاء
error_reporting(E_ALL);
ini_set('display_errors', 1);

// المسارات الأساسية
define('ROOT_PATH', dirname(__DIR__));
define('ADMIN_PATH', ROOT_PATH . '/admin');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

// تضمين الملفات الأساسية
require_once INCLUDES_PATH . '/config.php';
require_once INCLUDES_PATH . '/database.php';
require_once INCLUDES_PATH . '/functions.php';
require_once INCLUDES_PATH . '/auth.php';

// التحقق من تسجيل دخول المدير
check_admin_auth();

// تحديد الصفحة الحالية
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = 'لوحة التحكم';

// إعدادات اللغة
header('Content-Type: text/html; charset=utf-8');
?>