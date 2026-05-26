<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use App\Models\CategoryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Category::with('category_image')->latest()->paginate(5);
        return view('admin.category.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {        
        return view('admin.category.add_category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {

        $data=$request->validated();

        unset($data['image']);

        $data['slug']=Str::slug($data['name'],'-');

        $cat_data=Category::create($data);

        if($request->hasFile('image'))
        {
            $file=$request->file('image');

            $image_name=time().'.'.$file->getClientOriginalExtension();

            $path=$request->image->storeAs('uploads/category',$image_name,'public');

            CategoryImage::create([
            'image_name'=>$path,
            'category_id'=>$cat_data->id,
            ]);

            $manager = new ImageManager(new Driver());

            $image = $manager->read($file);

            $image->resize(300, 200);

            $file_path=storage_path('app/public/'.$path);

            $image->save($file_path);
        }

        return response()->json([
            "status"=>true,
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
        $data=Category::with('category_image')->findOrFail($id);

        return view('admin.category.update',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, string $id)
    {
        $cat_update=Category::with('category_image')->findOrFail($id);

        $validate=$request->validated();

        unset($validate['image']);

        $validate['slug']= Str::slug($validate['name'],'-');

        $cat_update->update($validate);

        if($request->hasFile('image'))
        {
            if($cat_update->category_image)
            {
                Storage::disk('public')->delete($cat_update->category_image->image_name);

                $cat_update->category_image->delete();
            }

            $file=$request->file('image');

            $image_name=time().'.'.$file->getClientOriginalExtension();

            $path=$request->image->storeAs('uploads/category',$image_name,'public');

            CategoryImage::create([
                'image_name'=>$path,
                'category_id'=>$cat_update->id
            ]);

            $manager = new ImageManager(new Driver());

            $image = $manager->read($file);

            $image->resize(width: 200,height:200);

            $file_path=storage_path('app/public/'.$path);

            $image->save($file_path);
        }

        return response()->json([
            "status"=>true
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $images=CategoryImage::whereIn('category_id',$request->ids)->paginate(5);
        
        foreach($images as $img)
        {
            Storage::disk('public')->delete($img->image_name);
        }
        
        CategoryImage::whereIn('category_id',$request->ids)->delete();

        Category::whereIn('id',$request->ids)->delete();

        return response()->json([
            "status"=>true
        ],200);
    }

    public function search(Request $request)
    {
       $data = Category::with('category_image')->where('name', 'LIKE',  $request->search . '%')->latest()->paginate(5);

        return response()->JSON($data);
    }
}
