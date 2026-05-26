<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Update Page
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col"><h5 class="mb-0 text-secondary">Update</h5></div>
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
<form id="discount_update_form" autocomplete="off">
<div class="card">
<div class="card-body">								
<div class="row">
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="code" name="code" placeholder="code" value="{{ $discount->code }}">
        <label for="code">Code</label>
        <p id="code_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="name" name="name" placeholder="name" value="{{ $discount->name }}">
        <label for="name">Name</label>
        <p id="name_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="max_uses" name="max_uses" placeholder="max_uses" value="{{ $discount->max_uses }}">
        <label for="max_uses">Discount Maximum Uses</label>
        <p id="max_uses_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="max_uses_users" name="max_uses_users" placeholder="max_uses_users" value="{{ $discount->max_uses_users }}">
        <label for="max_uses_users">Discount Maximum Uses by Users</label>
        <p id="max_uses_users_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
<div class="form-floating">
  <select class="form-select" name="type_of_discount" id="type_of_discount" aria-label="Floating label disabled select example">
        <option selected>Select Type</option>
        <option value="fixed" @selected($discount->type_of_discount =='fixed')>Fixed</option>
        <option value="percentage" @selected($discount->type_of_discount =="percentage")>Percentage</option>
  </select>
  <label for="type">Type of Discount</label>
    <p id="type_of_discount_alert" class="text-danger"></p>	
</div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="discount" name="discount" placeholder="discount" value="{{ $discount->discount }}">
        <label for="discount">Discount Coupon</label>
        <p id="discount_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="min_amount" name="min_amount" placeholder="min_amount" value="{{ $discount->min_amount }}">
        <label for="min_amount">Min Amount</label>
        <p id="min_amount_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
<div class="form-floating">
  <select class="form-select" name="status" id="status" aria-label="Floating label disabled select example">
        <option selected>Status</option>
        <option value="1" @selected($discount->status == 1)>Active</option>
        <option value="0" @selected($discount->status == 0)>Block</option>
  </select>
  <label for="status">Select Status</label>
  <p id="status_alert" class="text-danger"></p>	
</div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="start_at" name="start_at" placeholder="start_at" value="{{ $discount->start_at }}">
        <label for="start_at">Start_at</label>
        <p id="start_at_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="expire_at" name="expire_at" placeholder="expire_at" value="{{ $discount->expire_at }}">
        <label for="expire_at">Expire_at</label>
        <p id="expire_at_alert" class="text-danger"></p>	
    </div>
</div>

<div class="col-md-6">
<div class="form-floating">
  <textarea class="form-control" name="description" placeholder="Leave a comment here" id="description" style="height: 100px">{{ $discount->description }}</textarea>
  <label for="description">Comments</label>
</div>
</div>

</div>
</div>							
</div>
<div class="pb-5 pt-3">
    <button type="submit" class="btn btn-sm border-0" id="sub_btn" data-id="{{ $discount->id }}">Update</button>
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


$('#discount_update_form').on('submit',function(e){
    e.preventDefault();
    
    let formData=new FormData(this);
    formData.append('_method','PUT');

    let id=$('#sub_btn').attr('data-id');
    
    $.ajax({
            url:`/admin/discount/${id}`,
            type:'POST',
            headers:
            {
                "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
            },
            data:formData,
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
                    title: "Update Successfully",
                    text: "Discount has been successfully Updated",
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
    });
});
});
</script>
    
@endpush
</x-admin_dashboard_layout>