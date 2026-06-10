<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function Admin_LoginPage()
    {   
        return view('admin.auth.login');
    }

    public function Login(AuthRequest $request)
    {
        $credentials=$request->validated();

        if(Auth::guard('admin')->attempt($credentials)) 
        {
            if(Auth::guard('admin')->user()->role ==='admin')
            {
                $request->session()->regenerate();

                return redirect()->route('admin.dashboard.page');
            }

            Auth::guard('admin')->logout();

            return back()->with('error','Access Denied');
        }    

        return back()->with('error','Email/Password is invalid please retry')->withInput();
    }    

    public function DashboardPage()
    {
        
        $total_order=Order::where('status','!=','Cancelled')->count();

        $total_product=Product::count();
       
        $total_user=User::where('role','=','customer')->count();

        $total_sale=Order::sum('grand_total');

        $current_month=Order::whereMonth('created_at',now()->month)->whereYear('created_at',now()->year)->sum('grand_total');

        $last_month=Order::whereMonth('created_at',now()->subMonth()->month)->whereYear('created_at',now()->subMonth()->year)->sum('grand_total');

        $days=Order::whereMonth('created_at','>=',now()->subDays(30))->sum('grand_total');

        return view('admin.dashboard',compact('total_order','total_user','total_product','total_sale','current_month','last_month','days'));
    }

    public function LogoutPage(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();     

        return redirect()->route('admin.login.page');
    }

}
