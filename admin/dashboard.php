<?php
require_once '../includes/init.php';

// التحقق من صلاحية المدير
if (!isAdmin()) {
    redirect('auth/login.php');
}

// جلب الإحصائيات
$products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(total) FROM orders WHERE status = 'delivered'")->fetchColumn();

$recent_orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - متجر ون بيس</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="admin-dashboard">
    <div class="admin-wrapper">
        <!-- الشريط الجانبي -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-ghost"></i> ون بيس</h2>
                <p>لوحة التحكم</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                </a>
                <a href="products/index.php">
                    <i class="fas fa-box"></i> المنتجات
                </a>
                <a href="orders/index.php">
                    <i class="fas fa-shopping-cart"></i> الطلبات
                </a>
                <a href="categories/index.php">
                    <i class="fas fa-tags"></i> الفئات
                </a>
                <a href="users/index.php">
                    <i class="fas fa-users"></i> المستخدمين
                </a>
                <a href="blog/posts/index.php">
                    <i class="fas fa-blog"></i> المدونة
                </a>
                <a href="settings.php">
                    <i class="fas fa-cog"></i> الإعدادات
                </a>
                <a href="../index.php" class="back-to-site">
                    <i class="fas fa-external-link-alt"></i> العودة للموقع
                </a>
                <a href="../auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </a>
            </nav>
        </aside>
        
        <!-- المحتوى الرئيسي -->
        <main class="content">
            <header class="content-header">
                <h1><i class="fas fa-tachometer-alt"></i> لوحة التحكم</h1>
                <div class="user-info">
                    <span><?php echo escape($_SESSION['username']); ?></span>
                    <i class="fas fa-user-circle"></i>
                </div>
            </header>
            
            <!-- بطاقات الإحصائيات -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $products_count; ?></h3>
                        <p>المنتجات</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $orders_count; ?></h3>
                        <p>الطلبات</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $users_count; ?></h3>
                        <p>المستخدمين</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($revenue ?? 0, 2); ?> ر.س</h3>
                        <p>الإيرادات</p>
                    </div>
                </div>
            </div>
            
            <!-- الأقسام الحديثة -->
            <div class="recent-sections">
                <div class="recent-orders">
                    <h3><i class="fas fa-clock"></i> أحدث الطلبات</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>المستخدم</th>
                                    <th>المجموع</th>
                                    <th>الحالة</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td>مستخدم <?php echo $order['user_id']; ?></td>
                                    <td><?php echo number_format($order['total'], 2); ?> ر.س</td>
                                    <td>
                                        <span class="status status-<?php echo $order['status']; ?>">
                                            <?php echo $order['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="orders/view.php?id=<?php echo $order['id']; ?>" class="btn-view">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="recent-products">
                    <h3><i class="fas fa-box"></i> أحدث المنتجات</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>الصورة</th>
                                    <th>الاسم</th>
                                    <th>السعر</th>
                                    <th>الفئة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_products as $product): ?>
                                <tr>
                                    <td>
                                        <img src="../assets/img/products/<?php echo $product['image']; ?>" 
                                             alt="<?php echo escape($product['name']); ?>" 
                                             width="50">
                                    </td>
                                    <td><?php echo escape($product['name']); ?></td>
                                    <td><?php echo number_format($product['price'], 2); ?> ر.س</td>
                                    <td><?php echo escape($product['category']); ?></td>
                                    <td>
                                        <a href="products/edit.php?id=<?php echo $product['id']; ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>