<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgetChangePasswordRequest;
use App\Http\Requests\ForgetEmailRequest;
use App\Http\Requests\UserAccountRequest;
use App\Http\Requests\UserLoginRequest;
use App\Mail\ForgetPasswordEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserAccountController extends Controller
{
    public function UserLoginPage()
    {
        return view('User.login');
    }

    public function UserRegister()
    {
        return view('User.register');
    }

    public function LoginUser(UserLoginRequest $request)
    {
        $credentials=$request->validated();

        if(Auth::attempt($credentials))
        {
            if(Auth::user()->role === 'customer')
            {
                $request->session()->regenerate();

                return redirect()->intended('/');
            }   

            Auth::logout();

            return $request->session()->flash('error', 'email/password is incorrect.');    
        }

        return back()->with('error','email or password is incorrect')->withInput();
    }

    public function RegisterUser(UserAccountRequest $request)
    {
            $validate=$request->validated();

            User::create($validate);

            return redirect()->route('user.login.page');
    }

    public function LogoutUser(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        
        return redirect()->intended('/');
    }

    public function ForgetPassword()
    {
        return view('User.forget_password');
    
    }

    public function ForgetEmail(ForgetEmailRequest $request)
    {
        $validate=$request->validated();

        $token=Str::random(60);

        DB::table('password_reset_tokens')->insertOrIgnore([
            "email"=>$validate['email'],
            "token"=>$token,
            'created_at'=>now()
        ]);

        $user=User::where('email','=',$validate['email'])->firstOrFail();

        $mailData=[
            "token"=>$token,
            "name"=>$user->name,
            "subject"=>"You have reset password",
        ];

        Mail::to($validate['email'])->send(new ForgetPasswordEmail($mailData));

        return response()->json([
            "status"=>true
        ]);
    }

    public function ResetPage($token)
    {

        DB::table('password_reset_tokens')->where('token','=',$token)->first();

        return view('User.resetpasswordform',compact('token'));
    }

    public function ForgetChangePassword(ForgetChangePasswordRequest $request)
    {
        $validate=$request->validated();

        $token=$request->token;

        $email=DB::table('password_reset_tokens')->where('token','=',$token)->first();

        if(!$email)
        {
            return response()->json([
                "status"=>false,
                "message"=>"Invalid Token"
            ]);
        }

        $user=User::where('email','=',$email->email)->firstOrfail();

        $user->update([
            "password"=>Hash::make($validate['password']),
        ]);

        DB::table('password_reset_tokens')->where('token','=',$token)->delete();
        
        return response()->json([
            "status"=>true
        ]);
    }
    
}