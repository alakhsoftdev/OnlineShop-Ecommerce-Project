<x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<x-slot name="title">
Admin Panel | All Orders
</x-slot>
<!--begin::App Main-->
<main class="app-main">
<!--begin::App Content Header-->
<div class="app-content-header">
<!--begin::Container-->
<div class="container-fluid">
<div class="row">
<div class="col-12 col-sm-6">
<h5 class="text-secondary">All Received Orders</h5>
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
    <input type="text" name="search" class="form-control float-right" placeholder="search" id="search_order" autocomplete="off" autocomplete="off">
</div>
</div>

<div class="card-body table-responsive p-0 mt-4 mb-3">					
<table class="table table-striped table-hover text-nowrap">
<thead class="table-primary"> 
    <tr>
        <th>Orders #</th>
        <th>Customer Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date Purchased</th>
    </tr>
    </thead>
<tbody class="search_order"> 
@forelse ($all_order as $order)
<tr>
<td>
    <a href="{{ route('admin.order.detail',$order->id) }}">ORD{{ $order->id }}XX</a>
</td>
<td>{{ $order->first_name }} {{ $order->last_name }}</td>
<td>{{ $order->email }}</td>
<td>{{ $order->phone }}</td>
<td>&#8377;{{ $order->grand_total }}/-</td>
<td>{{ $order->status }}</td>
<td>{{ $order->created_at }}</td>
</tr>    
@empty
    <td colspan="7" class="text-center">No Order Found</td>
@endforelse    
</tbody>
</table>
</form>										
</div>
<div class="card-footer clearfix">
    {{ $all_order->links() }}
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
<script>
$(document).ready(function(){
$('#search_order').on('input',function(){
const val=$(this).val();

$.ajax({
        url:"{{ route('order.search') }}",
        type:"GET",
        data:
        {
            val:val
        },
        success:function(response)
        {
            console.log(response);

            const all_data=response.data;

            $('.search_order').html('');

            if(all_data.length == 0)
            {
                $('.search_order').html(`<tr><td class="text-center" colspan="7">Record Not Found</td></tr>`);
            }

            all_data.forEach((e) =>{
                let html=`
                    <tr>
                        <td><a href="/admin/order/${e.id} }}">ORD${e.id}XX</a></td>
                        <td>${e.first_name} ${e.last_name}</td>
                        <td>${e.email}</td>
                        <td>${e.phone}</td>
                        <td>${e.grand_total}</td>
                        <td>${e.status}</td>
                        <td>${e.created_at}</td>
                    </tr>`;

                $('.search_order').append(html);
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