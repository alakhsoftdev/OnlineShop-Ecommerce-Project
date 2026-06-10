<?php

use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\BrandController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ChangePasswordController;
use App\Http\Controllers\admin\DiscountController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\RatingController;
use App\Http\Controllers\admin\StaticPageController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\QuickLinksController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\WishlistContoller;
use Illuminate\Support\Facades\Route;

//Begin:: Admin Panel Dashboard

//Begin:: Admin Authentication Routes

Route::prefix('admin')->middleware(['admin'])->group(function(){
Route::get('login',[AuthController::class,'Admin_LoginPage'])->name('admin.login.page')->middleware('admin');

Route::post('login-success',[AuthController::class,'Login'])->name('admin.login')->middleware('admin');

});

Route::prefix('admin')->middleware(['admin_page'])->group(function(){

Route::get('dashboard',[AuthController::class,'DashboardPage'])->name('admin.dashboard.page')->middleware('admin_page');

Route::post('logout',[AuthController::class,'LogoutPage'])->name('admin.logout')->middleware('admin_page');
});

// End:: Admin Authentication Routes

//Begin:: Admin Categories Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::delete('category/delete',[CategoryController::class,'delete'])->name('category.delete');
Route::get('category/search',[CategoryController::class,'search'])->name('search.category');
Route::resource('category',CategoryController::class);
});
// End:: Admin Categories Routes

// Begin:: Admin Sub-Categories Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('subcategory/data',[ProductController::class,'Get_Sub_Category'])->name('get.sub_category.data');
Route::get('subcategory/search',[SubCategoryController::class,'search'])->name('index.search');
Route::delete('subcategory/delete',[SubCategoryController::class,'delete'])->name('delete.subcategory');
Route::resource('subcategory',SubCategoryController::class);
});
// End:: Admin Sub-Categories Routes 


//Begin::Admin Brand Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::delete('brand/delete',[BrandController::class,'Delete'])->name('delete.brand');
Route::get('brand/search',[BrandController::class,'Search'])->name('search.brand');
Route::resource('brand',BrandController::class);
});

//End::Admin Brand Routes

//Begin:Admin Product Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('product/search',[ProductController::class,'Search'])->name('search.product');
Route::delete('product/image/delete',[ProductController::class,'DeleteImage'])->name('product.image.delete');
Route::delete('product/delete',[ProductController::class,'Delete'])->name('delete.product');
Route::get('product/related',[ProductController::class, 'ProudctRelatedPage'])->name('product.link.page');
Route::get('product/link',[ProductController::class, 'RelatedProduct'])->name('link.page');
Route::post('product/related/save',[ProductController::class,'RelatedProductSave'])->name('related.product.save');
Route::resource('product',ProductController::class);
});
//End:Admin Product Routes


//Begin: Admin Coupon_Code Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('discount/search',[DiscountController::class, 'Search'])->name('discount.search');
Route::delete('discount/delete',[DiscountController::class,'Delete'])->name('discount.delete');
Route::resource('discount',DiscountController::class);
});
//End: Admin Coupon_code Routes

//Begin:Admin Order Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('order/search',[OrderController::class, 'Search'])->name('order.search');

Route::get('order',[OrderController::class,'AllOrder'])->name('all.order.page');

Route::get('order/{order}',[OrderController::class,'OrderDetail'])->name('admin.order.detail');

Route::post('order/{order}',[OrderController::class,'OrderStatus'])->name('admin.order.status');

Route::post('send-email/{id}',[OrderController::class, 'SendInvoice'])->name('send.email');
});
//End::Admin Order Routes

//Begin::Admin User Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::delete('user/delete',[UserController::class,'Delete'])->name('delete.user');
Route::get('user/search',[UserController::class,'Search'])->name('user.search');
Route::Resource('/user',UserController::class);
});

//End::Admin User Routes

//Begin:: Admin Product Rating Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('rating',[RatingController::class, 'index'])->name('rating.index');
Route::post('rating/approved',[RatingController::class, 'ApproveRating'])->name('rating.approve');
Route::get('rating/search',[RatingController::class, 'Search'])->name('rating.search');
});
//End:: Admin Product Rating Routes

//Begin:: Admin Static Page Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('page/search',[StaticPageController::class,'Search'])->name('static.page.search');
Route::delete('page/delete',[StaticPageController::class, 'Delete'])->name('page.delete');
Route::resource('page',StaticPageController::class); 
});
//End :: Admin Static Page Routes

//Begin::Admin Change Password Routes
Route::prefix('admin')->middleware(['admin_page'])->group(function(){
Route::get('change-password',[ChangePasswordController::class,'AdminChangePassword'])->name('admin.change.password.page');

Route::post('change-password/success',[ChangePasswordController::class,'ChangePassword'])->name('admin.change.password');
});
//End::Admin Change Password Routes

