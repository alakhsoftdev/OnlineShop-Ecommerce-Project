<x-home_page_layout>
<x-slot name="title">
OnlineShop | Product Description
</x-slot>
<!-- Shop Detail Start -->
<div class="container-fluid pb-5">
<div class="row px-xl-5">
<div class="col-md-6 col-lg-5 mb-30">
<div id="carouselExampleDark" class="carousel carousel-dark slide">
<div class="carousel-inner">
@forelse ($pro_data->product_image as $images)
<div class="carousel-item @if($loop->first) active @endif">
  <img src="{{ asset('/storage/uploads/product/'.basename($images->image_url)) }}" class="d-block w-100 px-5" alt="">
</div>
@empty
  <div class="carousel-item">
    <img src="{{ asset('/storage/uploads/no_image.jpg') }}" alt="no_image">
  </div>
@endforelse
</div>
<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Previous</span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
  <span class="carousel-control-next-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Next</span>
</button>
</div>
</div>
<div class="col-md-6 col-lg-7 h-auto mb-30">
<div class="h-100 bg-light p-30">
<h3>{{ $pro_data->product_title }}</h3>
<div class="rating-group mb-4">
@php
  $avg=$pro_data->rating->avg('rating');

  $pers=($avg*100)/5;
@endphp
<div class="position-relative d-inline-block mb-3">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <small>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
      </small>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $pers }}%;white-space: nowrap;">
        <small>
          <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
          <i class="fa fa-star"></i>
        </small>
    </div>
</div>
<small class="pt-1">({{ $pro_data->rating_count }} Reviews)</small>
</div>
<h3 class="font-weight-semi-bold mb-4">&#8377;{{ $pro_data->price }}</h3>
<p class="mb-4">{!! $pro_data->sort_description !!}</p>
@if ($pro_data->qty == 0)
<div class="d-flex align-items-center mb-4 pt-2">
<button class="btn btn-dark px-3" disabled id="add_to_cart" product-id="{{ $pro_data->id }}">
<i class="fa fa-shopping-cart me-1"></i> 
Out of Stock
</button>
</div>
@else
<div class="row mb-4">
  <div class="col-12 mb-3">
    <div class="input-group quantity me-3 pt-3" style="width:130px">
      <div class="input-group-btn">
      <button class="btn btn-dark btn-minus" disabled>
          <i class="fa fa-minus"></i>
      </button>
      </div>
      <input type="text" class="form-control bg-secondary border-0 text-center cart_val" value="1">
      <div class="input-group-btn">
      <button class="btn btn-dark btn-plus">
          <i class="fa fa-plus"></i>
      </button>
      </div>
      </div>
  </div>
  <div class="col-12">
    <button class="btn btn-dark px-3" id="add_to_cart" product-id="{{ $pro_data->id }}">
    <i class="fa fa-shopping-cart me-1"></i> 
    Add To Cart
    </button>
  </div>
</div>
@endif
<div class="d-flex pt-2">
<strong class="text-dark mr-2">Share on:</strong>
<div class="d-inline-flex">
<a class="text-dark px-2" href="">
<i class="fab fa-facebook-f"></i>
</a>
<a class="text-dark px-2" href="">
<i class="fab fa-twitter"></i>
</a>
<a class="text-dark px-2" href="">
<i class="fab fa-linkedin-in"></i>
</a>
<a class="text-dark px-2" href="">
<i class="fab fa-pinterest"></i>
</a>
</div>
</div>
</div>
</div>
</div>
<div class="row px-xl-5">
<div class="col">
<div class="bg-light p-30">
<nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
    <button class="nav-link active" id="nav-description-tab" data-bs-toggle="tab" data-bs-target="#nav-description" type="button" role="tab" aria-controls="nav-description" aria-selected="true">Description</button>
    <button class="nav-link" id="nav-information-tab" data-bs-toggle="tab" data-bs-target="#nav-information" type="button" role="tab" aria-controls="nav-information" aria-selected="false">Information</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Reviews</button>
  </div>
</nav>
<div class="tab-content py-4" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-description" role="tabpanel" aria-labelledby="nav-description-tab" tabindex="0">{!! $pro_data->description !!}</div>
  <div class="tab-pane fade" id="nav-information" role="tabpanel" aria-labelledby="nav-information-tab" tabindex="0">No Information</div>
  <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab" tabindex="0">
