<?php

    namespace App\Http\Controllers;

    use App\Models\Brand;
    use App\Models\Category;
    use App\Models\Product;
    use App\Models\SubCategory;
    use Illuminate\Http\Request;


    class ShopController extends Controller
    {
        public function index(Request $request,$cat=NULL,$sub=NULL)
        {

            $min='';
            $max='';

            $query=Product::with(['product_image','rating'])->withCount('rating')->where('product_title','LIKE','%'.$request->search.'%');

            if($cat)
            {   
                $category=Category::where('slug','=',$cat)->firstOrFail();
                $query->where('category_id','=',$category->id);
            }

            if($sub)
            {
                $subCategory=SubCategory::where('slug','=',$sub)->firstOrFail();

                $query->where('sub_category_id','=',$subCategory->id);
            }

            if($request->filled('brand'))
                {
                    $ids=explode(',',$request->brand);

                    $query->whereIn('brand_id',$ids);
                }

            if($request->filled('min'))
            {
                $min=$request->min;
                $query->where('price','>=',intval($min));
            }

            if($request->filled('max'))
            {
                $max=$request->max;
                $query->where('price','<=',intval($max));
            }

            if($request->filled('sort'))
            {
                if($request->sort =='latest')
                {
                    $query->latest();
                }
                elseif($request->sort =='high_to_low')
                {
                    $query->orderBy('price','DESC');
                }
                elseif($request->sort =='low_to_high')
                {
                    $query->orderBy('price','ASC');
                }
            }
            $pro_data=$query->orderBy('product_title','ASC')->paginate(10)->withQueryString();

            $brand=Brand::withCount('product')->orderBy('name','ASC')->get();

            if(request()->ajax())
            {
                return view('ShopPage.Page.product_page',compact('pro_data'))->render();
            }           

            return view('ShopPage.shop',compact('pro_data','brand','min','max'));
        }

    }