//End::Admin Panel Dashboard

// Begin:: Frontend Routes

// Begin::Homepage Route

Route::get('/',[HomeController::class,'index'])->name('home.page');

//End ::Homepage Routes

//Begin :: Product Filter Like category/subcategory/price/sort Routes

Route::get('shop/search',[ShopController::class,'Search'])->name('search.product.front');

Route::get('shop/{cat_slug?}/{sub_slug?}',[ShopController::class,'index'])->name('shop.page');

//End :: Product Filter Like category/subcategory/price/sort Routes

//Begin :: Cart Route

Route::resource('cart',CartController::class);

//End ::Cart Route

// Begin:: Frontend User Account Routes

Route::prefix('user')->middleware('user_login')->group(function(){
Route::get('login',[UserAccountController::class,'UserLoginPage'])->name('user.login.page');
Route::post('login-success',[UserAccountController::class,'LoginUser'])->name('user.login');
Route::get('register',[UserAccountController::class,'UserRegister'])->name('user.register.page');
Route::post('register-success',[UserAccountController::class, 'RegisterUser'])->name('registered.user');
});

Route::post('user/logout',[UserAccountController::class, 'LogoutUser'])->name('user.logout.page')->middleware('user');

// End:: Frontend User Account Routes

// Begin :: Fronted Discount Routes
Route::prefix('discount')->middleware('user')->group(function(){
Route::post('apply',[CheckoutController::class,'ApplyDiscount'])->name('apply.discount');
Route::get('delete',[CheckoutController::class,'RemoveCoupon'])->name('remove.coupon');
});
//End ::Fronted Discount Routes

// Begin:: Payment Methods (Offline/Online) Routes
Route::prefix('payment')->middleware('user')->group(function(){
Route::post('online',[CheckoutController::class,'OnlinePayment'])->name('online.payment');
Route::post('cod',[CheckoutController::class,'store'])->name('cod.payment');
});
//End ::Payment Methods (Offline/Online) Routes

//Route::My Profile Page Routes

Route::prefix('myprofile')->middleware('user')->group(function(){
Route::get('personal',[MyProfileController::class,'ProfilePage'])->name('user.profile.page');
Route::get('myorder',[MyProfileController::class,'MyOrder'])->name('My.Order');
Route::put('update/{id}',[MyProfileController::class, 'ProfileUpdate'])->name('user.profile.update');
Route::get('myorder/{order_id}',[MyProfileController::class,'viewOrder'])->name('view.order.page');
});

//End :: My Profile Page Routes

Route::get('wishlist/page',[WishlistContoller::class,'Wishlist'])->name('wishlist.page')->middleware('user');;
Route::post('wishlist/create/{id}',[WishlistContoller::class,'StoreWishlist'])->name('add.wishlist')->middleware('user');
Route::delete('wishlist/delete/{id}',[WishlistContoller::class,'Delete'])->name('wishlist.delete')->middleware('user');;


//Change Password
Route::get('change-password',[MyProfileController::class,'ChangePassword'])->name('change.password.page')->middleware('user');
Route::post('change-password/success',[MyProfileController::class, 'UpdatePassword'])->name('update.password')->middleware('user');
//Begin :: Frontend User Forget Password

Route::prefix('user')->group(function(){
Route::get('forget-password',[UserAccountController::class,'ForgetPassword'])->name('forget.password.page');
Route::post('forget-password/success',[UserAccountController::class,'ForgetEmail'])->name('forget.email');
Route::get('reset-password/{token}',[UserAccountController::class, 'ResetPage'])->name('reset.page');
Route::post('reset-password/confirm',[UserAccountController::class,'ForgetChangePassword'])->name('reset.password');
});

//End :: Frontend User Forget Password

//Begin::Customer Shipping page Routes

Route::get('shipping/page',[CheckoutController::class,'CheckoutPage'])->name('user.shipping.page')->middleware('user');

//End::Customer Shipping page

//Begin :: Product Desciption Routes

Route::get('product-details/{id}',[ProductDetailController::class,'index'])->name('product.details');

//End:: Product Desciption Routes

//Begin::Product Rating By Customer Routes

Route::post('rating/{product_id}',[ProductDetailController::class,'Review'])->name('review');

//End::Product Rating By Customer Routes


//Begin :: Thanks you Page Routes
Route::view('thankyou/page','ShopPage.thankyou_page')->name('thanks.page')->middleware('user');
//End:: Thanks you Page Routes

//Begin :: Contact us Form Send Mail
Route::post('send-email',[QuickLinksController::class, 'SendMessage'])->name('user.send.email');
//Begin :: Contact us Form Send Mail

//Begin::Quick Link Static Page
Route::get('{slug}',[QuickLinksController::class,'QuickLink'])->name('quicklink.page');
//End::Quick Link Static Page
