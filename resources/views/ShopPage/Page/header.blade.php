<div class="container-fluid">
<div class="row bg-secondary py-1">
<div class="col-9 col-lg-12 text-end">
<div class="dropdown">
    @if(Auth::check() && Auth::user()->role === "customer")
        <a class="btn btn-light btn-sm dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-user"></i>&nbsp; {{ Auth::user()->name }}
        </a>
    <ul class="dropdown-menu my_account p-0 m-0 rounded-0">
        <li>
            <a class="dropdown-item" href="{{ route('user.profile.page') }}">
                My Profile
            </a>
        </li>
        <li>
            <form action="{{ route('user.logout.page') }}" method="POST">
                @csrf
                <button class="dropdown-item">Logout</button>
            </form>
        </li>
    </ul>
    @else
        <a class="btn btn-light btn-sm dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        My Account
        </a>
    <ul class="dropdown-menu my_account p-0 m-0 rounded-0">
        <li>
            <a class="dropdown-item" href="{{route('user.login.page')}}">Sign in</a>
        </li>
        <li>
            <a class="dropdown-item" href="{{route('user.register.page')}}">Register</a>
        </li>
    </ul>
    @endif
</div>
</div>
<div class="col-3 d-block d-lg-none">
<a href="{{ route('cart.index') }}" class="btn px-0 ms-2">
    <i class="fas fa-shopping-cart text-dark"></i>
    <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;">{{ Cart::getContent()->count() }}</span>
</a>
</div>
</div>
</div>
<div class="container-fluid py-3 d-none d-lg-block bg-light">
    <div class="row px-4">
    <div class="col-lg-5">
    <a href="#" class="text-decoration-none">
        <span class="h1 text-uppercase text-primary bg-dark px-2">ONLINE</span>
        <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">SHOP</span>
    </a>
    </div>
    <div class="col-lg-3 text-left">
        <form action="{{ route('shop.page') }}" method="GET" autocomplete="off">
            <div class="input-group mb-3">
                <input type="text" class="form-control" placeholder="Search Product" aria-label="Search Product" aria-describedby="basic-addon2" id="search" name="search">
                <button class="btn btn-outline-dark" type="submit"><i class="fa fa-search"></i></button>
            </div>
        </form>
    </div>
    <div class="col-lg-4  text-right">
        <p class="m-0">Customer Service</p>
        <h5 class="m-0">+91 7678546986</h5>
    </div>
    </div>
</div>


