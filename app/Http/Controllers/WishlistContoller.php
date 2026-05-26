<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistContoller extends Controller
{
    public function StoreWishlist($id)
    {
            if(!Auth::check())
            {
                return response()->json([
                    "status"=>false
                ]);
            }

            Wishlist::firstOrCreate([
                    "user_id"=>Auth::user()->id,
                    "product_id"=>$id,
            ]);

            return response()->json([
                "status"=>true
            ]);
    }

    public function Wishlist()
    {
        $wishlist_product=Wishlist::with('product.product_image')->where('user_id','=',Auth::user()->id)->get();

        return view('user.myprofile.wishlist',compact('wishlist_product'));
    }

    public function Delete($id)
    {
        Wishlist::findOrfail($id)->delete();

        return redirect()->route('wishlist.page');
    }
}
