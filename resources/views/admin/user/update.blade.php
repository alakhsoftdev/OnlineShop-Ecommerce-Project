    <x-admin_dashboard_layout body="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <x-slot name="title">
    Admin Panel | Update Register User
    </x-slot>
    <!--begin::App Main-->
    <main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
    <div class="col"><h5 class="mb-0 text-secondary">Update Register User</h5></div>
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
    <form id="update_user_form" autocomplete="off">
    <div class="card">
    <div class="card-body">								
    <div class="row">
    <div class="col-md-6">
            <div class="form-floating mb-3">
            <input type="text" class="form-control" id="name" name="name" placeholder="name" value="{{ $user->name }}">
            <label for="name">Name</label>
            <p id="name_alert" class="text-danger"></p>	
            </div>
    </div>
    <div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="email" value="{{ $user->email }}" name="email" class="form-control" id="email" placeholder="email">
        <label for="email">Email address</label>
        <p class="text-danger" id="email_alert"></p>
    </div>
    </div>	
    <div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="text" value="{{ $user->phone }}" name="phone" class="form-control" id="phone" placeholder="phone">
        <label for="phone">Contact</label>
        <p class="text-danger" id="phone_alert"></p>
    </div>
    </div>
    <div class="col-md-6">
    <div class="form-floating mb-3">
            <select class="form-select" name="status" id="status" aria-label="Floating label select example">
            <option value="">Select Status</option>
            <option value="1" @selected($user->status ==1)>Active</option>
            <option value="0" @selected($user->status ==0)>Block</option>
            </select>
            <label for="status">Select Status</label>
            <p class="text-danger" id="status_alert"></p>
    </div>
    </div>
    <div class="col-md-6">
    <div class="form-floating mb-3">
        <input type="password" value="" name="password" class="form-control" id="password" placeholder="Password">
        <label for="password">Password</label>
        <p class="text-danger" id="password_alert"></p>
    </div>   
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
        <input type="password" name="password_confirmation" class="form-control" id="Confirmpassword" placeholder="ConfirmPassword" value="">
        <label for="password">Confirm Password</label>
    </div> 
    </div>
    </div>
    </div>							
    </div>
    <div class="pb-5 pt-3">
        <button type="submit" class="btn btn-sm border-0" id="sub_btn" data-id="{{ $user->id }}">Update</button>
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
    $(document).ready(function(){
    $("#name").on('input',function(){
    if($(this).val() !="")
    {
        $('#name_alert').html('');
        $(this).removeClass('is-invalid');
    }
    });
    $("#email").on('input',function(){
        if($(this).val() !="")
        {
            $('#email_alert').html('');
            $(this).removeClass('is-invalid');
        }
    });

    $("#phone").on('input',function(){
        if($(this).val() !="")
        {
            $('#phone_alert').html('');
            $(this).removeClass('is-invalid');
        }
    });

    $("#status").on('change',function(){
        if($(this).val() !="")
        {
            $('#status_alert').html('');
            $(this).removeClass('is-invalid');
        }
    });

    $("#password").on('input',function(){
        if($(this).val() !="")
        {
            $('#password_alert').html('');
            $(this).removeClass('is-invalid');
        }
    });
    $('#update_user_form').on('submit',function(e){
        e.preventDefault();

        let id=$('#sub_btn').attr('data-id');

        let formData=new FormData(this);
        formData.append('_method','PUT');

        $.ajax({
            url:`/admin/user/${id}`,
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
                $('#sub_btn').html("Please Wait...");
                $('#sub_btn').attr("disabled","disabled");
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
                    $('#sub_btn').html("Update");
                    $('#sub_btn').removeAttr("disabled","disabled");
                    Swal.close();

            if(response.status)
            {
                    Swal.fire({
                    title: "Success",
                    text: "User Register has been successfully Updated",
                    icon: "success",
                    timer:1500
                    });

                    setTimeout(() => {
                        location.href="{{ route('user.index') }}";
                    }, 1500);
                }
            }

            },
            error:function(xhr)
            {
                console.log(xhr.responseJSON);
                
                let errors=xhr.responseJSON.errors;

                if(errors['name'])
                {
                    $('#name_alert').html(errors['name']);
                    $('#name').addClass('is-invalid');
                }
                if(errors['email'])
                {
                    $('#email_alert').html(errors['email']);
                    $('#email').addClass('is-invalid');
                }
                if(errors['phone'])
                {
                    $('#phone_alert').html(errors['phone']);
                    $('#phone').addClass('is-invalid');
                }
                if(errors['status'])
                {
                    $('#status_alert').html(errors['status']);
                    $('#status').addClass('is-invalid');
                }

                $('#sub_btn').html("Update");
                $('#sub_btn').removeAttr("disabled","disabled");
                Swal.close();
            }
        });
    });
    });
    </script>
    @endpush
    </x-admin_dashboard_layout>