<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\PersonalRequest;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MyProfileController extends Controller
{
    public function ProfilePage()
    {
        $user_id=Auth::user()->id;

        $data=User::where('id','=',$user_id)->first();

        return view('User.myprofile.personal_page',compact('data'));
    }

    public function ProfileUpdate(PersonalRequest $request,$id)
    {
        $user=User::findOrFail($id);

        $validate=$request->validated();

        $user->update($validate);

        return response()->json([
            "status"=>true,
        ]);
    }

    public function MyOrder()
    {
        $my_order=Order::where('user_id','=',Auth::user()->id)->paginate(10);

        return view('user.myprofile.my_order',compact('my_order'));
    }

    public function ViewOrder($id)
    {
        $order=Order::where('user_id','=',Auth::user()->id)->where('id','=',$id)->firstOrFail();

        $order_count=OrderDetail::where('order_id','=',$id)->count();

        $all_order=OrderDetail::with('product.product_image')->where('order_id','=',$id)->get();

        $order_total=Order::where('id','=',$id)->first();
        
        return view('user.myprofile.order_details',compact('order','order_count','all_order','order_total'));
    }
  
    public function ChangePassword()
    {
        return view('User.myprofile.change_password');
    }

    public function UpdatePassword(ChangePasswordRequest $request)
    {
        $validate=$request->validated();

        $user_id=Auth::user()->id;

        $user=User::where('id','=',$user_id)->firstOrFail();

        if(!Hash::check($validate['old_password'],$user->password))
        {
            return response()->json([
                "status"=>false,
                "message"=>"wrong old password",
            ]);
        }

        if(Hash::check($validate['password'],$user->password))
        {
            return response()->json([
                "status"=>false,
                "message"=>"New password cannot be same as old password"
            ]);
        }

        $user->update([
            "password"=>Hash::make($validate['password'])
        ]);

        return response()->json([
        
                'status'=>true,
                "message"=>"New Password Update",
            ]);

    }

}
