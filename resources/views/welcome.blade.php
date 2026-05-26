<x-home_page_layout>
<!-- Carousel Start -->
<div class="container-fluid mb-3">
<div class="row px-xl-5">
<div class="col-lg-8">
<div id="header-carousel" class="carousel slide carousel-fade mb-30 mb-lg-0" data-bs-ride="carousel">
<div class="carousel-indicators">
    <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
<div class="carousel-inner">
<div class="carousel-item position-relative active" style="height: 430px;">
<img class="position-absolute w-100 h-100" src="{{ asset('shop-asset/img/carousel-1.jpg') }}" style="object-fit: cover;">
<div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
<div class="p-3" style="max-width: 700px;">
    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">Men Fashion</h1>
    <p class="mx-md-5 px-5 animate__animated animate__bounceIn">
    Discover the latest trends in men’s fashion with premium styles, modern outfits, and timeless collections designed for every occasion.
    </p>
    <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="{{ route('shop.page') }}">Shop Now</a>
</div>
</div>
</div>
<div class="carousel-item position-relative" style="height: 430px;">
<img class="position-absolute w-100 h-100" src="{{ asset('shop-asset/img/carousel-2.jpg') }}" style="object-fit: cover;">
<div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
<div class="p-3" style="max-width: 700px;">
    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">Women Fashion</h1>
    <p class="mx-md-5 px-5 animate__animated animate__bounceIn">
    Explore elegant women’s fashion with stylish outfits, trendy collections, and modern designs crafted to enhance your unique style.
    </p>
    <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="{{ route('shop.page') }}">Shop Now</a>
</div>
</div>
</div>
<div class="carousel-item position-relative" style="height: 430px;">
<img class="position-absolute w-100 h-100" src="{{ asset('shop-asset/img/carousel-3.jpg') }}" style="object-fit: cover;">
<div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
<div class="p-3" style="max-width: 700px;">
    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">Kids Fashion</h1>
    <p class="mx-md-5 px-5 animate__animated animate__bounceIn">
    Discover fun and comfortable kids’ fashion with colorful styles, trendy outfits, and adorable collections perfect for every little moment.
    </p>
    <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="{{ route('shop.page') }}">Shop Now</a>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-4">
<div class="product-offer mb-30" style="height: 200px;">
<img class="img-fluid" src="{{ asset('shop-asset/img/offer-1.jpg') }}" alt="">
<div class="offer-text">
    <h6 class="text-white text-uppercase">Save 20%</h6>
    <h3 class="text-white mb-3">Special Offer</h3>
    <a href="{{ route('shop.page') }}" class="btn btn-outline-light">Shop Now</a>
</div>
</div>
<div class="product-offer mb-30" style="height: 200px;">
<img class="img-fluid" src="{{ asset('shop-asset/img/offer-2.jpg') }}" alt="">
<div class="offer-text">
    <h6 class="text-white text-uppercase">Save 20%</h6>
    <h3 class="text-white mb-3">Special Offer</h3>
    <a href="{{route('shop.page')}}" class="btn btn-outline-light">Shop Now</a>
</div>
</div>
</div>
</div>
</div>
<!-- Carousel End -->

<!-- Featured Product Start -->
<div class="container-fluid pt-5">
<div class="row px-xl-5 pb-3">
<div class="col-lg-3 col-md-6 col-sm-12 pb-1">
<div class="d-flex align-items-center bg-light mb-4  shadow" style="padding: 30px;">
<h1 class="fa fa-check text-success m-0 me-3"></h1>
<h5 class="font-weight-semi-bold m-0">Quality Product</h5>
</div>
</div>
<div class="col-lg-3 col-md-6 col-sm-12 pb-1">
<div class="d-flex align-items-center bg-light mb-4 shadow" style="padding: 30px;">
<h1 class="fa fa-shipping-fast text-dark m-0 mr-2"></h1>
<h5 class="font-weight-semi-bold m-0">Free Shipping</h5>
</div>
</div>
<div class="col-lg-3 col-md-6 col-sm-12 pb-1">
<div class="d-flex align-items-center bg-light mb-4 shadow" style="padding: 30px;">
<h1 class="fas fa-exchange-alt text-info m-0 mr-3"></h1>
<h5 class="font-weight-semi-bold m-0">14-Day Return</h5>
</div>
</div>
<div class="col-lg-3 col-md-6 col-sm-12 pb-1">
<div class="d-flex align-items-center bg-light mb-4 shadow" style="padding: 30px;">
<h1 class="fa fa-phone-volume text-danger m-0 mr-3"></h1>
<h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
</div>
</div>
</div>
</div>
<!-- Featured Product End -->

<!-- Categories Start -->
<div class="container-fluid pt-5">
<h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Categories</span></h2>
<div class="row px-5 pb-3">
@forelse($cat_data as $cat)
<div class="col-lg-3 col-md-4 col-sm-6 pb-1">
<a class="text-decoration-none" href="{{ route('shop.page',$cat->slug) }}">
<div class="cat-item d-flex align-items-center mb-4 shadow">
    <div class="overflow-hidden" style="width: 100px; height: 100px;">
        <img src="{{ asset('/storage/'.$cat->category_image->image_name) }}" alt="$cat->category_image->image_name" class='w-100' width="80px" height="100px">
    </div>
    <div class="ps-3">
        <h6>{{ $cat->name }}</h6>
        <small class="text-body">{{ $cat->products_count }}</small>
    </div>
