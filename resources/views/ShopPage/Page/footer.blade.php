<div class="container-fluid bg-dark text-secondary mt-5 pt-5">
<div class="row px-xl-5 pt-5">
<div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
<h5 class="text-secondary text-uppercase mb-4">Get In Touch</h5>
<p class="mb-4" style="text-align:justify;">Have questions or need support? Get in touch with OnlineShop anytime — we’re here to help you with orders, products, and queries.</p>
<p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>499 Street, New Delhi, India</p>
<p class="mb-2"><i class="fa fa-envelope text-info me-3"></i>admin@onlineshop.com</p>
<p class="mb-0"><i class="fa fa-phone-alt text-danger me-3"></i>+91 7678546986</p>
</div>
<div class="col-lg-8 col-md-12">
<div class="row">
    <div class="col-md-4 mb-5">
        <h5 class="text-secondary text-uppercase mb-4">Quick Links</h5>
        <div class="d-flex flex-column justify-content-start">
            <a class="text-secondary mb-2" href="{{ route('home.page') }}"><i class="fa fa-angle-right mr-2"></i>Home</a>
            @forelse ($pages as $page)
                <a class="text-secondary mb-2" href="{{ route('quicklink.page',$page->slug) }}"><i class="fa fa-angle-right mr-2"></i>{{ $page->name }}</a>
            @empty
                
            @endforelse
        </div>
    </div>
    <div class="col-md-4 mb-5">
        <h5 class="text-secondary text-uppercase mb-4">My Account</h5>
        <div class="d-flex flex-column justify-content-start">
            <a class="text-secondary mb-2" href="{{ route('user.login.page') }}"><i class="fa fa-angle-right mr-2"></i>Login</a>
            <a class="text-secondary mb-2" href="{{ route('user.register.page') }}"><i class="fa fa-angle-right mr-2"></i>Register</a>
            <a class="text-secondary mb-2" href="{{ route('My.Order') }}"><i class="fa fa-angle-right mr-2"></i>My Orders</a>
        </div>
    </div>
    <div class="col-md-4 mb-5">
        <h5 class="text-secondary text-uppercase mb-4">Newsletter</h5>
        <p>Subscribe to our newsletter and get the latest updates, offers, and product launches directly in your inbox.</p>
        <form action="">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Your Email Address">
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary">Sign Up</button>
                </div>
            </div>
        </form>
        <h6 class="text-secondary text-uppercase mt-4 mb-3">Follow Us</h6>
        <div class="d-flex">
            <a class="btn btn-outline-info" href="https://www.twitter.com"><i class="fab fa-twitter"></i></a>
            <a class="btn btn-outline-info ms-2" href="https://www.facbook.com"><i class="fab fa-facebook-f"></i></a>
            <a class="btn btn-outline-info ms-2" href="https://www.linkedin.com"><i class="fab fa-linkedin-in"></i></a>
            <a class="btn btn-outline-info ms-2" href="https://www.instagram.com"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
</div>
</div>
</div>
<div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
<div class="col-md-6 px-xl-0">
<p class="mb-md-0 text-center text-md-left text-secondary">
    &copy; <a href="#" class="text-primary">2026 OnlineShop</a>. All Rights Reserved. Designed & Developed by OnlineShop Team.
</p>
</div>
<div class="col-md-6 px-xl-0 text-center text-md-right">
<img class="img-fluid" src="img/payments.png" alt="">
</div>
</div>
</div>