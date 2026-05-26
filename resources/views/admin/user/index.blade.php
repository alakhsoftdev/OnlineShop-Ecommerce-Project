<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | User Register
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">All Users Account</h5>
</div>
<div class="col-12 col-sm-6 d-flex justify-content-sm-end">
<a href="{{ route('user.create') }}" class="btn btn-outline-primary  btn-outline-primary btn-sm">Create User</a>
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
    <div class="input-group input-group mb-3" style="width: 250px;">
    <input type="text" autocomplete="off" name="table_search" class="form-control float-right" placeholder="Search" id="search">
</div>
</div>

<div class="card-body table-responsive p-0">
<form id="#" autocomplete="off">
<table class="table table-striped table-hover text-nowrap">
<thead class="table-primary"> 
<tr>
    <th width="10%">
        <button type="button" class="btn del_btn p-0 m-0 border-0 d-none">
        <i class="fa-solid fa-trash text-danger"></i>
        </button>
    </th>
    <th width="20%">Name</th>
    <th width="20%">Email</th>
    <th width="20%">Phone</th>
    <th width="15%">Status</th>
    <th width="15%">Action</th>
</tr>
</thead>
<tbody id="user_search">
    @forelse ($all_user as $user)
        <tr>
            <td>
                <input type="checkbox" name="check[]" class="check" value="{{ $user->id }}">
            </td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone }}</td>
            <td>
                @if ($user->status == 1)
                    <i class="fa-regular fa-circle-check h4 text-success" title="active"></i>
                @else
                    <i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>  
                @endif
            </td>
            <td>
                <a href="{{route('user.edit',$user->id)}}">
                        <i class="fa-solid fa-pen-to-square text-success"></i>
                </a>
            </td>
        </tr>
    @empty
        <td colspan="6">User Not Found</td>
    @endforelse
</tbody>
</table>
</form>
</div>
<div class="card-footer clearfix">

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
$(document).on('change','.check',function(){

    if($('.check').is(':checked'))
    {
        $('.del_btn').removeClass('d-none');
    }
    else
    {
        $('.del_btn').addClass('d-none');
    }
});

$(document).on('click','.del_btn',function(){
    Swal.fire({
    title: "Are you sure?",
    text: "The selected records will be permanently deleted.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, delete it!"
    }).then((result) => {
    
    let ids=[];

    $('.check:checked').each(function(){
        ids.push($(this).val());
    });

    if (result.isConfirmed) 
        $.ajax({
            url:"{{ route('delete.user') }}",
            type:"POST",
            headers:
            {
                "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
            },
            data:
            {
                id:ids,
                "_method":"DELETE"
            },
            success:function(response)
            {
                if(response.status)
                {
                    Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success",
                    timer:1500,});
                    
                    setTimeout(() => {
					location.reload();
				    }, 1500); 

                }
            },
            error:function(xhr)
            {
                console.log(xhr.responseJSON);
            }
        }); 
    });
    });
$('#search').on('input',function()
{
    let val=$(this).val();

    $.ajax({
        url:"{{ route('user.search') }}",
        type:"GET",
        data:
        {
            val:val
        },
        success:function(response)
        {
            console.log(response);

            $('#user_search').html('');

            let all_data=response.data;

            if(all_data.length == 0)
            {
                $('#user_search').html('<tr><td colspan="6" class="text-center">Record Not Found</td></tr>');
            }

               all_data.forEach((e) => 
               {
                    let status_icon;

                    if(e.status == 1)
                    {
                        status_icon=`<i class="fa-regular fa-circle-check h4 text-success" title="active"></i>`;
                    }
                    else
                    {
                        status_icon=`<i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>`;
                    }
                    let html=`
                        <tr>
                        <td><input type="checkbox" name="check[]" class="check" value="${e.id}"></td>
                        <td>${e.name}</td>
                        <td>${e.email}</td>
                        <td>${e.phone}</td>
                        <td>${status_icon}</td>
                        <td><a href="/admin/user/${e.id}/edit">
                        <i class="fa-solid fa-pen-to-square text-success"></i>
                        </a></td>
                        </tr>`;

                        $('#user_search').append(html);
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