</div>
</a>
</div>
@empty
@endforelse
</div>
</div>
<!-- Categories End -->

<!--Recent Products Start -->
<div class="container-fluid pt-5 pb-3">
<h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Featured Products</span></h2>
<div class="row px-xl-5">
@forelse($pro_data as $products)
@php
    $img=$products->product_image->first();
    $avg=$products->rating->avg('rating');
    $per=($avg*100)/5;
@endphp
<div class="col-lg-3 col-md-4 col-sm-6 pb-1">
@if($products->qty == 0)
<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden p-3">

    @if ($img)
        <img src="{{ asset('/storage/uploads/product/small_image/'.basename($img->image_url)) }}" alt="" class="w-100" width="100px" height="280px">
    @endif
    <div class="product-action">
        <button class="btn btn-danger">OUT OF STOCK</button>
    </div>
</div>
<div class="text-center py-4">
    <a class="h6 text-decoration-none" href="{{ route('product.details',$products->id) }}">{{ $products->product_title }}</a>
    <div class="d-flex align-items-center justify-content-center mt-2">
        <h5>&#8377;{{ $products->price }}</h5>
        <h6 class="text-muted ml-2">
        <del>&#8377;{{ $products->compare_price }}</del>
        </h6>
    </div>
<!-- Overall Rating -->
<div class="overall-rating mb-1">
<div class="rating-group mb-1">
<div class="position-relative d-inline-block mb-1">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $per }}%;white-space: nowrap;">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
</div>
<span class="text-muted">
({{ $products->rating_count }})
</span>
</div>
</div> 
</div>
</div>
@else
<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden p-3">
    @if ($img)
        <img src="{{ asset('/storage/uploads/product/small_image/'.basename($img->image_url)) }}" alt="" class="w-100" width="100px" height="280px">
    @endif
    <div class="product-action">
        <a class="btn btn-outline-dark btn-square" href="{{ route('product.details',$products->id) }}">
        <i class="fa fa-shopping-cart"></i>
        </a>
        <a class="btn btn-outline-dark btn-square add_wishlist_btn" href="javascript:void(0)" data-id="{{ $products->id }}"><i class="far fa-heart"></i></a>
        <a class="btn btn-outline-dark btn-square" href="#"><i class="fa fa-sync-alt"></i></a>
        <a class="btn btn-outline-dark btn-square" href="#"><i class="fa fa-search"></i></a>
    </div>
</div>
<div class="text-center py-4">
    <a class="h6 text-decoration-none" href="{{ route('product.details',$products->id) }}">{{ $products->product_title }}</a>
    <div class="d-flex align-items-center justify-content-center mt-2">
        <h5>&#8377;{{ $products->price }}</h5>
        <h6 class="text-muted ml-2">
        <del>&#8377;{{ $products->compare_price }}</del>
        </h6>
    </div>
<!-- Overall Rating -->
<div class="overall-rating mb-1">
<div class="rating-group mb-1">
<div class="position-relative d-inline-block mb-1">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $per }}%;white-space: nowrap;">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
</div>
<span class="text-muted">
        ({{ $products->rating_count }})
</span>
</div>
</div> 
</div>
</div>
@endif
</div>
@empty
@endforelse
</div>
</div>
<!--Recent Products End -->

<!-- Offer Start -->
<div class="container-fluid pt-5 pb-3">
<div class="row px-xl-5">
<div class="col-md-6">
<div class="product-offer mb-30" style="height: 300px;">
<img class="img-fluid" src="{{ asset('shop-asset/img/offer-1.jpg') }}" alt="{{ asset('shop-asset/img/offer-1.jpg') }}">
<div class="offer-text">
    <h6 class="text-white text-uppercase">Save 20%</h6>
    <h3 class="text-white mb-3">Special Offer</h3>
    <a href="{{ route('shop.page') }}" class="btn btn-outline-light">Shop Now</a>
</div>
</div>
</div>
<div class="col-md-6">
<div class="product-offer mb-30" style="height: 300px;">
<img class="img-fluid" src="{{ asset('shop-asset/img/offer-2.jpg') }}" alt="">
<div class="offer-text">
    <h6 class="text-white text-uppercase">Save 20%</h6>
    <h3 class="text-white mb-3">Special Offer</h3>
    <a href="{{ route('shop.page') }}" class="btn btn-outline-light">Shop Now</a>
</div>
</div>
</div>
</div>
</div>
<!-- Offer End -->

<!-- Products Start -->
<div class="container-fluid pt-5 pb-3">
<h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pe-3">Recent Products</span></h2>
<div class="row px-xl-5">
@forelse($recent_product as $products)
@php
    $img=$products->product_image->first();
    $avg=$products->rating->avg('rating');

    $per=($avg*100)/5;
