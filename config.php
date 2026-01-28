    <?php
    // إعدادات الموقع
    session_start();

    // تحديد المسار الأساسي
    $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
    $current_path = dirname($_SERVER['SCRIPT_NAME']);

    // إذا كنا في مجلد op/ نضيفه للمسار
    if (basename(dirname($_SERVER['SCRIPT_FILENAME'])) == 'op') {
        define('BASE_URL', $base_url . '/op/');
    } else {
        define('BASE_URL', $base_url . '/');
    }

    // تعريف الثوابت
    define('SITE_NAME', 'متجر ون بيس');
    define('SITE_PATH', dirname(__FILE__));

    // مسارات الملفات (تصحيح المسارات)
    define('IMG_PATH', 'img/'); // مسار نسبي
    define('CSS_PATH', 'assets/css/'); // مسار نسبي
    define('JS_PATH', 'assets/js/'); // مسار نسبي

    // مسارات كاملة للاستخدام في HTML
    define('IMG_URL', BASE_URL . 'assets/img/');
    define('CSS_URL', BASE_URL . 'assets/css/');
    define('JS_URL', BASE_URL . 'assets/js/');

    // تحديد الصفحة الحالية
    $current_page = basename($_SERVER['PHP_SELF']);

    // دالة للتحقق من الصفحة النشطة
    function isActive($page) {
        global $current_page;
        return ($current_page == $page) ? 'active' : '';
    }
    // تأكد من وجود المجلدات

    // تحميل وظائف السلة إذا كانت موجودة
    if (file_exists('includes/functions.php')) {
        include 'includes/functions.php';
    }

    ?>

