<x-home_page_layout>
<x-slot name='title'>
OnlineShop | User Login
</x-slot>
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
@if(session('login_failed'))
<div class="alert alert-danger alert-dismissible fade show p-3" role="alert">
<span><strong>{{ session('login_failed')}}</strong>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</span>
  
</div>    
@endif
<h4 class="modal-title mb-3 text-center">Sign In to OnlineShop</h4>
<form action="{{ route('user.login') }}" method="POST" autocomplete="off">
@csrf
    <div class="form-floating mb-3">
        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="email">
        <label for="email">Email</label>
        @error('email')
            <p class="text-danger" id="email_alert">{{ $message }}</p>
        @enderror
    </div>
    <div class="form-floating mb-2">
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password">
        <label for="password">Password</label>
        @error('password')
            <p class="text-danger" id="password_alert">{{ $message }}</p>
        @enderror
    </div>      
    <div class="form-group text-end small">
        <a href="{{ route('forget.password.page') }}" class="forgot-link">Forgot Password?</a>
    </div> 
    <div class='mb-3'>
        <button type="submit" class="btn btn-dark w-100">Login</button>
    </div>       
</form>				
<div class="text-center small">Don't have an account? <a href="{{route('user.register.page')}}">Sign up</a></div>
</div>
</div>
</div> 
</div>
@push('script')
<script>
$(document).ready(function(){
$('#email').on('input',function(){
    if($(this).val() != "")
    {
        $('#email_alert').html('');
        $('#email').removeClass('is-invalid');
    }
});
$('#password').on('input',function(){
    if($(this).val() != "")
    {
        $('#password_alert').html('');
        $('#password').removeClass('is-invalid');

    }
});
});
</script>
@endpush
</x-home_page_layout>