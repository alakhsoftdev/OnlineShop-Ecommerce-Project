<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Mail\WelcomeMail;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;


class CheckoutController extends Controller
{
    public function CheckoutPage()
    {
        $cart=Cart::getContent();

        $sub_total=Cart::getSubTotal();

        $total=Cart::getTotal();

        $discountAmount = 0;

        if(session()->has('discount'))
         {
            $d = session('discount');

            $discountAmount = $d['discount'];
            $total = $total - $discountAmount;
        }

        return view('ShopPage.shipping_page',compact('cart','total','discountAmount','sub_total'));
    }

    public function store(CheckoutRequest $request)
    {

        $total=Cart::getTotal();  

        $user_id=Auth::user()->id;

        $cart=Cart::getContent();

        $sub_total=Cart::getSubTotal();

        $validate=$request->validated();

        $discountAmount=0;    

        if(session()->has('discount'))
        {
                $discount = session()->get('discount');

                $discountAmount = $discount['discount']; 

                $total = max(0, $total - $discountAmount);
        }

        if($request->payment_method == "cod")
        {    
            $order_id=Order::create(array_merge($validate,[
                "user_id"=>$user_id,
                "subtotal"=>$sub_total,
                "discount"=>$discountAmount,
                "grand_total"=>$total,
                "payment_method"=>$request->payment_method
            ]));
    
        foreach($cart as $items)
        {
            $product = Product::findorFail($items->id);

            if($product->qty < $items->quantity)
            {
                return back()->with('error','out of stock');
            }

            OrderDetail::create([
            "order_id"=>$order_id->id,
            "product_id"=>$items->id,
            "product_name"=>$items->name,
            "quantity"=>$items->quantity,
            "price"=>$items->price,
            "sub_total"=>$items->price * $items->quantity
            ]);

            $product->decrement('qty', $items->quantity);
        }

        $product_details=OrderDetail::where('order_id','=',$order_id->id)->get();

        $subject = "Welcome to Online Shop";

        $body ="Thanks For Shopping #".$order_id->id;

        Mail::to($order_id->email)->send(new WelcomeMail($subject,$body, $product_details));
        
        Cart::clear();

        session()->forget('discount');

        return response()->json([
            "status"=>true,
        ]);
    }
    }

    public function OnlinePayment(CheckoutRequest $request)
    {
        $total=Cart::getTotal(); 

        $user_id=Auth::user()->id;

        $cart=Cart::getContent();

        $sub_total=Cart::getSubTotal();

        $validate=$request->validated();

        $discountAmount=0;


        if($request->razorpay_payment_id)
        {    
        if(session()->has('discount'))
        {
                $discount = session()->get('discount');

                $discountAmount = $discount['discount']; 

                $total = max(0, $total - $discountAmount);
        }

        $order_id=Order::create(array_merge
            ($validate,[
                "user_id"=>$user_id,
                "subtotal"=>$sub_total,
                "discount"=>$discountAmount,
                "grand_total"=>$total,
                "payment_method"=>"online"  
            ])
            );

            foreach($cart as $items)
            {

                $product=Product::findOrFail($items->id);
                
                OrderDetail::create([
                "order_id"=>$order_id->id,
                "product_id"=>$items->id,
                "product_name"=>$items->name,
                "quantity"=>$items->quantity,
                "price"=>$items->price,
                "sub_total"=>$items->price * $items->quantity
                ]);

                $product->decrement('qty',$items->quantity);
            }

            $product_details=OrderDetail::where('order_id','=',$order_id->id)->get();
        
            $subject = "Welcome to Online Shop";

            $body ="Thanks For Shopping #".$order_id->id;

            Mail::to($order_id->email)->send(new WelcomeMail($subject,$body,$product_details));
            
            Cart::clear();

            session()->forget('discount');

            return response()->json([
                "status"=>true,
            ],201);
        }
        else
        {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

            $order = $api->order->create(array(
            'receipt' => 'order'.rand(10000,99999), 
            'amount' => $total*100, 
            'currency' => 'INR', 
            ));

            return response()->json([
                "status"=>true,
                "order_id"=>$order['id'],
                "amount"=>$order['amount'],
            ],201);
        }
        
    }
   
    public function ApplyDiscount(Request $request)
    {

            $discount_code=Discount::where('code','=',$request->code)->first();

            $cart_total= Cart::getSubTotal();

            if(!$discount_code)
            {
                    return response()->json([
                        "status"=>false,
                        "message"=>"Invalid Discount Coupon",
                    ]);
            }

            if($discount_code->start_at->isFuture())
            {
                return response()->json([
                    "status"=>false,
                    "message"=>"Discount Coupon not start yet",
                ]);
            }

            if($discount_code->expire_at->isPast())
            {
                return response()->json([
                    "status"=>false,
                    "message"=>"Discount Coupon is Expiry",
                ]);
            }

            if($cart_total < $discount_code->min_amount)
            {
                return response()->json([
                    "status"=>false,
                    "message"=>"Coupon code Apply Above".$discount_code->min_amount
                ]);     
            }

            //MAX USES DISCOUNT COUPON CODE
            $max_usage=Order::where('coupon_code','=',$discount_code->code)->count();   

            if($max_usage >= $discount_code->max_uses )
            {
                return response()->json([
                    "status"=>false,
                    "message"=>"Discount Coupon is Maximum Uses",
                ]);
            }

            //MAX DISCOUNT COUPON USESS BY USER 

            $max_users=Order::where('user_id','=',Auth::user()->id)->where('coupon_code','=', $discount_code->code)->count();

            if($max_users >= $discount_code->max_uses_users)
            {
                return response()->json([
                    "status"=>false,
                    "message"=>"User maximum one time uses",
                ]);
            }

            //DISCOUNT CALCULATION

            $discount_amount=0;
            
            if($discount_code->type_of_discount =="percentage")
            {
                $discount_amount=($cart_total*$discount_code->discount)/100;
            }
            else
            {
                $discount_amount=$discount_code->discount;
            }

            $discount_amount=min($discount_amount,$cart_total);

             $cart_total=$cart_total-$discount_amount;

            session()->put('discount', [
            'code' => $discount_code->code,
            'discount' => $discount_amount,
            'type_of_discount' => $discount_code->type_of_discount
            ]);

            return response()->json([
            "status"=>true,
            "message"=>"Discount Coupon is valid",
            "discount_amount"=>$discount_amount,
            "cart_total"=>$cart_total
            ]);                 
    }


    Public function RemoveCoupon()
    {
        session()->forget('discount');

        return  redirect()->route('user.shipping.page');
    }
}