<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    public function category_image()
    {
        return $this->hasOne(CategoryImage::class,'category_id','id');
    }

    public function sub_category()
    {
        return $this->hasMany(SubCategory::class,'category_id','id');
    }

    public function products()
    {
        return $this->hasMany(Product::class,'category_id','id');
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name']=ucwords($value);
    }
}
