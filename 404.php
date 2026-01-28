<?php
require_once 'config.php';
$page_title = 'الصفحة غير موجودة';
include 'templates/header.php';
?>

<div class="container" style="text-align: center; padding: 100px 20px;">
    <h1 style="font-size: 120px; color: #ccc; margin-bottom: 20px;">404</h1>
    <h2 style="margin-bottom: 20px;">الصفحة غير موجودة</h2>
    <p style="margin-bottom: 30px;">عذراً، الصفحة التي تبحث عنها غير موجودة.</p>
    <a href="<?php echo BASE_URL; ?>" class="btn" style="padding: 12px 30px;">
        العودة للرئيسية
    </a>
</div>

<?php include 'templates/footer.php'; ?>