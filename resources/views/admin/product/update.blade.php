<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Update Product
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col-12"><h5 class="mb-0 text-secondary">Update Product</h5></div>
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
<form id="product_update_form" autocomplete="off" data-id="{{ $pro_data->id }}">
<div class="row">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-body">								
    <div class="row">
    <div class="col-md-12">
    <div class="form-floating mb-3">
    <input type="text" class="form-control" id="product_title" name="product_title" placeholder="product_title" value="{{ $pro_data->product_title }}">
    <label for="product_title">Product Title</label>
    <p id="product_alert" class="text-danger"></p>	
    </div>
</div>
<div class="col-md-12">
<div class="form-floating mb-3">
    <input type="text" readonly name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ $pro_data->slug }}">
    <label for="slug">Slug</label>
    <p id="slug_alert" class="text-danger"></p>	
</div>
</div>
<div class="col-md-12">
<div class="mb-3">
<label for="sort_description" class="text-secondary">Sort Desription</label>
<textarea class="summernote" name="sort_description">{{ $pro_data->sort_description }}</textarea>
<p class="sort_description_error"></p>	
</div>
</div> 
<div class="col-md-12">
    <div class="mb-3">
        <label for="description" class="text-secondary">Description</label>
        <textarea class="summernote" name="description">{{ $pro_data->description }}</textarea>
        <p class="description_error"></p>	
    </div>
</div>       
<div class="col-md-12">
    <div class="mb-3">
        <label for="description" class="text-secondary">Shipping Return</label>
        <textarea class="summernote" name="shipping_return"></textarea>
        <p class="shipping_error"></p>	
    </div>
</div>
</div>
</div>	                                                                      
</div>
<div class="card mb-3">
<div class="card-body">
<h2 class="h4 mb-3 text-secondary">Media</h2>								
<div id="file_upload" class="dropzone dz-clickable text-secondary">
    <div class="text-secondary needsclick"></div>
</div>
    <p class="dz-message text-secondary">
    <small>Maximum 10 files allowed</small>
    </p>
</div>	                                                                      
</div>
<div class="card mb-3">
<div class="card-body">							
<div class="row">
@forelse ($pro_data->product_image as $item)
<div class="col-3 mb-3 text-center">
<img src="{{ asset('/storage/'.$item->image_url) }}" alt="" class="img-responsive border p-3" width="100px" height="100px">
<button type="button" class="delete_btn btn btn-sm mt-2" data-id="{{ $item->id }}">Delete</button>
</div> 
@empty
<div class="col-3">
<img src="{{ asset('/storage/uploads/no_image.jpg') }}" alt="" class="img-responsive border p-3" width="100px" height="100px">
</div>
@endforelse
</div>
</div>	                                                                      
</div>
<div class="card mb-3">
<div class="card-body">
<h2 class="h4 mb-3 text-secondary">Pricing</h2>								
<div class="row">
<div class="col-md-12">
    <div class="form-floating mb-3">
        <input type="text" name="price" id="price" class="form-control" placeholder="Price" value="{{ $pro_data->price }}">
        <label for="Price">Price</label>	
        <p class="price_error text-danger"></p>	
    </div>       
</div>
<div class="col-md-12">
<div class="form-floating mb-3">
    <input type="text" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price" value="{{ $pro_data->compare_price }}">
    <label for="compare_price">Compare at Price</label>	  	
</div>                                            
</div>
</div>	                                                                      
</div>
</div>
<div class="card mb-3">
<div class="card-body">
<h2 class="h4 mb-3 text-secondary">Inventory</h2>								
<div class="row">
<div class="col-md-6">
<div class="form-floating mb-3">
    <input type="text" name="sku" id="sku" class="form-control" placeholder="sku" value="{{ $pro_data->sku }}">	
    <label for="sku">SKU (Stock Keeping Unit)</label>
    <p class="sku_error text-danger"></p>	
</div>
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" name="barcode" id="barcode" class="form-control" placeholder="Barcode" value="{{ $pro_data->barcode }}">	
        <label for="barcode">Barcode</label>
    </div>
</div>   
<div class="col-md-12">
    <div class="form-floating mb-3">
        <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Qty" value="{{ $pro_data->qty }}">	
        <label for="qty">Qty</label>
        <p class="qty_error text-danger"></p>	
    </div>