@endphp
<div class="col-lg-3 col-md-4 col-sm-6 pb-1">
@if ($products->qty == 0)

<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden p-3">
    @if ($img)
        <img src="{{ asset('/storage/uploads/product/small_image/'.basename($img->image_url)) }}" alt="" class="w-100" width="100px" height="280px">
    @endif
    <div class="product-action">
        <button class="btn btn-danger">OUT OF STOCK</button>  
    </div>
</div>
<div class="text-center py-4">
    <a class="h6 text-decoration-none" href="{{ route('product.details',$products->id) }}">{{ $products->product_title }}</a>
    <div class="d-flex align-items-center justify-content-center mt-2">
        <h5>&#8377;{{ $products->price }}</h5><h6 class="text-muted ml-2"><del>&#8377;{{ $products->compare_price }}</del></h6>
    </div>
    <!-- Overall Rating -->
<div class="overall-rating mb-1">
<div class="rating-group mb-1">
<div class="position-relative d-inline-block mb-1">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $per }}%;white-space: nowrap;">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
</div>
    <span class="text-muted">
            ({{ $products->rating_count }})
    </span>
    </div>
</div>
</div>
</div>
@else
<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden p-3">
    @if ($img)
        <img src="{{ asset('/storage/uploads/product/small_image/'.basename($img->image_url)) }}" alt="" class="w-100" width="100px" height="280px">
    @endif
    <div class="product-action">
        <a class="btn btn-outline-dark btn-square" href="{{ route('product.details',$products->id) }}">
        <i class="fa fa-shopping-cart"></i>
        </a>
        
        <a class="btn btn-outline-dark btn-square add_wishlist_btn" href="javascript:void(0)" data-id="{{ $products->id }}"><i class="far fa-heart"></i></a>

        <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a>
        <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-search"></i></a>
    </div>
</div>
<div class="text-center py-4">
    <a class="h6 text-decoration-none" href="{{ route('product.details',$products->id) }}">{{ $products->product_title }}</a>
    <div class="d-flex align-items-center justify-content-center mt-2">
        <h5>&#8377;{{ $products->price }}</h5><h6 class="text-muted ml-2"><del>&#8377;{{ $products->compare_price }}</del></h6>
    </div>
    <!-- Overall Rating -->
<div class="overall-rating mb-1">
<div class="rating-group mb-1">
<div class="position-relative d-inline-block mb-1">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $per }}%;white-space: nowrap;">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
</div>
    <span class="text-muted">
            ({{ $products->rating_count }})
    </span>
    </div>
</div>
</div>
</div>
@endif
</div>
@empty

@endforelse

</div>
</div>
<!-- Products End -->

<!-- Vendor Start -->
<div class="container-fluid py-5">
<div class="row px-xl-5">
<div class="col">
<div class="owl-carousel vendor-carousel">
<div class="bg-light p-4 shadow mb-4">
    <img src="{{ asset('/storage/uploads/logo/adidas.png') }}" alt="adidas" width="80px" height="80px" class="w-100">
</div>
<div class="bg-light p-4 shadow mb-4">
    <img src="{{ asset('/storage/uploads/logo/apple.png') }}" alt="apple" width="80px" height="80px" class="w-100">
</div>
<div class="bg-light p-4 shadow mb-4">
    <img src="{{ asset('/storage/uploads/logo/boat.jpg') }}" alt="boat" width="80px" height="80px" class="w-100">
</div>
<div class="bg-light p-4 shadow mb-4">
    <img src="{{ asset('/storage/uploads/logo/nike.png') }}" alt="nike" width="80px" height="80px" class="w-100">
</div>
<div class="bg-light p-4 shadow mb-4">
    <img src="{{ asset('/storage/uploads/logo/samsung.png') }}" alt="samsung" width="80px" height="80px" class="w-100">
</div>
<div class="bg-light p-4 shadow mb-4">
    <img src="{{ asset('/storage/uploads/logo/sony.png') }}" alt="sony" width="80px" height="80px" class="w-100">
</div>  
</div>
</div>
</div>
</div>
<!-- Vendor End -->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('.add_wishlist_btn').on('click',function(){

let ids=$(this).attr('data-id');

    $.ajax({
            url:`/wishlist/create/${ids}`,
            type:"POST",
            headers:
            {
                "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
            },
            beforeSend:function()
            {
                Swal.fire({
                title: 'Please wait...',
                allowOutsideClick:false,
                didOpen: () =>
                {
                        Swal.showLoading()
                }
                });
            },
            success:function(response)
            {
                Swal.close();
               if(response.status)
               {
                    
                    Swal.fire({
                    title: "Saved Successfully",
                    text: "Wishlist has been successfully saved",
                    icon: "success",
                    timer:2500
                    });
               }
               else
               {
                    location.href="{{ route('user.login.page') }}";
               }
            },
            error:function(xhr)
            {
                Swal.close();
                console.log(xhr.responseJSON);
            }
    });
}); 
});

</script>
    
@endpush
</x-home_page_layout>