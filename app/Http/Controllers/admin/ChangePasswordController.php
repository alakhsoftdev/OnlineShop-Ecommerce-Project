<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminChangePasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function AdminChangePassword()
    {
        return view('admin.change_password');
    }

    public function ChangePassword(AdminChangePasswordRequest $request)
    {
        $validate=$request->validated();

        $id=Auth::user()->id;

        $user=User::where('id','=',$id)->first();

        if(!Hash::check($validate['old_password'],$user->password))
        {
            return response()->json([
                "status"=>false,
                'message'=>'old password does not matched',
            ]);
        }

        if(Hash::check($validate['password'],$user->password))
        {
            return response()->json([
                "status"=>false,
                'message'=>"New password cannot be same as old password"
            ]);
        }

        $user->update([
            "password"=>Hash::make($validate['password'])
        ]);

        return response()->json([
            "status"=>true,
            "message"=>"password changed successfully"
        ]);
        
    }
}
