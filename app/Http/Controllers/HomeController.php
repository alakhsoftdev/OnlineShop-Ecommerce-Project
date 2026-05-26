<?php

namespace App\Http\Controllers;

use App\Models\Product;


class HomeController extends Controller
{
    public function index()
    {
        $pro_data=Product::with(['product_image','rating'])->withCount('rating')->where('product_status','=',1)->oldest()->limit(8)->get();

        $recent_product=Product::with(['product_image','rating'])->withCount('rating')->latest()->limit(8)->get();



        return view('welcome',compact('pro_data','recent_product'));
    }

}
