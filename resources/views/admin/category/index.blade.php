<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Categories
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">All Categories</h5>
</div>
<div class="col-12 col-sm-6 d-flex justify-content-sm-end">
<a href="{{ route('category.create') }}" class="btn btn-outline-primary  btn-outline-primary btn-sm">Create Category</a>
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
    <input type="text" name="search" class="form-control float-right" placeholder="search" id="search_category" autocomplete="off">
</div>
</div>
<div class="card-body table-responsive p-0 mt-4">			
<form id="cat_del_form">		
<table class="table table-striped table-hover text-nowrap">
<thead class="table-primary"> 
<tr>
    <th>
    <button type="submit" class="btn d-none del_btn p-0 m-0">
    <i class="fa-solid fa-trash text-danger"></i>
    </button>
    </th>
    <th>Name</th>
    <th>Slug</th>
    <th width="100">Status</th>
    <th width="100">Show_Hide</th>
    <th width="100">Action</th>
</tr>
</thead>
<tbody id="category_data">
@forelse($data as $datas)
<tr>
    <td width="10%"><input type="checkbox" name="ids[]" class="check" value="{{ $datas->id }}"> </td>
    <td width="25%">{{ $datas->name }}</td>
    <td width="25%">{{ $datas->slug }}</td>
    <td width="15%">
        @if ($datas->status === 1)
            <i class="fa-regular fa-circle-check h4 text-success" title="active"></i>
        @else
            <i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>  
        @endif
    </td>
    <td width="15%">{{ $datas->show_hide }}</td>
    <td width="10%" id="edit">
    <a href="{{ route('category.edit',$datas->id) }}">
    <i class="fa-solid fa-pen-to-square text-success"></i>
    </a>
    </td>
</tr>
@empty
    <td colspan="6" class="text-center">Record Not Found</td>
@endforelse    
</tbody>
</table>
</form>										
</div>
<div class="card-footer clearfix">
{{ $data->links() }}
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

//Start:: Delete selected categories

$(document).on('click','.check',function(){
    
    if($('.check:checked').length > 0)
    {
        $(".del_btn").removeClass('d-none');
    }
    else 
    {
        $(".del_btn").addClass('d-none');
    }
});
$('#cat_del_form').on('submit',function(e){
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
        url:"{{ route('category.delete') }}",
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
                icon:   "success",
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
//End:: Delete selected categories

//Start:: Search category by name

$('#search_category').on('input',function(){

let val=$(this).val();

$.ajax({
    url:"{{ route('search.category') }}",
    type:"GET",
    headers:
    {
        "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
    },
    data:
    {
        search:val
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
        $('#category_data').html('');
            
        let all_data=response.data;

        if(all_data.length == 0)
        {
            $('#category_data').html(
                `<tr>
                    <td colspan='6' class='text-center'>Record Not Found</td>
                </tr>
                `);
        }

        all_data.forEach((e) => {

            let status_icon;

            if(e.status == 1)
            {
                status_icon=`<i class="fa-regular fa-circle-check h4 text-success" title="active"></i>`;
            }
            else
                status_icon=`<i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>`; 

            let html=`
                <tr>
                    <td><input type="checkbox" name="ids[]" class="check" value="${e.id}"></td>
                    <td>${e.name}</td>
                    <td>${e.slug}</td>
                    <td>${status_icon}</td>
                    <td>${e.show_hide}</td>
                    <td>
                    <a href="category/${e.id}/edit">
                    <i class="fa-solid fa-pen-to-square text-success"></i>
                    </a> 
                    </td>
                </tr>`;

                $('#category_data').append(html);
        });
    },
    error:function(xhr)
    {
        Swal.close();
    }
});
});
//End:: Search category by name
});
</script>
@endpush
</x-admin_dashboard_layout>