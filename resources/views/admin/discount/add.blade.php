<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Discount | Page
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col"><h5 class="mb-0 text-secondary">Discount</h5></div>
</div>
<!--end::Row-->
</div>
<!--end::Container-->
</div>
<!--end::App Content Header-->
<!--begin::App Content-->
<div class="app-content">
<!-- Main content -->
<section class="content">
<!-- Default box -->
<div class="container-fluid">
<form id="discount_form" autocomplete="off">
<div class="card">
<div class="card-body">								
<div class="row">
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="code" name="code" placeholder="code">
        <label for="code">Coupon Code</label>
        <p id="code_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="name" name="name" placeholder="name">
        <label for="name">Offer Name</label>
        <p id="name_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="max_uses" name="max_uses" placeholder="max_uses">
        <label for="max_uses">Total Usage Limit</label>
        <p id="max_uses_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="max_uses_users" name="max_uses_users" placeholder="max_uses_users">
        <label for="max_uses_users">Per User Limit</label>
        <p id="max_uses_users_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
<div class="form-floating">
  <select class="form-select" name="type_of_discount" id="type_of_discount" aria-label="Floating label disabled select example">
        <option value="">Select Type</option>
        <option value="fixed">Fixed</option>
        <option value="percentage">Percentage</option>
  </select>
  <label for="type">Discount Type</label>
    <p id="type_of_discount_alert" class="text-danger"></p>	
</div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="discount" name="discount" placeholder="discount">
        <label for="discount">Discount Value</label>
        <p id="discount_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="min_amount" name="min_amount" placeholder="min_amount">
        <label for="min_amount">Minimum Order Amount</label>
        <p id="min_amount_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
<div class="form-floating">
  <select class="form-select" name="status" id="status" aria-label="Floating label disabled select example">
        <option selected>Status</option>
        <option value="1">Active</option>
        <option value="0">Block</option>
  </select>
  <label for="status">Select Status</label>
  <p id="status_alert" class="text-danger"></p>	
</div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="start_at" name="start_at" placeholder="start_at">
        <label for="start_at">Start_at</label>
        <p id="start_at_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="expire_at" name="expire_at" placeholder="expire_at">
        <label for="expire_at">Expiry_at</label>
        <p id="expire_at_alert" class="text-danger"></p>	
    </div>
</div>
<div class="col-md-6">
<div class="form-floating">
  <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
  <label for="floatingTextarea2">Comments (Optional)</label>
</div>
</div>
</div>
</div>							
</div>
<div class="pb-5 pt-3">
    <button type="submit" class="btn btn-sm border-0" id="sub_btn">save</button>
    <a href="#" class="btn btn-sm back_btn border-0">Back</a>
</div>
</form> 
</div>
</section>
</div>
<!--end::App Content-->
</main>
<!-- Main content -->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('#start_at').datetimepicker();
$('#expire_at').datetimepicker();

$("#code").on('input',function(){
    if($(this).val() !="")
    {
        $('#code_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$("#name").on('input',function(){
    if($(this).val() !="")
    {
        $('#name_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$("#type_of_discount").on('change',function(){

    if($(this).val() !="")
    {
        $("#type_of_discount_alert").html('');
        $(this).removeClass('is-invalid');
    }
});

$('#discount').on('input',function(){
    if($(this).val() !="")
    {
        $('#discount_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#min_amount').on('input',function(){
    if($(this).val() !="")
    {
        $("#min_amount_alert").html('');
        $(this).removeClass('is-invalid');
    }
});

$("#status").on('change',function(){
    if($(this).val() !="")
    {
        $('#status_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#start_at').on('change',function(){
    if($(this).val() !="")
    {   
        $('#start_at_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#expire_at').on('change',function(){
    if($(this).val() !="")
    {   
        $('#expire_at_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#discount_form').on('submit',function(e){
    e.preventDefault();

    $.ajax({
        url:"{{ route('discount.store') }}",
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
            $("#sub_btn").attr('disabled','disabled');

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
                $("#sub_btn").removeAttr('disabled','disabled');

                Swal.close();
                $('#discount_form').trigger('reset');
                setTimeout(() => {
                    location.href="{{ route('discount.index') }}"
                }, 1500);

                Swal.fire({
                title: "Saved Successfully",
                text: "Discount has been successfully saved",
                icon: "success",
                timer:2000
                });               
            }
        },
        error:function(xhr)
        {
            Swal.close();

            let errors=xhr.responseJSON.errors;

            if(errors['code'])
            {
                $('#code_alert').html(errors['code']);
                $('#code').addClass('is-invalid');
            }

            if(errors['name'])
            {
                $('#name_alert').html(errors['name']);
                $('#name').addClass('is-invalid');
            }

            if(errors['type_of_discount'])
            {
                $('#type_of_discount_alert').html(errors['type_of_discount']);
                $('#type_of_discount').addClass('is-invalid');
            }

            if(errors['discount'])
            {
                $('#discount_alert').html(errors['discount']);
                $('#discount').addClass('is-invalid');
            }

            if(errors['min_amount'])
            {
                $('#min_amount_alert').html(errors['min_amount']);
                $('#min_amount').addClass('is-invalid');
            }

            if(errors['expire_at'])
            {
                $('#expire_at_alert').html(errors['expire_at']);
                $('#expire_at').addClass('is-invalid');
            }

            if(errors['start_at'])
            {
                $('#start_at_alert').html(errors['start_at']);
                $('#start_at').addClass('is-invalid');
            }

            if(errors['status'])
            {
                $('#status_alert').html(errors['status']);
                $('#status').addClass('is-invalid');
            }

            if(errors['max_uses'])
            {
                $('#max_uses_alert').html(errors['max_uses']);
                $('#max_uses').addClass('is-invalid');
            }

            if(errors['max_uses_users'])
            {
                $('#max_uses_users_alert').html(errors['max_uses_users']);
                $('#max_uses_users').addClass('is-invalid');
            }
            
            $("#sub_btn").removeAttr('disabled','disabled');
        }
    })
});
});
</script>
    
@endpush
</x-admin_dashboard_layout>