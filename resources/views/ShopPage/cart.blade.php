<x-home_page_layout>
<x-slot name="title">
OnlineShop | Cart 
</x-slot>
<!-- Cart Start -->
<div class="container">
<div class="row px-xl-5">
<div class="col-lg-8 table-responsive mb-5">
<table class="table table-light table-hover text-center mb-0">
<thead class="thead-dark">
<tr>
    <th></th>
    <th>Products</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Remove</th>
</tr>
</thead>
<tbody class="align-middle">
@forelse ($cart as $carts)
    <tr>
    <td class="align-middle text-start">
    <img src="{{ asset('/storage/uploads/product/small_image/'.basename($carts->attributes->images)) }}" alt="" width="50px" height="50px"> </td>
    <td class="align-middle">{{ $carts->name }}</td>
    <td class="align-middle">&#8377;{{ $carts->price }}/-</td>
    <td class="align-middle">
    <div class="input-group quantity mx-auto" style="width: 100px;">
        <div class="input-group-btn">
        <button class="btn btn-sm btn-dark minus_btn" @if ($carts->quantity <= 1)disabled @endif data-cart-id="{{ $carts->id }}">
            <i class="fa fa-minus"></i>
        </button>
        </div>
        <input type="text" class="form-control form-control-sm border-0 text-center qty" value="{{ $carts->quantity }}">
        <div class="input-group-btn">
        <button class="btn btn-sm btn-dark plus_btn" data-cart-id="{{ $carts->id }}">
            <i class="fa fa-plus"></i>
        </button>
        </div>
        </div>
    </td>
    <td class="align-middle">&#8377;{{ $carts->quantity*$carts->price }}/-</td>
    <td class="align-middle">
        <button class="btn btn-sm btn-danger del_items" data-id="{{ $carts->id }}">
        <i class="fa fa-times"></i>
        </button>
    </td>
</tr>
@empty
    <td colspan="6" class="text-center">Cart is Empty</td>
@endforelse
</tbody>
</table>
</div>
<div class="col-lg-4">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Cart Summary</span></h5>
<div class="bg-light p-30 mb-5">
<div class="border-bottom py-2">
<div class="d-flex justify-content-between mb-3">
    <h6>Subtotal</h6>
    <h6>&#8377;{{ $sub_total }}/-</h6>
</div>
<div class="d-flex justify-content-between">
    <h6 class="font-weight-medium">Shipping</h6>
    @if(!Cart::isEmpty())
        <h6 class="font-weight-medium text-success">Free</h6>
    @else
        <h6 class="font-weight-medium">&#8377;0/-</h6>
    @endif
</div>
</div>
<div class="pt-2">
<div class="d-flex justify-content-between mt-2">
    <h5>Total</h5>
    <h5>&#8377;{{ $total }}/-</h5>
</div>
</div>
@if(!Cart::isEmpty())
<a href="{{ route('user.shipping.page') }}" class="btn btn-block btn-dark font-weight-bold my-3 py-3">Proceed To Checkout</a>
@endif
</div>
</div>
</div>
</div>
</div>
<!-- Cart End -->
@push('script')
<script>
$(document).ready(function(){
$('.plus_btn').on('click',function(){

     let val=$('.qty').val();

    val=parseInt(val) + 1;

    $('.qty').val(val);

    if(val > 0)
    {
        $('.minus_btn').removeAttr('disabled');
    }

    let id=$(this).attr('data-cart-id');

    $.ajax({
    url:`cart/${id}`,
    type:"POST",
    headers:
    {
        "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
    },
    data:
    {
        _method:'PUT',
        type:'increment'
    },
    success:function(response)
    {
        if(response.status)
        {
            location.reload();
        }
    },
    error:function(xhr)
    {
        console.log(xhr.responseJSON);
    }
}); 
});

$('.minus_btn').on('click',function(){

    let val=$('.qty').val();

    val=parseInt(val) - 1;

    $('.qty').val(val);

    if(val <= 1)
    {
        $('.minus_btn').attr('disabled',true);
    }

   let id=$(this).attr('data-cart-id'); 

   $.ajax({
        url:`cart/${id}`,
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
        },
        data:
        {
            _method:"PUT",
            type:'decrement'
        },
        success:function(response)
        {
            if(response.status)
            {
                location.reload();
            }
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);
        }
   });
});

$('.del_items').on('click',function(){
    let id=$(this).attr('data-id');

    $.ajax({
            url:`cart/${id}`,
            type:"POST",
            headers:
            {
                "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
            },
            data:
            {
                _method:"DELETE"
            },
            success:function(response)
            {
                if(response.status)
                {
                    location.reload();
                }
            },
            error:function(xhr)
            {
                console.log(xhr.responseJSON)
            }
        });
    });
});
</script>    
@endpush
</x-home_page_layout>