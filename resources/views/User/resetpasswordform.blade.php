<x-home_page_layout>
<x-slot name="title">OnlineShop | Reset Password</x-slot>
<!-- Breadcrumb Start -->
<div class="container">
<div class="row px-xl-5">
<div class="col-12">
<nav class="breadcrumb bg-body mb-30">
    <a class="breadcrumb-item text-dark" href="{{route('home.page')}}">
    Home
    </a>
    <a class="breadcrumb-item text-dark" href="{{ route('user.login.page') }}">Login</a>
</nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->
<div class="container">
<div class="row px-xl-5 d-flex justify-content-center">
<div class="col-9 col-lg-5 bg-light shadow p-4">
<div>
<h4 class="modal-title mb-3">Change Password</h4>
<form id="reset_password_form" autocomplete="off">
<input type="hidden" name="token" value="{{ $token }}">
<div class="form-floating mb-3">
    <input type="password" name="password" class="form-control" id="password" placeholder="email">
    <label for="password">New Password</label>
    <p class="text-danger text-start" id="password_alert"></p>
</div>
<div class="form-floating mb-3">
    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="password_confirmation">
    <label for="password">Confirm Password</label>
</div>      
<div>
    <button type="submit" class="btn btn-dark w-100" id="btn">Change</button>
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
$('#password').on('input',function(){
    if($(this).val() != "")
    {
        $('#password_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#reset_password_form').on('submit',function(e){
e.preventDefault();

$.ajax({
    url:"{{ route('reset.password') }}",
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
        $('#btn').html('Please Wait...');
        $('#btn').attr('disabled','disabled');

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
            $('#btn').html('Change');
            $('#btn').removeAttr('disabled','disabled');
            $('#forget_email_form').trigger('reset');
            Swal.close();

            Swal.fire({
            title: "Password Updated",
            text: "Your password has been changed successfully.",
            icon: "success",
            timer: 2500
            });

            setTimeout(() => {
                location.href="{{ route('user.login.page') }}"
            }, 2500);
        }
    },
    error:function(xhr)
    {
        console.log(xhr.responseJSON);

        let errors=xhr.responseJSON.errors;

        if(errors['password'])
        {
            $('#password_alert').html(errors['password']);
            $('#password').addClass('is-invalid');
        }

            $('#btn').html('Change');
            $('#btn').removeAttr('disabled','disabled');
            Swal.close();
    }

});
});
});
</script>    
@endpush
</x-home_page_layout>