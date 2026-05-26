<x-admin_login_layout>
<x-slot name="title">
Admin | Login
</x-slot>
<div class="container vh-100">
<div class="row justify-content-center align-items-center h-100">
<div class="col-10 col-sm-8 col-md-6">  
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <span><strong>{{ session('error') }}</strong></span>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="card border-0 shadow-lg">
<div class="card-header card_head">
<h2 class="text-center admin_text">Admin Login</h2>
</div>
<form action="{{ route('admin.login') }}" method="POST" autocomplete="off">
@csrf
<div class="card-body border-0">
<div class="form-floating mb-3">
  <input type="email" class="form-control @error('email') is-invalid
  @enderror" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}">
  <label for="email">Email address</label>
  @error('email')
    <p class="text-danger" id="email_alert">{{ $message }}</p>
  @enderror
</div>
<div class="form-floating">
  <input type="password" class="form-control @error('password') is-invalid
  @enderror" name="password" id="password" placeholder="Password" value="{{ old('password') }}">
  <label for="password">Password</label>
  @error('password')
    <p class="text-danger" id="password_alert">{{ $message }}</p>
  @enderror
</div>
<div class="d-grid gap-2 col-6 mx-auto mt-3 mb-2">
<button type="submit" class="btn login_btn">Login</button>
</div>
<div class="text-end">
<a href="#" class="text-decoration-none forget">Forget Password</a>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
@push('script')
<script>
let email=document.querySelector('#email');

email.oninput=()=>
{  
  if(email.value !='')
  {
      let email_alert=document.querySelector('#email_alert');

      email_alert.innerText='';

      email.classList.remove('is-invalid');
  }
}

let password=document.querySelector('#password');

password.oninput=()=>
{
  if(password.value != '')
  {
    let password_alert=document.querySelector('#password_alert');

    password_alert.innerText='';

    password.classList.remove('is-invalid');
  }   
}
 
</script>

@endpush
</x-admin_login_layout>