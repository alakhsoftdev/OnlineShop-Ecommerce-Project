<nav class="app-header navbar navbar-expand shadow-lg" id="navbar">
<!--begin::Container-->
<div class="container-fluid">
    <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
    <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
        <i class="fa-solid fa-bars fs-4"></i>
        </a>
    </li>
    <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
    <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
    </ul>
    <!--end::Start Navbar Links-->
    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
    <!--begin::Fullscreen Toggle-->
    <li class="nav-item">
        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
        </a>
    </li>
    <!--end::Fullscreen Toggle-->
    <!--begin::User Menu Dropdown-->
    <li class="nav-item dropdown user-menu">
    <a class="btn btn-outline-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    @if(Auth::check())
    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
    @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
        <!--begin::User Image-->
        <li class="user-header">
            <i class="fa fa-user fs-2"></i>
            @if(Auth::check())
            <p>
            {{ Auth::user()->name }}
            <small>Member since :: {{ Auth::user()->created_at }}</small>
            </p>
            @endif
        </li>
        <!--end::User Image-->
        <!--begin::Menu Footer-->
        <li class="p-3 d-flex justify-content-between">
            <a href="#" class="btn btn-primary">Profile</a>
            <form action="{{ route('admin.logout') }}" method="POST" autocomplete="off">
                @csrf
                <button type="submit" class="btn btn-danger logout_btn">Sign out</button>
            </form>
        </li>
        <!--end::Menu Footer-->
        </ul>
    </li>
    <!--end::User Menu Dropdown-->
    </ul>
    <!--end::End Navbar Links-->
</div>
<!--end::Container-->
</nav>