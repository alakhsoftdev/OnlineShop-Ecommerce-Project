<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Http\Requests\PageUpdateRequest;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StaticPageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Page::latest()->paginate('5');

        return view('admin.static_page.index',compact('data'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.static_page.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PageRequest $request)
    {
        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['name'],'-');

        Page::create($validate);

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
        $data=Page::findOrFail($id);

        return view('admin.static_page.update',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PageUpdateRequest $request, string $id)
    {
        $data=Page::findorFail($id);

        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['name'],'-');

        $data->update($validate);

        return response()->json([
            "status"=>true
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function Delete(Request $request)
    {
        Page::whereIn('id',$request->id)->delete();

        return response()->json([
            "status"=>true
        ]);
    }

    public function Search(Request $request)
    {
        $data=Page::where('name','LIKE',$request->val."%")->paginate(5);

        return response()->json($data);
    }
}
