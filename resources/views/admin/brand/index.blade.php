<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | All Brand
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">All Brand</h5>
</div>
<div class="col-12 col-sm-6 d-flex justify-content-sm-end">
<a href="{{ route('brand.create') }}" class="btn btn-outline-primary  btn-outline-primary btn-sm">Create Brand</a>
</div>
</div>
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
<div class="row shadow-lg p-3 rounded-1">
    <div class="col-12 d-flex justify-content-end">
    <div class="input-group input-group" style="width: 250px;">
    <input type="text" name="search" class="form-control float-right" placeholder="search" id="search_brand" autocomplete="off">
</div>
</div>
<div class="card-body table-responsive p-0 mt-4">	
<form id="brand_del_form" autocomplete="off">	
<table class="table table-striped table-hover text-nowrap">
    <thead class="table-primary"> 
        <tr>
            <th width="10%">
            <button type="submit" class="btn del_btn d-none m-0 p-0">
            <i class="fa-solid fa-trash text-danger"></i>
            </button>
            </th>
            <th width="25%">Name</th>
            <th width="25%">Slug</th>
            <th width="10%">Status</th>
            <th width="10%">Action</th>
        </tr>
    </thead>
    <tbody id="brand_data">
           @forelse ($all_brand as $brands)
               <tr>
                    <td><input type="checkbox" name="check[]" class="ids" value="{{ $brands->id }}"></td>
                    <td>{{ $brands->name }}</td>
                    <td>{{ $brands->slug }}</td>
                    <td>
                        @if ($brands->status ==1)
                            <i class="fa-regular fa-circle-check h4 text-success" title="active"></i>
                        @else
                            <i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>  
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('brand.edit',$brands->id) }}">
                        <i class="fa-solid fa-pen-to-square text-success"></i>
                        </a>
                    </td>
               </tr>
           @empty
               <td colspan="5" class="text-center">Record not Found</td>
           @endforelse
    </tbody>
</table>	
</form>								
</div>
<div class="card-footer clearfix">
{{ $all_brand->links() }}
</div>
</div>
</div>
</div>
</section>
<!-- /.content -->
<!--end::App Content-->
</main>
<!--end::App Main-->
@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){
    $(document).on('change',".ids",function(){
        if($(".ids:checked").length > 0)
        {
            $('.del_btn').removeClass('d-none');
        }
        else
        {
            $('.del_btn').addClass('d-none');
        }
    });
$('#brand_del_form').on('submit',function(e){
    e.preventDefault();
  Swal.fire({
  title: "Are you sure?",
  text: "The selected records will be permanently deleted.",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Yes, delete it!"
}).then((result) => {
  if (result.isConfirmed) {
        let formData=new FormData(this);
        formData.append('_method','DELETE');
        $.ajax({
        url:"{{ route('delete.brand') }}",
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
                location.reload();

                Swal.fire({
                title: "Deleted!",
                text:  "The selected records have been deleted successfully.",
                icon: "success",
                timer:1500
                });
            }
        },
        error:function(xhr)
        {
            Swal.close();
        }
    });
  }
});
});
$('#search_brand').on('input',function(){
    let val=$(this).val();
    $.ajax({
        url:"{{ route('search.brand') }}",
        type:"GET",
        headers:
        {
            "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
        },
        data:
        {
            val:val
        },
        success:function(response)
        {

            let all_data=response.data;

            $("#brand_data").html('');
            
            if(all_data.length == 0)
            {
                $("#brand_data").html("<tr><td colspan='5' class='text-center'?brand>Record Not Found</td></tr>");
            }

            all_data.forEach((e) => {

                let status_icon;

                if(e.status ==1)
                {
                    status_icon=`<i class="fa-regular fa-circle-check h4 text-success" title="active"></i>`;
                }
                else
                {   
                    status_icon=`<i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>`;
                }
                            
                let html=
                    `<tr>
                        <td><input type="checkbox" name="check[]" class="ids" value="${e.id}"></td>
                        <td>${e.name}</td>
                        <td>${e.slug}</td>
                        <td>${status_icon}</td>
                        <td>
                            <a href="/admin/brand/${e.id}/edit">
                            <i class="fa-solid fa-pen-to-square text-success"></i>
                            </a>
                        </td>
                    </tr>`
                    $("#brand_data").append(html);
            });
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);
        }
    });
});
});
</script>
@endpush
</x-admin_dashboard_layout>
