<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Mail\WelcomeMail;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function AllOrder()
    {
        $all_order=Order::latest()->paginate(7);
    
        return view('admin.order.all_order',compact('all_order'));
    }

    public function OrderDetail($id)
    {
        $order=Order::where('id','=',$id)->first();

        $product=OrderDetail::where('order_id','=',$id)->get();

        return view('admin.order.order_detail',compact('order','product'));
    }

    public function OrderStatus(OrderRequest $request,$id)
    {

        $validate=$request->validated();

        $order=Order::findOrFail($id);

        $order->update(
            array_merge(
            ["status"=>$request->status],
                    ["shipping_track"=>$validate['shipping_track']]
                ));
        
        return response()->json([
            "status"=>true,
        ]);
    }

    public function SendInvoice(Request $request,$id)
    {

        $order=Order::findOrFail($id);

        $product_details=OrderDetail::where('order_id','=',$order->id)->get();

        if($request->email == 'customer')
        {
            $email=$order->email;

            $subject = "Thanks for OnlineShop";

            $body="Thanks for shopping".$order->id;

            Mail::to($email)->send(new WelcomeMail($subject,$body,$product_details));

            return response()->json([
                "status"=>true,
                "message"=>"Invoice send to Customer",
            ]);
            
        }
        
        if($request->email =="admin")
        {
            $email="alakhwebdev2025@gmail.com";

            $subject ="New Order Received";

            $body ="New Order #".$order->id;

            Mail::to($email)->send(new WelcomeMail($subject,$body,$product_details));

            return response()->json([
                "status"=>true,
                "message"=>"Invoice send to Admin",
            ]);
        }  
    }

    public function Search(Request $request)
    {
        $all_order=Order::where('first_name','LIKE',$request->val.'%')->latest()->paginate(7);

        return response()->json($all_order);
    }
}