<div class="col-md-8">
<form id="rating_form" autocomplete="off">
<div class="row">
<h3 class="h4 pb-3">Write a Review</h3>
<div class="form-group col-md-6 mb-3">
    <label for="name">Name</label>
    <input type="text" class="form-control" name="name" id="name" placeholder="Name">
    <p id="name_alert" class="text-danger"></p>
</div>

<div class="form-group col-md-6 mb-3">
    <label for="email">Email</label>
    <input type="text" class="form-control" name="email" id="email" placeholder="Email">
    <p id="name_alert" class="text-danger"></p>
</div>

<div class="form-group mb-3">
  <label for="rating" class="mb-2">Rating</label>
  <div class="rating">
  <input type="radio" name="rating" id="rating-5" value="5">
  <label for="rating-5">
  <i class="fa fa-star"></i>
  </label>

<input type="radio" name="rating" id="rating-4" value="4">
<label for="rating-4">
  <i class="fa fa-star"></i>
</label>

<input type="radio" name="rating" id="rating-3" value="3">
<label for="rating-3">
    <i class="fa fa-star"></i>
</label>

<input type="radio" name="rating" id="rating-2" value="2">
<label for="rating-2">
    <i class="fa fa-star"></i>
</label>

<input type="radio" name="rating" id="rating-1" value="1">
<label for="rating-1">
    <i class="fa fa-star"></i>
</label>
</div>
</div>

<div class="form-group mb-3">
    <label for="review">How was your overall experience?</label>
    <textarea name="comment" id="comment" class="form-control" cols="30" rows="10" placeholder="Comments"></textarea>
    <p id="comment_alert" class="text-danger"></p>
</div>

<div>
    <button type="submit" class="btn btn-dark rating_btn" data-id="{{ $pro_data->id }}">Submit</button>
</div>
</div>
</form>
</div>
<div class="col-md-12 mt-5">
<!-- Overall Rating -->
<div class="overall-rating mb-4">
<div class="rating-group mb-4">

<span class="mb-2">{{ $avg_star }}</span>

<div class="position-relative d-inline-block mb-3">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $pers }}%;white-space: nowrap;">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
   
</div>
<span class="text-muted">
        ({{ $pro_data->rating_count }} Reviews)
</span>
</div>
</div>
    <!-- Review 1 -->
    @forelse ($pro_data->rating as $rating)
    @php
      $percentage=($rating->rating*100)/5;
    @endphp
  <div class="rating-group border p-3 rounded mb-4">
    
    <h5 class="mb-2">{{ $rating->name }}</h5>

    <div class="position-relative d-inline-block mb-3">

        {{-- Gray Stars --}}
        <div class="text-secondary">
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
        </div>

        {{-- Yellow Stars --}}
        <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
             style="width: {{ $percentage }}%; white-space: nowrap;">
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
        </div>

    </div>
<p class="mb-0">
  {{ $rating->comment }}
</p>
</div>
@empty
  <p class="mb-0">
    No Review    
  </p>
@endforelse
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!--Recent Products Start -->
<div class="container-fluid pt-5 pb-3">
@if ($pro_data->related->isNotEmpty())
<h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Related Products</span></h2>
@endif
<div class="row px-xl-5 d-flex">
@forelse ($pro_data->related as $product)
@php
      $img=$product->product_image->first();

      $avg=$product->rating->avg('rating');

      $per=($avg*100)/5;
@endphp
<div class="col-lg-3 col-md-4 col-sm-6 pb-1">

<div class="product-item bg-light mb-4 shadow">
<div class="product-img position-relative overflow-hidden p-3">
    @if ($img)
        <img src="{{ asset('/storage/uploads/product/'.basename($img->image_url)) }}" alt="" class="w-100" width="100px" height="280px">
    @endif
    <div class="product-action">
        <a class="btn btn-outline-dark btn-square" href="{{ route('product.details',$product->id) }}">
        <i class="fa fa-shopping-cart"></i>
        </a>
        <a class="btn btn-outline-dark btn-square add_wishlist_btn" href="javascript:void(0)" data-id="{{ $product->id }}"><i class="far fa-heart"></i></a>
        <a class="btn btn-outline-dark btn-square" href="#"><i class="fa fa-sync-alt"></i></a>
        <a class="btn btn-outline-dark btn-square" href="#"><i class="fa fa-search"></i></a>
    </div>
