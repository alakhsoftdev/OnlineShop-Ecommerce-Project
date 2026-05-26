<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Admin Dashboard</h3></div>
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>           
        </div>
    </div>
    <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content Header-->
<!--begin::App Content-->
<div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <!--begin::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 1-->
        <div class="small-box text-bg-primary">
            <div class="inner">
            <h3>{{ $total_order }}</h3>
            <p>Total Orders</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
            >
            <path
                d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"
            ></path>
            </svg>
            <a
            href="#"
            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 1-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 3-->
        <div class="small-box text-bg-info text-white">
            <div class="inner">
            <h3>{{ $total_product }} </h3>
            <p>Total Products</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path d="M11.644 1.59a1.5 1.5 0 01.712 0l7.5 1.875A1.5 1.5 0 0121 4.92v9.706a1.5 1.5 0 01-.879 1.364l-7.5 3.409a1.5 1.5 0 01-1.242 0l-7.5-3.409A1.5 1.5 0 013 14.626V4.92a1.5 1.5 0 011.144-1.455l7.5-1.875zM12 3.128L5.327 4.796 12 6.579l6.673-1.783L12 3.128zm7.5 3.318l-6.75 1.804v9.055l6.75-3.068V6.446zm-15 0v7.791l6.75 3.068V8.25L4.5 6.446z"></path>
            </svg>
            <a
            href="#"
            class="small-box-footer text-white link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 3-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 3-->
        <div class="small-box text-bg-warning">
            <div class="inner">
            <h3>{{ $total_user }}</h3>
            <p>User Registrations</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
            >
            <path
                d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"
            ></path>
            </svg>
            <a
            href="#"
            class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 3-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 4-->
        <div class="small-box text-bg-danger">
            <div class="inner">
            <h3>&#8377;{{ number_format($total_sale,2) }}</h3>
            <p>Total Sales</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm.75 14.25v1.125a.75.75 0 01-1.5 0V16.5H9.75a.75.75 0 010-1.5h3a1.5 1.5 0 000-3h-1.5a3 3 0 010-6V4.875a.75.75 0 011.5 0V6h1.5a.75.75 0 010 1.5h-3a1.5 1.5 0 000 3h1.5a3 3 0 010 6z"></path>
            </svg>
            <a
            href="#"
            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 4-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 4-->
        <div class="small-box text-bg-success">
            <div class="inner">
            <h3>&#8377;{{ number_format($current_month,2) }}</h3>
            <p>Total Revenue of Current Month</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm.75 14.25v1.125a.75.75 0 01-1.5 0V16.5H9.75a.75.75 0 010-1.5h3a1.5 1.5 0 000-3h-1.5a3 3 0 010-6V4.875a.75.75 0 011.5 0V6h1.5a.75.75 0 010 1.5h-3a1.5 1.5 0 000 3h1.5a3 3 0 010 6z"></path>
            </svg>
            <a
            href="#"
            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 4-->
        </div>
        <!--end::Col-->
        <!--end::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 4-->
        <div class="small-box text-bg-secondary">
            <div class="inner">
            <h3>&#8377;{{ number_format($last_month,2) }}</h3>
            <p>Total Revenue of Last Month</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm.75 14.25v1.125a.75.75 0 01-1.5 0V16.5H9.75a.75.75 0 010-1.5h3a1.5 1.5 0 000-3h-1.5a3 3 0 010-6V4.875a.75.75 0 011.5 0V6h1.5a.75.75 0 010 1.5h-3a1.5 1.5 0 000 3h1.5a3 3 0 010 6z"></path>
            </svg>
            <a
            href="#"
            class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 4-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 4-->
        <div class="small-box text-bg-white">
            <div class="inner">
            <h3>&#8377;{{ number_format($days,2) }}</h3>
            <p>Total Revenue of Last 30 Days</p>
            </div>
            <svg
            class="small-box-icon"
            fill="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm.75 14.25v1.125a.75.75 0 01-1.5 0V16.5H9.75a.75.75 0 010-1.5h3a1.5 1.5 0 000-3h-1.5a3 3 0 010-6V4.875a.75.75 0 011.5 0V6h1.5a.75.75 0 010 1.5h-3a1.5 1.5 0 000 3h1.5a3 3 0 010 6z"></path>
            </svg>
            <a
            href="#"
            class="small-box-footer text-dark link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
            >
            More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 4-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
<!--end::App Content-->
</main>
</x-admin_dashboard_layout>