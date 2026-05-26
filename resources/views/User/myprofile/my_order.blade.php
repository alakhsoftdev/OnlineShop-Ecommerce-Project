<x-home_page_layout>
<x-slot name="title">
OnlineShop | My order
</x-slot>
<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
<nav class="breadcrumb bg-body mb-30">
<a class="breadcrumb-item text-dark" href="{{route('home.page')}}">Home</a>
<a class="breadcrumb-item text-dark" href="{{ route('My.Order') }}">My-Order</a>
</nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->

<div class="container mt-5">
<div class="row">
<div class="col-md-3">
@include('User.myprofile.sidebar')
</div>
<div class="col-md-9">
<div class="card border-0 shadow-lg">
<div class="card-header">
<h2 class="h5 mb-0 pt-2 pb-2">My Orders</h2>
</div>
<div class="card-body p-4">
<div class="table-responsive">
<table class="table table-striped table-hover">
<thead class="table-secondary">
<tr>
    <th>Orders #</th>
    <th>Date Purchased</th>
    <th>Status</th>
    <th>Total</th>
</tr>
</thead>
<tbody>
@forelse ($my_order as $orders)
<tr>
<td>
    <a href="{{route('view.order.page',$orders->id)}}">ORD{{$orders->id}}XX</a>
</td>
<td>{{$orders->created_at}}</td>
<td>
        @if ($orders->status =='Pending')
        <span class="text-danger font-weight-bold">{{$orders->status}}</span>
        @elseif($orders->status =='Shipped')
        <span class="text-warning font-weight-bold">{{$orders->status}}</span>
        @elseif($orders->status =='Delivered')
        <span class="text-success font-weight-bold">{{$orders->status}}</span>
        @elseif($orders->status =='Cancelled')
        <span class="text-danger font-weight-bold">{{$orders->status}}</span>
        @endif
</td>
<td>&#8377;{{$orders->grand_total}}/-</td>
</tr>   
@empty
<td colspan="4" class="text-center">Record Not Found</td>
@endforelse                                   
</tbody>
</table>
</div>                            
</div>
</div>
<nav aria-label="Page navigation example">
  {{ $my_order->links() }}
</nav>
</div>
</div>
</div>
</x-home_page_layout>