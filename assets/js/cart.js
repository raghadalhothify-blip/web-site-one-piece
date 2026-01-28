// إدارة سلة المشتريات
document.addEventListener('DOMContentLoaded', function() {
    displayCartItems();
    setupCartEvents();
    updateCartSummary();
});

function displayCartItems() {
    const cartItemsContainer = document.getElementById('cartItems');
    const emptyCart = document.getElementById('emptyCart');
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        emptyCart.style.display = 'block';
        cartItemsContainer.innerHTML = '';
        return;
    }
    
    emptyCart.style.display = 'none';
    
    cartItemsContainer.innerHTML = '';
    
    cart.forEach((item, index) => {
        const totalPrice = item.price * item.quantity;
        
        cartItemsContainer.innerHTML += `
            <div class="cart-item" data-index="${index}">
                <div class="cart-item-image">
                    <img src="${item.img}" alt="${item.name}">
                </div>
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <div class="cart-item-details">
                        <span class="cart-item-color">اللون: ${item.selectedColor || 'أسود'}</span>
                        <span class="cart-item-size">المقاس: ${item.selectedSize || 'M'}</span>
                    </div>
                    <div class="cart-item-price">$${totalPrice.toFixed(2)}</div>
                </div>
                <div class="cart-item-controls">
                    <div class="quantity-control">
                        <button class="decrease">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="increase">+</button>
                    </div>
                    <button class="remove-item">
                        <i class="fas fa-trash"></i> حذف
                    </button>
                </div>
            </div>
        `;
    });
}

function setupCartEvents() {
    // زيادة الكمية
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('increase')) {
            const index = e.target.closest('.cart-item').getAttribute('data-index');
            updateQuantity(index, 1);
        }
    });
    
    // تقليل الكمية
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('decrease')) {
            const index = e.target.closest('.cart-item').getAttribute('data-index');
            updateQuantity(index, -1);
        }
    });
    
    // حذف المنتج
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            const index = e.target.closest('.cart-item').getAttribute('data-index');
            removeFromCart(index);
        }
    });
    
    // تطبيق كوبون الخصم
    const applyCouponBtn = document.getElementById('applyCoupon');
    if (applyCouponBtn) {
        applyCouponBtn.addEventListener('click', function() {
            const couponCode = document.getElementById('couponCode').value;
            if (couponCode === 'ONEPIECE10') {
                applyDiscount(10);
                alert('تم تطبيق الخصم بنجاح!');
            } else {
                alert('كود الخصم غير صالح');
            }
        });
    }
}

function updateQuantity(index, change) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart[index]) {
        cart[index].quantity += change;
        
        if (cart[index].quantity < 1) {
            cart[index].quantity = 1;
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCartItems();
        updateCartSummary();
        updateCartCount();
    }
}

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCartItems();
    updateCartSummary();
    updateCartCount();
}

function updateCartSummary() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const shipping = 10.00;
    const discount = parseFloat(localStorage.getItem('discount') || 0);
    const total = subtotal + shipping - discount;
    
    document.querySelector('.subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.querySelector('.grand-total').textContent = `$${total.toFixed(2)}`;
}

function applyDiscount(percentage) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const discount = subtotal * (percentage / 100);
    
    localStorage.setItem('discount', discount.toString());
    updateCartSummary();
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.count_item_header, .Count_item_cart').forEach(el => {
        el.textContent = count;
    });
}