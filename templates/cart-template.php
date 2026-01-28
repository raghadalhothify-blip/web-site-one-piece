<!-- سلة التسوق -->
<div class="cart">
    <div class="top_cart">
        <h3>العناصر في السلة: <span class="Count_item_cart">0</span></h3>
        <span onclick="open_close_cart()" class="close_cart"><i class="fa-regular fa-circle-xmark"></i></span>
    </div>

    <div class="items_in_cart" id="cart_items">
        <!-- سيتم إضافة عناصر السلة هنا عبر JavaScript -->
    </div>

    <div class="bottom_cart">
        <div class="total">
            <p>المجموع الفرعي</p>
            <p class="price_cart_toral">$0</p>
        </div>

        <div class="button_cart">
            <a href="checkout.php" class="btn_cart btn">الدفع</a>
            <span onclick="open_close_cart()" class="btn_cart trans_bg btn">مواصلة التسوق</span>
        </div>
    </div>
</div>