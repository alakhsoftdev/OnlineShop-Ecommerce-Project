<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubCategoryRequest;
use App\Http\Requests\SubCategoryUpdateRequest;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sub_data= SubCategory::with('Category')->latest()->paginate(5);

        return view('admin.subcategory.index',compact('sub_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cat_data=Category::orderBy('name','ASC')->get();

        return view('admin.subcategory.add_sub_category',compact('cat_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubCategoryRequest $request)
    {
        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['name'],'-');

        SubCategory::create($validate);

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
        $sub_data=SubCategory::findOrFail($id);

        $cat_data=Category::get();

        return view('admin.subcategory.update',compact('sub_data','cat_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubCategoryUpdateRequest $request, string $id)
    {
        $sub_data=SubCategory::findOrFail($id);

        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['name'],'-');

        $sub_data->update($validate);

        return response()->json([
            'status'=>true
        ],200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        SubCategory::whereIn('id',$request->check)->delete();

        return response()->json([
            "status"=>true
        ],200);
    }

    public function search(Request $request)
    {
        $sub_data=SubCategory::with('Category')->where('name','LIKE',$request->search ."%")->latest()->paginate(5);

        return response()->json($sub_data);
    }
}
