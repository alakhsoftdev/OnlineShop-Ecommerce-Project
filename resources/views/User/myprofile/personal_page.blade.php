<x-home_page_layout>
<x-slot name='title'>
OnlineShop | User Profile
</x-slot>

<!-- Breadcrumb Start -->
<div class="container-fluid">
<div class="row px-xl-5">
<div class="col-12">
    <nav class="breadcrumb bg-body mb-30">
        <a class="breadcrumb-item text-dark" href="{{route('home.page')}}">Home</a>
        <a class="breadcrumb-item text-dark" href="{{ route('user.profile.page') }}">My-Profile</a>
    </nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->

<div class="container mt-5">
<div class="row">
<div class="col-md-4 col-lg-3">
@include('User.myprofile.sidebar')
</div>
<div class="col-md-8 col-lg-9">
<div class="card border-0 shadow-lg">
<div class="card-header">
<h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
</div>
<form id="update_detail_form">
<div class="card-body p-4">
    <div class="form-floating mb-3">
        <input type="text" class="form-control ps-2" id="name" placeholder="name" name="name" value="{{ $data->name }}">
        <label for="name">User Name</label>
        <p class="name_alert text-danger"></p>
    </div>
    <div class="form-floating mb-3">
        <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email" value="{{ $data->email }}">
        <label for="email">Email address</label>
        <p class="email_alert text-danger"></p>
    </div>
    <div class="form-floating mb-3">
        <input type="text" class="form-control" id="phone" placeholder="phone" name="phone" value="{{ $data->phone }}">
        <label for="phone">Contact</label>
        <p class="phone_alert text-danger"></p>
    </div>

    <div class="d-flex">
        <button type="submit" class="btn btn-dark" id="update_btn" data-id="{{ $data->id }}">Update</button>
    </div>
</div>
</form>
</div>
</div>
</div>
</div>

@push('script')
<script>
$(document).ready(function(){
$('#name').on('input',function(){
    if($(this).val() !="")
    {
        $('.name_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#email').on('input',function(){
    if($(this).val() !="")
    {
        $('.email_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#phone').on('input',function(){
    if($(this).val() !="")
    {
        $('.phone_alert').html('');
        $(this).removeClass('is-invalid');
    }
});
    $("#update_detail_form").on('submit',function(e){
        e.preventDefault();

        let id=$('#update_btn').attr('data-id');

        let formData=new FormData(this);
        formData.append('_method','PUT');

        $.ajax({
            url:`/onlineshop/myprofile/update/${id}`,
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
                $('#update_btn').attr('disabled','disabled')
            },
            success:function(response)
            {
                $('#update_btn').removeAttr('disabled','disabled');
                console.log(response);
            },
            error:function(xhr)
            {
                let errors=xhr.responseJSON.errors;

                if(errors['name'])
                {
                    $('.name_alert').html(errors['name']);
                    $('#name').addClass('is-invalid');
                }
                if(errors['email'])
                {
                    $('.email_alert').html(errors['email']);
                    $('#email').addClass('is-invalid');
                }
                if(errors['phone'])
                {
                    $('.phone_alert').html(errors['phone']);
                    $('#phone').addClass('is-invalid');
                }
                $('#update_btn').removeAttr('disabled','disabled');
            }
        });
    })
});   
</script>    
@endpush
</x-home_page_layout>
