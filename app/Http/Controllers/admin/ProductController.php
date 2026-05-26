<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\RelatedProduct;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pro_data=Product::with('product_image')->latest()->paginate(10);

        return view('admin.product.index',compact('pro_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category=Category::orderBy('name','ASC')->get();

        $brand=Brand::orderBy('name','ASC')->get();

        return view('admin.product.add_product',compact('category','brand'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['product_title'],'-');

        unset($validate['image']);

        $product_id=Product::create($validate);

        if($request->hasFile('image'))
        {
            $file=$request->file('image');

            foreach($file as $images)
            {
                $img_name=hexdec(uniqid()).'.'.$images->getClientOriginalExtension();

                $path=$images->storeAs('uploads/product',$img_name,'public');

                ProductImage::create
                ([
                    "product_id"=>$product_id->id,
                    "image_url"=>$path
                ]);

                //For Small Image
                // create image manager with desired driver
                $manager = new ImageManager(new Driver());

                // read image from file system
                $image = $manager->read($images);

                // resize image proportionally to 300px width
                $image->scale(width: 300, height:300);

                // Image_Path
                $small_image=Storage_path('app/public/uploads/product/small_image/'.$img_name);

                // save modified image in new format 
                $image->save($small_image);

                    //Large_Image
                    // create image manager with desired driver
                    $manager = new ImageManager(new Driver());

                    // read image from file system
                    $image = $manager->read($images);

                    // resize image proportionally to 300px width
                    $image->scale(width: 1200,height:1200);

                    // image $path
                    $image_path=storage_path('app/public/uploads/product/large_image/'.$img_name);

                    // save modified image in new format 
                    $image->save($image_path);
                }
        }

        return response()->JSON([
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
        $pro_data=Product::with('product_image')->findOrFail($id);

        $cat_data=Category::orderBy('name','ASC')->get();

        $brand=Brand::orderBy('name','ASC')->get();

        return view('admin.product.update',compact('pro_data','cat_data','brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, string $id)
    {
        $product=Product::with('product_image')->findOrFail($id);

        $validate=$request->validated();

        $validate['slug']=Str::slug($validate['product_title'],'-');

        unset($validate['image']);

        $product->update($validate);

        if($request->hasFile('image'))
        {
            $file=$request->file('image');

            foreach($file as $images)
            {
                $images_name=hexdec(uniqid()).'.'.$images->getClientOriginalExtension();

                $path=$images->storeAs('uploads/product',$images_name,'public');

                $product->product_image()->create([
                    "product_id"=>$product->id,
                    "image_url"=>$path
                ]);

                //small_images
                // create image manager with desired driver
                $manager = new ImageManager(new Driver());

                // read image from file system
                $image = $manager->read($images);

                // resize image proportionally to 300px width
                $image->scale(width: 300, height:300);

                $img_path=storage_path('app/public/uploads/product/small_image/'.$images_name);

                // save modified image in new format 
                $image->save($img_path);


                //Large Image

                // create image manager with desired driver
                $manager = new ImageManager(new Driver());

                // read image from file system
                $image = $manager->read($images);

                // resize image proportionally to 300px width
                $image->scale(width: 1200, height:1200);

                $large_image_path=storage_path('app/public/uploads/product/large_image/'.$images_name);

                // save modified image in new format 
                $image->save($large_image_path);
            }
        }
        
        return response()->json([
            "status"=>true
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function Delete(Request $request)
    {
        $pro_image=ProductImage::whereIn('product_id',$request->check)->get();

        foreach($pro_image as $images)
        {
            Storage::disk('public')->delete($images->image_url);
            Storage::disk('public')->delete('uploads/product/small_image/'.basename($images->image_url));
            Storage::disk('public')->delete('uploads/product/large_image/'.basename($images->image_url));
        }

        ProductImage::whereIn('product_id',$request->check)->delete();
        Product::whereIn('id',$request->check)->delete();

        return response()->json([
            "status"=>true
        ],200);
    }

    public function Get_Sub_Category(Request $request)
    {
        $sub_category=SubCategory::where('category_id','=',$request->id)->orderBy('name','ASC')->get();

        return response()->json($sub_category);
    }

    public function Search(Request $request)
    {
        $pro_data =Product::with('product_image')->where('product_title','LIKE',$request->val .'%')->latest()->paginate(10);

        return response()->JSON($pro_data);
    }

    public function DeleteImage(Request $request)
    {
        $pro_image=ProductImage::findOrFail($request->id);

        Storage::disk('public')->delete($pro_image->image_url);
        Storage::disk('public')->delete('uploads/product/small_image/'.basename($pro_image->image_url));
        Storage::disk('public')->delete('uploads/product/large_image/'.basename($pro_image));       

        $pro_image->delete();

        return response()->json([
            "status"=>true
        ],200);
    }

    public function ProudctRelatedPage()
    {
        $all_product=Product::OrderBy('product_title','ASC')->get();

        return view('admin.product.related_product',compact('all_product'));
    }

    public function RelatedProduct(Request $request)
    {
        $data=Product::whereNot('id','=',$request->id)->orderBy('product_title','ASC')->get();

        return response()->json($data);
    }

    public function RelatedProductSave(Request $request)
    {

        $validate=$request->validate([
            "product"=>"required|exists:products,id",
            "related_product"=>"required|array",
            "related_product.*"=>"exists:products,id",
        ]);

        foreach($validate['related_product'] as $product)
        {
            RelatedProduct::updateOrCreate([
                "product_id"=>$validate['product'],
                "related_product_id"=>$product
            ]);
        }
        

        return response()->json([
            "status"=>true
        ]);

    }
}