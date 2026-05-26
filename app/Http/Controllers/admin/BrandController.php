<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Http\Requests\BrandUpdateRequest;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_brand=Brand::orderBy('name','ASC')->paginate(5);

        return view('admin.brand.index',compact('all_brand'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.add_brand');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandRequest $request)
    {
        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['name'],'-');

        Brand::create($validate);

        return response()->json([
            "status"=>true
        ],201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brand=Brand::find($id);

        return view('admin.brand.update',compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandUpdateRequest $request, string $id)
    {
        $brand=Brand::find($id);

        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['name'],'-');

        $brand->update($validate);

        return response()->json([
            "status"=>true,
        ],200);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function Delete(Request $request)
    {
        Brand::whereIn('id',$request->check)->delete();

        return response()->json([
            "status"=>true
        ],200);
    }

    public function Search(Request $request)
    {
        $all_brand=Brand::where('name','LIKE',$request->val."%")->paginate(5);

        return response()->json($all_brand);

    }
}
