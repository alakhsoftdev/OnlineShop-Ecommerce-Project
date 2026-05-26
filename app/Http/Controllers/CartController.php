<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart=Cart::getContent();

        $total = Cart::getTotal();

        $sub_total=Cart::getSubTotal();

        return view('ShopPage.cart',compact('cart','total','sub_total'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $product=Product::with('product_image')->findOrFail($request->id);
        
        Cart::add(array(
        'id' => $product->id,
        'name' => $product->product_title,
        'price' => $product->price,
        'quantity' => $request->qty,
        'attributes' => array("images"=>$product->product_image->first()->image_url),
        ));

        return response()->json([
            "status"=>true
        ],201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $item=Cart::get($id);

            $qty=$item->quantity;

            if($request->type =='increment')
            {
                $qty= $qty+1;
            }

            if($request->type =='decrement')
            {
                $qty= $qty-1;
            }

            Cart::update($id, [
            'quantity' => [
            'relative' => false,   
            'value' => $qty
            ]
            ]);

            return response()->json([
                "status"=>true,
            ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Cart::remove($id);

        return response()->json([
            "status"=>true
        ],200);
    }

    
}
