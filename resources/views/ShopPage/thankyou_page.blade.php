<x-home_page_layout>
<x-slot name="title">
Thankyou | Page
</x-slot>
<div class="content">
<div class="wrapper-1">
<div class="wrapper-2">
    <h1>🎉 Order Placed Successfully!</h1>
    
    <h4>Thank you for shopping with us.</h4>
    
    <p>
        Your order has been successfully placed. You will receive confirmation details on your email shortly.
    </p>
    
    <p>
        Payment Method: Cash on Delivery / Online <br>
        Estimated Delivery: 3-5 Working Days
    </p>

    <button class="go-home">
        <a href="{{ route('home.page') }}" style="color:white; text-decoration:none;">Continue Shopping</a>
    </button>
</div>

<div class="footer-like">
    <p>
        Want to track your order?
        <a href="#">View Order Details</a>
    </p>
</div>
</div>
</div>
</x-home_page_layout>