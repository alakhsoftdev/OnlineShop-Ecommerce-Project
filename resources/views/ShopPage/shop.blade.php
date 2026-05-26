<x-home_page_layout>
<x-slot name="title">
OnlineShop | Shop Page
</x-slot>
<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
    <nav class="breadcrumb bg-body mb-30">
        <a class="breadcrumb-item text-dark" href="{{ route('home.page') }}">Home</a>
        <a class="breadcrumb-item text-dark" href="{{route('shop.page')}}">Shop</a>
    </nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->

<div class="container-fluid">
<div class="row px-xl-5">   
<!-- Shop Sidebar End -->
<div class="col-lg-3 col-md-4 mt-4">
<!-- Category Start -->
<div class="sub-title">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by Category</span></h5>
<div class="card border-0 rounded-0 shadow">
<div class="card-body">
<div class="accordion accordion-flush" id="accordionFlushExample">
    @forelse($cat_data as $category)
    <div class="accordion-item border-0">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne{{ $category->id }}" aria-expanded="false" aria-controls="flush-collapseOne{{ $category->id }}">
        {{ $category->name }}
        </button>
    </h2>
    @forelse($category->sub_category as $sub_data)
<div id="flush-collapseOne{{ $category->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <button type="button" class="btn border-0 ps-4 w-100 text-start sub_cat_btn" data-id="{{ $sub_data->slug }}" cat-slug="{{ $category->slug }}">{{ $sub_data->name }}</button>
    <hr class="p-0 m-0 border-2">
</div>
@empty
<div id="flush-collapseOne{{ $category->id }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
    <ul class="list-unstyled sub_category p-0 m-0">
        <li class="nav-item"><a href="" class="nav-link">Product Not Avilable</a></li>
    </ul>
</div>
@endforelse
</div>
@empty
@endforelse
</div>
</div>
</div>
<!-- Category Filter end -->

<!-- Brand Start -->
<div class="sub-title mt-5">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by Brand</span></h5>
</div>
<form id="brand_form">
<div class="card shadow rounded-0 border">
<div class="card-body brand_box">
@forelse($brand as $brands)
<div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
    <input class="form-check-input rounded-0 brands_check" type="checkbox" value="{{ $brands->id }}">
    <label class="form-check-label py-1 ps-2" for="size-all">
       {{ $brands->name }}
    </label>
    <span class="badge border text-dark">{{ $brands->product_count }}</span>
</div>
@empty
    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
        Brands not Avilable
    </div>
@endforelse    
</div>
<div class="card-footer text-end">
    <button type="submit" class="btn btn-outline-dark">Apply</button>
</div>
</div>
</form>
<!-- Brand End --> 
<!-- Price Start -->
<div class="sub-title mt-5">
<h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by price</span></h5>
</div>

<div class="card shadow border-0 rounded-0">
<div class="card-body">
<input type="text" class="js-range-slider" name="my_range" value="" id="slider"
data-type="double"
data-min="0" data-max="100000"
data-from="{{ $min }}"
data-to="{{ $max }}"
data-skin="round"
data-grid="false"
data-step="1"
data-max-postfix="+"/> 
<!-- Price End -->
</div>
<!-- Shop Sidebar End -->
</div>    
</div>
</div>   
<div class="col-lg-9 col-md-8 product_box" >

@include('ShopPage.Page.product_page')
<div class="col-md-12 pt-5">
{{ $pro_data->links() }}
</div>
</div>
</div>
</div>
@push('script')
<script>
$(document).ready(function(){

    $('.sub_cat_btn').on('click',function(){
        let sub_slug=$(this).attr('data-id');
        let cat_slug=$(this).attr('cat-slug');

        let url=`/shop/${cat_slug}/${sub_slug}`;

        window.history.pushState('url', '', url);

        if($('.brands_check:checked').length != 0)
        {
            $('.brands_check').prop('checked',false);
        }

        $.ajax({
            url:url,
            type:"GET",
            beforeSend:function()
            {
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
                Swal.close();
                $('.product_box').html(response);
            },
            error:function(xhr)
            {
                Swal.close();
                console.log(xhr.responseJSON)
            }
        });       
    });
$('#brand_form').on('submit',function(e){
    e.preventDefault();

    let brand_id=[];

    $('.brands_check').each(function(){
        if($(this).is(':checked'))
        {
            brand_id.push($(this).val());
        }
    });

    brand_id=brand_id.toString();

    let url=location.pathname;

    if($('.brands_check:checked').length > 0)
    {
        url+=`?brand=${brand_id}`;
    }
    
    window.history.pushState('url','',url);

    $.ajax({
        url:url,
        type:"GET",
        beforeSend:function()
        {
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
            Swal.close();
            $('.product_box').html(response);
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
    });
});
$(".js-range-slider").ionRangeSlider({
    onFinish:function(data)
    {
        let url = new URL(window.location.href);

        url.searchParams.set('min', data.from);
        url.searchParams.set('max', data.to);

        history.pushState(null,'', url.toString());

        $.ajax({
            url:url,
            type:"GET",
             beforeSend:function()
        {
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
            Swal.close();
            $('.product_box').html(response);
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
        });
    }
});

$(document).on('change','.sort',function(e){
    
   let id= $(this).val();

    let url = new URL(window.location.href);

    url.searchParams.set('sort',id);

    window.history.pushState('url','',url.toString())

    $.ajax({
        url:url,
        type:'GET',
        beforeSend:function()
            {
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
                Swal.close();
                $('.product_box').html(response);
            },
            error:function(xhr)
            {
                Swal.close();
                console.log(xhr.responseJSON)
            }
    });
});
$('.add_wishlist_btn').on('click',function(){
    const ids=$(this).attr('data-id');

    $.ajax({
        url:`/wishlist/create/${ids}`,
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
        },
        beforeSend:function()
        {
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
                Swal.close();
               if(response.status)
               {
                    
                    Swal.fire({
                    title: "Saved Successfully",
                    text: "Wishlist has been successfully saved",
                    icon: "success",
                    timer:2500
                    });
               }
               else
               {
                    location.href="{{ route('user.login.page') }}";
               }
            },
            error:function(xhr)
            {
                Swal.close();
                console.log(xhr.responseJSON);
            }
    });
});

window.onpopstate = function()
{
    let url=location.pathname+location.search;

    $.ajax({
        url:url,
        type:"GET",
        beforeSend:function()
        {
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
            Swal.close();
            $('.product_box').html(response);
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
    });
}
});
</script>
@endpush
</x-home_page_layout>