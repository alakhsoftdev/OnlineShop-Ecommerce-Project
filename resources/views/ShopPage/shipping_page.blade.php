<x-home_page_layout>
<x-slot name="title">
OnlineShop | Shipping
</x-slot>
<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
<nav class="breadcrumb bg-body mb-30">
<a class="breadcrumb-item text-dark" href="{{route('home.page')}}">Home</a>
<a class="breadcrumb-item text-dark" href="{{ route('shop.page') }}">Shop</a>
<span class="breadcrumb-item active">Checkout</span>
</nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->

<!-- Checkout Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-lg-8">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Billing Address</span></h5>
<form id="payment" autocomplete="off">
@csrf
<div class="bg-light p-30 mb-5">
<div class="row">
<div class="col-md-6">
<div class="form-floating mb-3">
    <input type="text" name="first_name" class="form-control" id="name" placeholder="First Name">
<label for="name">First Name</label>
<p class="text-danger name"></p>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
    <input type="text" name="last_name" class="form-control" id="l_name" placeholder="Last Name">
<label for="l_name">Last Name</label>
<p class="text-danger l_name"></p>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
    <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com">
<label for="email">Email</label>
<p class="text-danger email"></p>
</div>
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
    <input class="form-control" type="text" name="phone" id="phone" placeholder="+91" value="">
    <label>Mobile No</label>
    <p class="text-danger phone"></p>
</div>
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <textarea class="form-control" name="house_no" placeholder="123 Street" id="house_no"></textarea>
    <label for="address_one">House No</label>
<p class="text-danger house_no"></p>
</div>
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <textarea class="form-control" name="apartment" placeholder="123 Street" id="apartment"></textarea>
    <label for="address_two">Apartment</label>
<p class="text-danger apartment"></p>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
  <select class="form-select" id="country" name="country" aria-label="Floating label select example">
    <option selected>India</option>
  </select>
  <label for="country">Country</label>
</div>
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input class="form-control" type="text" name="city" id="city" placeholder="City">
        <label for="city">City</label>
    <p class="text-danger city"></p>
    </div> 
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input class="form-control" type="text" name="state" id="state" placeholder="state">
        <label for="state">State</label>
    <p class="text-danger state"></p>
    </div> 
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input class="form-control" type="text" name="zip_code" id="zip" placeholder="zip-code">
        <label for="zip">ZIP Code</label>
    <p class="text-danger zip"></p>
    </div> 
</div>
<div class="col-md-6">
    <div class="form-floating">
        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
    <label for="floatingTextarea2">Comments</label>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-4">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Order Total</span></h5>
<div class="bg-light p-30 mb-5">
<div class="border-bottom">
    <h6 class="mb-3">Products</h6>
    @forelse ($cart as $carts)
        <div class="d-flex justify-content-between">
        <p>{{ $carts->name }}</p>
        <p>&#8377;{{ $carts->price * $carts->quantity }}/-</p>
    </div>
    @empty
        
    @endforelse
</div>
<div class="border-bottom pt-3 pb-2">
    <div class="d-flex justify-content-between mb-3">
        <h6>Subtotal</h6>
        <h6>&#8377;{{ $sub_total }}/-</h6>
    </div>
    <div class="d-flex justify-content-between">
        <h6 class="font-weight-medium">Discount</h6>
        <h6 class="font-weight-medium" id="dis_amount">&#8377;{{ $discountAmount }}/-</h6>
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
        <h5 id="g_total">&#8377;{{ $total}}/-</h5>
    </div>
</div>
</div>
<div class="input-group">
<input type="text" class="form-control border-0 p-4" name="coupon_code" placeholder="Coupon Code" id="discount">
<div class="input-group-append">
    <button type="button" class="btn btn-dark" id="discount_form">Apply Coupon</button>