</div>                                         
</div>
</div>	                                                                      
</div>
</div>
<div class="col-md-4">
<div class="card mb-3">
<div class="card-body">	
<div class="form-floating">
  <select class="form-select" name="product_status" id="product_status">
    <option value="">Select Status</option>
    <option value="1" @selected($pro_data->product_status ==1)>Active</option>
    <option value="0" @selected($pro_data->product_status ==0)>Block</option>
  </select>
  <label for="status">Product Status</label>
<p class="status_error text-danger"></p>
</div>
</div>
</div> 
<div class="card mb-3">
<div class="card-body">
<div class="form-floating">
<select class="form-select" name="category_id" id="category_id">
    <option value="">Select Category</option>
    @forelse($cat_data as $category)
        <option value="{{ $category->id }}" @selected($pro_data->category_id == $category->id)>{{ $category->name }}</option>
    @empty
        <option value="">Record not found</option>
    @endforelse
</select>
<label for="category_id">Select Category</label>
<p class="category_error text-danger"></p>
</div>
<div class="form-floating">
<select class="form-select" name="sub_category_id" id="sub_category_id">
    <option value="">Select Sub-Category</option>
</select>
<label for="subcategory_id">Select Sub-Category</label>
<p class="sub_category_error text-danger"></p>
</div>
</div>
</div> 
<div class="card mb-3">
<div class="card-body">	
<div class="form-floating">
<select name="brand_id" id="brand_id" class="form-select">
    <option value="">Select Product Brand</option>
    @forelse($brand as $brands)
        <option value="{{ $brands->id }}" @selected($pro_data->brand_id == $brands->id)>{{ $brands->name }}</option>
    @empty
        <option value="">Record Not Found</option>
    @endforelse
</select>
<label for="brand">Select Brand</label>
<p class="brand_error text-danger"></p>	
</div>
</div>
</div> 
<div class="card mb-3">
<div class="card-body">	
<div class="form-floating">
<select name="is_featured" id="is_featured" class="form-select">
    <option value="">Select Feature</option>
    <option value="1" @selected($pro_data->is_featured ==1)>Yes</option>
    <option value="0" @selected($pro_data->is_featured ==0)>No</option>     
</select>
<label for="feature">Select Feature</label>
<p class="feature_error text-danger"></p>	
</div>
</div>
</div>                                 
</div>
</div>
<div class="pb-5 pt-3">
<button type="submit" class="btn btn-primary btn-sm" id="sub_btn">update</button>
<a href="{{ url()->previous() }}" class="btn btn-sm back_btn border-0">Back</a>
</div>
</form>
</div>
<!-- /.card -->
</section>
<!-- /.content -->
</div>
<!--end::App Content-->
</main>
<!--end::App Main-->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
//summernote 
$('.summernote').summernote({
height:150,
placeholder:"Write here..."
});
//end summernote
$('#category_id').on('change',function(){

    if($(this).val() != '')
    {
        $('#sub_category_id').removeAttr('disabled','disabled');
    }
    else
    {
        $('#sub_category_id').attr('disabled','disabled');
    }
    //AJAX for Sub-Category
    Swal.fire({
    title: 'Please wait...',
    allowOutsideClick:false,
    didOpen: () =>
    {
        Swal.showLoading()
    }
    });
    sub_category();
});
let sub_cat={{ $pro_data->sub_category_id }};

function sub_category()
{
    let id=$('#category_id').val();

    $.ajax({
        url:"/admin/subcategory/data",
        type:"GET",
        data:
        {
            id:id
        },
        success:function(response)
        {
            Swal.close();
            $("#sub_category_id").html('<option>Select Sub Category</option>');

            let all_data=response;

            all_data.forEach((e) => {
                let html=
                `<option value="${e.id}" ${e.id == sub_cat ? 'selected' : ''}>${e.name}</option>`;
                
                $('#sub_category_id').append(html);
            });
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);
        }
    });
}
sub_category()

$('#price').on('input',function(){
    if(price.value !='')
    {
        $('.price_error').html('');
        $('#price').removeClass('is-invalid');
    }
});

$('#sku').on('input',function(){
    if(sku.value !='')
    {
        $('.sku_error').html('');
        $('#sku').removeClass('is-invalid');
    }
});

$('#qty').on('input',function(){
    if(qty.value !='')
    {
        $('.qty_error').html('');
        $('#qty').removeClass('is-invalid');
    }
});

