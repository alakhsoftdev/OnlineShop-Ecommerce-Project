<div class="container-fluid bg-dark mb-4 sticky-top ps-0">
<div class="row">
<div class="col-12">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
 <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
<div class="d-lg-none">
<a href="#" class="text-decoration-none">
    <span class="h2 text-uppercase text-light bg-warning px-2">ONLINE</span>
    <span class="h2 text-uppercase text-dark bg-light px-2 ml-n1">SHOP</span>
</a>
</div>
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
<div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">ONLINE SHOP</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
<ul class="navbar-nav justify-content-start pe-3">
<li class="nav-item">
    <a class="nav-link active" aria-current="page" href="{{ route('home.page') }}"><i class="fa-solid fa-house"></i></a>
</li>
@forelse($cat_data as $data)
<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
{{ $data->name }}
</a>
<ul class="dropdown-menu category p-0 m-0 rounded-0">
    @forelse($data->sub_category as $sub_cat)
        <li><a class="dropdown-item p-2" href="{{ route('shop.page',['cat_slug'=> $data->slug,'sub_slug'=>$sub_cat->slug]) }}">{{ $sub_cat->name }}</a></li>
    @empty
        <li><a class="dropdown-item" href="#">No Product Aviable</a></li>
    @endforelse
</ul>
</li>
@empty
@endforelse
</ul>
</div>
</div>
<div class="d-none d-lg-block">
    <a href="{{ route('cart.index') }}" class="btn px-0 ml-3">
        <i class="fas fa-shopping-cart text-white"></i>
        <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;">{{ Cart::getContent()->count() }}</span>
    </a>
</div>
</nav>
</div>
</div>
</div>