<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DiscountRequest;
use App\Http\Requests\DiscountUpdateRequest;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $discount= Discount::latest()->paginate(5);

        return view('admin.discount.index',compact('discount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.discount.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DiscountRequest $request)
    {
        $validate=$request->validated();


        Discount::create($validate);
        
        return response()->JSON([
            "status"=>true
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $discount=Discount::findOrFail($id);

        return view('admin.discount.update',compact('discount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DiscountUpdateRequest $request, string $id)
    {
        $discount=Discount::findOrFail($id);

        $validate=$request->validated();

        $discount->update($validate);

        return response()->json(
            [
                "status"=>true
                ],200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function Delete(Request $request)
    {
        Discount::whereIn('id',$request->ids)->delete();

        return response()->JSON([
            "status" => true,
        ],200);
    }

    public function Search(Request $request)
    {
       $discount= Discount::where('name','LIKE',$request->search."%")->latest()->paginate(5);

        return response()->json($discount);
    }
}
