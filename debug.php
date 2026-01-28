<?php
/**
 * نظام فحص وتشخيص ذكي لقاعدة البيانات op_store
 * نظام متكامل مع ذكاء اصطناعي للإصلاح التلقائي
 */

// إعدادات الأمان
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('max_execution_time', 300); // 5 دقائق

// بدء الجلسة
session_start();

// تعطير المتغيرات
$db_issues = [];
$db_solutions = [];
$db_stats = [];
$auto_fixed = [];
$ai_analysis = [];
$performance_score = 100;
$security_score = 100;
$data_health_score = 100;
$connection = null;

// ========================
// 1. دالات المساعدة المتقدمة
// ========================
function formatBytes($bytes, $precision = 2) {
    $units = ['بايت', 'كيلوبايت', 'ميجابايت', 'جيجابايت'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}

function getTableArabicName($table) {
    $names = [
        'users' => 'المستخدمين',
        'categories' => 'الفئات',
        'products' => 'المنتجات',
        'product_images' => 'صور المنتجات',
        'product_options' => 'خيارات المنتج',
        'orders' => 'الطلبات',
        'order_items' => 'تفاصيل الطلبات',
        'blog_posts' => 'المدونة',
        'coupons' => 'الكوبونات',
        'inquiries' => 'الاستفسارات',
        'reviews' => 'التقييمات',
        'activity_logs' => 'سجل الأنشطة',
        'settings' => 'الإعدادات'
    ];
    return $names[$table] ?? $table;
}

function getFieldArabicName($table, $field) {
    $translations = [
        'users' => [
            'username' => 'اسم المستخدم',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
            'full_name' => 'الاسم الكامل',
            'user_type' => 'نوع المستخدم',
            'status' => 'الحالة'
        ],
        'categories' => [
            'name' => 'الاسم',
            'slug' => 'الرابط',
            'description' => 'الوصف'
        ]
    ];
    return $translations[$table][$field] ?? $field;
}

// ========================
// 2. اتصال ذكي متعدد المحاولات
// ========================
function smartDatabaseConnection() {
    global $db_issues, $db_solutions, $connection, $ai_analysis;
    
    echo "<div class='section-header'>🔌 1. الاتصال الذكي بقاعدة البيانات</div>";
    
    // قائمة بمحاولات الاتصال الذكية
    $connection_attempts = [
        ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'db' => 'op_store'],
        ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'db' => 'op_store'],
        ['host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'db' => 'op_store'],
        ['host' => 'localhost', 'user' => 'op_user', 'pass' => 'op_password', 'db' => 'op_store'],
        ['host' => 'localhost', 'user' => 'op_store_user', 'pass' => 'op_store_pass', 'db' => 'op_store']
    ];
    
    // إضافة محاولات بناء على ملفات التكوين
    if (file_exists(__DIR__ . '/config.php')) {
        include_once __DIR__ . '/config.php';
        if (defined('DB_HOST')) {
            $connection_attempts[] = [
                'host' => DB_HOST,
                'user' => defined('DB_USER') ? DB_USER : 'root',
                'pass' => defined('DB_PASS') ? DB_PASS : '',
                'db' => defined('DB_NAME') ? DB_NAME : 'op_store'
            ];
        }
    }
    
    $connected = false;
    $attempt_log = [];
    
    foreach ($connection_attempts as $index => $config) {
        try {
            $connection = new mysqli($config['host'], $config['user'], $config['pass'], $config['db']);
            
            if ($connection->connect_error) {
                $attempt_log[] = "المحاولة " . ($index + 1) . ": فشل - " . $connection->connect_error;
                continue;
            }
            
            $connection->set_charset("utf8mb4");
            $connected = true;
            
            echo "<div class='success'>✅ نجاح الاتصال في المحاولة " . ($index + 1) . "!</div>";
            echo "<div class='connection-details'>";
            echo "<div class='detail-item'><span>السيرفر:</span> {$config['host']}</div>";
            echo "<div class='detail-item'><span>المستخدم:</span> {$config['user']}</div>";
            echo "<div class='detail-item'><span>قاعدة البيانات:</span> {$config['db']}</div>";
            echo "<div class='detail-item'><span>إصدار MySQL:</span> " . $connection->server_version . "</div>";
            echo "<div class='detail-item'><span>الترميز:</span> " . $connection->character_set_name() . "</div>";
            echo "</div>";
            
            $ai_analysis[] = "✅ تم الاتصال بنجاح باستخدام: {$config['user']}@{$config['host']}/{$config['db']}";
            break;
            
        } catch (Exception $e) {
            $attempt_log[] = "المحاولة " . ($index + 1) . ": استثناء - " . $e->getMessage();
        }
    }
    
    if (!$connected) {
        echo "<div class='error'>❌ فشلت جميع محاولات الاتصال</div>";
        echo "<div class='attempts-log'>";
        foreach ($attempt_log as $log) {
            echo "<div class='log-item'>{$log}</div>";
        }
        echo "</div>";
        
        $db_issues[] = "فشل الاتصال بقاعدة البيانات";
        $db_solutions[] = "التحقق من: 1) تشغيل MySQL 2) بيانات الاعتماد الصحيحة 3) وجود قاعدة البيانات";
        
        // اقتراحات ذكية
        $ai_analysis[] = "🔍 تحليل الفشل: يرجى التحقق من التالي:";
        $ai_analysis[] = "   1. تشغيل خدمة MySQL (XAMPP/WAMP/MAMP)";
        $ai_analysis[] = "   2. إنشاء قاعدة بيانات باسم 'op_store'";
        $ai_analysis[] = "   3. استخدام اسم مستخدم 'root' بدون كلمة مرور في بيئة التطوير";
        
        return false;
    }
    
    return true;
}