</div>
</div>
<p class="coupon_alert"></p>
@if(session()->has('discount'))
<p class="text-success">{{ session()->get('discount')['code'] }} <a href="{{ route('remove.coupon') }}">Remove</a></p>
@endif
<div class="mb-5">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Payment</span></h5>
<div class="bg-light p-30">
    <div class="form-group">
        <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" name="payment_method" id="cod" value="cod">
            <label class="custom-control-label" for="cod">COD(Cash on Delivery)</label>
        </div>
    </div>
    <div class="form-group">
        <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" name="payment_method" id="online" value="online">
            <label class="custom-control-label" for="online">Online</label>
        </div>
    </div>
    @if(!Cart::isEmpty())
        <button type='submit' class="btn btn-block btn-dark font-weight-bold py-3" id="sub_btn">Place Order</button>
    @endif
    
</div>
</div>
</form>
</div>
</div>
</div>
<!-- Checkout End -->

@push('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('#payment').on('submit',function(e){
e.preventDefault();

if($('#cod').is(':checked'))
{
    $.ajax({
        url:"{{ route('cod.payment') }}",
        type:"POST",
        headers:
        {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
        },
        data:new FormData(this),
        contentType:false,
        processData:false,
        beforeSend:function()
        {
            $('#sub_btn').attr('disabled','disabled');
            $('#sub_btn').html('Please Wait...');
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
            if(response.status)
            {
                $('#sub_btn').removeAttr('disabled','disabled');
                $('#sub_btn').html('Place Order');
                $('#payment').trigger('reset');
                Swal.close();
                Swal.fire({
                title: "Order Placed Successfully",
                text: "Cash on Delivery order has been placed successfully",
                icon: "success",
                timer: 2500,
                showConfirmButton: false,
                });

                setTimeout(() => {
                    location.href="{{ route('thanks.page') }}";
                }, 2500);
            }
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);

            let errors=xhr.responseJSON.errors;
            
            if(errors['first_name'])
            {
                $(".name").html(errors['first_name']);
                $('#name').addClass('is-invalid');
            }
            if(errors['last_name'])
            {
                $('.l_name').html(errors['last_name']);
                $('#l_name').addClass('is-invalid');
            }
            if(errors['email'])
            {
                $('.email').html(errors['email']);
                $('#email').addClass('is-invalid');
            }
            if(errors['phone'])
            {
                $('.phone').html(errors['phone']);
                $('#phone').addClass('is-invalid');
            }
            if(errors['house_no'])
            {
                $('.house_no').html(errors['house_no']);
                $('#house_no').addClass('is-invalid');
            }
            if(errors['apartment'])
            {
                $('.apartment').html(errors['apartment']);
                $('#apartment').addClass('is-invalid');
            }
            if(errors['city'])
            {
                $('.city').html(errors['city']);
                $('#city').addClass('is-invalid');
            }
            if(errors['state'])
            {
                $('.state').html(errors['state']);
                $('#state').addClass('is-invalid');
            }
            if(errors['zip_code'])
            {
                $('.zip').html(errors['zip_code']);
                $('#zip').addClass('is-invalid');
            }
            Swal.close();
            $('#sub_btn').removeAttr('disabled','disabled');
            $('#sub_btn').html('Place Order');
        }
    });
}
else if($('#online').is(':checked'))
{
    $.ajax({
        url:"{{ route('online.payment') }}",
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
        },
        data:new FormData(document.querySelector('#payment')),
        contentType:false,
        processData:false,
        beforeSend:function()
        {
            $('#sub_btn').attr('disabled','disabled');
            $('#sub_btn').html('Please Wait...');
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
            if(response.status)
            { 
                Swal.close();

                var options = 
                {
                    key: "{{ env('RAZORPAY_KEY') }}", 
                    amount: response.amount,
                    currency: "INR",
                    name: "Online Shop",
                    description: "Test transaction",

                    "handler": function (response)
                    {
                        let formData=new FormData(document.querySelector('#payment'));

                        formData.append('razorpay_payment_id',response.razorpay_payment_id);
                        formData.append('razorpay_order_id', response.razorpay_order_id);
                        formData.append('razorpay_signature', response.razorpay_signature);

                        $.ajax({
                            url:"{{ route('online.payment') }}",
                            type:"POST",
                            headers:
                            {
                                "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
                            },
                            data:formData,
                            contentType:false,
                            processData:false,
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
                                if(response.status)
                                {
                                    $('#sub_btn').removeAttr('disabled');
                                    $('#sub_btn').html('Place Order');
                                    $('#payment').trigger('reset');
                                    Swal.close();

                                    Swal.fire({
                                        title: "Order Placed Successfully",
                                        text: "Order has been placed successfully",
                                        icon: "success",
                                        timer: 2500,
                                        showConfirmButton: false
                                    });

                                    setTimeout(() => {
                                        location.href="{{ route('thanks.page') }}";
                                    }, 2500);
                                }
                            },
                            error:function(xhr)
                            {
                                console.log(xhr.responseJSON);

                                $('#sub_btn').removeAttr('disabled','disabled');
                                $('#sub_btn').html('Place Order');
                                Swal.close();
                            }
                        });
                    },

                    image: "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
                    order_id: response.order_id,

                    prefill: {
                        name: "{{ Auth::user()->name }}",
                        email: "{{ Auth::user()->email }}",
                        contact: "{{ Auth::user()->phone }}",
                    },

                    theme: {
                        "color": "#3399cc"
                    },
                };

                var rzp = new Razorpay(options);

                rzp.on('payment.failed', function ()
                {
                    $('#sub_btn').removeAttr('disabled');
                    $('#sub_btn').html('Place Order');
                });

                rzp.open();
            }
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);

            let errors=xhr.responseJSON.errors;
            
            if(errors['first_name'])
            {
                $(".name").html(errors['first_name']);
                $('#name').addClass('is-invalid');
            }

            if(errors['last_name'])
            {
                $('.l_name').html(errors['last_name']);
                $('#l_name').addClass('is-invalid');
            }

            if(errors['email'])
            {
                $('.email').html(errors['email']);
                $('#email').addClass('is-invalid');
            }

            if(errors['phone'])
            {
                $('.phone').html(errors['phone']);
                $('#phone').addClass('is-invalid');
            }

            if(errors['house_no'])
            {
                $('.house_no').html(errors['house_no']);
                $('#house_no').addClass('is-invalid');
            }

            if(errors['apartment'])
            {
                $('.apartment').html(errors['apartment']);
                $('#apartment').addClass('is-invalid');
            }

            if(errors['city'])
            {
                $('.city').html(errors['city']);
                $('#city').addClass('is-invalid');
            }

            if(errors['state'])
            {
                $('.state').html(errors['state']);
                $('#state').addClass('is-invalid');
            }

            if(errors['zip_code'])
            {
                $('.zip').html(errors['zip_code']);
                $('#zip').addClass('is-invalid');
            }
            Swal.close();
            $('#sub_btn').removeAttr('disabled');
            $('#sub_btn').html('Place Order');
        }
    });
}
else
{
    alert('Please Select Payment Method');
    $('#sub_btn').removeAttr('disabled','disabled');
    $('#sub_btn').html('Place Order');
}
});

$('#discount').on('input',function(){
    if($(this).val() !="")
    {
        $('.coupon_alert').html('');
    }
});

$('#discount_form').on('click',function(){

    let val=$('#discount').val();

    $.ajax({
        url:"{{ route('apply.discount') }}",
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
        },
        data:
        {
            code:val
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
            if(response.status)
            {
                Swal.close();
                Swal.fire({
                title: "Success",
                text: "Coupon code applied successfully",
                icon: "success",
                timer: 2500,
                showConfirmButton: false,
            });
                $('#dis_amount').html("&#8377;"+response.discount_amount+"/-");
                $('#g_total').html("&#8377;"+response.cart_total+"/-");

                setTimeout(() => {
                    location.reload();
                }, 2500);       
            }
            else
            {
                Swal.close();
                $('.coupon_alert').html(response.message);
                $('.coupon_alert').addClass('text-danger');
            }

        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
    })
});
});
</script>    
@endpush

</x-home_page_layout>