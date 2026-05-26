<div class="row pb-3">
<div class="col-12 pb-1 mt-3">
<div class="d-flex align-items-center justify-content-end mb-4">
    <div class="ms-2">
        <select name="sort" class="form-select sort rounded-0" aria-label="Default select example">
            <option value="" disabled selected>Sort</option>
            <option value="latest" @selected(request('sort') =='latest')>Latest</option>    
            <option value="high_to_low" @selected(request('sort') =='high_to_low')>High to Low</option>    
            <option value="low_to_high" @selected(request('sort') =='low_to_high')>Low to High</option>    
        </select>                           
    </div>
</div>
</div>    
@forelse($pro_data as $product)
@if($product->qty ==0)
@php
    $img=$product->product_image->first();

    $avg_star=$product->rating->avg('rating');

    $per=($avg_star*100)/5;
@endphp
<div class="col-lg-4 col-md-6 col-sm-6 pb-1 product_box">
<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden image">
@if($img)
    <img class="w-100 p-2" src="{{ asset('/storage/'.$img->image_url) }}" alt="{{ $img->image_url }}" width="100px" height="280px">               
@else
    <img src="{{ asset('/storage/uploads/no_image.jpg') }}" alt="no_image" width="100px" height="280px">
@endif
<div class="product-action">
    <button class="btn btn-danger">OUT OF STOCK</button>
</div>
</div>
<div class="text-center py-4">
<a class="h6 text-decoration-none" href="{{ route('product.details',$product->id) }}">{{ $product->product_title }}</a>
<div class="d-flex align-items-center justify-content-center mt-2">
    <h5>&#8377;{{ $product->price }}</h5>
    <h6 class="text-muted ml-2">
    <del>&#8377;{{ $product->compare_price }}</del>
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
        ({{ $product->rating_count }})
</span>
</div>
</div> 
</div>
</div> 
</div>
@else
@php
    $img=$product->product_image->first();

    $avg_star=$product->rating->avg('rating');

    $per=($avg_star*100)/5;
@endphp
<div class="col-lg-4 col-md-6 col-sm-6 pb-1 product_box">
<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden image">
@if($img)
    <img class="w-100 p-2" src="{{ asset('/storage/'.$img->image_url) }}" alt="{{ $img->image_url }}" width="100px" height="280px">               
@else
    <img src="{{ asset('/storage/uploads/no_image.jpg') }}" alt="no_image" width="100px" height="280px">
@endif
<div class="product-action">
    <a class="btn btn-outline-dark btn-square" href="{{ route('product.details',$product->id) }}"><i class="fa fa-shopping-cart"></i></a>
    <form id="wishlist_form">
    <a class="btn btn-outline-dark btn-square add_wishlist_btn" href="javasript:void(0)" data-id="{{ $product->id }}"><i class="far fa-heart"></i></a>
    </form>
    <a class="btn btn-outline-dark btn-square" href="#"><i class="fa fa-sync-alt"></i></a>
    <a class="btn btn-outline-dark btn-square" href="#"><i class="fa fa-search"></i></a>
</div>
</div>
<div class="text-center py-4">
<a class="h6 text-decoration-none" href="{{ route('product.details',$product->id) }}">{{ $product->product_title }}</a>
<div class="d-flex align-items-center justify-content-center mt-2">
    <h5>&#8377;{{ $product->price }}</h5>
    <h6 class="text-muted ml-2">
    <del>&#8377;{{ $product->compare_price }}</del>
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
        ({{ $product->rating_count }})
</span>
</div>
</div> 
</div>
</div> 
</div>
@endif
@empty
<h3 class="text-center text-danger bg-light p-5 shadow">No Product Found</h3>
@endforelse
</div>