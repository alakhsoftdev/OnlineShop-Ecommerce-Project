<x-home_page_layout>
<x-slot name='title'>
OnlineShop | Change Password
</x-slot>
<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
    <nav class="breadcrumb bg-body mb-30">
        <a class="breadcrumb-item text-dark" href="{{route('home.page')}}">Home</a>
        <span class="breadcrumb-item active text-primary">
        Change-Password
    </span>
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
<div class="card border-0 shadow">
<div class="card-header">
<h2 class="h5 mb-0 pt-2 pb-2">Change Password</h2>
</div>
<form id="change_password_form">
<div class="card-body p-4">
<div class="form-floating mb-3">
    <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
    <label for="old_password">Old Password</label>
    <p class="old_password_alert text-danger"></p>
</div> 

<div class="form-floating mb-3">
    <input type="password" name="password" id="password" placeholder="New Password" class="form-control">
    <label for="password">New Password</label>
    <p class="password_alert text-danger"></p>
</div>  

<div class="form-floating mb-3">
    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Old Password" class="form-control">
    <label for="password_confirmation">Confirm Password</label>
</div>
  
<div class="pt-3">
    <button type="submit" class="btn btn-dark border-0" id="change_btn">Change</button>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('#old_password').on('input',function(){
    if($(this).val() !="")
    {
        $('.old_password_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#password').on('input',function(){
    if($(this).val() !="")
    {
        $('.password_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#change_password_form').on('submit',function(e){
e.preventDefault();

$.ajax({
    url:"{{route('update.password')}}",
    type:"POST",
    headers:
    {
        "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
    },
    data:new FormData(this),
    contentType:false,
    processData:false,
    beforeSend:function()
    {
        $('#change_btn').html('Please Wait...');
        $('#change_btn').attr('disabled','disabled');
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
        console.log(response);
        $('#change_btn').html('Change');
        $('#change_btn').removeAttr('disabled','disabled');
        Swal.close();
        if(response.status)
        {
            $('#change_password_form').trigger('reset');
            Swal.fire({
            title: "Changed Successfully",
            text: "Password Has been Successfully Changed",
            icon: "success",
            timer:2500
            });
        }
        else
        {
            $('.old_password_alert').html(response.message);
            $('#old_password').addClass('is-invalid');
        }
    },
    error:function(xhr)
    {
        console.log(xhr.responseJSON);
        const errors=xhr.responseJSON.errors;

        if(errors['old_password'])
        {
            $('.old_password_alert').html(errors['old_password']);
            $('#old_password').addClass('is-invalid');
        }

        if(errors['password'])
        {
            $('.password_alert').html(errors['password']);
            $('#password').addClass('is-invalid');
        }

        Swal.close();
         $('#change_btn').html('Change');
         $('#change_btn').removeAttr('disabled','disabled');
        
    }
});
});
});
</script>    
@endpush
</x-home_page_layout>
