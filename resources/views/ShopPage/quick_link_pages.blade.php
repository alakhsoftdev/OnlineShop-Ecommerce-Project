<x-home_page_layout>
<x-slot name="title">
{{ $page->name }}
</x-slot>
<!-- Breadcrumb Start -->
<div class="container">
<div class="row">
<div class="col-12">
<nav class="breadcrumb bg-body mb-30">
    <a class="breadcrumb-item text-dark" href="#">Home</a>
    <a class="breadcrumb-item text-dark" href="#">{{ $page->name }}</a>
</nav>
</div>
</div>
</div>
<!-- Breadcrumb End -->
<div class="container" style="text-align:justify;line-height:30px;">
@if($page->slug == 'contact-us')
<div class="container">
<div class="row">
<div class="col-12">
    <h2>{{ $page->name }}</h2>
</div>   
</div>
</div>
<div class="container">          
<div class="row">
    <div class="col-md-6 mt-3 pe-lg-5">
        <p>{!! $page->description !!}</p>
        <address>
        Mr. Alakh Kumar,<br>
        Software Developer<br>  
        Dwarka, New delhi<br> 
        Pin-110058<br>
        <a href="#">+91 8920216135</a><br>
        <a href="#">alakhwebdev2025@gmail.com</a>
        </address>                    
    </div>

    <div class="col-md-6 shadow bg-light p-4">
        <form class="shake" id="contact_form" autocomplete="off">
             <div class="form-floating mb-3">
                <input type="text" name="name" class="form-control" id="name" placeholder="name">
                <label for="name">Name</label>
                <p id="name_alert" class="text-danger"></p>
            </div>
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="email" placeholder="email">
                <label for="email">Email address</label>
                <p id="email_alert" class="text-danger"></p>
            </div>

            <div class="form-floating mb-3">
                <input type="text" name="subject" class="form-control" id="subject" placeholder="subject">
                <label for="subject">subject</label>
                <p id="subject_alert" class="text-danger"></p>
            </div>

            <div class="form-floating mb-3">
            <textarea class="form-control" name="message" placeholder="Leave a comment here" id="message" style="height: 150px"></textarea>
            <label for="message">Message</label>
            <p id="message_alert" class="text-danger"></p>
            </div>
            <div class="form-submit">
            <button class="btn btn-dark" type="submit" class="sub_btn">Send Message</button>
            </div>
    </form>
</div>
</div>
</div>
</section>
@else
    <h2>{{ $page->name }}</h2>
    <p>{!! $page->description !!}</p>
@endif
    
</div>

@push('script')
<script>
$(document).ready(function(){

$('#name').on('input',function(){
    if($(this).val() !="")
    {
        $('#name_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#email').on('input',function(){
    if($(this).val() !="")
    {
        $('#email_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#subject').on('input',function(){
    if($(this).val() !="")
    {
        $('#subject_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#message').on('input',function(){
    if($(this).val() !="")
    {
        $('#message_alert').html('');
        $(this).removeClass('is-invalid');
    }
});

$('#contact_form').on('submit',function(e){
    e.preventDefault();

    $.ajax({
        url:"{{ route('user.send.email') }}",
        type:"POST",
        headers:
        {
            "X-CSRF-TOKEN":$("meta[name='csrf-token']").attr('content')
        },
        data:new FormData(this),
        contentType:false,
        processData:false,
        beforeSend:function()
        {
            $('.sub_btn').html('Sending...');
            $('.sub_btn').attr('disabled','disabled');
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
            $('.sub_btn').html('Send Message');
            $('.sub_btn').removeAttr('disabled','disabled');
            Swal.close();

            if(response.status)
            {
                Swal.fire({
				title: "Success",
				text: "Mail Sent successfully",
				icon: "success",
				});

                setTimeout(() => {
                    location.reload();
                }, 2000);
            }
            console.log(response);
        },
        error:function(xhr)
        {
            $('.sub_btn').html('Send Message');
            $('.sub_btn').removeAttr('disabled','disabled');
            Swal.close();
            console.log(xhr.responseJSON);

            const errors=xhr.responseJSON.errors;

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
            if(errors['subject'])
            {
                $('#subject_alert').html(errors['subject']);
                $('#subject').addClass('is-invalid');
            }
            if(errors['message'])
            {
                $('#message_alert').html(errors['message']);
                $('#message').addClass('is-invalid');
            }


        }
    });
});
});
</script>    
@endpush
</x-home_page_layout>