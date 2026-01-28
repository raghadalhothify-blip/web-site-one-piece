// إدارة صفحة تأكيد الطلب
document.addEventListener('DOMContentLoaded', function() {
    displayOrderItems();
    setupCheckoutForm();
    updateOrderSummary();
    
    // تغيير العملة
    document.querySelectorAll('input[name="currency"]').forEach(radio => {
        radio.addEventListener('change', function() {
            updateCurrency(this.value);
        });
    });
    
    // تأكيد الطلب
    const placeOrderBtn = document.getElementById('placeOrder');
    if (placeOrderBtn) {
        placeOrderBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (validateForm()) {
                placeOrder();
            }
        });
    }
});

function displayOrderItems() {
    const orderItemsContainer = document.getElementById('orderItems');
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        orderItemsContainer.innerHTML = '<p class="empty-order">سلة المشتريات فارغة</p>';
        return;
    }
    
    orderItemsContainer.innerHTML = '';
    
    cart.forEach(item => {
        const totalPrice = item.price * item.quantity;
        
        orderItemsContainer.innerHTML += `
            <div class="order-item">
                <div class="order-item-image">
                    <img src="${item.img}" alt="${item.name}">
                </div>
                <div class="order-item-info">
                    <h4>${item.name}</h4>
                    <div class="order-item-details">
                        <span>اللون: ${item.selectedColor || 'أسود'}</span>
                        <span>المقاس: ${item.selectedSize || 'M'}</span>
                    </div>
                    <div class="order-item-price">$${totalPrice.toFixed(2)}</div>
                    <div class="order-item-quantity">الكمية: ${item.quantity}</div>
                </div>
            </div>
        `;
    });
}

function updateOrderSummary() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const shipping = 10.00;
    const tax = subtotal * 0.15; // 15% ضريبة
    const total = subtotal + shipping + tax;
    
    document.querySelector('.subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.querySelector('.shipping').textContent = `$${shipping.toFixed(2)}`;
    document.querySelector('.tax').textContent = `$${tax.toFixed(2)}`;
    document.querySelector('.grand-total').textContent = `$${total.toFixed(2)}`;
}

function updateCurrency(currency) {
    const conversionRates = {
        'sar': 3.75, // 1 دولار = 3.75 ريال سعودي
        'yer': 250,  // 1 دولار = 250 ريال يمني
        'usd': 1
    };
    
    const rate = conversionRates[currency] || 1;
    const currencySymbols = {
        'sar': 'ر.س',
        'yer': 'ر.ي',
        'usd': '$'
    };
    
    const symbol = currencySymbols[currency] || '$';
    
    // تحديث الأسعار
    document.querySelectorAll('.order-item-price, .subtotal, .shipping, .tax, .grand-total').forEach(el => {
        const originalValue = parseFloat(el.textContent.replace(/[^0-9.]/g, ''));
        const convertedValue = originalValue * rate;
        el.textContent = `${symbol} ${convertedValue.toFixed(2)}`;
    });
}

function validateForm() {
    const requiredFields = ['#fullName', '#email', '#phone', '#city', '#address'];
    let isValid = true;
    
    requiredFields.forEach(selector => {
        const field = document.querySelector(selector);
        if (!field.value.trim()) {
            field.style.borderColor = '#e74c3c';
            isValid = false;
        } else {
            field.style.borderColor = '';
        }
    });
    
    const termsAgreed = document.getElementById('termsAgree').checked;
    if (!termsAgreed) {
        alert('يجب الموافقة على الشروط والأحكام');
        return false;
    }
    
    return isValid;
}

function placeOrder() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        alert('سلة المشتريات فارغة');
        return;
    }
    
    // جمع بيانات الطلب
    const orderData = {
        orderId: generateOrderId(),
        customer: {
            name: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            city: document.getElementById('city').value,
            address: document.getElementById('address').value
        },
        paymentMethod: document.querySelector('input[name="payment"]:checked').value,
        currency: document.querySelector('input[name="currency"]:checked').value,
        items: cart,
        subtotal: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
        shipping: 10.00,
        tax: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 0.15,
        total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) + 10.00 + 
               (cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 0.15),
        date: new Date().toISOString(),
        status: 'قيد المعالجة'
    };
    
    // حفظ الطلب
    let orders = JSON.parse(localStorage.getItem('orders')) || [];
    orders.push(orderData);
    localStorage.setItem('orders', JSON.stringify(orders));
    
    // تفريغ السلة
    localStorage.removeItem('cart');
    
    // عرض تأكيد الطلب
    showConfirmation(orderData.orderId);
}

function generateOrderId() {
    return 'ORD-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
}

function showConfirmation(orderId) {
    const modal = document.getElementById('confirmationModal');
    const orderNumber = document.getElementById('orderNumber');
    
    orderNumber.textContent = `رقم الطلب: ${orderId}`;
    modal.style.display = 'flex';
    
    // تحديث عداد السلة
    updateCartCount();
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('.count_item_header, .Count_item_cart').forEach(el => {
        el.textContent = count;
    });
}

function setupCheckoutForm() {
    // تحميل بيانات المستخدم إذا كان مسجلاً
    const user = JSON.parse(localStorage.getItem('user'));
    const isLoggedIn = localStorage.getItem('isLoggedIn');
    
    if (isLoggedIn && user) {
        document.getElementById('fullName').value = user.fullName || user.username || '';
        document.getElementById('email').value = user.email || '';
        document.getElementById('phone').value = user.phone || '';
    }
}