<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">Admin Panel | Change Password</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content-->
<div class="app-content">
<!-- Main content -->
<section class="content">
<!-- Default box -->
<div class="container min-vh-100 d-flex justify-content-center align-items-center">
<div class="row justify-content-center w-100">
<div class="col-md-7">
<div class="card">
<div class="card-header">
<h2 class="h5 mb-0 pt-2 pb-2 text-center">Change Password</h2>
</div>
<form id="change_password_form">
<div class="card-body p-4">
<div class="form-floating mb-3">
    <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
    <label for="old_password">Old Password</label>
    <p id="old_password_alert" class="text-danger"></p>
</div> 

<div class="form-floating mb-3">
    <input type="password" name="password" id="password" placeholder="New Password" class="form-control">
    <label for="password">New Password</label>
    <p id="password_alert" class="text-danger"></p>
</div>  

<div class="form-floating mb-3">
    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Old Password" class="form-control">
    <label for="password_confirmation">Confirm Password</label>
</div>
  
<div class="pt-3">
    <button type="submit" class="btn btn-sm border-0" id="sub_btn">Change Password</button>
    <a href="#" class="btn btn-sm back_btn border-0">Back</a>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>							
</section>
<!--end::App Content-->
</main>
<!-- Main content -->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('#old_password').on('input',function(){
    if($(this).val() !="")
    {
        $('#old_password_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#password').on('input',function(){
    if($(this).val() !="")
    {
        $('#password_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

    $('#change_password_form').on('submit',function(e){
        e.preventDefault();

        $.ajax({
            url:"{{ route('admin.change.password') }}",
            type:"POST",
            headers:
            {
                "X-CSRF-TOKEN":$("meta[name=csrf-token]").attr('content')
            },
            data:new FormData(this),
            contentType:false,
            processData:false,
            beforeSend:function()
            {
                $('#sub_btn').html('Please Wait...');
                $('#sub_btn').attr('disabled','disabled');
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
                $('#sub_btn').html('Change Password');
                $('#sub_btn').removeAttr('disabled','disabled');
                Swal.close();

                if(response.status)
                {
                    $('#change_password_form').trigger('reset');

                    Swal.fire({
                    title: "Success",
                    text: "Page has been successfully saved",
                    icon: "success",
                    timer:1500
                    });

                    setTimeout(() => {
                        location.href="{{ route('page.index') }}";
                    }, 1500);
                }
                else
                {
                    $("#old_password_alert").html(response.message);
                    $("#old_password").addClass('is-invalid');
                }
                console.log(response);
            },
            error:function(xhr)
            {
                console.log(xhr.responseJSON);

                const error=xhr.responseJSON.errors;

                if(error['old_password'])
                {
                    $("#old_password_alert").html(error['old_password']);
                    $("#old_password").addClass('is-invalid');
                }

                if(error['password'])
                {
                    $('#password_alert').html(error['password']);
                    $('#password').addClass('is-invalid');
                }
            }
        });
    });
});
</script>    
@endpush

</x-admin_dashboard_layout>