$('#product_status').on('change',function(){
    if(product_status.value !='')
    {
        $('.status_error').html('');
        $('#product_status').removeClass('is-invalid');
    }
});

$('#category_id').on('change',function(){
    if(category_id.value !="")
    {
        $('.category_error').html('');
        $('#category_id').removeClass('is-invalid');
    }
});

$('#brand_id').on('change',function(){
    if(brand_id.value !='')
    {
        $('.brand_error').html('');
        $('#brand_id').removeClass('is-invalid');
    }
});
 
$('#is_featured').on('change',function(){
    if(is_featured.value !="")
    {
        $(".feature_error").html('');
        $('#is_featured').removeClass('is-invalid');
    }
});

let name=document.querySelector('#product_title');
let slug=document.querySelector('#slug');

name.oninput=()=>
{
    let name_val=name.value.toLowerCase().replaceAll(' ','-');

    slug.value=name_val;
}

let myDropzone;

myDropzone = new Dropzone("#file_upload", {
url: "#",
paramName: "image[]",
maxFiles: 10,
addRemoveLinks: true,
acceptedFiles: "image/jpeg,image/png,image/gif,image/webp",
autoProcessQueue: false,
parallelUploads: 10,
uploadMultiple: true,

init: function () {
    this.on("maxfilesexceeded", function (file) {
        this.removeFile(file);
    });
}
});

$("#product_update_form").on('submit',function(e){
    e.preventDefault();

    let id=$(this).attr('data-id');

    let formData=new FormData(this);

    formData.append('_method','PUT');

    myDropzone.files.forEach((file)=>{
    formData.append('image[]',file);
    });

    $.ajax({
        url:`/admin/product/${id}`,
        type:'POST',
        headers:
        {
            "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
        },
        data:formData,
        contentType:false,
        processData:false,
        beforeSend:function()
        {
            $("#sub_btn").attr('disabled','disabled');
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
                $("#sub_btn").removeAttr('disabled','disabled');
                $('.summernote').html('');

                Swal.fire({
				title: "Updated Successfully",
				text: "Product has been successfully updated",
				icon: "success",
				timer:2000
				});

                setTimeout(() => {
                    location.href="{{ route('product.index') }}"
                }, 2000);
            }
        },
        error:function(xhr)
        {

            Swal.close();
            let errors = xhr.responseJSON.errors;

                if(errors['product_title'])
                {
                    $("#product_alert").html(errors['product_title']);
                    $("#product_title").addClass('is-invalid');
                }

                if(errors['slug'])
                {
                    $("#slug_alert").html(errors['slug']);
                    $("#slug").addClass('is-invalid');
                }
                
                if(errors['product_status'])
                {
                    $('.status_error').html(errors['product_status']);
                    $('#product_status').addClass('is-invalid');
                }

                if(errors['sku'])
                {
                    $('.sku_error').html(errors['sku']);
                    $('#sku').addClass('is-invalid');
                }

                if(errors['qty'])
                {
                    $('.qty_error').html(errors['qty']);
                    $('#qty').addClass('is-invalid');
                }

                if(errors['price'])
                {
                    $('.price_error').html(errors['price']);
                    $('#price').addClass('is-invalid');
                }

                if(errors['is_featured'])
                {
                    $(".feature_error").html(errors['is_featured']);
                    $('#is_featured').addClass('is-invalid');
                }

                if(errors['category_id'])
                {
                    $('.category_error').html(errors['category_id']);
                    $('#category_id').addClass('is-invalid');
                }

                if(errors['brand_id'])
                {
                    $('.brand_error').html(errors['brand_id']);
                    $('#brand_id').addClass('is-invalid');
                }
                $("#sub_btn").attr('disabled','disabled');

        }
        

    });
});

$('.delete_btn').on('click',function(){
        let id=$(this).attr('data-id')

        $.ajax({
            url:"{{ route('product.image.delete') }}",
            type:'POST',
            headers:
            {
                "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
            },
            data:
            {
                id:id,
                _method:'DELETE'
            },
            beforeSend:function()
            {
            $("#sub_btn").attr('disabled','disabled');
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
                    location.reload();
                }
            },
            error:function(xhr)
            {
                Swal.close();
                console.log(xhr.responseJSON);
            }

        })
    })
   
});

</script>
@endpush
</x-admin_dashboard_layout>