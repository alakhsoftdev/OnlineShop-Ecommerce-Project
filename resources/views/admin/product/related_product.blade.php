<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Related Product
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col"><h5 class="mb-0 text-secondary">Add Related Product</h5></div>
</div>
<!--end::Row-->
</div>
<!--end::Container-->
</div>
<!--end::App Content Header-->
<!--begin::App Content-->
<div class="app-content">
<!-- Main content -->
<section class="content">
<!-- Default box -->
<div class="container-fluid">
<form id="product_link_form" autocomplete="off">
<div class="card">
<div class="card-body">							
<div class="row">
<div class="col-md-12">
<div class="form-floating mb-3">
<select class="form-select" name="product" id="all_product" aria-label="Floating label select example">
    <option value="">Select Product</option>
    @forelse ($all_product as $product)
        <option value="{{ $product->id }}">{{ $product->product_title }}</option>
    @empty
        <option value="">No Record Found</option>
    @endforelse
</select>
<label for="all_product">Select Product</label>
</div>
</div>
<div class="col-md-12">
<div class="form-floating">
<select class="form-select related_product " name="related_product[]" multiple="multiple" disabled>
  <option value="">Related Product</option>
</select>
</div>
</div>	
</div>
</div>							
</div>
<div class="pb-5 pt-3">
    <button type="submit" class="btn btn-sm border-0" id="sub_btn">save</button>
    <a href="{{ url()->previous() }}" class="btn btn-sm back_btn border-0">Back</a>
</div>
</form> 
</div>
</section>
</div>
<!--end::App Content-->
</main>
<!-- Main content -->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
$('.related_product').select2({
    theme: "bootstrap-5",
    placeholder: "Related Product",
    width:'100%',
    dropdownParent: $(".related_product").parent(),
});

$('#all_product').on('change',function(){

    const id=$(this).val();

    if($(this).val() !="")
    {
        $('.related_product').removeAttr('disabled');
    }
    else
    {
        $('.related_product').attr('disabled','disabled');
    }

    $.ajax({
            url:"{{ route('link.page') }}",
            type:"GET",
            data:
            {
                id:id
            },
            success:function(response)
            {
                let all_data=response;

                if(all_data.length ==0)
                {
                    $('.related_product').html(`<option value="">Record Not Found</option>`);
                }
                
                all_data.forEach((e) => {
                    let html=`
                    <option value="${e.id}">${e.product_title}</option>`;

                    $('.related_product').append(html);
                });
            },
            error:function(xhr)
            {
                console.log(xhr.responseJSON);
            }
    });
});

$('#product_link_form').on('submit',function(e){
    e.preventDefault();

    let related_products=$('.related_product').val();

    let product_id=$('#all_product').val();

    $.ajax({
        url:"{{ route('related.product.save') }}",
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
        },
        data:
        {
            product:product_id,
            related_product:related_products            
        },
        beforeSend:function()
        {
            $('#sub_btn').html('Please Wait...');
            $('#sub_btn').attr('disabled','disabled');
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
                Swal.close();
                Swal.fire({
				title: "Success",
				text: "Product has been successfully saved",
				icon: "success",
				timer:1500
				});
            }
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
    });
});
});
</script>
@endpush
</x-admin_dashboard_layout>