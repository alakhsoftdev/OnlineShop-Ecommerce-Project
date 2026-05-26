<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingRequest;
use App\Models\Product;
use App\Models\Rating;
use App\Models\RelatedProduct;

class ProductDetailController extends Controller
{
    public function index($id)
    {
        $pro_data=Product::with(['product_image','rating','related'])->withCount('rating')->withSum('rating','rating')->findOrFail($id);

        //Avg rating
        $avg_star="";
        $per="";

        if($pro_data->rating_count > 0)
        {
            $avg_star=number_format($pro_data->rating_sum_rating/$pro_data->rating_count,1);

            //Persentage star
            $per=($avg_star*100)/5;
        }
         
        return view('ShopPage.product_details',compact('pro_data','avg_star','per'));
    }

    public function Review(RatingRequest $request, $id)
    {
        $validate=$request->validated();

        $review=Rating::where('email','=',$validate['email'])->where('product_id','=',$id)->exists();

        if($review)
        {
            return response()->json([
                "status"=>false,
                "message"=>"You already reviewed this product"
            ]);
        }
        
        Rating::create(array_merge($validate,[
            "product_id"=>$id
        ]));
        
        return response()->json([
            "status"=>true
        ]);
    }
}
