<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | Product Rating
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">Product Rating</h5>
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
<table class="table table-striped table-hover text-nowrap">
<thead class="table-primary"> 
    <tr>
        <th>Product</th>
        <th>Rating</th>
        <th>Comment</th>
        <th>Rated By</th>
        <th>Email</th>
        <th>Status</th>
    </tr>
</thead>
<tbody class="search_data">
@forelse ($rating as $rates)
<tr>
    <td>{{ $rates->product->product_title }}</td>
    <td>{{ $rates->rating }}</td>
    <td>{{ $rates->comment }}</td>
    <td>{{ $rates->name }}</td>
    <td>{{ $rates->email }}</td>
    <td>
        @if ($rates->status != 1)
        <button class="btn btn-success btn-sm status" type="button" btn="approve" data-id="{{ $rates->id }}">Approved</button>
        @else
        <button class="btn btn-danger btn-sm status" type="button" btn="not_approve" data-id="{{ $rates->id }}">Not Approve</button>
        @endif
    </td>
</tr>
@empty
<td colspan="6" class="text-center">No Record Found</td>
@endforelse
</tbody>
</table>
</div>
<div class="card-footer clearfix">
{{ $rating->links() }}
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
$(document).on('click','.status',function(){

const btn_type=$(this).attr('btn');
const id=$(this).attr('data-id');
const html=$(this).html();
    $.ajax({
            url:"{{ route('rating.approve') }}",
            type:"POST",
            headers:
            {
                "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
            },
            data:
            {
                type:btn_type,
                id:id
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
                location.reload();   
            },
            error:function(xhr)
            {
                Swal.close();
            }
    }); 
});
$('#search').on('input',function(){
    const val=this.value;

    $.ajax({
        url:"{{route('rating.search')}}",
        type:"GET",
        data:
        {
            val:val
        },
        success:function(response)
        {
            console.log(response);
            $('.search_data').html('');

            $all_data=response.data;

            if($all_data.length ==0)
            {
                $('.search_data').html(`<tr><td class="text-center" colspan='5'>Record Not Found</td></tr>`);
            }

            $all_data.forEach((e) => {

                let status="";

                if (e.status != 1)
                {
                   status= `<button class="btn btn-success btn-sm status" type="button" btn="approve" data-id="${e.id}">Approved</button>`;
                }
                else
                {
                   status= `<button class="btn btn-danger btn-sm status" type="button" btn="not_approve" data-id="${e.id}">Not Approve</button>`;
                }
        

                const html=`
                    <tr>
                        <td>${e.product['product_title']}</td>    
                        <td>${e.rating}</td>
                        <td>${e.comment}</td>
                        <td>${e.name}</td>
                        <td>${e.email}</td>
                        <td>${status}</td>
                    </tr>
                    `;
                $('.search_data').append(html);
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