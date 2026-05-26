<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;


class CategoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
                View::composer('*',function($view){
                $cat_data=Category::withCount('products')->with(['sub_category','category_image'])->orderBy('name','ASC')->get();
                $view->with('cat_data',$cat_data);
                });
    }
}
