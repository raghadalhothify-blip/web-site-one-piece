<?php
class Product {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    // جلب المنتجات المميزة
    public function getFeaturedProducts($limit = 4) {
        $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.featured = 1 AND p.active = 1 
            ORDER BY p.created_at DESC 
            LIMIT :limit
        ");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
    
    // جلب منتجات حسب القسم
    public function getProductsByCategory($category_id, $limit = 12) {
        $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = :category_id AND p.active = 1 
            ORDER BY p.created_at DESC 
            LIMIT :limit
        ");
        $this->db->bind(':category_id', $category_id, PDO::PARAM_INT);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
    
    // جلب منتج بواسطة المعرف
    public function getProductById($id) {
        $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = :id
        ");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->single();
    }
    
    // البحث في المنتجات
    public function searchProducts($keyword, $limit = 12) {
        $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE (p.name LIKE :keyword OR p.description LIKE :keyword) AND p.active = 1 
            ORDER BY p.created_at DESC 
            LIMIT :limit
        ");
        $this->db->bind(':keyword', '%' . $keyword . '%');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
    
    // جلب جميع المنتجات (للوحة التحكم)
    public function getAllProducts($start = 0, $limit = 20) {
        $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC 
            LIMIT :start, :limit
        ");
        $this->db->bind(':start', $start, PDO::PARAM_INT);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
    
    // إضافة منتج جديد
    public function addProduct($data) {
        $this->db->query("
            INSERT INTO products (category_id, name, slug, description, price, discount_price, sku, stock, images, colors, sizes, featured, active) 
            VALUES (:category_id, :name, :slug, :description, :price, :discount_price, :sku, :stock, :images, :colors, :sizes, :featured, :active)
        ");
        
        // ربط القيم
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':slug', $this->createSlug($data['name']));
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        $this->db->bind(':discount_price', $data['discount_price']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':stock', $data['stock']);
        $this->db->bind(':images', json_encode($data['images']));
        $this->db->bind(':colors', json_encode($data['colors']));
        $this->db->bind(':sizes', json_encode($data['sizes']));
        $this->db->bind(':featured', $data['featured']);
        $this->db->bind(':active', $data['active']);
        
        return $this->db->execute();
    }
    
    // إنشاء slug من الاسم
    private function createSlug($text) {
        // تحويل الأحرف العربية إلى مقابلاتها بالإنجليزية (تقريبي)
        $arabic = ['أ', 'إ', 'آ', 'ة', ' ', '_', '-', ':', '،', ';', '؟', '!', '.', '/', '\\', '\'', '"', '(', ')', '[', ']', '{', '}'];
        $english = ['a', 'e', 'a', 'h', '-', '-', '-', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        
        $text = str_replace($arabic, $english, $text);
        $text = preg_replace('/[^A-Za-z0-9\-]/', '', $text);
        $text = preg_replace('/-+/', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        
        return $text . '-' . time();
    }
}
?>