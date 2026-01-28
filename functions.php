<?php
/**
 * دوال مساعدة لتشغيل المتجر
 */

// ===== دوال السلة =====
function initCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
        $_SESSION['cart_count'] = 0;
        $_SESSION['cart_total'] = 0;
    }
}

function addToCart($product_id, $product_name, $price, $image, $quantity = 1) {
    initCart();
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $product_name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity
        ];
    }
    
    updateCartCount();
    updateCartTotal();
    return true;
}

function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        updateCartCount();
        updateCartTotal();
        return true;
    }
    return false;
}

function updateCartCount() {
    $_SESSION['cart_count'] = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $_SESSION['cart_count'] += $item['quantity'];
        }
    }
}

function updateCartTotal() {
    $_SESSION['cart_total'] = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $_SESSION['cart_total'] += $item['price'] * $item['quantity'];
        }
    }
}

function getCartCount() {
    return isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0;
}

function getCartTotal() {
    return isset($_SESSION['cart_total']) ? $_SESSION['cart_total'] : 0;
}

function getCartItems() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function clearCart() {
    unset($_SESSION['cart']);
    unset($_SESSION['cart_count']);
    unset($_SESSION['cart_total']);
}

// ===== دوال المنتجات =====
function loadProducts($category = null) {
    $file = 'products.json';
    if (!file_exists($file)) {
        return [];
    }
    
    $json = file_get_contents($file);
    $products = json_decode($json, true);
    
    if ($category) {
        $filtered = [];
        foreach ($products as $product) {
            if ($product['category'] == $category) {
                $filtered[] = $product;
            }
        }
        return $filtered;
    }
    
    return $products;
}

function getProductById($id) {
    $products = loadProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

// ===== دوال التنقل =====
function isActivePage($page_name) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page_name) ? 'active' : '';
}

function getPageTitle() {
    global $page_title;
    return isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME;
}

// ===== دوال المساعدة =====
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// ===== تحويل JSON إلى HTML =====
function displayProducts($products) {
    if (empty($products)) {
        return '<div class="no-products">لا توجد منتجات</div>';
    }
    
    $html = '';
    foreach ($products as $product) {
        $discount = '';
        if (isset($product['old_price']) && $product['old_price'] > $product['price']) {
            $discount_percent = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
            $discount = '<span class="discount-badge">-' . $discount_percent . '%</span>';
        }
        
        $html .= '
        <div class="product-card" data-id="' . $product['id'] . '">
            <div class="product-image">
                <img src="' . IMG_URL . '/' . str_replace('img/', '', $product['img']) . '" alt="' . $product['name'] . '">
                ' . $discount . '
                <div class="product-actions">
                    <button class="add-to-wishlist" onclick="addToWishlist(' . $product['id'] . ')">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
            <div class="product-info">
                <h3>' . $product['name'] . '</h3>
                <div class="product-price">
                    ' . (isset($product['old_price']) ? '<span class="old-price">' . formatPrice($product['old_price']) . '</span>' : '') . '
                    <span class="current-price">' . formatPrice($product['price']) . '</span>
                </div>
                <button class="add-to-cart-btn" onclick="addToCart(' . $product['id'] . ')">
                    <i class="fas fa-cart-plus"></i> أضف إلى السلة
                </button>
            </div>
        </div>';
    }
    
    return $html;
}
?>