<?php
require_once '../../includes/init.php';

// التحقق من صلاحية المدير
if (!isAdmin()) {
    redirect('../../auth/login.php');
}

// جلب المنتجات
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - متجر ون بيس</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="admin-dashboard">
    <div class="admin-wrapper">
        <?php include '../sidebar.php'; ?>
        
        <main class="content">
            <header class="content-header">
                <h1><i class="fas fa-box"></i> إدارة المنتجات</h1>
                <div class="header-actions">
                    <a href="add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> إضافة منتج جديد
                    </a>
                </div>
            </header>
            
            <!-- عرض التنبيهات -->
            <?php showFlash(); ?>
            
            <!-- جدول المنتجات -->
            <div class="card">
                <div class="card-header">
                    <h3>قائمة المنتجات</h3>
                    <div class="search-box">
                        <input type="text" placeholder="ابحث عن منتج...">
                        <button><i class="fas fa-search"></i></button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الصورة</th>
                                    <th>اسم المنتج</th>
                                    <th>الفئة</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo $product['id']; ?></td>
                                    <td>
                                        <img src="../../assets/img/products/<?php echo $product['image']; ?>" 
                                             alt="<?php echo escape($product['name']); ?>" 
                                             width="50">
                                    </td>
                                    <td><?php echo escape($product['name']); ?></td>
                                    <td>
                                        <span class="badge badge-category">
                                            <?php echo escape($product['category']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($product['price'], 2); ?> ر.س</td>
                                    <td>
                                        <span class="badge badge-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($product['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit.php?id=<?php echo $product['id']; ?>" 
                                               class="btn-action btn-edit" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $product['id']; ?>" 
                                               class="btn-action btn-delete" 
                                               onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')"
                                               title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <a href="../../product.php?id=<?php echo $product['id']; ?>" 
                                               class="btn-action btn-view" 
                                               target="_blank"
                                               title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card-footer">
                    <p>إجمالي المنتجات: <?php echo count($products); ?></p>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../../assets/js/admin.js"></script>
</body>
</html>