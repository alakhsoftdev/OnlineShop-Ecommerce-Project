<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | All Product
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">All Products</h5>
</div>
<div class="col-12 col-sm-6 d-flex justify-content-sm-end">
<a href="{{ route('product.create') }}" class="btn btn-outline-primary  btn-outline-primary btn-sm">Create Product</a>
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
<form id="del_form_data" autocomplete="off">
   <table class="table table-striped table-hover text-nowrap">
    <thead class="table-primary"> 
            <tr>
                <th width="5%">
                    <button type="submit" class="btn del_btn p-0 m-0 border-0 d-none">
                    <i class="fa-solid fa-trash text-danger"></i>
                    </button>
                </th>
                <th width="15%"></th>
                <th width="25%">Product</th>
                <th width="10%">Price</th>
                <th width="10%">Qty</th>
                <th width="10%">SKU</th>
                <th width="10%">Status</th>
                <th width="10%">Action</th>
            </tr>
        </thead>
        <tbody id="search_data">
          @forelse($pro_data as $data)
          @php
            $img=$data->product_image->first();
          @endphp
            <tr>
                <td>
                    <input type="checkbox" name="check[]" class="ids" value="{{ $data->id }}">
                </td>
                <td class="text-center">
                    @if($img)
                        <img src="{{ asset('/storage/'.$img->image_url) }}" alt="" class="img-thumbnail" width="70px" height="70px">
                    @else
                        <img src="{{ asset('storage/uploads/no_image.jpg') }}" alt="" class="img-thumbnail" width="80px" height="80px">
                    @endif
                </td>
                <td>{{ $data->product_title }}</td>
                <td>{{ $data->price }}</td>
                <td>{{ $data->qty }}</td>
                <td>{{ $data->sku }}</td>
                <td>
                    @if ($data->product_status === 1)
                        <i class="fa-regular fa-circle-check h4 text-success" title="active"></i>
                    @else
                        <i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>  
                    @endif
                </td>
                <td>
                    <a href="{{ route('product.edit',$data->id)  }}">
                        <i class="fa-solid fa-pen-to-square text-success"></i>
                    </a>
                </td>
            </tr>
          @empty
              <td colspan="8" class="text-center">Record Not Found</td>
          @endforelse
        </tbody>
    </table>
</form>
</div>
<div class="card-footer clearfix">
    {{ $pro_data->links() }}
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
$(document).on('change','.ids',function(){

    if($('.ids:checked').length > 0)
    {
        $('.del_btn').removeClass('d-none');
    }
    else
    {
        $('.del_btn').addClass('d-none');
    }
});
$('#del_form_data').on('submit',function(e){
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
        url:"{{ route('delete.product') }}",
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
                title: "Deleted!",
                text:  "The selected records have been deleted successfully.",
                icon: "success",
                timer:1500
                });

                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
    });
  }
});
});
$("#search").on('input',function(){
    let val=$(this).val();

    $.ajax({
        url:"{{ route('search.product') }}",
        type:"GET",
        data:
        {
            val:val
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
            $("#search_data").html('');

            let pro_data=response.data;

            if(pro_data.length == 0)
            {
                $("#search_data").html(`<tr><td colspan="8" class="text-center">Record Not Found</td></tr>`)
            }

            pro_data.forEach((e) => {
                
                let status_icon;

                if(e.product_status === 1)
                {
                    status_icon=`<i class="fa-regular fa-circle-check h4 text-success" title="active"></i>`;
                }
                else
                {
                    status_icon=`<i class="fa-regular fa-circle-xmark h4 text-danger" title="deactive"></i>`;
                }

                let img=e.product_image[0];

                let img_path;

                if(img)
                {
                    img_path=`<img src="/storage/${img.image_url}" class="img-thumbnail" width="70px" height="70px">`;
                }
                else
                {
                    img_path=`<img src="/storage/uploads/no_image.jpg" class="img-thumbnail" width="70px" height="70px">`;
                }
                        
                let html=`
                    <tr>
                        <td>
                        <input type="checkbox" name="check[]" class="ids" value="${e.id}">
                        </td> 
                        <td>
                            ${img_path}
                        </td> 
                        <td>${e.product_title}</td>    
                        <td>${e.price}</td>    
                        <td>${e.qty}</td>    
                        <td>${e.sku}</td>    
                        <td>
                           ${status_icon}
                        </td>  
                        <td>
                            <a href="/admin/product/${e.id}/edit">
                            <i class="fa-solid fa-pen-to-square text-success"></i>
                            </a>
                        </td>  
                    </tr>`;
                $("#search_data").append(html);
            });
        },
        error:function(xhr)
        {
            Swal.close();
            console.log(xhr.responseJSON);
        }
    })
});
});
</script>
@endpush
</x-admin_dashboard_layout>