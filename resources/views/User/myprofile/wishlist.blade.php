<x-home_page_layout>
<x-slot name="title">
    OnlineShop | My Wishlist
</x-slot>

<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
<nav class="breadcrumb bg-light rounded px-3 py-2 mb-4 shadow-sm">
    <a class="breadcrumb-item text-dark text-decoration-none" href="{{ route('home.page') }}">
        Home
    </a>

    <span class="breadcrumb-item active text-primary">
        My Wishlist
    </span>
</nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->


<div class="container-fluid py-4">
<div class="row px-xl-5">

<!-- Sidebar -->
<div class="col-lg-3 mb-4">
@include('User.myprofile.sidebar')
</div>

<!-- Wishlist Section -->
<div class="col-lg-9">

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">

<!-- Header -->
<div class="card-header bg-dark text-white py-3">
<h2 class="h5 mb-0">
    <i class="far fa-heart me-2"></i>
    My Wishlist
</h2>
</div>

<!-- Body -->
<div class="card-body bg-white p-4">

@forelse ($wishlist_product as $product)

@php
    $image = $product->product->product_image->first();
@endphp

<div class="wishlist-item d-flex flex-column flex-md-row align-items-center justify-content-between border rounded-3 p-3 mb-4 shadow-sm">

    <!-- Left -->
    <div class="d-flex flex-column flex-sm-row align-items-center">

        <!-- Product Image -->
        <a href="{{ route('product.details',$product->product_id) }}"
            class="me-sm-4 mb-3 mb-sm-0">

            <img src="{{ asset('/storage/'.$image->image_url) }}"
                    alt="Product"
                    class="img-fluid rounded border"
                    width="110">
        </a>

        <!-- Product Details -->
        <div class="text-center text-sm-start">

            <h5 class="mb-2">
                <a href="{{ route('product.details',$product->product_id) }}"
                    class="text-dark text-decoration-none fw-semibold">

                    {{ $product->product->product_title }}
                </a>
            </h5>

            <div class="mb-2">
                <span class="text-primary fw-bold fs-5">
                    ₹{{ $product->product->price }}
                </span>

                <span class="text-muted text-decoration-line-through ms-2">
                    ₹{{ $product->product->compare_price }}
                </span>
            </div>

            <span class="badge bg-success">
                In Wishlist
            </span>

        </div>
    </div>

    <!-- Right -->
    <div class="mt-3 mt-md-0">

        <form action="{{ route('wishlist.delete',$product->id) }}"
                method="POST">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger px-4">
                <i class="fas fa-trash-alt me-2"></i>
                Remove
            </button>
        </form>
    </div>
</div>

@empty

<div class="text-center py-5">

    <img src="https://cdn-icons-png.flaticon.com/512/102/102661.png"
            width="90"
            class="mb-3">

    <h4 class="text-danger mb-2">
        No Wishlist Found
    </h4>

    <p class="text-muted">
        Your wishlist is currently empty.
    </p>

    <a href="{{ route('shop.page') }}"
        class="btn btn-dark mt-2">
        Continue Shopping
    </a>
</div>
@endforelse
</div>
</div>
</div>
</div>
</div>

</x-home_page_layout>