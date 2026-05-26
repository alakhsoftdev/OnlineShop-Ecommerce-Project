<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Update Category
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<!--begin::Row-->
<div class="row">
<div class="col-sm-6"><h5 class="mb-0 text-secondary">Add Category</h5></div>
<div class="col-sm-6">
</div>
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
<form id="cat_update_form" autocomplete="off">
<div class="card">
<div class="card-body">								
<div class="row">
	<div class="col-md-6">
        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="name" name="name" placeholder="name" value="{{ $data->name }}">
        <label for="name">Name</label>
		<p id="name_alert" class="text-danger"></p>	
		</div>
	</div>
	<div class="col-md-6">
		<div class="form-floating mb-3">
			<input type="text" readonly name="slug" id="slug" class="form-control" placeholder="Slug" value="{{ $data->slug }}">
            <label for="slug">Slug</label>
			<p id="slug_alert" class="text-danger"></p>	
		</div>
	</div>
	<div class="col-md-6">
		<div class="mb-3">
			<div class="dropzone" id="file_upload" style="background:lightyellow; border:2px blueviolet dashed"></div>
		</div>
        <div class="mb-3">
            @if($data->category_image)
			<div class="card p-3" style="width: 18rem;">
                <img src="{{ asset('storage/'.$data->category_image->image_name) }}" class="card-img-top" alt="...">              
                </div>
            @endif 
		</div>
	</div>	
	<div class="col-md-6">
		<div class="form-floating mb-3">
			<select class="form-select" name="status" id="status" aria-label="Floating label select example">
			<option value="">Select Status</option>
			<option value="1" @selected($data->status ==1)>Active</option>
			<option value="0" @selected($data->status ==0)>Block</option>
			</select>
            <label for="status">Select Status</label>
			<p class="text-danger" id="status_alert"></p>
		</div>
	</div>	
    <div class="col-md-6">
		<div class="form-floating mb-3">
			<select class="form-select" name="show_hide" id="show" aria-label="Floating label select example">
				<option value="">Select Status</option>
				<option value="show" @selected($data->show_hide =="show")>Show</option>
				<option value="hide" @selected($data->show_hide =="hide")>Hide</option>
			</select>
            <label for="email">Show On Website</label>
			<p class="text-danger" id="show_alert"></p>
		</div>
	</div>							
</div>
</div>							
</div>
<div class="pb-5 pt-3">
<button type="submit" class="btn btn-sm border-0" type="button" id="sub_btn" data-id="{{ $data->id }}">
  <span id="spin" role="status" aria-hidden="true"></span>
  Update
</button>
<a href="{{ url()->previous() }}" class="btn btn-sm back_btn border-0">Back</a>
</form>
</div>
</div>
</section>
</div>
<!--end::App Content-->
</main>
<!--end::App Main-->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let name_box=document.querySelector('#name');
let slug_box=document.querySelector('#slug');
let status=document.querySelector('#status');
let show=document.querySelector('#show')

name_box.oninput=()=>
{
	let name_value=name_box.value.toLowerCase().replaceAll(' ','-');

	slug_box.value=name_value;	

	if(name_box.value !="")
	{
		let name_alert=document.querySelector('#name_alert');

		name_alert.innerText='';

		name_box.classList.remove('is-invalid');
	}
}
status.onchange=()=>
{

	if(status.value !="")
	{
		let status_error=document.querySelector('#status_alert');

		status_error.innerText='';

		status.classList.remove('is-invalid');
	}
}

show.onchange=()=>
{
	if(show.value !="")
	{
		let show_error=document.querySelector('#show_alert');	

		show_error.innerText='';

		show.classList.remove('is-invalid');
	}
}

let myDropzone;

$(document).ready(function(){
myDropzone = new Dropzone("#file_upload", {
	url: "#",
	autoProcessQueue: false,
	maxFilesize:5,
	maxFiles: 1,
	paramName: "image",
	addRemoveLinks: true,
	acceptedFiles: "image/jpeg,image/png,image/gif,image/webp",
	init: function () {
	this.on("maxfilesexceeded", function (file) {
	this.removeAllFiles();
	this.addFile(file);
	});
}
});
    $('#cat_update_form').on('submit',function(e){
        e.preventDefault();

        let formData=new FormData(this);
        formData.append('_method','PUT');

        if (myDropzone.files.length > 0) {
		formData.append('image', myDropzone.files[0]);
	    }

        let id=$('#sub_btn').attr('data-id');

        $.ajax({
            url:`/admin/category/${id}`,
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
                    timer:2000
                    });

                    setTimeout(() => {
                        location.href="{{ route('category.index') }}";
                    }, 2000);
                }
            },
            error:function(xhr)
            {
                Swal.close();
                console.log(xhr.responseJSON);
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

                if(errors['show_hide'])
                {
                    $('#show_alert').html(errors['show/hide']);
                    $('#show').addClass('is-invalid');
                }
			    $("#sub_btn").removeAttr('disabled','disabled');
            }
        });
    });
});
</script>
@endpush
</x-admin_dashboard_layout>