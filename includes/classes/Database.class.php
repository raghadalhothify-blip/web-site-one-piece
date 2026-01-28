<?php
// includes/classes/Database.class.php

/**
 * كلاس Database لإدارة الاتصال بقاعدة البيانات
 */
class Database {
    private $host;
    private $user;
    private $pass;
    private $dbname;
    private $connection;
    private $error;
    private $stmt;
    private $connected = false;

    /**
     * Constructor - إنشاء اتصال بقاعدة البيانات
     */
    public function __construct() {
        // تحميل الإعدادات من ملف constants.php
        require_once dirname(__DIR__) . '/config/constants.php';
        
        $this->host = DB_HOST;
        $this->user = DB_USER;
        $this->pass = DB_PASS;
        $this->dbname = DB_NAME;
        
        // إنشاء الاتصال
        $this->connect();
    }

    /**
     * إنشاء الاتصال بقاعدة البيانات
     */
    private function connect() {
        // إنشاء DSN (Data Source Name)
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname . ';charset=utf8mb4';
        
        // خيارات PDO
        $options = array(
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        );
        
        try {
            $this->connection = new PDO($dsn, $this->user, $this->pass, $options);
            $this->connected = true;
            
            if (DEBUG_MODE) {
                // فقط في وضع التطوير
                error_log("✅ تم الاتصال بقاعدة البيانات بنجاح");
            }
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            $this->connected = false;
            
            if (DEBUG_MODE) {
                // عرض الخطأ في وضع التطوير
                die('❌ فشل الاتصال بقاعدة البيانات: ' . $this->error);
            } else {
                // في وضع الإنتاج، تسجيل الخطأ دون عرضه
                error_log('فشل الاتصال بقاعدة البيانات: ' . $this->error);
                die('حدث خطأ في الاتصال بالخادم. الرجاء المحاولة لاحقاً.');
            }
        }
    }

    /**
     * التحقق من حالة الاتصال
     */
    public function isConnected() {
        return $this->connected;
    }

    /**
     * إعداد استعلام SQL
     */
    public function query($sql) {
        $this->stmt = $this->connection->prepare($sql);
        return $this;
    }

    /**
     * ربط قيمة بمعلمة في الاستعلام
     */
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        
        $this->stmt->bindValue($param, $value, $type);
        return $this;
    }

    /**
     * تنفيذ الاستعلام
     */
    public function execute() {
        try {
            return $this->stmt->execute();
        } catch(PDOException $e) {
            $this->error = $e->getMessage();
            
            if (DEBUG_MODE) {
                die('❌ خطأ في تنفيذ الاستعلام: ' . $this->error . '<br>SQL: ' . $this->stmt->queryString);
            } else {
                error_log('خطأ في تنفيذ الاستعلام: ' . $this->error);
                return false;
            }
        }
    }

    /**
     * الحصول على جميع النتائج
     */
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    /**
     * الحصول على نتيجة واحدة
     */
    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }

    /**
     * الحصول على عدد الصفوف المتأثرة
     */
    public function rowCount() {
        return $this->stmt->rowCount();
    }

    /**
     * الحصول على آخر ID تم إدخاله
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }

    /**
     * بدء معاملة (Transaction)
     */
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }

    /**
     * تأكيد المعاملة
     */
    public function commit() {
        return $this->connection->commit();
    }

    /**
     * التراجع عن المعاملة
     */
    public function rollBack() {
        return $this->connection->rollBack();
    }

    /**
     * إغلاق الاتصال
     */
    public function close() {
        $this->stmt = null;
        $this->connection = null;
        $this->connected = false;
    }

    /**
     * الحصول على معلومات الخطأ
     */
    public function getError() {
        return $this->error;
    }

    /**
     * Destructor - إغلاق الاتصال تلقائياً
     */
    public function __destruct() {
        $this->close();
    }
}
?>