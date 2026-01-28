// جلب وعرض المنتجات حسب القسم
document.addEventListener('DOMContentLoaded', function() {
    const productsGrid = document.querySelector('.products-grid');
    const pageTitle = document.querySelector('.page-title');
    
    if (!productsGrid) return;
    
    // تحديد القسم من عنوان الصفحة
    let category = '';
    if (pageTitle) {
        if (pageTitle.textContent.includes('الرسمية')) category = 'formal';
        else if (pageTitle.textContent.includes('الكاجوال')) category = 'casual';
        else if (pageTitle.textContent.includes('الرياضية')) category = 'sports';
        else if (pageTitle.textContent.includes('الإكسسوارات')) category = 'accessories';
    }
    
    // جلب المنتجات
    fetch('products.json')
        .then(response => response.json())
        .then(data => {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            let filteredProducts = [];
            
            if (category === 'formal') {
                filteredProducts = data.filter(p => p.category === 'formal' || p.id <= 8);
            } else if (category === 'casual') {
                filteredProducts = data.filter(p => p.category === 'casual' || (p.id > 8 && p.id <= 16));
            } else if (category === 'sports') {
                filteredProducts = data.filter(p => p.category === 'sports' || (p.id > 16 && p.id <= 24));
            } else if (category === 'accessories') {
                filteredProducts = data.filter(p => p.category === 'accessories' || p.id > 24);
            } else {
                filteredProducts = data;
            }
            
            displayProducts(filteredProducts, cart);
            setupProductEvents();
        })
        .catch(error => {
            console.error('Error loading products:', error);
            productsGrid.innerHTML = '<p class="error">حدث خطأ في تحميل المنتجات</p>';
        });
});

function displayProducts(products, cart) {
    const productsGrid = document.querySelector('.products-grid');
    
    productsGrid.innerHTML = '';
    
    products.forEach(product => {
        const isInCart = cart.some(item => item.id === product.id);
        const colorsHTML = generateColorsHTML(product.colors || ['أسود', 'أزرق', 'رمادي']);
        const sizesHTML = generateSizesHTML(product.sizes || ['S', 'M', 'L', 'XL']);
        
        productsGrid.innerHTML += `
            <div class="product-card" data-id="${product.id}">
                <div class="product-image">
                    <img src="${product.img}" alt="${product.name}">
                    <div class="product-actions">
                        <button class="add-to-cart ${isInCart ? 'added' : ''}" data-id="${product.id}">
                            ${isInCart ? 'تم الإضافة' : 'أضف إلى السلة'}
                        </button>
                        <button class="quick-view" data-id="${product.id}">عرض سريع</button>
                    </div>
                </div>
                <div class="product-info">
                    <h3>${product.name}</h3>
                    <div class="product-colors">
                        ${colorsHTML}
                    </div>
                    <div class="product-price">
                        <span class="current-price">$${product.price}</span>
                        ${product.old_price ? `<span class="old-price">$${product.old_price}</span>` : ''}
                    </div>
                    <div class="product-sizes">
                        ${sizesHTML}
                    </div>
                </div>
            </div>
        `;
    });
}

function generateColorsHTML(colors) {
    const colorMap = {
        'أسود': 'black',
        'أزرق': 'blue',
        'رمادي': 'gray',
        'أحمر': 'red',
        'أبيض': 'white',
        'أخضر': 'green'
    };
    
    return colors.map((color, index) => `
        <span class="color ${colorMap[color] || 'black'} ${index === 0 ? 'active' : ''}" 
              data-color="${color}"></span>
    `).join('');
}

function generateSizesHTML(sizes) {
    return `<span>المقاسات: ${sizes.join(', ')}</span>`;
}

function setupProductEvents() {
    // أزرار إضافة إلى السلة
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            const productId = this.getAttribute('data-id');
            addProductToCart(productId);
            this.textContent = 'تم الإضافة';
            this.classList.add('added');
        });
    });
    
    // أزرار العرض السريع
    document.querySelectorAll('.quick-view').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            showProductModal(productId);
        });
    });
    
    // تغيير الألوان
    document.querySelectorAll('.color').forEach(color => {
        color.addEventListener('click', function() {
            const parent = this.closest('.product-card');
            parent.querySelectorAll('.color').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });
}

async function addProductToCart(productId) {
    // جلب بيانات المنتج
    const response = await fetch('products.json');
    const products = await response.json();
    const product = products.find(p => p.id == productId);
    
    if (product) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const existingItem = cart.find(item => item.id == productId);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                ...product,
                quantity: 1,
                selectedColor: 'أسود',
                selectedSize: 'M'
            });
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
    }
}

async function showProductModal(productId) {
    const response = await fetch('products.json');
    const products = await response.json();
    const product = products.find(p => p.id == productId);
    
    if (product) {
        const modal = document.getElementById('productModal');
        const modalBody = document.getElementById('modalBody');
        
        modalBody.innerHTML = `
            <div class="modal-product">
                <div class="modal-product-image">
                    <img src="${product.img}" alt="${product.name}">
                </div>
                <div class="modal-product-info">
                    <h2>${product.name}</h2>
                    <div class="product-description">
                        <p>${product.description || 'منتج عالي الجودة مصنوع من أفضل المواد'}</p>
                    </div>
                    <div class="product-details">
                        <h4>التفاصيل:</h4>
                        <ul>
                            <li>المادة: ${product.material || 'قطن 100%'}</li>
                            <li>اللون: متعدد الألوان</li>
                            <li>المقاسات: S, M, L, XL</li>
                            <li>العلامة التجارية: ${product.brand || 'One Piece Store'}</li>
                        </ul>
                    </div>
                    <div class="product-price-modal">
                        <span class="current">$${product.price}</span>
                        ${product.old_price ? `<span class="old">$${product.old_price}</span>` : ''}
                    </div>
                    <div class="product-actions-modal">
                        <div class="color-selection">
                            <label>اختر اللون:</label>
                            <div class="colors">
                                <span class="color black active"></span>
                                <span class="color blue"></span>
                                <span class="color gray"></span>
                            </div>
                        </div>
                        <div class="size-selection">
                            <label>اختر المقاس:</label>
                            <select class="size-select">
                                <option>S</option>
                                <option selected>M</option>
                                <option>L</option>
                                <option>XL</option>
                            </select>
                        </div>
                        <div class="quantity-selection">
                            <label>الكمية:</label>
                            <div class="quantity-control">
                                <button class="decrease">-</button>
                                <span class="quantity">1</span>
                                <button class="increase">+</button>
                            </div>
                        </div>
                        <button class="add-to-cart-modal" data-id="${product.id}">أضف إلى السلة</button>
                    </div>
                </div>
            </div>
        `;
        
        modal.style.display = 'block';
        
        // إغلاق النافذة
        document.querySelector('.close-modal').onclick = () => modal.style.display = 'none';
        window.onclick = (event) => {
            if (event.target == modal) modal.style.display = 'none';
        };
        
        // إضافة إلى السلة من النافذة
        document.querySelector('.add-to-cart-modal').addEventListener('click', function() {
            addProductToCart(productId);
            modal.style.display = 'none';
        });
    }
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.count_item_header, .Count_item_cart').forEach(el => {
        el.textContent = count;
    });
}