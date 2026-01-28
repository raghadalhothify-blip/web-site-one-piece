// === إعدادات عامة ===
let category_nav_list = document.querySelector(".category_nav_list");
let nav_links = document.querySelector(".nav_links");
let cart = document.querySelector('.cart');
let productsData = []; // لتخزين بيانات المنتجات

// === دوال التنقل ===
function Open_Categ_list(){
    category_nav_list.classList.toggle("active");
}

function open_Menu() {
    nav_links.classList.toggle("active");
}

function open_close_cart() {
    cart.classList.toggle("active");
}

// === دوال السلة ===
function addToCart(product) {
    let cartItems = JSON.parse(localStorage.getItem('cart')) || [];
    // تحقق إذا كان المنتج موجود بالفعل في السلة
    const existingItemIndex = cartItems.findIndex(item => item.id === product.id);
    
    if (existingItemIndex > -1) {
        cartItems[existingItemIndex].quantity += 1;
    } else {
        cartItems.push({...product, quantity: 1});
    }
    
    localStorage.setItem('cart', JSON.stringify(cartItems));
    updateCart();
}

function updateCart() {
    const cartItemsContainer = document.getElementById("cart_items");
    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    var total_Price = 0;
    var total_count = 0;

    cartItemsContainer.innerHTML = "";
    cart.forEach((item, index) => {
        let total_Price_item = item.price * item.quantity;
        total_Price += total_Price_item;
        total_count += item.quantity;

        cartItemsContainer.innerHTML += `
            <div class="item_cart">
                <img src="${item.img}" alt="">
                <div class="content">
                    <h4>${item.name}</h4>
                    <p class="price_cart">$${total_Price_item.toFixed(2)}</p>
                    <div class="quantity_control">
                        <button class="decrease_quantity" data-index="${index}">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="Increase_quantity" data-index="${index}">+</button>
                    </div>
                </div>
                <button class="delete_item" data-index="${index}"><i class="fa-solid fa-trash-can"></i></button>
            </div>
        `;
    });

    const price_cart_total = document.querySelector('.price_cart_toral');
    const count_item_cart = document.querySelector('.Count_item_cart');
    const count_item_header = document.querySelector('.count_item_header');
    
    if (price_cart_total) price_cart_total.innerHTML = `$ ${total_Price.toFixed(2)}`;
    if (count_item_cart) count_item_cart.innerHTML = total_count;
    if (count_item_header) count_item_header.innerHTML = total_count;

    // إضافة event listeners لأزرار الكمية
    const increaseButtons = document.querySelectorAll(".Increase_quantity");
    const decreaseButtons = document.querySelectorAll(".decrease_quantity");

    increaseButtons.forEach(button => {
        button.addEventListener("click", (event) => {
            const itemIndex = event.target.getAttribute("data-index");
            increaseQuantity(itemIndex);
        });
    });

    decreaseButtons.forEach(button => {
        button.addEventListener("click", (event) => {
            const itemIndex = event.target.getAttribute("data-index");
            decreaseQuantity(itemIndex);
        });
    });

    // إضافة event listeners لأزرار الحذف
    const deleteButtons = document.querySelectorAll('.delete_item');
    deleteButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            const itemIndex = event.target.closest('button').getAttribute('data-index');
            removeFromCart(itemIndex);
        });
    });
}

function increaseQuantity(index){
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart[index].quantity += 1;
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCart();
}

function decreaseQuantity(index){
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart[index].quantity > 1){
        cart[index].quantity -= 1;
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCart();
    }
}

function removeFromCart(index) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const removedProduct = cart.splice(index, 1)[0];
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCart();
    updateButtonsState(removedProduct.id);
}

function updateButtonsState(productId) {
    const allMatchingButtons = document.querySelectorAll(`.btn_add_cart[data-id="${productId}"]`);
    allMatchingButtons.forEach(button => {
        button.classList.remove('active');
        button.innerHTML = `<i class="fa-solid fa-cart-shopping"></i> أضف إلى السلة`;
    });
}

