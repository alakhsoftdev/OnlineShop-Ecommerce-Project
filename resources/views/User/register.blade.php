<x-home_page_layout>
<x-slot name='title'>User | Register</x-slot>
<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
    <nav class="breadcrumb bg-body mb-30">
        <a class="breadcrumb-item text-dark" href="{{route('home.page')}}">Home</a>
        <a class="breadcrumb-item text-dark" href="#">Register</a>
    </nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->

<div class="container-fluid">
<div class="row px-xl-5 d-flex justify-content-center">
<div class="col-9 col-lg-5 bg-light shadow p-4">
<div>
<h4 class="modal-title mb-3">Register Now</h4>
<form action="{{ route('registered.user') }}" method="post" autocomplete="off">
@csrf
    <div class="form-floating mb-3">
        <input type="text" value="{{ old('name') }}" name="name" class="form-control @error('name') is-invalid
        @enderror" id="name" placeholder="name">
        <label for="name">User Name</label>
        @error('name')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>
    <div class="form-floating mb-3">
        <input type="email" value="{{ old('email') }}" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="name@example.com">
        <label for="email">Email address</label>
        @error('email')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>
    <div class="form-floating mb-3">
        <input type="text" value="{{ old('phone') }}" name="phone" class="form-control @error('phone')
        is-invalid @enderror" id="phone" placeholder="phone">
        <label for="phone">Contact</label>
        @error('phone')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>
    <div class="form-floating mb-3">
        <input type="password" value="{{ old('password') }}" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password">
        <label for="password">Password</label>
        @error('password')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>   
    <div class="form-floating mb-3">
        <input type="password" name="password_confirmation" class="form-control" id="Confirmpassword" placeholder="ConfirmPassword">
        <label for="password">Confirm Password</label>
    </div>         
    
    <div class='mb-3'>
        <button class="btn btn-dark w-100">Register</button>
    </div>       
</form>				
<div class="text-center small">Have an account? <a href="{{route('user.login.page')}}">Login</a></div>
</div>
</div>
</div> 
</div>
</x-home_page_layout>