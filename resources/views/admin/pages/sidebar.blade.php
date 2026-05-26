<aside class="app-sidebar shadow overflow-auto" id="sidebar" data-bs-theme="dark">
<!--begin::Sidebar Brand-->
<div class="sidebar-brand">
<!--begin::Brand Link-->
<a href="#" class="brand-link">
<!--begin::Brand Text-->
<span class="brand-text fw-light"><i class="fa-solid fa-bag-shopping"></i> Online Shop 
</span>
<!--end::Brand Text-->
</a>
<!--end::Brand Link-->
</div>
<!--end::Sidebar Brand-->
<!--begin::Sidebar Wrapper-->
<div class="sidebar-wrapper">
<nav class="mt-2">
<!--begin::Sidebar Menu-->
<ul
class="nav sidebar-menu flex-column"
data-lte-toggle="treeview"
role="navigation"
aria-label="Main navigation"
data-accordion="true"
id="navigation">
<li class="nav-item">
<a href="{{ route('admin.dashboard.page') }}" class="nav-link">
<i class="nav-icon fa-solid fa-gauge"></i>
<p>
Dashboard
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('category.index') }}" class="nav-link">
<i class="nav-icon fas fa-list"></i>
<p>
Category
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('subcategory.index') }}" class="nav-link">
<i class="nav-icon fas fa-layer-group"></i>
<p>
Sub-Category
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('brand.index') }}" class="nav-link">
<i class="nav-icon fas fa-tags"></i>
<p>
Brands
</p>
</a>
</li>
<li class="nav-item">
<a href="#" class="nav-link">
<i class="nav-icon bi bi-box-seam-fill"></i>
<p>
Product
<i class="nav-arrow bi bi-chevron-right"></i>
</p>
</a>
<ul class="nav nav-treeview sidebar-menu flex-column"
data-lte-toggle="treeview"
role="navigation"
aria-label="Main navigation"
data-accordion="true"
id="navigation">
<li class="nav-item">
<a href="{{ route('product.index') }}" class="nav-link">
<p><i class="fa fa-box"></i>&nbsp;All Products</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('product.link.page') }}" class="nav-link">
<p><i class="fa fa-link h6"></i>&nbsp;Link Product</p>
</a>
</li>
</ul>
</li>
<li class="nav-item">
<a href="{{ route('rating.index') }}" class="nav-link">
<i class="fa-solid fa-star py-1"></i>
<p>
Rating
</p>
</a>
</li>
<li class="nav-item">
<a href="#" class="nav-link">
<i class="nav-icon fas fa-truck py-1"></i>
<p>
Shipping
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('all.order.page') }}" class="nav-link">
<i class="nav-icon fas fa-shopping-cart"></i>
<p>
Orders
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('discount.index') }}" class="nav-link">
<i class="nav-icon fas fa-percent"></i>
<p>
Discounts
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('user.index') }}" class="nav-link">
<i class="nav-icon fas fa-users"></i>
<p>
Users
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('page.index') }}" class="nav-link">
<i class="nav-icon fas fa-file-alt"></i>
<p>
Pages
</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('admin.change.password.page') }}" class="nav-link">
<i class="fas fa-key"></i>
<p>
Change Password
</p>
</a>
</li>
<!--end::Sidebar Menu-->
</nav>
</div>
<!--end::Sidebar Wrapper-->
</aside>