// === جلب وعرض المنتجات ===
function fetchAndDisplayProducts() {
    console.log('جلب المنتجات...');
    
    // تحقق من وجود العناصر
    const swiper_items_sale = document.getElementById("swiper_items_sale");
    const swiper_elctronics = document.getElementById("swiper_elctronics");
    const swiper_appliances = document.getElementById("swiper_appliances");
    const swiper_mobiles = document.getElementById("swiper_mobiles");
    
    console.log('عناصر العرض:', {
        items_sale: !!swiper_items_sale,
        electronics: !!swiper_elctronics,
        appliances: !!swiper_appliances,
        mobiles: !!swiper_mobiles
    });
    
    fetch('products.json')
    .then(response => {
        if (!response.ok) {
            throw new Error('فشل في جلب المنتجات: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('تم جلب المنتجات:', data.length, 'منتج');
        productsData = data;
        const cart = JSON.parse(localStorage.getItem('cart')) || [];

        // قسم المنتجات المعروضة للبيع
        if (swiper_items_sale) {
            swiper_items_sale.innerHTML = ''; // مسح المحتوى القديم
            let hasSaleProducts = false;
            
            data.forEach(product => {
                if(product.old_price){
                    hasSaleProducts = true;
                    const isInCart = cart.some(cartItem => cartItem.id === product.id);
                    const percent_disc = Math.floor((product.old_price - product.price) / product.old_price * 100);
                    
                    swiper_items_sale.innerHTML += `
                        <div class="swiper-slide product">
                            <span class="sale_present">%${percent_disc}</span>
                            <div class="img_product">
                                <a href="#"><img src="${product.img}" alt=""></a>
                            </div>
                            <div class="stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p class="name_product"><a href="#">${product.name}</a></p>
                            <div class="price">
                                <p><span>$${product.price}</span></p>
                                <p class="old_price">$${product.old_price}</p>
                            </div>
                            <div class="icons">
                                <span class="btn_add_cart ${isInCart ? 'active' : ''}" data-id="${product.id}">
                                    <i class="fa-solid fa-cart-shopping"></i> ${isInCart ? 'في السلة' : 'أضف إلى السلة'}
                                </span>
                                <span class="icon_product"><i class="fa-regular fa-heart"></i></span>
                            </div>
                        </div>
                    `;
                }
            });
            
            if (!hasSaleProducts) {
                swiper_items_sale.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">لا توجد عروض حالياً</p>';
            }
        }

        // قسم الإلكترونيات
        if (swiper_elctronics) {
            swiper_elctronics.innerHTML = ''; // مسح المحتوى القديم
            let hasElectronics = false;
            
            data.forEach(product => {
                if(product.catetory === "electronics"){
                    hasElectronics = true;
                    const isInCart = cart.some(cartItem => cartItem.id === product.id);
                    const old_price_Pargrahp = product.old_price ? `<p class="old_price">$${product.old_price}</p>` : "";
                    const percent_disc_div = product.old_price ? `<span class="sale_present">%${Math.floor((product.old_price - product.price) / product.old_price * 100)}</span>` : "";

                    swiper_elctronics.innerHTML += `
                        <div class="swiper-slide product">
                            ${percent_disc_div}
                            <div class="img_product">
                                <a href="#"><img src="${product.img}" alt=""></a>
                            </div>
                            <div class="stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p class="name_product"><a href="#">${product.name}</a></p>
                            <div class="price">
                                <p><span>$${product.price}</span></p>
                                ${old_price_Pargrahp}
                            </div>
                            <div class="icons">
                                <span class="btn_add_cart ${isInCart ? 'active' : ''}" data-id="${product.id}">
                                    <i class="fa-solid fa-cart-shopping"></i> ${isInCart ? 'في السلة' : 'أضف إلى السلة'}
                                </span>
                                <span class="icon_product"><i class="fa-regular fa-heart"></i></span>
                            </div>
                        </div>
                    `;
                }
            });
            
            if (!hasElectronics) {
                swiper_elctronics.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">لا توجد إلكترونيات حالياً</p>';
            }
        }

        // قسم الأجهزة
        if (swiper_appliances) {
            swiper_appliances.innerHTML = ''; // مسح المحتوى القديم
            let hasAppliances = false;
            
            data.forEach(product => {
                if(product.catetory === "appliances"){
                    hasAppliances = true;
                    const isInCart = cart.some(cartItem => cartItem.id === product.id);
                    const old_price_Pargrahp = product.old_price ? `<p class="old_price">$${product.old_price}</p>` : "";
                    const percent_disc_div = product.old_price ? `<span class="sale_present">%${Math.floor((product.old_price - product.price) / product.old_price * 100)}</span>` : "";

                    swiper_appliances.innerHTML += `
                        <div class="swiper-slide product">
                            ${percent_disc_div}
                            <div class="img_product">
                                <a href="#"><img src="${product.img}" alt=""></a>
                            </div>
                            <div class="stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p class="name_product"><a href="#">${product.name}</a></p>
                            <div class="price">
                                <p><span>$${product.price}</span></p>
                                ${old_price_Pargrahp}
                            </div>
                            <div class="icons">
                                <span class="btn_add_cart ${isInCart ? 'active' : ''}" data-id="${product.id}">
                                    <i class="fa-solid fa-cart-shopping"></i> ${isInCart ? 'في السلة' : 'أضف إلى السلة'}
                                </span>
                                <span class="icon_product"><i class="fa-regular fa-heart"></i></span>
                            </div>
                        </div>
                    `;
                }
            });
            
            if (!hasAppliances) {
                swiper_appliances.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">لا توجد أجهزة كهربائية حالياً</p>';
            }
        }

        // قسم الموبايلات
        if (swiper_mobiles) {
            swiper_mobiles.innerHTML = ''; // مسح المحتوى القديم
            let hasMobiles = false;
            
            data.forEach(product => {
                if(product.catetory === "mobiles"){
                    hasMobiles = true;
                    const isInCart = cart.some(cartItem => cartItem.id === product.id);
                    const old_price_Pargrahp = product.old_price ? `<p class="old_price">$${product.old_price}</p>` : "";
                    const percent_disc_div = product.old_price ? `<span class="sale_present">%${Math.floor((product.old_price - product.price) / product.old_price * 100)}</span>` : "";

                    swiper_mobiles.innerHTML += `
                        <div class="swiper-slide product">
                            ${percent_disc_div}
                            <div class="img_product">
                                <a href="#"><img src="${product.img}" alt=""></a>
                            </div>
                            <div class="stars">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p class="name_product"><a href="#">${product.name}</a></p>
                            <div class="price">
                                <p><span>$${product.price}</span></p>
                                ${old_price_Pargrahp}
                            </div>
                            <div class="icons">
                                <span class="btn_add_cart ${isInCart ? 'active' : ''}" data-id="${product.id}">
                                    <i class="fa-solid fa-cart-shopping"></i> ${isInCart ? 'في السلة' : 'أضف إلى السلة'}
                                </span>
                                <span class="icon_product"><i class="fa-regular fa-heart"></i></span>
                            </div>
                        </div>
                    `;
                }
            });
            
            if (!hasMobiles) {
                swiper_mobiles.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">لا توجد هواتف حالياً</p>';
            }
        }

        // إضافة event listeners لأزرار إضافة إلى السلة
        setupAddToCartButtons();
        
        // إعادة تهيئة Swiper بعد إضافة المنتجات
        initProductSwiper();
    })
    .catch(error => {
        console.error('خطأ في جلب المنتجات:', error);
        
        // عرض رسالة خطأ للمستخدم
        const errorMessage = 'حدث خطأ في تحميل المنتجات. يرجى المحاولة لاحقاً.';
        if (swiper_items_sale) swiper_items_sale.innerHTML = `<p style="text-align: center; color: red; grid-column: 1/-1;">${errorMessage}</p>`;
        if (swiper_elctronics) swiper_elctronics.innerHTML = `<p style="text-align: center; color: red; grid-column: 1/-1;">${errorMessage}</p>`;
        if (swiper_appliances) swiper_appliances.innerHTML = `<p style="text-align: center; color: red; grid-column: 1/-1;">${errorMessage}</p>`;
        if (swiper_mobiles) swiper_mobiles.innerHTML = `<p style="text-align: center; color: red; grid-column: 1/-1;">${errorMessage}</p>`;
    });
}

// === إعداد أزرار إضافة إلى السلة ===
function setupAddToCartButtons() {
    const addToCartButtons = document.querySelectorAll(".btn_add_cart:not(.active)");
    console.log('عدد أزرار إضافة إلى السلة:', addToCartButtons.length);
    
    addToCartButtons.forEach(button => {
        button.addEventListener("click", (event) => {
            const productId = event.currentTarget.getAttribute('data-id');
            console.log('تم النقر على منتج:', productId);
            const selectedProduct = productsData.find(product => product.id == productId);
            
            if (selectedProduct) {
                addToCart(selectedProduct);
                
                const allMatchingButtons = document.querySelectorAll(`.btn_add_cart[data-id="${productId}"]`);
                allMatchingButtons.forEach(btn => {
                    btn.classList.add("active");
                    btn.innerHTML = `<i class="fa-solid fa-cart-shopping"></i> في السلة`;
                });
                
                // إظهار سلة التسوق تلقائياً
                cart.classList.add("active");
            } else {
                console.error('المنتج غير موجود:', productId);
            }
        });
    });
}

// === نظام النافذة المنبثقة للتسجيل والدخول ===
function setupAuthPopup() {
    const authPopup = document.getElementById('authPopup');
    const openAuthBtn = document.getElementById('openAuth');
    const closeAuthBtns = document.querySelectorAll('.close-btn');
    const switchToLogin = document.getElementById('switchToLogin');
    const switchToSignup = document.getElementById('switchToSignup');
    const signupForm = document.getElementById('signupForm');
    const loginForm = document.getElementById('loginForm');
    const toggleSignupPassword = document.getElementById('toggleSignupPassword');
    const toggleLoginPassword = document.getElementById('toggleLoginPassword');
    const signupPassword = document.getElementById('signupPassword');
    const loginPassword = document.getElementById('loginPassword');
    
    // تحقق من وجود العناصر
    console.log('عناصر النافذة المنبثقة:', {
        authPopup: !!authPopup,
        openAuthBtn: !!openAuthBtn,
        signupForm: !!signupForm,
        loginForm: !!loginForm
    });
    
    // فتح نافذة المصادقة
    if (openAuthBtn) {
        openAuthBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('فتح نافذة التسجيل');
            authPopup.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    }
    
    // إغلاق نافذة المصادقة
    if (closeAuthBtns) {
        closeAuthBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                authPopup.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
        });
    }
    
    // إغلاق النافذة عند النقر خارجها
    if (authPopup) {
        authPopup.addEventListener('click', function(e) {
            if (e.target === authPopup) {
                authPopup.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
    
    // التبديل بين نموذج تسجيل الدخول وإنشاء الحساب
    if (switchToLogin) {
        switchToLogin.addEventListener('click', function(e) {
            e.preventDefault();
            signupForm.style.display = 'none';
            loginForm.style.display = 'block';
        });
    }
    
    if (switchToSignup) {
        switchToSignup.addEventListener('click', function(e) {
            e.preventDefault();
            loginForm.style.display = 'none';
            signupForm.style.display = 'block';
        });
    }
    
    // إظهار/إخفاء كلمة المرور
    function setupPasswordToggle(toggleBtn, passwordField) {
        if (toggleBtn && passwordField) {
            toggleBtn.addEventListener('click', function() {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }
    }
    
    setupPasswordToggle(toggleSignupPassword, signupPassword);
    setupPasswordToggle(toggleLoginPassword, loginPassword);
    
    // معالجة نموذج إنشاء الحساب
    const signupFormElements = document.getElementById('signupFormElements');
    if (signupFormElements) {
        signupFormElements.addEventListener('submit', function(e) {
            e.preventDefault();
            const inputs = this.querySelectorAll('input');
            let isValid = true;
            
            // التحقق من كلمات المرور المتطابقة
            const password = this.querySelector('#signupPassword');
            const confirmPassword = this.querySelector('input[type="password"]:last-of-type');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#e74c3c';
                } else {
                    input.style.borderColor = '';
                }
            });
            
            if (password.value !== confirmPassword.value) {
                isValid = false;
                alert('كلمات المرور غير متطابقة!');
                password.style.borderColor = '#e74c3c';
                confirmPassword.style.borderColor = '#e74c3c';
            }
            
            if (isValid) {
                // حفظ بيانات المستخدم في localStorage
                const userData = {
                    username: this.querySelector('input[type="text"]').value,
                    email: this.querySelector('input[type="email"]').value,
                    password: password.value,
                    createdAt: new Date().toISOString()
                };
                localStorage.setItem('user', JSON.stringify(userData));
                localStorage.setItem('isLoggedIn', 'true');
                
                alert('تم إنشاء الحساب بنجاح!');
                authPopup.style.display = 'none';
                document.body.style.overflow = 'auto';
                signupFormElements.reset();
                updateAuthState();
            } else {
                alert('يرجى ملء جميع الحقول المطلوبة بشكل صحيح');
            }
        });
    }
    
    // معالجة نموذج تسجيل الدخول
    const loginFormElements = document.getElementById('loginFormElements');
    if (loginFormElements) {
        loginFormElements.addEventListener('submit', function(e) {
            e.preventDefault();
            const username = this.querySelector('input[type="text"]');
            const password = this.querySelector('input[type="password"]');
            
            if (!username.value.trim() || !password.value.trim()) {
                alert('يرجى ملء جميع الحقول المطلوبة');
                return;
            }
            
            // التحقق من بيانات الدخول
            const storedUser = JSON.parse(localStorage.getItem('user'));
            if (storedUser && 
                (username.value === storedUser.username || username.value === storedUser.email) &&
                password.value === storedUser.password) {
                
                localStorage.setItem('isLoggedIn', 'true');
                alert('تم تسجيل الدخول بنجاح! مرحباً ' + storedUser.username);
                authPopup.style.display = 'none';
                document.body.style.overflow = 'auto';
                loginFormElements.reset();
                updateAuthState();
            } else {
                alert('اسم المستخدم أو كلمة المرور غير صحيحة');
            }
        });
    }
    
    // تحديث حالة تسجيل الدخول
    function updateAuthState() {
        const isLoggedIn = localStorage.getItem('isLoggedIn');
        const authTrigger = document.getElementById('openAuth');
        
        if (isLoggedIn && authTrigger) {
            const user = JSON.parse(localStorage.getItem('user'));
            authTrigger.innerHTML = `<i class="fas fa-user-check"></i> مرحباً ${user.username}`;
            authTrigger.style.backgroundColor = '#27ae60';
            authTrigger.style.borderColor = '#27ae60';
        } else if (authTrigger) {
            authTrigger.innerHTML = '<i class="fas fa-user"></i> حسابي';
            authTrigger.style.backgroundColor = 'transparent';
            authTrigger.style.borderColor = '#e67e22';
        }
    }
    
    // تحديث حالة تسجيل الدخول عند تحميل الصفحة
    updateAuthState();
    
    // تغيير لون حقل الإدخال عند التركيز
    const inputGroups = document.querySelectorAll('.input-group');
    inputGroups.forEach(group => {
        const input = group.querySelector('input');
        
        if (input) {
            input.addEventListener('focus', function() {
                group.style.borderColor = '#8b4513';
                group.style.backgroundColor = '#f0d9b5';
            });
            
            input.addEventListener('blur', function() {
                group.style.borderColor = '#d2b48c';
                group.style.backgroundColor = '#f5e6d3';
            });
        }
    });
    
    // مسح النص عند التركيز لأول مرة
    const authInputs = document.querySelectorAll('.auth-form input[type="text"], .auth-form input[type="password"]');
    authInputs.forEach(input => {
        let firstFocus = true;
        input.addEventListener('focus', function() {
            if (firstFocus && (this.type === 'text' || this.type === 'password')) {
                this.value = '';
                firstFocus = false;
            }
        });
    });
}

// === تهيئة Swiper ===
function initSwiper() {
    // Swiper للبانر الرئيسي
    const slideSwiper = document.querySelector(".slide-swp");
    if (slideSwiper) {
        var swiper = new Swiper(".slide-swp", {
            pagination: {
                el: ".swiper-pagination",
                dynamicBullests: true,
                clickable: true
            },
            autoplay: {
                delay: 2500,
            },
            loop: true
        });
    }
}

function initProductSwiper() {
    // Swiper للمنتجات
    const slideProduct = document.querySelector(".slide_product");
    if (slideProduct) {
        var swiperProducts = new Swiper(".slide_product", {
            slidesPerView: 5,
            spaceBetween: 20,
            autoplay: {
                delay: 2500,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
            loop: true,
            breakpoints: {
                1200: {
                    slidesPerView: 5,
                    spaceBetween: 20
                },
                1000: {
                    slidesPerView: 4,
                    spaceBetween: 20
                },
                700: {
                    slidesPerView: 3,
                    spaceBetween: 15,
                },
                0: {
                    slidesPerView: 2,
                    spaceBetween: 10
                }
            }
        });
    }
}

// === تهيئة كل شيء عند تحميل الصفحة ===
document.addEventListener('DOMContentLoaded', function() {
    console.log('تم تحميل الصفحة');
    
    initSwiper();
    fetchAndDisplayProducts();
    updateCart();
    setupAuthPopup();
    
    // إضافة event listeners للأزرار التفاعلية
    const openMenuBtn = document.querySelector('.open_menu');
    const closeMenuBtn = document.querySelector('.close_menu');
    const categoryBtn = document.querySelector('.category_btn');
    
    if (openMenuBtn) openMenuBtn.addEventListener('click', open_Menu);
    if (closeMenuBtn) closeMenuBtn.addEventListener('click', open_Menu);
    if (categoryBtn) categoryBtn.addEventListener('click', Open_Categ_list);
    
    // إضافة تأثيرات التمرير السلس
    const smoothScrollLinks = document.querySelectorAll('a[href^="#"]');
    smoothScrollLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.getAttribute('href') !== '#') {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
});

// === حل مشكلة عدم عمل المنتجات ===
// إذا كانت المنتجات لا تظهر، جرب هذه الوظيفة البديلة:
function loadProductsFallback() {
    console.log('تحميل المنتجات باستخدام الطريقة البديلة...');
    
    // إنشاء بيانات منتجات افتراضية إذا فشل تحميل products.json
    const fallbackProducts = [
        {
            "id": 0,
            "img": "img/product/0.png",
            "name": "SAMSUNG 55 Inch UHD 4K Smart TV With Receiver",
            "price": 350,
            "catetory":"electronics"
        },
        {
            "id": 1,
            "img": "img/product/1.png",
            "name": "Redmi 13C Dual SIM with 6GB RAM",
            "price": 280,
            "catetory":"mobiles"
        },
        {
            "id": 2,
            "img": "img/product/2.png",
            "name": "Dell Laptop Latitude 5530 Core i7-1255U 8GB SSD",
            "price": 400,
            "catetory":"electronics"
        },
        {
            "id": 6,
            "img": "img/product/6.png",
            "name": "Infinix Smart (Galaxy White, 4GB RAM, 64GB Storage)",
            "price": 220,
            "old_price": 300,
            "catetory":"mobiles"
        },
        {
            "id": 9,
            "img": "img/product/9.png",
            "name": "Handheld Barcode Scanner 1D/2D/QR Code",
            "price": 80,
            "old_price": 100,
            "catetory":"electronics"
        }
    ];
    
    productsData = fallbackProducts;
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // عرض المنتجات مباشرة
    const swiper_items_sale = document.getElementById("swiper_items_sale");
    if (swiper_items_sale) {
        swiper_items_sale.innerHTML = '';
        
        fallbackProducts.forEach(product => {
            if(product.old_price){
                const isInCart = cart.some(cartItem => cartItem.id === product.id);
                const percent_disc = Math.floor((product.old_price - product.price) / product.old_price * 100);
                
                swiper_items_sale.innerHTML += `
                    <div class="swiper-slide product">
                        <span class="sale_present">%${percent_disc}</span>
                        <div class="img_product">
                            <a href="#"><img src="${product.img}" alt=""></a>
                        </div>
                        <div class="stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="name_product"><a href="#">${product.name}</a></p>
                        <div class="price">
                            <p><span>$${product.price}</span></p>
                            <p class="old_price">$${product.old_price}</p>
                        </div>
                        <div class="icons">
                            <span class="btn_add_cart ${isInCart ? 'active' : ''}" data-id="${product.id}">
                                <i class="fa-solid fa-cart-shopping"></i> ${isInCart ? 'في السلة' : 'أضف إلى السلة'}
                            </span>
                            <span class="icon_product"><i class="fa-regular fa-heart"></i></span>
                        </div>
                    </div>
                `;
            }
        });
    }
    
    setupAddToCartButtons();
    initProductSwiper();
}

// إذا فشل تحميل products.json، استدعي الوظيفة البديلة بعد 3 ثوان
setTimeout(function() {
    const swiper_items_sale = document.getElementById("swiper_items_sale");
    if (swiper_items_sale && swiper_items_sale.innerHTML.trim() === '') {
        console.log('محاولة تحميل المنتجات باستخدام الطريقة البديلة...');
        loadProductsFallback();
    }
}, 3000);