<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Create Subcategory
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col"><h5 class="mb-0 text-secondary">Add Subcategory</h5></div>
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
<form id="sub_cat_form" autocomplete="off">
@csrf
<div class="card">
<div class="card-body">								
        <div class="row">
        <div class="col-md-12">
        <div class="form-floating mb-3">
        <select class="form-select" name="category_id" id="category_id" aria-label="Floating label select example">
        <option value="">Select Category</option>
        @forelse ($cat_data as $data)
        <option value="{{ $data->id }}">{{ $data->name }}</option>
        @empty
            <option value="">Category not found</option>
        @endforelse
        </select>
        <label for="status">Select Category</label>
        <p class="text-danger" id="category_alert"></p>
</div>
</div>
<div class="col-md-6">
        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="name" name="name" placeholder="name">
        <label for="name">Name</label>
        <p id="name_alert" class="text-danger"></p>	
        </div>
</div>
<div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="text" readonly name="slug" id="slug" class="form-control" placeholder="Slug">
            <label for="slug">Slug</label>	
        </div>
</div>	
<div class="col-md-6">
<div class="form-floating mb-3">
        <select class="form-select" name="status" id="status" aria-label="Floating label select example">
        <option value="">Select Status</option>
        <option value="1">Active</option>
        <option value="0">Block</option>
        </select>
        <label for="status">Select Status</label>
        <p class="text-danger" id="status_alert"></p>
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
let name=document.querySelector('#name');
let slug=document.querySelector('#slug');
let msg=document.querySelector('#name_alert');
let category_box=document.querySelector("#category_id");
let status=document.querySelector('#status');
name.oninput=()=>
{
        let name_val=name.value.toLowerCase().replaceAll(' ','-');

        slug.value=name_val;

        if(name.value !="")
        {
                msg.innerHTML='';
                name.classList.remove('is-invalid');
        }
}

category_box.onchange=()=>
{
        if(category_box.value !="")
        {
                let alert_msg=document.querySelector('#category_alert');

                alert_msg.innerHTML='';
                category_box.classList.remove('is-invalid');
        }
}

status.onchange=()=>
{
        if(status.value !="")
        {
                let alert_msg=document.querySelector('#status_alert');

                alert_msg.innerHTML='';
                status.classList.remove('is-invalid');
        }
}

$(document).ready(function(){
$('#sub_cat_form').on('submit',function(e){
e.preventDefault();

$.ajax({
        url:"{{ route('subcategory.store') }}",
        type:"POST",
        headers:
        {
                "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
        },
        data:new FormData(this),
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
                        $("#sub_cat_form").trigger('reset');

                        Swal.fire({
                        title: "Success",
                        text: "Subcategory saved successfully.",
                        icon: "success",
                        timer:2000
                        });

                        setTimeout(() => {
                                location.href="{{ route('subcategory.index') }}";
                        }, 2000);
                }
        },
        error:function(xhr)
        {
                let errors=xhr.responseJSON.errors;
                Swal.close();

                if(errors['category_id'])
                {
                       $('#category_alert').html(errors['category_id']);   
                       $('#category_id').addClass('is-invalid');      
                }

                if(errors['name'])
                {
                       $('#name_alert').html(errors['name']);   
                       $('#name').addClass('is-invalid');      
                }

                if(errors['status'])
                {
                       $('#status_alert').html(errors['status']);   
                       $('#status').addClass('is-invalid');      
                }

                $("#sub_btn").removeAttr('disabled','disabled');
        }
});
});
});
</script>
@endpush
</x-admin_dashboard_layout>