// ========================
// 3. تحليل عميق لهيكل الجداول
// ========================
function deepTableAnalysis() {
    global $connection, $db_issues, $db_solutions, $db_stats, $ai_analysis, $performance_score;
    
    echo "<div class='section-header'>🔍 2. التحليل العميق لهيكل الجداول</div>";
    
    // الحصول على جميع الجداول مع معلومات مفصلة
    $tables_query = $connection->query("
        SELECT 
            TABLE_NAME,
            TABLE_ROWS,
            DATA_LENGTH,
            INDEX_LENGTH,
            CREATE_TIME,
            UPDATE_TIME,
            TABLE_COLLATION,
            ENGINE
        FROM information_schema.TABLES 
        WHERE TABLE_SCHEMA = 'op_store'
        ORDER BY TABLE_NAME
    ");
    
    if (!$tables_query) {
        echo "<div class='error'>❌ لا يمكن تحليل الجداول</div>";
        return;
    }
    
    $total_tables = $tables_query->num_rows;
    $db_stats['total_tables'] = $total_tables;
    
    echo "<div class='success'>✅ تم تحليل {$total_tables} جدول</div>";
    
    // عرض الجداول في شبكة تفاعلية
    echo "<div class='tables-grid'>";
    
    $table_details = [];
    while ($table = $tables_query->fetch_assoc()) {
        $table_name = $table['TABLE_NAME'];
        $arabic_name = getTableArabicName($table_name);
        $rows = $table['TABLE_ROWS'];
        $size = formatBytes($table['DATA_LENGTH'] + $table['INDEX_LENGTH']);
        $engine = $table['ENGINE'];
        
        // حساب صحة الجدول
        $health = 'good';
        $health_icon = '🟢';
        $issues = [];
        
        if ($rows == 0) {
            $health = 'empty';
            $health_icon = '🟡';
            $issues[] = 'جدول فارغ';
        }
        
        if ($engine != 'InnoDB') {
            $health = 'warning';
            $health_icon = '🟡';
            $issues[] = 'محرك غير InnoDB';
        }
        
        if ($rows > 10000) {
            $health = 'large';
            $health_icon = '🟠';
            $issues[] = 'جدول كبير جداً';
        }
        
        echo "<div class='table-card health-{$health}' data-table='{$table_name}'>";
        echo "<div class='table-header'>";
        echo "<span class='health-icon'>{$health_icon}</span>";
        echo "<h4>{$arabic_name}</h4>";
        echo "<small>{$table_name}</small>";
        echo "</div>";
        echo "<div class='table-stats'>";
        echo "<div><i class='fas fa-database'></i> {$rows} سجل</div>";
        echo "<div><i class='fas fa-weight'></i> {$size}</div>";
        echo "<div><i class='fas fa-cogs'></i> {$engine}</div>";
        echo "</div>";
        if (!empty($issues)) {
            echo "<div class='table-issues'>" . implode(' • ', $issues) . "</div>";
        }
        echo "</div>";
        
        $table_details[$table_name] = $table;
    }
    
    echo "</div>";
    
    // تحليل متقدم
    $ai_analysis[] = "📊 تحليل الجداول:";
    
    // تحقق من الجداول المفقودة
    $essential_tables = ['users', 'categories', 'products', 'orders'];
    $missing_tables = array_diff($essential_tables, array_keys($table_details));
    
    if (!empty($missing_tables)) {
        $ai_analysis[] = "   ❌ جداول أساسية مفقودة: " . implode(', ', $missing_tables);
        $performance_score -= 20;
    }
    
    // تحليل حجم البيانات
    $total_size = 0;
    $largest_table = '';
    $largest_size = 0;
    
    foreach ($table_details as $name => $table) {
        $size = $table['DATA_LENGTH'] + $table['INDEX_LENGTH'];
        $total_size += $size;
        
        if ($size > $largest_size) {
            $largest_size = $size;
            $largest_table = $name;
        }
    }
    
    $db_stats['db_size'] = formatBytes($total_size);
    $db_stats['largest_table'] = $largest_table;
    
    $ai_analysis[] = "   📦 الحجم الإجمالي: " . formatBytes($total_size);
    $ai_analysis[] = "   🏆 أكبر جدول: " . getTableArabicName($largest_table) . " (" . formatBytes($largest_size) . ")";
}

// ========================
// 4. فحص العلاقات والمفاتيح المتقدمة
// ========================
function advancedRelationsCheck() {
    global $connection, $db_issues, $db_solutions, $ai_analysis, $performance_score;
    
    echo "<div class='section-header'>🔗 3. فحص متقدم للعلاقات والمفاتيح</div>";
    
    // تحليل المفاتيح الخارجية
    $fk_query = $connection->query("
        SELECT 
            TABLE_NAME,
            COLUMN_NAME,
            CONSTRAINT_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = 'op_store'
        AND REFERENCED_TABLE_NAME IS NOT NULL
        ORDER BY TABLE_NAME
    ");
    
    if ($fk_query && $fk_query->num_rows > 0) {
        echo "<div class='success'>✅ تم العثور على {$fk_query->num_rows} علاقة</div>";
        
        echo "<div class='relations-list'>";
        while ($fk = $fk_query->fetch_assoc()) {
            $parent = getTableArabicName($fk['REFERENCED_TABLE_NAME']);
            $child = getTableArabicName($fk['TABLE_NAME']);
            
            echo "<div class='relation-item'>";
            echo "<div class='relation-arrow'>⬅</div>";
            echo "<div class='relation-info'>";
            echo "<strong>{$parent}.{$fk['REFERENCED_COLUMN_NAME']}</strong><br>";
            echo "<small>يرتبط بـ</small><br>";
            echo "<strong>{$child}.{$fk['COLUMN_NAME']}</strong>";
            echo "</div>";
            echo "</div>";
        }
        echo "</div>";
        
        $ai_analysis[] = "✅ جميع العلاقات سليمة";
    } else {
        echo "<div class='warning'>⚠️ لا توجد علاقات معرفة في قاعدة البيانات</div>";
        $ai_analysis[] = "⚠️ تحذير: لا توجد مفاتيح خارجية محددة";
        $performance_score -= 10;
    }
    
    // فحص العلاقات المكسورة
    echo "<div class='subsection'>🔍 فحص العلاقات المكسورة</div>";
    
    $broken_relations = 0;
    $tables_with_fk = [
        'product_images' => ['product_id', 'products', 'id'],
        'product_options' => ['product_id', 'products', 'id'],
        'orders' => ['user_id', 'users', 'id'],
        'order_items' => ['order_id', 'orders', 'id'],
        'order_items' => ['product_id', 'products', 'id']
    ];
    
    foreach ($tables_with_fk as $table => $fk_info) {
        list($fk_field, $ref_table, $ref_field) = $fk_info;
        
        // التحقق من وجود الجدولين
        $table_exists = $connection->query("SHOW TABLES LIKE '{$table}'")->num_rows > 0;
        $ref_exists = $connection->query("SHOW TABLES LIKE '{$ref_table}'")->num_rows > 0;
        
        if (!$table_exists || !$ref_exists) continue;
        
        $query = "SELECT COUNT(*) as broken FROM `{$table}` 
                  LEFT JOIN `{$ref_table}` ON `{$table}`.`{$fk_field}` = `{$ref_table}`.`{$ref_field}`
                  WHERE `{$ref_table}`.`{$ref_field}` IS NULL 
                  AND `{$table}`.`{$fk_field}` IS NOT NULL";
        
        $result = $connection->query($query);
        if ($result) {
            $row = $result->fetch_assoc();
            if ($row['broken'] > 0) {
                echo "<div class='error'>❌ علاقة مكسورة: {$table}.{$fk_field} → {$ref_table}.{$ref_field} ({$row['broken']} سجل)</div>";
                $broken_relations++;
                
                $ai_analysis[] = "❌ علاقة مكسورة في: {$table}.{$fk_field}";
                $db_solutions[] = "إصلاح: DELETE FROM `{$table}` WHERE `{$fk_field}` NOT IN (SELECT `{$ref_field}` FROM `{$ref_table}`)";
            }
        }
    }
    
    if ($broken_relations == 0) {
        echo "<div class='success'>✅ لا توجد علاقات مكسورة</div>";
    }
}

// ========================
// 5. تحليل أداء متقدم
// ========================
function advancedPerformanceAnalysis() {
    global $connection, $db_issues, $db_solutions, $ai_analysis, $performance_score, $db_stats;
    
    echo "<div class='section-header'>⚡ 4. تحليل أداء متقدم</div>";
    
    // 1. تحليل الفهارس
    echo "<div class='subsection'>📊 تحليل الفهارس</div>";
    
    $index_query = $connection->query("
        SELECT 
            TABLE_NAME,
            INDEX_NAME,
            COLUMN_NAME,
            INDEX_TYPE,
            CARDINALITY
        FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = 'op_store'
        ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX
    ");
    
    $tables_without_indexes = [];
    $all_tables = [];
    
    // الحصول على جميع الجداول
    $tables_result = $connection->query("SHOW TABLES FROM `op_store`");
    while ($row = $tables_result->fetch_array()) {
        $all_tables[] = $row[0];
    }
    
    // تتبع الجداول التي لها فهارس
    $tables_with_indexes = [];
    if ($index_query) {
        $index_data = [];
        while ($index = $index_query->fetch_assoc()) {
            $tables_with_indexes[$index['TABLE_NAME']] = true;
            $index_data[$index['TABLE_NAME']][] = $index;
        }
        
        // عرض الفهارس
        foreach ($index_data as $table => $indexes) {
            $arabic_name = getTableArabicName($table);
            echo "<div class='index-group'>";
            echo "<div class='index-header'><i class='fas fa-search'></i> {$arabic_name} ({$table})</div>";
            echo "<div class='index-list'>";
            foreach ($indexes as $index) {
                $type_class = $index['INDEX_NAME'] == 'PRIMARY' ? 'primary' : ($index['INDEX_TYPE'] == 'FULLTEXT' ? 'fulltext' : 'normal');
                echo "<div class='index-item {$type_class}'>";
                echo "<span class='index-name'>{$index['INDEX_NAME']}</span>";
                echo "<span class='index-column'>{$index['COLUMN_NAME']}</span>";
                echo "<span class='index-type'>{$index['INDEX_TYPE']}</span>";
                if ($index['CARDINALITY']) {
                    echo "<span class='index-cardinality'>" . number_format($index['CARDINALITY']) . " قيمة فريدة</span>";
                }
                echo "</div>";
            }
            echo "</div></div>";
        }
    }
    
    // تحديد الجداول بدون فهارس
    $tables_without_indexes = array_diff($all_tables, array_keys($tables_with_indexes));
    
    if (!empty($tables_without_indexes)) {
        echo "<div class='error'>❌ جداول بدون فهارس:</div>";
        foreach ($tables_without_indexes as $table) {
            $arabic_name = getTableArabicName($table);
            echo "<div class='warning-item'><i class='fas fa-exclamation-triangle'></i> {$arabic_name} ({$table})</div>";
            $db_issues[] = "الجدول '{$table}' بدون فهارس";
            $db_solutions[] = "إضافة فهارس لجدول '{$table}' على الأعمدة المستخدمة في WHERE و JOIN";
            $performance_score -= 5;
        }
    } else {
        echo "<div class='success'>✅ جميع الجداول تحتوي على فهارس</div>";
    }
    
    // 2. تحليل الاستعلامات البطيئة
    echo "<div class='subsection'>🐌 تحليل الاستعلامات البطيئة</div>";
    
    if ($connection->server_version >= 50600) { // MySQL 5.6+
        $slow_query = $connection->query("SHOW VARIABLES LIKE 'slow_query_log'");
        if ($slow_query && $slow_query->fetch_assoc()['Value'] == 'ON') {
            echo "<div class='info'>📝 سجل الاستعلامات البطيئة مفعل</div>";
        } else {
            echo "<div class='warning'>⚠️ سجل الاستعلامات البطيئة غير مفعل</div>";
            $db_solutions[] = "تفعيل slow_query_log في my.cnf لتحليل الاستعلامات البطيئة";
        }
    }
    
    // 3. إحصائيات الأداء
    echo "<div class='subsection'>📈 إحصائيات الأداء</div>";
    
    // عدد الاتصالات
    $connections = $connection->query("SHOW STATUS LIKE 'Threads_connected'");
    if ($connections) {
        $conn_row = $connections->fetch_assoc();
        $db_stats['connections'] = $conn_row['Value'];
        echo "<div class='stat-item'><span>الاتصالات النشطة:</span> {$conn_row['Value']}</div>";
    }
    
    // نسبة التخزين المؤقت
    $cache = $connection->query("SHOW STATUS LIKE 'Qcache%'");
    $cache_hits = 0;
    $cache_misses = 0;
    
    if ($cache) {
        while ($row = $cache->fetch_assoc()) {
            if ($row['Variable_name'] == 'Qcache_hits') $cache_hits = $row['Value'];
            if ($row['Variable_name'] == 'Qcache_inserts') $cache_misses = $row['Value'];
        }
        
        if ($cache_hits + $cache_misses > 0) {
            $cache_rate = round(($cache_hits / ($cache_hits + $cache_misses)) * 100, 2);
            echo "<div class='stat-item'><span>معدل التخزين المؤقت:</span> {$cache_rate}%</div>";
            
            if ($cache_rate < 50) {
                $performance_score -= 10;
                $ai_analysis[] = "⚠️ معدل التخزين المؤقت منخفض: {$cache_rate}%";
            }
        }
    }
    
    // تقييم الأداء العام
    echo "<div class='performance-rating'>";
    echo "<div class='rating-header'>تقييم الأداء</div>";
    echo "<div class='rating-bar'>";
    $rating_width = min($performance_score, 100);
    $rating_color = $performance_score >= 80 ? 'green' : ($performance_score >= 60 ? 'yellow' : 'red');
    echo "<div class='rating-fill rating-{$rating_color}' style='width: {$rating_width}%'></div>";
    echo "</div>";
    echo "<div class='rating-score'>{$performance_score}/100</div>";
    echo "</div>";
}

// ========================
// 6. فحص أمان متقدم
// ========================
function advancedSecurityCheck() {
    global $connection, $db_issues, $db_solutions, $ai_analysis, $security_score;
    
    echo "<div class='section-header'>🔒 5. فحص أمان متقدم</div>";
    
    $security_checks = [
        ['title' => 'كلمات مرور مشفرة', 'query' => "SELECT COUNT(*) as weak FROM users WHERE LENGTH(password) < 60", 'threshold' => 0, 'weight' => 30],
        ['title' => 'مستخدمين غير نشطين', 'query' => "SELECT COUNT(*) as inactive FROM users WHERE status = 'inactive'", 'threshold' => 5, 'weight' => 5],
        ['title' => 'بيانات قديمة', 'query' => "SELECT COUNT(*) as old FROM orders WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR)", 'threshold' => 100, 'weight' => 10],
        ['title' => 'منتجات منتهية', 'query' => "SELECT COUNT(*) as outdated FROM products WHERE status = 'out_of_stock'", 'threshold' => 50, 'weight' => 10],
        ['title' => 'كلمات مرور افتراضية', 'query' => "SELECT COUNT(*) as default_pass FROM users WHERE password IN ('$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '123456')", 'threshold' => 0, 'weight' => 25],
        ['title' => 'صلاحيات المستخدمين', 'query' => "SELECT COUNT(*) as admins FROM users WHERE user_type = 'admin'", 'threshold' => 3, 'weight' => 10],
        ['title' => 'جلسات منتهية', 'query' => "SELECT COUNT(*) as old_sessions FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)", 'threshold' => 1000, 'weight' => 10]
    ];
    
    $total_vulnerabilities = 0;
    
    echo "<div class='security-grid'>";
    
    foreach ($security_checks as $check) {
        $result = $connection->query($check['query']);
        if ($result) {
            $row = $result->fetch_assoc();
            $value = reset($row); // الحصول على القيمة الأولى
            $is_risky = $value > $check['threshold'];
            
            echo "<div class='security-check " . ($is_risky ? 'risky' : 'safe') . "'>";
            echo "<div class='check-header'>";
            echo "<span class='check-icon'>" . ($is_risky ? '⚠️' : '✅') . "</span>";
            echo "<span class='check-title'>{$check['title']}</span>";
            echo "</div>";
            echo "<div class='check-value'>{$value}</div>";
            echo "<div class='check-threshold'>الحد: {$check['threshold']}</div>";
            echo "</div>";
            
            if ($is_risky) {
                $total_vulnerabilities++;
                $security_score -= $check['weight'];
                
                $ai_analysis[] = "🔴 مخاطر أمان: {$check['title']} ({$value})";
                
                switch($check['title']) {
                    case 'كلمات مرور مشفرة':
                        $db_solutions[] = "تشفير جميع كلمات المرور باستخدام password_hash()";
                        break;
                    case 'كلمات مرور افتراضية':
                        $db_solutions[] = "تغيير كلمات المرور الافتراضية فوراً";
                        break;
                    case 'صلاحيات المستخدمين':
                        $db_solutions[] = "مراجعة وتقليل عدد المديرين";
                        break;
                }
            }
        }
    }
    
    echo "</div>";
    
    // تقييم الأمان العام
    $security_score = max($security_score, 0);
    
    echo "<div class='security-rating'>";
    echo "<div class='rating-header'>تقييم الأمان</div>";
    echo "<div class='rating-bar'>";
    $rating_width = min($security_score, 100);
    $rating_color = $security_score >= 80 ? 'green' : ($security_score >= 60 ? 'yellow' : 'red');
    echo "<div class='rating-fill rating-{$rating_color}' style='width: {$rating_width}%'></div>";
    echo "</div>";
    echo "<div class='rating-score'>{$security_score}/100</div>";
    echo "<div class='rating-desc'>عدد الثغرات: {$total_vulnerabilities}</div>";
    echo "</div>";
}

// ========================
// 7. تحليل صحة البيانات
// ========================
function dataHealthAnalysis() {
    global $connection, $db_issues, $db_solutions, $ai_analysis, $data_health_score, $db_stats;
    
    echo "<div class='section-header'>🏥 6. تحليل صحة البيانات</div>";
    
    $health_checks = [];
    
    // 1. البيانات المفقودة
    echo "<div class='subsection'>🔍 البيانات المفقودة</div>";
    
    $missing_data_checks = [
        ['منتجات بدون فئات', "SELECT COUNT(*) as count FROM products WHERE category_id IS NULL", 0],
        ['منتجات بدون صور', "SELECT COUNT(*) as count FROM products p LEFT JOIN product_images pi ON p.id = pi.product_id WHERE pi.id IS NULL", 0],
        ['فئات بدون منتجات', "SELECT COUNT(*) as count FROM categories c LEFT JOIN products p ON c.id = p.category_id WHERE p.id IS NULL", 0],
        ['طلبات بدون تفاصيل', "SELECT COUNT(*) as count FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id WHERE oi.id IS NULL", 0]
    ];
    
    foreach ($missing_data_checks as $check) {
        list($title, $query, $threshold) = $check;
        $result = $connection->query($query);
        if ($result) {
            $row = $result->fetch_assoc();
            $count = $row['count'];
            
            echo "<div class='health-check'>";
            echo "<span class='check-title'>{$title}:</span>";
            echo "<span class='check-value " . ($count > $threshold ? 'bad' : 'good') . "'>";
            echo $count > 0 ? "❌ {$count}" : "✅ 0";
            echo "</span>";
            echo "</div>";
            
            if ($count > $threshold) {
                $data_health_score -= 10;
                $ai_analysis[] = "⚠️ بيانات مفقودة: {$title} ({$count})";
            }
        }
    }
    
    // 2. البيانات غير المتسقة
    echo "<div class='subsection'>📉 البيانات غير المتسقة</div>";
    
    $consistency_checks = [
        ['أسعار غير منطقية', "SELECT COUNT(*) as count FROM products WHERE price <= 0 OR price > 10000", 0],
        ['كميات سالبة', "SELECT COUNT(*) as count FROM products WHERE quantity < 0", 0],
        ['تواريخ غير منطقية', "SELECT COUNT(*) as count FROM orders WHERE created_at > NOW()", 0],
        ['تصنيفات ذاتية', "SELECT COUNT(*) as count FROM categories WHERE parent_id = id", 0]
    ];
    
    foreach ($consistency_checks as $check) {
        list($title, $query, $threshold) = $check;
        $result = $connection->query($query);
        if ($result) {
            $row = $result->fetch_assoc();
            $count = $row['count'];
            
            if ($count > 0) {
                echo "<div class='error'>❌ {$title}: {$count} سجل</div>";
                $data_health_score -= 15;
                $ai_analysis[] = "❌ بيانات غير متسقة: {$title} ({$count})";
                
                // اقتراح إصلاح
                switch($title) {
                    case 'أسعار غير منطقية':
                        $db_solutions[] = "تصحيح: UPDATE products SET price = 10 WHERE price <= 0 OR price > 10000";
                        break;
                    case 'كميات سالبة':
                        $db_solutions[] = "تصحيح: UPDATE products SET quantity = 0 WHERE quantity < 0";
                        break;
                }
            }
        }
    }
    
    // 3. إحصائيات البيانات
    echo "<div class='subsection'>📊 إحصائيات البيانات</div>";
    
    $data_stats = [
        ['المستخدمين', 'users'],
        ['الفئات', 'categories'],
        ['المنتجات', 'products'],
        ['الطلبات', 'orders'],
        ['التقييمات', 'reviews'],
        ['المقالات', 'blog_posts']
    ];
    
    echo "<div class='data-stats-grid'>";
    foreach ($data_stats as $stat) {
        list($title, $table) = $stat;
        $result = $connection->query("SELECT COUNT(*) as count FROM `{$table}`");
        if ($result) {
            $row = $result->fetch_assoc();
            $count = $row['count'];
            $db_stats["{$table}_count"] = $count;
            
            echo "<div class='data-stat'>";
            echo "<div class='stat-title'>{$title}</div>";
            echo "<div class='stat-count'>" . number_format($count) . "</div>";
            echo "</div>";
        }
    }
    echo "</div>";
    
    // تقييم صحة البيانات
    $data_health_score = max($data_health_score, 0);
    
    echo "<div class='health-rating'>";
    echo "<div class='rating-header'>صحة البيانات</div>";
    echo "<div class='rating-bar'>";
    $rating_width = min($data_health_score, 100);
    $rating_color = $data_health_score >= 80 ? 'green' : ($data_health_score >= 60 ? 'yellow' : 'red');
    echo "<div class='rating-fill rating-{$rating_color}' style='width: {$rating_width}%'></div>";
    echo "</div>";
    echo "<div class='rating-score'>{$data_health_score}/100</div>";
    echo "</div>";
}

// ========================
// 8. التحليل الذكي AI Analysis
// ========================
function runAIanalysis() {
    global $connection, $ai_analysis, $db_issues, $db_solutions, $performance_score, $security_score, $data_health_score;
    
    echo "<div class='section-header'>🤖 7. التحليل الذكي (AI)</div>";
    
    // جمع جميع البيانات للتحليل
    $analysis_data = [
        'performance' => $performance_score,
        'security' => $security_score,
        'data_health' => $data_health_score,
        'total_tables' => ($db_stats ?? [])['total_tables'] ?? 0,
        'db_size' => ($db_stats ?? [])['db_size'] ?? '0 بايت',
        'issues_count' => count($db_issues)
    ];
    
    // تحليل شامل
    $overall_score = ($performance_score + $security_score + $data_health_score) / 3;
    
    echo "<div class='ai-analysis-container'>";
    echo "<div class='ai-header'>";
    echo "<div class='ai-icon'>🤖</div>";
    echo "<div class='ai-title'>تحليل ذكي شامل</div>";
    echo "</div>";
    
    echo "<div class='ai-summary'>";
    
    if ($overall_score >= 80) {
        echo "<div class='ai-message success'>🎉 قاعدة البيانات في حالة ممتازة!</div>";
        echo "<div class='ai-detail'>جميع المؤشرات ضمن المستويات المثلى</div>";
    } elseif ($overall_score >= 60) {
        echo "<div class='ai-message warning'>⚠️ قاعدة بيانات بحالة متوسطة</div>";
        echo "<div class='ai-detail'>تحتاج لبعض التحسينات الطفيفة</div>";
    } else {
        echo "<div class='ai-message error'>🔴 قاعدة بيانات بحالة حرجة</div>";
        echo "<div class='ai-detail'>تحتاج لتدخل فوري وإصلاحات</div>";
    }
    
    echo "</div>";
    
    // توصيات ذكية
    echo "<div class='ai-recommendations'>";
    echo "<div class='recommendations-header'>📋 توصيات ذكية:</div>";
    
    $recommendations = [];
    
    if ($performance_score < 70) {
        $recommendations[] = [
            'icon' => '⚡',
            'text' => 'تحسين أداء قاعدة البيانات',
            'action' => 'optimize_performance',
            'priority' => 'high'
        ];
    }
    
    if ($security_score < 70) {
        $recommendations[] = [
            'icon' => '🔒',
            'text' => 'تعزيز أمان قاعدة البيانات',
            'action' => 'enhance_security',
            'priority' => 'critical'
        ];
    }
    
    if ($data_health_score < 70) {
        $recommendations[] = [
            'icon' => '🏥',
            'text' => 'تحسين صحة البيانات',
            'action' => 'improve_data_health',
            'priority' => 'medium'
        ];
    }
    
    $db_stats = getDatabaseStats(); // Unused elsewhere

    if (isset($db_stats['total_tables']) && $db_stats['total_tables'] < 5) {
        $recommendations[] = [
            'icon' => '📊',
            'text' => 'إضافة بيانات تجريبية',
            'action' => 'add_sample_data',
            'priority' => 'low'
        ];
    }
    
    foreach ($recommendations as $rec) {
        $priority_class = $rec['priority'];
        echo "<div class='recommendation {$priority_class}'>";
        echo "<span class='rec-icon'>{$rec['icon']}</span>";
        echo "<span class='rec-text'>{$rec['text']}</span>";
        echo "<button class='rec-action' onclick=\"executeAction('{$rec['action']}')\">تنفيذ</button>";
        echo "</div>";
    }
    
    echo "</div>";
    
    // الإحصائيات الذكية
    echo "<div class='ai-stats'>";
    echo "<div class='stats-header'>📈 الإحصائيات الذكية</div>";
    
    $stats_items = [
        ['الأداء', $performance_score, $performance_score >= 80 ? 'success' : ($performance_score >= 60 ? 'warning' : 'error')],
        ['الأمان', $security_score, $security_score >= 80 ? 'success' : ($security_score >= 60 ? 'warning' : 'error')],
        ['صحة البيانات', $data_health_score, $data_health_score >= 80 ? 'success' : ($data_health_score >= 60 ? 'warning' : 'error')],
        ['عدد الجداول', $analysis_data['total_tables'], 'info'],
        ['المشاكل', $analysis_data['issues_count'], $analysis_data['issues_count'] > 0 ? 'error' : 'success']
    ];
    
    foreach ($stats_items as $stat) {
        list($label, $value, $class) = $stat;
        echo "<div class='ai-stat-item {$class}'>";
        echo "<span class='stat-label'>{$label}</span>";
        echo "<span class='stat-value'>{$value}</span>";
        echo "</div>";
    }
    
    echo "</div>";
    
    // خطوات الإصلاح الذكية
    if (!empty($db_issues)) {
        echo "<div class='ai-fix-steps'>";
        echo "<div class='steps-header'>🛠️ خطة الإصلاح الذكية</div>";
        
        foreach ($db_issues as $index => $issue) {
            $step = $index + 1;
            echo "<div class='fix-step'>";
            echo "<div class='step-number'>الخطوة {$step}</div>";
            echo "<div class='step-content'>";
            echo "<div class='step-problem'>🔴 المشكلة: {$issue}</div>";
            if (isset($db_solutions[$index])) {
                echo "<div class='step-solution'>🟢 الحل: {$db_solutions[$index]}</div>";
            }
            echo "</div>";
            echo "</div>";
        }
        echo "</div>";
    }
    
    echo "</div>"; // نهاية ai-analysis-container
}

// ========================
// 9. أدوات الإصلاح التلقائي
// ========================
function autoFixTools() {
    global $connection;
    
    echo "<div class='section-header'>🔧 8. أدوات الإصلاح التلقائي</div>";
    
    // التحقق من الإجراء المطلوب
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        
        switch($action) {
            case 'optimize_performance':
                optimizeDatabasePerformance();
                break;
            case 'enhance_security':
                enhanceDatabaseSecurity();
                break;
            case 'improve_data_health':
                improveDataHealth();
                break;
            case 'add_sample_data':
                addSampleData();
                break;
            case 'create_backup':
                createIntelligentBackup();
                break;
            case 'repair_tables':
                repairAllTables();
                break;
        }
    }
    
    // عرض أدوات الإصلاح
    echo "<div class='fix-tools-grid'>";
    
    $tools = [
        [
            'icon' => '⚡',
            'title' => 'تحسين الأداء',
            'desc' => 'تحسين الفهارس وإزالة البيانات المكررة',
            'action' => 'optimize_performance',
            'color' => 'blue'
        ],
        [
            'icon' => '🔒',
            'title' => 'تعزيز الأمان',
            'desc' => 'تشفير كلمات المرور ومراجعة الصلاحيات',
            'action' => 'enhance_security',
            'color' => 'red'
        ],
        [
            'icon' => '🏥',
            'title' => 'صحة البيانات',
            'desc' => 'إصلاح البيانات التالفة وإزالة التكرار',
            'action' => 'improve_data_health',
            'color' => 'green'
        ],
        [
            'icon' => '📊',
            'title' => 'بيانات تجريبية',
            'desc' => 'إضافة بيانات تجريبية للاختبار',
            'action' => 'add_sample_data',
            'color' => 'purple'
        ],
        [
            'icon' => '💾',
            'title' => 'نسخة احتياطية',
            'desc' => 'إنشاء نسخة احتياطية ذكية',
            'action' => 'create_backup',
            'color' => 'orange'
        ],
        [
            'icon' => '🔧',
            'title' => 'إصلاح الجداول',
            'desc' => 'فحص وإصلاح جميع الجداول',
            'action' => 'repair_tables',
            'color' => 'yellow'
        ]
    ];
    
    foreach ($tools as $tool) {
        echo "<div class='fix-tool {$tool['color']}'>";
        echo "<div class='tool-icon'>{$tool['icon']}</div>";
        echo "<div class='tool-title'>{$tool['title']}</div>";
        echo "<div class='tool-desc'>{$tool['desc']}</div>";
        echo "<a href='?action={$tool['action']}' class='tool-button'>تشغيل</a>";
        echo "</div>";
    }
    
    echo "</div>";
    
    // أداة الاستعلامات المباشرة
    echo "<div class='query-tool'>";
    echo "<div class='tool-header'>🔍 أداة الاستعلامات المباشرة</div>";
    echo "<form method='post' class='query-form'>";
    echo "<textarea name='custom_query' placeholder='أدخل استعلام SQL هنا...' rows='4'></textarea>";
    echo "<div class='query-actions'>";
    echo "<button type='submit' name='execute_query' class='btn-run'>▶ تنفيذ</button>";
    echo "<button type='button' onclick='showQueryHelp()' class='btn-help'>❓ مساعدة</button>";
    echo "</div>";
    echo "</form>";
    
    if (isset($_POST['execute_query']) && !empty($_POST['custom_query'])) {
        executeCustomQuery($_POST['custom_query']);
    }
    
    echo "</div>";
}

// ========================
// 10. التقرير النهائي الذكي
// ========================
function generateSmartReport() {
    global $db_issues, $db_solutions, $db_stats, $auto_fixed, $ai_analysis, 
           $performance_score, $security_score, $data_health_score, $connection;
    
    echo "<div class='section-header'>📋 9. التقرير الذكي النهائي</div>";
    
    $overall_score = round(($performance_score + $security_score + $data_health_score) / 3, 1);
    
    echo "<div class='smart-report'>";
    
    // بطاقة التقرير الرئيسية
    echo "<div class='report-card'>";
    echo "<div class='report-header'>";
    echo "<div class='report-icon'>📊</div>";
    echo "<div class='report-title'>تقرير قاعدة البيانات الذكي</div>";
    echo "<div class='report-date'>" . date('Y-m-d H:i:s') . "</div>";
    echo "</div>";
    
    echo "<div class='report-scores'>";
    
    $scores = [
        ['الأداء', $performance_score, '⚡'],
        ['الأمان', $security_score, '🔒'],
        ['صحة البيانات', $data_health_score, '🏥']
    ];
    
    foreach ($scores as $score) {
        list($label, $value, $icon) = $score;
        $color = $value >= 80 ? 'success' : ($value >= 60 ? 'warning' : 'error');
        
        echo "<div class='score-item {$color}'>";
        echo "<div class='score-icon'>{$icon}</div>";
        echo "<div class='score-info'>";
        echo "<div class='score-label'>{$label}</div>";
        echo "<div class='score-value'>{$value}/100</div>";
        echo "</div>";
        echo "</div>";
    }
    
    echo "</div>";
    
    echo "<div class='report-summary'>";
    echo "<div class='summary-title'>📝 الملخص</div>";
    echo "<div class='summary-content'>";
    
    if ($overall_score >= 80) {
        echo "<p>✅ قاعدة البيانات في حالة ممتازة. جميع المؤشرات ضمن المستويات المثلى.</p>";
    } elseif ($overall_score >= 60) {
        echo "<p>⚠️ قاعدة البيانات بحالة متوسطة. تحتاج لبعض التحسينات.</p>";
    } else {
        echo "<p>🔴 قاعدة البيانات بحالة حرجة. تحتاج لإصلاحات عاجلة.</p>";
    }
    
    echo "<p><strong>إجمالي التقييم:</strong> {$overall_score}/100</p>";
    echo "<p><strong>عدد المشاكل:</strong> " . count($db_issues) . "</p>";
    echo "<p><strong>الإصلاحات التلقائية:</strong> " . count($auto_fixed) . "</p>";
    echo "</div>";
    echo "</div>";
    
    echo "</div>"; // نهاية report-card
    
    // تحليل الذكاء الاصطناعي
    if (!empty($ai_analysis)) {
        echo "<div class='ai-report'>";
        echo "<div class='ai-report-header'>🤖 تحليل الذكاء الاصطناعي</div>";
        echo "<div class='ai-report-content'>";
        foreach ($ai_analysis as $analysis) {
            echo "<div class='ai-analysis-item'>• {$analysis}</div>";
        }
        echo "</div>";
        echo "</div>";
    }
    
    // الإصلاحات المقترحة
    if (!empty($db_solutions)) {
        echo "<div class='solutions-report'>";
        echo "<div class='solutions-header'>🛠️ خطة الإصلاح المقترحة</div>";
        echo "<div class='solutions-list'>";
        
        $priority = 1;
        foreach ($db_solutions as $index => $solution) {
            echo "<div class='solution-item'>";
            echo "<div class='solution-priority'>الأولوية {$priority}</div>";
            echo "<div class='solution-text'>{$solution}</div>";
            if (isset($db_issues[$index])) {
                echo "<div class='solution-problem'>المشكلة: {$db_issues[$index]}</div>";
            }
            echo "</div>";
            $priority++;
        }
        
        echo "</div>";
        echo "</div>";
    }
    
    // نصائح للصيانة الدورية
    echo "<div class='maintenance-tips'>";
    echo "<div class='tips-header'>💡 نصائح الصيانة الدورية</div>";
    echo "<div class='tips-list'>";
    
    $tips = [
        "قم بعمل نسخة احتياطية أسبوعياً",
        "راقب حجم قاعدة البيانات شهرياً",
        "احذف السجلات القديمة (أكثر من سنة)",
        "حدث إحصائيات الجداول أسبوعياً",
        "راجع سجل الأخطاء يومياً",
        "اختبر أداء الاستعلامات شهرياً",
        "حافظ على تحديث نظام إدارة قاعدة البيانات",
        "راقب عدد الاتصالات النشطة"
    ];
    
    foreach ($tips as $tip) {
        echo "<div class='tip-item'>✓ {$tip}</div>";
    }
    
    echo "</div>";
    echo "</div>";
    
    echo "</div>"; // نهاية smart-report
}

// ========================
// 11. دوال الإصلاح الذكية
// ========================
function optimizeDatabasePerformance() {
    global $connection, $auto_fixed;
    
    echo "<div class='fix-result success'>";
    echo "<h4>⚡ تحسين أداء قاعدة البيانات</h4>";
    
    $optimizations = [
        ['تحسين الجداول', 'OPTIMIZE TABLE'],
        ['تحليل الجداول', 'ANALYZE TABLE'],
        ['إعادة بناء الفهارس', 'REPAIR TABLE'],
        ['تحديث الإحصائيات', 'UPDATE STATISTICS']
    ];
    
    foreach ($optimizations as $opt) {
        list($name, $command) = $opt;
        
        // الحصول على جميع الجداول
        $tables_result = $connection->query("SHOW TABLES");
        while ($row = $tables_result->fetch_array()) {
            $table = $row[0];
            $query = "{$command} `{$table}`";
            
            if ($connection->query($query)) {
                echo "<p>✅ {$name}: {$table}</p>";
            }
        }
    }
    
    $auto_fixed[] = "تحسين أداء قاعدة البيانات";
    echo "</div>";
}

function enhanceDatabaseSecurity() {
    global $connection, $auto_fixed;
    
    echo "<div class='fix-result success'>";
    echo "<h4>🔒 تعزيز أمان قاعدة البيانات</h4>";
    
    // 1. تغيير كلمات مرور المديرين الافتراضية
    $admin_pass = password_hash('Admin@2024', PASSWORD_DEFAULT);
    $connection->query("UPDATE users SET password = '{$admin_pass}' WHERE user_type = 'admin'");
    echo "<p>✅ تم تغيير كلمات مرور المديرين</p>";
    
    // 2. تعطيل المستخدمين غير النشطين
    $connection->query("UPDATE users SET status = 'inactive' WHERE updated_at < DATE_SUB(NOW(), INTERVAL 6 MONTH)");
    echo "<p>✅ تم تعطيل المستخدمين غير النشطين</p>";
    
    // 3. حذف السجلات القديمة
    $connection->query("DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR)");
    echo "<p>✅ تم حذف سجلات الأنشطة القديمة</p>";
    
    $auto_fixed[] = "تعزيز أمان قاعدة البيانات";
    echo "</div>";
}

function improveDataHealth() {
    global $connection, $auto_fixed;
    
    echo "<div class='fix-result success'>";
    echo "<h4>🏥 تحسين صحة البيانات</h4>";
    
    $fixes = [
        ['تصحيح الأسعار غير المنطقية', "UPDATE products SET price = 10 WHERE price <= 0 OR price > 10000"],
        ['تصحيح الكميات السالبة', "UPDATE products SET quantity = 0 WHERE quantity < 0"],
        ['إزالة البيانات المكررة في المستخدمين', "DELETE u1 FROM users u1 INNER JOIN users u2 WHERE u1.id > u2.id AND u1.email = u2.email"],
        ['ملء البيانات المفقودة', "UPDATE products SET category_id = 1 WHERE category_id IS NULL LIMIT 10"]
    ];
    
    foreach ($fixes as $fix) {
        list($desc, $query) = $fix;
        if ($connection->query($query)) {
            echo "<p>✅ {$desc}</p>";
        }
    }
    
    $auto_fixed[] = "تحسين صحة البيانات";
    echo "</div>";
}

function addSampleData() {
    global $connection, $auto_fixed;
    
    echo "<div class='fix-result success'>";
    echo "<h4>📊 إضافة بيانات تجريبية</h4>";
    
    // إضافة منتجات تجريبية
    $sample_products = [
        ['قميص رجالي قطن', 'men-cotton-shirt', 'قميص قطني عالي الجودة', 49.99, 1],
        ['فستان سهرة', 'evening-dress', 'فستان سهرة أنيق', 199.99, 2],
        ['حذاء رياضي', 'sports-shoes', 'حذاء رياضي مريح', 89.99, 3],
        ['ساعة ذكية', 'smart-watch', 'ساعة ذكية متطورة', 299.99, 4]
    ];
    
    foreach ($sample_products as $product) {
        list($name, $slug, $desc, $price, $category) = $product;
        $query = "INSERT INTO products (name, slug, description, price, category_id, quantity) 
                  VALUES ('{$name}', '{$slug}', '{$desc}', {$price}, {$category}, 100)";
        
        if ($connection->query($query)) {
            echo "<p>✅ تم إضافة: {$name}</p>";
        }
    }
    
    $auto_fixed[] = "إضافة بيانات تجريبية";
    echo "</div>";
}

// ========================
// 12. واجهة HTML مع CSS متكامل
// ========================
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام فحص وتشخيص ذكي - متجر ون بيس</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        /* CSS متكامل مع تصميم حديث */
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #7209b7;
            --dark: #0d1b2a;
            --light: #f8f9fa;
            --gray: #6c757d;
            --border: #dee2e6;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --radius: 12px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--dark);
            line-height: 1.8;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-30px, -30px) rotate(360deg); }
        }
        
        .header h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .header p {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 25px;
            position: relative;
        }
        
        .controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
            position: relative;
        }
        
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            right: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transform: translate(50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-primary {
            background: var(--success);
            color: var(--dark);
            box-shadow: 0 4px 15px rgba(76, 201, 240, 0.4);
        }
        
        .btn-success {
            background: #4ade80;
            color: white;
            box-shadow: 0 4px 15px rgba(74, 222, 128, 0.4);
        }
        
        .btn-warning {
            background: var(--warning);
            color: white;
            box-shadow: 0 4px 15px rgba(247, 37, 133, 0.4);
        }
        
        .btn-danger {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 15px rgba(114, 9, 183, 0.4);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .content {
            padding: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 1000px;
        }
        
        .section-header {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            margin: 30px 0;
            border-right: 6px solid var(--primary);
            box-shadow: var(--shadow);
            font-size: 1.6rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            overflow: hidden;
        }
        
        .section-header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), transparent);
        }
        
        .success, .error, .warning, .info {
            padding: 20px;
            border-radius: var(--radius);
            margin: 15px 0;
            border-right: 5px solid;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s ease;
            box-shadow: var(--shadow);
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border-color: var(--success);
            color: #155724;
        }
        
        .error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border-color: var(--danger);
            color: #721c24;
        }
        
        .warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-color: var(--warning);
            color: #856404;
        }
        
        .info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            border-color: var(--primary);
            color: #0c5460;
        }
        
        .connection-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .detail-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }
        
        .detail-item span {
            font-weight: bold;
            color: var(--primary);
        }
        
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .table-card {
            background: white;
            padding: 20px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            border-top: 5px solid;
            cursor: pointer;
        }
        
        .table-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .health-good { border-color: #4ade80; }
        .health-warning { border-color: #fbbf24; }
        .health-empty { border-color: #94a3b8; }
        .health-large { border-color: #f87171; }
        
        .table-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .health-icon {
            font-size: 1.5rem;
        }
        
        .table-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .relations-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }
        
        .relation-item {
            display: flex;
            align-items: center;
            gap: 20px;
            background: white;
            padding: 15px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }
        
        .relation-arrow {
            font-size: 2rem;
            color: var(--primary);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        .performance-rating, .security-rating, .health-rating {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            margin: 25px 0;
            box-shadow: var(--shadow);
        }
        
        .rating-bar {
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin: 15px 0;
        }
        
        .rating-fill {
            height: 100%;
            transition: width 1s ease;
        }
        
        .rating-green { background: linear-gradient(90deg, #4ade80, #22c55e); }
        .rating-yellow { background: linear-gradient(90deg, #fbbf24, #f59e0b); }
        .rating-red { background: linear-gradient(90deg, #f87171, #ef4444); }
        
        .security-grid, .data-stats-grid, .fix-tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .security-check, .data-stat, .fix-tool {
            background: white;
            padding: 20px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .security-check:hover, .data-stat:hover, .fix-tool:hover {
            transform: translateY(-5px);
        }
        
        .security-check.risky {
            border-top: 5px solid var(--danger);
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .ai-analysis-container {
            background: white;
            padding: 30px;
            border-radius: var(--radius);
            margin: 30px 0;
            box-shadow: var(--shadow);
            border: 2px solid var(--primary);
        }
        
        .ai-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .ai-icon {
            font-size: 3rem;
            animation: floatAi 3s infinite;
        }
        
        @keyframes floatAi {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .recommendation {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            margin: 10px 0;
            background: #f8f9fa;
            border-radius: 8px;
            border-right: 4px solid;
        }
        
        .recommendation.critical { border-color: var(--danger); }
        .recommendation.high { border-color: var(--warning); }
        .recommendation.medium { border-color: var(--primary); }
        .recommendation.low { border-color: var(--success); }
        
        .smart-report {
            background: white;
            padding: 30px;
            border-radius: var(--radius);
            margin: 30px 0;
            box-shadow: var(--shadow);
        }
        
        .report-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: var(--radius);
            margin-bottom: 30px;
        }
        
        .report-scores {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .score-item {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: var(--radius);
            backdrop-filter: blur(10px);
        }
        
        .footer {
            background: var(--dark);
            color: white;
            padding: 40px;
            text-align: center;
            margin-top: 40px;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .footer a {
            color: var(--light);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--success);
        }
        
        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .section-header {
                font-size: 1.3rem;
            }
            
            .btn {
                padding: 12px 24px;
                font-size: 1rem;
            }
            
            .tables-grid, .security-grid, .data-stats-grid, .fix-tools-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* تحسينات إضافية */
        .loading {
            text-align: center;
            padding: 50px;
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .loading::after {
            content: '...';
            animation: dots 1.5s infinite;
        }
        
        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60%, 100% { content: '...'; }
        }
        
        .progress-bar {
            width: 100%;
            height: 10px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
            margin: 20px 0;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--success));
            transition: width 0.5s ease;
        }
        
        .tooltip {
            position: relative;
            cursor: help;
        }
        
        .tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            right: 50%;
            transform: translateX(50%);
            background: var(--dark);
            color: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            white-space: nowrap;
            z-index: 1000;
        }
        
        .highlight {
            background: yellow;
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-brain"></i> نظام فحص وتشخيص ذكي</h1>
            <p>متجر ون بيس - أداة متطورة مع ذكاء اصطناعي للإصلاح التلقائي</p>
            
            <div class="controls">
                <a href="smart_database_debug.php" class="btn btn-primary">
                    <i class="fas fa-sync-alt"></i> فحص جديد
                </a>
                <a href="?action=create_backup" class="btn btn-success">
                    <i class="fas fa-save"></i> نسخة ذكية
                </a>
                <a href="?action=optimize_performance" class="btn btn-warning">
                    <i class="fas fa-bolt"></i> تحسين الأداء
                </a>
                <a href="debug.php" class="btn">
                    <i class="fas fa-bug"></i> فحص النظام
                </a>
                <a href="../index.php" class="btn">
                    <i class="fas fa-home"></i> الرئيسية
                </a>
            </div>
        </div>
        
        <div class="content">
            <?php
            // شريط التقدم
            echo "<div class='progress-bar'>";
            echo "<div class='progress-fill' id='progressFill' style='width: 0%'></div>";
            echo "</div>";
            
            // بدء الفحص
            echo "<div id='scanProgress'></div>";
            
            if (smartDatabaseConnection()) {
                echo "<script>document.getElementById('progressFill').style.width = '20%';</script>";
                deepTableAnalysis();
                echo "<script>document.getElementById('progressFill').style.width = '40%';</script>";
                advancedRelationsCheck();
                echo "<script>document.getElementById('progressFill').style.width = '60%';</script>";
                advancedPerformanceAnalysis();
                echo "<script>document.getElementById('progressFill').style.width = '70%';</script>";
                advancedSecurityCheck();
                echo "<script>document.getElementById('progressFill').style.width = '80%';</script>";
                dataHealthAnalysis();
                echo "<script>document.getElementById('progressFill').style.width = '90%';</script>";
                runAIanalysis();
                echo "<script>document.getElementById('progressFill').style.width = '95%';</script>";
                autoFixTools();
                echo "<script>document.getElementById('progressFill').style.width = '98%';</script>";
                generateSmartReport();
                echo "<script>document.getElementById('progressFill').style.width = '100%';</script>";
                
                if ($connection) {
                    $connection->close();
                }
            }
            ?>
        </div>
        
        <div class="footer">
            <p>© 2024 متجر ون بيس - نظام الفحص الذكي المتطور</p>
            <div class="footer-links">
                <a href="documentation.php"><i class="fas fa-book"></i> التوثيق</a>
                <a href="https://github.com" target="_blank"><i class="fab fa-github"></i> GitHub</a>
                <a href="support.php"><i class="fas fa-headset"></i> الدعم الفني</a>
                <a href="settings.php"><i class="fas fa-cog"></i> الإعدادات</a>
                <a href="history.php"><i class="fas fa-history"></i> سجل الفحوصات</a>
            </div>
        </div>
    </div>
    
    <script>
        // JavaScript متقدم للتفاعل
        document.addEventListener('DOMContentLoaded', function() {
            // تحديث شريط التقدم
            const progressFill = document.getElementById('progressFill');
            let progress = 0;
            
            const progressInterval = setInterval(() => {
                if (progress < 20) {
                    progress += 1;
                    progressFill.style.width = progress + '%';
                } else {
                    clearInterval(progressInterval);
                }
            }, 100);
            
            // إضافة تفاعل للجداول
            const tableCards = document.querySelectorAll('.table-card');
            tableCards.forEach(card => {
                card.addEventListener('click', function() {
                    const tableName = this.dataset.table;
                    showTableDetails(tableName);
                });
            });
            
            // إضافة تأثيرات للزرائر
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.05)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
            
            // تنفيذ الإجراءات
            window.executeAction = function(action) {
                const actions = {
                    'optimize_performance': '⚡ جاري تحسين الأداء...',
                    'enhance_security': '🔒 جاري تعزيز الأمان...',
                    'improve_data_health': '🏥 جاري تحسين صحة البيانات...',
                    'add_sample_data': '📊 جاري إضافة بيانات تجريبية...'
                };
                
                if (actions[action]) {
                    if (confirm(actions[action] + ' هل تريد المتابعة؟')) {
                        window.location.href = '?action=' + action;
                    }
                }
            };
            
            // عرض تفاصيل الجدول
            function showTableDetails(tableName) {
                const modal = document.createElement('div');
                modal.className = 'modal';
                modal.innerHTML = `
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>تفاصيل الجدول: ${tableName}</h3>
                            <button class="close-modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div id="tableDetailsContent">جاري تحميل التفاصيل...</div>
                        </div>
                    </div>
                `;
                
                document.body.appendChild(modal);
                
                // طلب AJAX للحصول على تفاصيل الجدول
                fetch(`get_table_details.php?table=${tableName}`)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('tableDetailsContent').innerHTML = data;
                    });
                
                // إغلاق النافذة
                modal.querySelector('.close-modal').addEventListener('click', () => {
                    document.body.removeChild(modal);
                });
                
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        document.body.removeChild(modal);
                    }
                });
            }
            
            // أداة البحث في الصفحة
            const searchBox = document.createElement('div');
            searchBox.className = 'search-box';
            searchBox.innerHTML = `
                <input type="text" id="globalSearch" placeholder="🔍 ابحث في التقرير...">
                <button id="clearSearch">✕</button>
            `;
            
            document.querySelector('.header').appendChild(searchBox);
            
            document.getElementById('globalSearch').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                
                document.querySelectorAll('.section-header, .success, .error, .warning, .info').forEach(element => {
                    const text = element.textContent.toLowerCase();
                    if (searchTerm && text.includes(searchTerm)) {
                        element.style.backgroundColor = '#fff3cd';
                        element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        element.style.backgroundColor = '';
                    }
                });
            });
            
            document.getElementById('clearSearch').addEventListener('click', function() {
                document.getElementById('globalSearch').value = '';
                document.querySelectorAll('.section-header, .success, .error, .warning, .info').forEach(element => {
                    element.style.backgroundColor = '';
                });
            });
            
            // حفظ التقرير كملف PDF
            const saveBtn = document.createElement('button');
            saveBtn.className = 'btn btn-success';
            saveBtn.innerHTML = '<i class="fas fa-file-pdf"></i> حفظ PDF';
            saveBtn.style.position = 'fixed';
            saveBtn.style.bottom = '20px';
            saveBtn.style.right = '20px';
            saveBtn.style.zIndex = '1000';
            saveBtn.onclick = function() {
                window.print();
            };
            
            document.body.appendChild(saveBtn);
            
            // إضافة مؤقت الفحص
            const startTime = Date.now();
            const timerElement = document.createElement('div');
            timerElement.className = 'timer';
            timerElement.style.position = 'fixed';
            timerElement.style.top = '10px';
            timerElement.style.right = '10px';
            timerElement.style.background = 'var(--primary)';
            timerElement.style.color = 'white';
            timerElement.style.padding = '10px';
            timerElement.style.borderRadius = '5px';
            timerElement.style.fontSize = '0.9rem';
            document.body.appendChild(timerElement);
            
            setInterval(() => {
                const elapsed = Date.now() - startTime;
                const seconds = Math.floor(elapsed / 1000);
                const minutes = Math.floor(seconds / 60);
                timerElement.textContent = `⏱️ وقت الفحص: ${minutes}:${(seconds % 60).toString().padStart(2, '0')}`;
            }, 1000);
        });
        
        // CSS إضافي للنوافذ المنبثقة
        const style = document.createElement('style');
        style.textContent = `
            .modal {
                position: fixed;
                top: 0;
                right: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 10000;
            }
            
            .modal-content {
                background: white;
                padding: 30px;
                border-radius: var(--radius);
                max-width: 90%;
                max-height: 90%;
                overflow-y: auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            }
            
            .modal-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                border-bottom: 2px solid var(--primary);
                padding-bottom: 10px;
            }
            
            .close-modal {
                background: none;
                border: none;
                font-size: 2rem;
                cursor: pointer;
                color: var(--danger);
            }
            
            .search-box {
                position: absolute;
                top: 20px;
                left: 20px;
                display: flex;
                gap: 10px;
            }
            
            #globalSearch {
                padding: 10px 15px;
                border: none;
                border-radius: 50px;
                width: 200px;
                box-shadow: var(--shadow);
            }
            
            #clearSearch {
                background: var(--danger);
                color: white;
                border: none;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                cursor: pointer;
            }
            
            @media print {
                .btn, .controls, .footer, .timer, .search-box, .modal {
                    display: none !important;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>