</div>
<div class="text-center py-4">
    <a class="h6 text-decoration-none" href="{{ route('product.details',$product->id) }}">{{ $product->product_title }}</a>
    <div class="d-flex align-items-center justify-content-center mt-2">
        <h5>{{ $product->price }}</h5>
        <h6 class="text-muted ml-2">
        <del>{{ $product->compare_price }}</del>
        </h6>
    </div>
<!-- Overall Rating -->
<div class="overall-rating mb-1">
<div class="rating-group mb-1">
<div class="position-relative d-inline-block mb-1">

    {{-- Gray Stars --}}
    <div class="text-secondary">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>

    {{-- Yellow Stars --}}
    <div class="text-warning position-absolute top-0 start-0 overflow-hidden"
          style="width:{{ $per }}%;white-space: nowrap;">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
    </div>
</div>
<span class="text-muted">

</span>
</div>
</div> 
</div>
</div>
</div>
@empty
  
@endforelse
</div>
</div>
<!--Related Products End -->
@push('script')
<script>
$(document).ready(function(){
$('.btn-plus').on('click',function(){
  let val = $('.cart_val').val();

  val = parseInt(val) + 1;

  $('.cart_val').val(val);

  if(val > 1)
  {
    $('.btn-minus').removeAttr('disabled','disabled');
  }
  
});

$('.btn-minus').on('click',function(){

  let val= $('.cart_val').val();

  val=parseInt(val) - 1;

  $('.cart_val').val(val);

  if(val <= 1)
  {
    $('.btn-minus').attr('disabled','disabled');
  }
  
});

  $('#add_to_cart').on('click',function(){
    
      let cart_qty=$('.cart_val').val();
      let product_id=$(this).attr('product-id');

      $.ajax({
          url:"{{ route('cart.store',$pro_data->id) }}",
          type:'POST',
          headers:
          {
            "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
          },
          data:
          {
             qty:cart_qty,
             id:product_id
          },
          success:function(response)
          {
            if(response.status)
            {
              Swal.mixin({
              toast: true,
              position: "top-end",
              showConfirmButton: false,
              timer: 2500,
              timerProgressBar: true,
              didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
              }
            }).fire({
              icon: "success",
              title: "Added to Cart Successfully"
            });

              setTimeout(() => {
                  location.reload();
              }, 2500);
            }
          },
          error:function(xhr)
          {
            console.log(xhr.responseJSON);
          }
      });
  });
$('#name').on('input',function(){
  if($(this).val() !=0)
  {
    $('#name_alert').html('');
    $(this).removeClass('is-invalid');
  }
});

$('#email').on('input',function(){
  if($(this).val() !=0)
  {
    $('#email_alert').html('');
    $(this).removeClass('is-invalid');
  }
});

$('#comment').on('input',function(){
  if($(this).val() !=0)
  {
    $('#comment_alert').html('');
    $(this).removeClass('is-invalid');
  }
});
$('#rating_form').on('submit',function(e){
e.preventDefault();
const id=$(".rating_btn").attr('data-id');
$.ajax({
    url:`/rating/${id}`,
    type:"POST",
    headers:
    {
      "X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr('content')
    },
    data:new FormData(this),
    contentType:false,
    processData:false,
    beforeSend:function()
    {
      $('.rating_btn').html('Please Wait...');
      $('.rating_btn').attr('disabled','disabled');
    },
    success:function(response)
    {
        if(response.status)
        {
          $('.rating_btn').html('Submit');
          $('.rating_btn').removeAttr('disabled','disabled');
          $('#rating_form').trigger('reset');

          Swal.fire({
                title: "Success",
                text:  "The Rating Successfully Submited",
                icon: "success",
                timer:1500
                });
        }
    },
    error:function(xhr)
    {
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

      if(errors['comment'])
      {
        $('#comment_alert').html(errors['comment']);
        $('#comment').addClass('is-invalid');
      }

          $('.rating_btn').html('Submit');
          $('.rating_btn').removeAttr('disabled','disabled');
    }

});
});
});
</script>
@endpush
<!-- Shop Detail End -->
</x-home_page_layout>