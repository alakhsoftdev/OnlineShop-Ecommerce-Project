<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Discount Coupon
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">Discount Coupon</h5>
</div>
<div class="col-12 col-sm-6 d-flex justify-content-sm-end">
<a href="{{ route('discount.create') }}" class="btn btn-outline-primary  btn-outline-primary btn-sm">Create Discount</a>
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
    <input type="text" name="search" class="form-control float-right" placeholder="search" id="search_discount" autocomplete="off">
</div>
</div>

<div class="card-body table-responsive p-0 mt-4">					
<table class="table table-striped table-hover text-nowrap">
    <thead class="table-primary"> 
            <th>
            <button type="button" class="d-none btn del_btn p-0 m-0">
            <i class="fa-solid fa-trash text-danger"></i>
            </button>
            </th>
            <th>Coupon Code</th>
            <th>Offer Name</th>
            <th>Discount Value</th>
            <th>Start Date</th>
            <th>Expiry Date</th>
            <th width="100">Status</th>
            <th width="100">Action</th>
        </tr>
    </thead>
<tbody id="discount_body">
    @forelse($discount as $discounts)
        <tr>
            <td>
                <input type="checkbox" name="check[]" class="check" value="{{ $discounts->id }}">
            </td>
            <td>{{ $discounts->code }}</td>
            <td>{{ $discounts->name }}</td>
            <td>
                @if($discounts->type_of_discount == "percentage")
                    {{ $discounts->discount }}%
                @else
                    &#8377;{{ $discounts->discount }}
                @endif
            </td>
            <td>{{ $discounts->start_at }}</td>
            <td>{{ $discounts->expire_at }}</td>
            <td>
                @if($discounts->expire_at >= now())
                    <i class="fa-regular fa-circle-check h4 text-success" title="Active"></i>
                @elseif($discounts->status == 0)
                    <i class="fa-regular fa-circle-check h4 text-success" title="Active"></i>
                @else 
                    <i class="fa-regular fa-circle-xmark h4 text-danger" title="Inactive"></i>  
                @endif
            </td>
            <td>
                <a href="{{ route('discount.edit',$discounts->id) }}">
                    <i class="fa-solid fa-pen-to-square text-success"></i>
                </a>
            </td>
        </tr>
    @empty
            <td colspan="8" class="text-center">Discount Not Available</td>
    @endforelse
</tbody>
</table>									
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

    if($('.check:checked').length > 0)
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
  text: "You won't be able to revert this!",
  icon: "warning",
  showCancelButton: true,
  confirmButtonColor: "#3085d6",
  cancelButtonColor: "#d33",
  confirmButtonText: "Yes, delete it!"
}).then((result) => {
  if (result.isConfirmed) {
   let ids=[];

    $('.check:checked').each(function(){
        ids.push($(this).val())
    });

    $.ajax({
        url:"{{ route('discount.delete') }}",
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
        },
        data:
        {
            ids:ids,
            _method:"DELETE"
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
            if(response.status)
            {
                Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success"
                });
                location.reload();
            }
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);
        }
    });     
  }
});
});

$('#search_discount').on('input',function(){
    let search=$(this).val();

    $.ajax({
        url:"{{ route('discount.search') }}",
        type:'GET',
        data:
        {
            search:search
        },
        success:function(response)
        {

            console.log(response);
            $("#discount_body").html('');

            let all_data = response.data;

            if(all_data.length ==0)
            {
                $("#discount_body").html('<tr><td colspan="8" class="text-center">Discount Coupon Not Avilable</td></tr>');
            }

            all_data.forEach((data) => {


                const start_date = new Date(data.start_at);

                const start_format= `${start_date.getFullYear()}-${String(start_date.getMonth() + 1).padStart(2,'0')}-${String(start_date.getDate()).padStart(2,'0')} ${String(start_date.getHours()).padStart(2,0)}:${String(start_date.getMinutes()).padStart(2,'0')}:${String(start_date.getSeconds()).padStart(2,'0')}`;

                const expiry_date=new Date(data.expire_at);

                const expiry_format=`${expiry_date.getFullYear()}-${String(expiry_date.getMonth()).padStart(2,'0')}-${String(expiry_date.getDate()).padStart(2,'0')} ${String(expiry_date.getHours()).padStart(2,'0')}:${String(expiry_date.getMinutes()).padStart(2,'0')}:${String(expiry_date.getSeconds()).padStart(2,'0')}`;

                let status_icon;

                const now=new Date();

                if(expiry_date >= now )
                {
                    status_icon='<a><i class="fa-regular fa-circle-check h4 text-success" title="active"></i></a>';
                }
                else
                {
                    status_icon='<a><i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i></a>'; 
                }

                let discount;

                if(data.type_of_discount =="percentage")
                {
                    discount=`${data.discount}%`;
                }
                else
                {
                    discount=`&#8377;${data.discount}`;
                }

                let html=`<tr>
                    <td><input type="checkbox" name="check[]" class="check" value=${data.id}></td>
                    <td>${data.code}</td>
                    <td>${data.name}</td>
                    <td>${discount}</td>
                    <td>${start_format}</td>
                    <td>${expiry_format}</td>
                    <td>${status_icon}</td>
                    <td>
                        <a href="/admin/discount/${data.id}/edit">
                            <i class="fa-solid fa-pen-to-square text-success"></i>
                        </a>
                    </td>
                    </tr>`
                    $('#discount_body').append(html);
            });
        },
        error:function(xhr)
        {
            console.log(xhr.responseJSON);
        }
    })
});
});
</script>
@endpush
</x-admin_dashboard_layout>