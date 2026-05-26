<x-home_page_layout>
<x-slot name="title">Onlineshop | Forget Password</x-slot>
<!-- Breadcrumb Start -->
<div class="container">
<div class="row px-xl-5">
<div class="col-12">
    <nav class="breadcrumb bg-body mb-30">
        <a class="breadcrumb-item text-dark" href="{{route('home.page')}}">Home</a>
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
<h4 class="modal-title mb-3 text-center">Enter Your Email Address</h4>
<form id="forget_email_form" autocomplete="off">
<div class="form-floating mb-3">
    <input type="email" name="email" class="form-control" id="email" placeholder="email">
    <label for="email">Email</label>
    <p class="text-danger" id="email_alert"></p>
</div>
<div class='mb-3 text-center'>
    <button type="submit" class="btn btn-dark w-100" id="btn">Submit</button>
</div>       
</form>				
<div class="text-center small">Have an account? <a href="{{route('user.login')}}">Sign in</a></div>
</div>
</div>
</div> 
</div>
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
$('#email').on('input',function(){
    if($(this).val() != "")
    {
        $('#email_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#forget_email_form').on('submit',function(e){
e.preventDefault();
$.ajax({
    url:"{{ route('forget.email') }}",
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
            $('#btn').html('Submit');
            $('#btn').removeAttr('disabled','disabled');
            $('#forget_email_form').trigger('reset');
            Swal.close();

            Swal.fire({
            title: "Email Sent",
            text: "Password reset email sent successfully.",
            icon: "success",
            timer: 2500
            });
        }
    },
    error:function(xhr)
    {
        console.log(xhr.responseJSON);
        const errors=xhr.responseJSON.errors;

        if(errors['email'])
        {
            $('#email_alert').html(errors['email']);
            $('#email').addClass('is-invalid');
        }

        $('#btn').html('Submit');
        $('#btn').removeAttr('disabled','disabled');
        Swal.close();
    }
});
});
});
</script>
@endpush
</x-home_page_layout>