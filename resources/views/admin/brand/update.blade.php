<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Update Brand
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col"><h5 class="mb-0 text-secondary">Update Brand</h5></div>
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
<form id="brand_update_form" autocomplete="off" data-id="{{ $brand->id }}">
<div class="card">
<div class="card-body">								
<div class="row">
<div class="col-md-6">
        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="name" name="name" placeholder="name" value="{{ $brand->name }}">
        <label for="name">Name</label>
        <p id="name_alert" class="text-danger"></p>	
        </div>
</div>
<div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" readonly name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ $brand->slug }}">
        <label for="slug">Slug</label>	
    </div>
</div>	
<div class="col-md-6">
<div class="form-floating mb-3">
        <select class="form-select" name="status" id="status" aria-label="Floating label select example">
        <option value="">Select Status</option>
        <option value="1" @selected($brand->status ==1)>Active</option>
        <option value="0" @selected($brand->status ==0)>Block</option>
        </select>
        <label for="status">Select Status</label>
        <p class="text-danger" id="status_alert"></p>
</div>
</div>
</div>
</div>							
</div>
<div class="pb-5 pt-3">
    <button type="submit" class="btn btn-sm border-0" id="sub_btn">update</button>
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
let status=document.querySelector('#status');

name.oninput=()=>
{
    let name_alert=document.querySelector('#name_alert');
    let status_alert=document.querySelector('#status_alert');

    let name_val=name.value.toLowerCase().replaceAll(' ','-');
    slug.value=name_val;

        if(name.value !="")
        {
            name_alert.innerText='';
            name.classList.remove('is-invalid');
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
$('#brand_update_form').on('submit',function(e){
    e.preventDefault();
    let id=$(this).attr('data-id');
    let formData=new FormData(this);
    formData.append('_method','PUT');

    $.ajax({
        url:`/admin/brand/${id}`,
        type:"POST",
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

                Swal.fire({
                title: "Success",
                text: "Category updated successfully.", 
                icon: "success",
                timer:1500
                });

                setTimeout(() => {
                    location.href="{{ route('brand.index') }}"
                }, 1500);
            }
        },
        error:function(xhr)
        {
            Swal.close();
            let errors=xhr.responseJSON.errors;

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