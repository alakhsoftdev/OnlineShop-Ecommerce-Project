<ul class="nav flex-column bg-dark shadow-lg">
  <li class="nav-item">
    <a class="nav-link text-white" aria-current="page" href="{{ route('user.profile.page') }}"><i class="fas fa-user-alt"></i> My Profile</a></a>
  </li>
  <li class="nav-item">
    <a class="nav-link text-white" href="{{ route('My.Order') }}"><i class="fas fa-shopping-bag"></i> My Orders</a>
  </li>
  <li class="nav-item">
    <a class="nav-link text-white" href="{{ route('wishlist.page') }}"><i class="fas fa-heart"></i> Wishlist</a>
  </li>
  <li class="nav-item">
    <a class="nav-link text-white" href="{{route('change.password.page')}}"><i class="fas fa-lock"></i> Change Password</a>
  </li>
  <li class="nav-item">
  <form action="{{ route('user.logout.page') }}" method="POST">
    @csrf
    <button type="submit" class="nav-link text-white"><i class="fas fa-sign-out-alt"></i>Logout</button>
  </form>
  </li>
</ul>

