<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | All Orders
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">Order Details</h5>
</div>
</div>
</div>
<!--end::Container-->
</div>
<!--end::App Content Header-->
<!--begin::App Content-->
<div class="app-content">
<!-- Main content -->
<!-- Main content -->
<section class="content">
<!-- Default box -->
<div class="container-fluid">
<div class="row">
<div class="col-md-9">
<div class="card">
<div class="card-header pt-3">
    <div class="row invoice-info">
        <div class="col-sm-4 invoice-col">
        <h1 class="h5 mb-3">Shipping Address</h1>
        <address>
            <strong>{{ $order->first_name }} {{ $order->last_name }}</strong><br>
            <strong>House No :</strong> {{ $order->house_no }}<br>
            <strong>Apartment :</strong> {{ $order->apartment }},{{ $order->city }}<br>
            <strong>State :</strong> {{ $order->state }} {{ $order->zip_code }}<br>
            <strong>Phone : </strong> {{ $order->phone }}<br>
            <strong>Email : </strong> {{ $order->email }}
        </address>
        </div>
        
        <div class="col-sm-4 invoice-col">
            {{-- <b>Invoice #007612</b><br> --}}
            <br>
            <br>
            <b>Order ID:</b> ORD{{ $order->id }}XX<br>
            <b>Total:</b> &#8377;{{ $order->grand_total }}/-<br>
            @if ($order->status =='Pending')
            <b>Status:</b> <span class="text-info font-weight-bold">{{$order->status}}</span>
            @elseif($order->status =='Shipped')
            <b>Status:</b> <span class="text-warning font-weight-bold">{{$order->status}}</span>
            @elseif($order->status =='Delivered')
            <b>Status:</b> <span class="text-success font-weight-bold">{{$order->status}}</span>
            @elseif($order->status =='Cancelled')
            <b>Status:</b> <span class="text-danger font-weight-bold">{{$order->status}}</span>
            @endif
            <br>
        </div>
    </div>
</div>
<div class="card-body table-responsive p-3">								
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Product Description</th>
                <th width="100">Price</th>
                <th width="100">Qty</th>                                        
                <th width="100">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($product as $products)
            <tr>
                <td>{{ $products->product_name }}</td>
                <td>&#8377;{{ $products->price }}/-</td>                                        
                <td>{{ $products->quantity }}</td>
                <td>&#8377;{{ $products->sub_total }}/-</td>
            </tr> 
            @empty
                
            @endforelse
            
            <tr>
                <th colspan="3" class="text-right">Subtotal:</th>
                <td>&#8377;{{ $order->subtotal }}/-</td>
            </tr>

            <tr>
                <th colspan="3" class="text-right">Discount:</th>
                <td><b>&#8377;{{ $order->discount }}/-</b></td>
            </tr>
            
            <tr>
                <th colspan="3" class="text-right">Shipping:</th>
                <td class="text-success"><b>Free</b></td>
            </tr>
            <tr>
                <th colspan="3" class="text-right">Grand Total:</th>
                <td><b>&#8377;{{ $order->grand_total }}/-</b></td>
            </tr>
        </tbody>
    </table>								
</div>                            
</div>
</div>
<div class="col-md-3">
<div class="card mb-3">
<form id="order_status_form" autocomplete="off">
<div class="card-body">
<h2 class="h4 mb-3">Order Status</h2>
<div class="form-floating mb-3">
  <select class="form-select" id="status" name="status">
    <option value="">Select order status</option>
    <option value="pending" @selected($order->status == 'Pending')>
    Pending
    </option>
    <option value="shipped" @selected($order->status == 'Shipped')>
    Shipped
    </option>
    <option value="delivered" @selected($order->status == 'Delivered')>
    Delivered
    </option>
    <option value="cancelled" @selected($order->status == 'Cancelled')>
    Cancelled
    </option>
  </select>
  <label for="status">Select Order Status</label>
</div>
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="order_track_time" name="shipping_track" placeholder="Order_track_time" value="{{ $order->shipping_track }}">
    <label for="order_track_time">Order Track Time</label>
    <p id="order_track_time_alert" class="text-danger"></p>	
</div>
<div class="mb-3">
    <button type="submit" class="btn btn-outline-primary" id="sub_btn">Update</button>
</div>
</div>
</form>
</div>
<div class="card">
<form id="send_email_form">
<div class="card-body">
<h2 class="h4 mb-3">Send Invoice Email</h2>
<div class="form-floating mb-3">
    <select name="email" id="email" class="form-select">
        <option value="">Select Email</option>                                                
        <option value="customer">Customer</option>                                                
        <option value="admin">Admin</option>
    </select>
  <label for="email">Invoice</label>
</div>
<div class="mb-3">
    <button type="submit" class="btn btn-outline-danger send-btn" id="send_btn" data-id="{{ $order->id }}">Send</button>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
<!-- /.card -->
</section>
<!-- /.content -->
<!--end::App Content-->
</main>
<!--end::App Main-->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('#order_track_time').datetimepicker();

$('#order_status_form').on('submit',function(e){
e.preventDefault();

$.ajax({
url:"{{ route('admin.order.status',$order->id) }}",
type:"POST",
headers:
{
"X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
},
data:new FormData(this),
contentType:false,
processData:false,
beforeSend:function()
{
$("#sub_btn").html("Please Wait...");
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
    $("#sub_btn").html("Update");
    if(response.status)
    {
        Swal.fire({
            title: "Updated Successfully",
            text: "Order status has been updated successfully.",
            icon: "success",
            timer:1500
        });

        setTimeout(() => {
            location.reload();
        }, 1000);
    }
},
error:function(xhr)
{
    console.log(xhr.responseJSON);

    let errors=xhr.responseJSON.errors;

    if(errors['shipping_track'])
    {
        $('#order_track_time_alert').html(errors['shipping_track']);
        $('#order_track_time').addClass('is-invalid');
    }
    Swal.close();
    $("#sub_btn").html("Update");
}
});
});

$('#send_email_form').on('submit',function(e){
e.preventDefault();

let id=$('.send-btn').attr('data-id');
let val=$('#email').val();

$.ajax({
        url:`/admin/send-email/${id}`,
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
        },
        data:
        {
            email:val
        },
        beforeSend:function()
        {
            $('#send_btn').html("Sending...");
            $('#send_btn').attr('disabled','disabled');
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
            
            $('#send_btn').html("Send");
            $('#send_btn').removeAttr('disabled','disabled');

            if(response.status)
            {
                Swal.fire({
                            title: "Success",
                            text: "Email Send Successfully",
                            icon: "success",
                            timer:1500
                        });
            }
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
            $('#send_btn').html("Send");
            $('#send_btn').removeAttr('disabled','disabled');
        }
});
});
});
</script>
@endpush

</x-admin_dashboard_layout>