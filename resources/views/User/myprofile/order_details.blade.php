<x-home_page_layout>
<x-slot name="title">
    OnlineShop | My Order Details
</x-slot>

<!-- Breadcrumb Start -->
<div class="container bg-light mb-4">
    <div class="container">
        <div class="col-12">
            <nav class="breadcrumb bg-transparent mb-0">
                <a class="breadcrumb-item text-dark" href="{{ route('home.page') }}">Home</a>
                <span class="breadcrumb-item active">Order Details</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<div class="container py-4">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            @include('User.myprofile.sidebar')
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">

            <!-- Order Summary -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                
                <div class="card-header bg-dark text-white rounded-top-4 py-3">
                    <h4 class="mb-0">My Order Details</h4>
                </div>

                <div class="card-body p-4">

                    <div class="row g-4">

                        <!-- Order Number -->
                        <div class="col-md-3 col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <h6 class="text-muted mb-2">Order No</h6>
                                <h5 class="mb-0 fw-bold">
                                    ORD{{ $order->id }}XX
                                </h5>
                            </div>
                        </div>

                        <!-- Date -->
                        <div class="col-md-3 col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <h6 class="text-muted mb-2">Order Date</h6>
                                <h6 class="mb-0 fw-bold">
                                   {{ date('d M, Y', strtotime($order->created_at)) }}
                                </h6>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-3 col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <h6 class="text-muted mb-2">Status</h6>

                                @if ($order->status == 'Pending')
                                    <span class="badge bg-danger px-3 py-2">
                                        {{ $order->status }}
                                    </span>

                                @elseif($order->status == 'Shipped')
                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        {{ $order->status }}
                                    </span>

                                @elseif($order->status == 'Delivered')
                                    <span class="badge bg-success px-3 py-2">
                                        {{ $order->status }}
                                    </span>

                                @elseif($order->status == 'Cancelled')
                                    <span class="badge bg-secondary px-3 py-2">
                                        {{ $order->status }}
                                    </span>
                                @endif

                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="col-md-3 col-6">
                            <div class="border rounded-4 p-3 h-100">
                                <h6 class="text-muted mb-2">Order Amount</h6>
                                <h5 class="mb-0 fw-bold text-primary">
                                    ₹{{ $order->grand_total }}/-
                                </h5>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Order Items -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="mb-0">
                        Order Items ({{ $order_count }})
                    </h4>
                </div>

                <div class="card-body p-4">

                    @forelse ($all_order as $order)

                    @php
                        $product_image = $order->product->product_image->first();
                    @endphp

                    <div class="row align-items-center border rounded-4 p-3 mb-3">

                        <!-- Product Image -->
                        <div class="col-md-2 col-4">

                            <a href="{{ route('product.details', $order->id) }}">

                                @if($product_image)

                                <img 
                                    src="{{ asset('/storage/'.$product_image->image_url) }}"
                                    class="img-fluid rounded-3"
                                    alt="{{ $order->product_name }}"
                                >

                                @endif

                            </a>

                        </div>

                        <!-- Product Details -->
                        <div class="col-md-7 col-8">

                            <h5 class="mb-2">
                                <a 
                                    href="{{ route('product.details', $order->id) }}"
                                    class="text-dark text-decoration-none"
                                >
                                    {{ $order->product_name }}
                                </a>
                            </h5>

                            <p class="text-muted mb-0">
                                Product Price :
                                <span class="fw-bold text-dark">
                                    ₹{{ $order->price }}/-
                                </span>
                            </p>

                        </div>

                        <!-- Quantity -->
                        <div class="col-md-3 mt-3 mt-md-0 text-md-end">

                            <h6 class="text-muted mb-2">Quantity</h6>

                            <span class="badge bg-light text-dark border px-3 py-2">
                                {{ $order->quantity }}
                            </span>

                        </div>

                    </div>

                    @empty

                    <div class="text-center py-5">
                        <h5>No Order Items Found</h5>
                    </div>

                    @endforelse

                </div>

            </div>

            <!-- Order Total -->
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="mb-0">Order Summary</h4>
                </div>

                <div class="card-body p-4">

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Subtotal</span>
                            <strong>₹{{ $order_total->subtotal }}/-</strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Discount</span>
                            <strong class="text-success">
                                - ₹{{ $order_total->discount }}/-
                            </strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Shipping</span>
                            <strong class="text-success">Free</strong>
                        </li>

                        <li class="list-group-item d-flex justify-content-between px-0 fs-5">
                            <span class="fw-bold">Grand Total</span>
                            <span class="fw-bold text-primary">
                                ₹{{ $order_total->grand_total }}/-
                            </span>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>
</div>
</x-home_page_layout>