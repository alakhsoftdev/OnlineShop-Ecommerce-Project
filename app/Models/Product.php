<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded=[];

    public function product_image()
    {

        return $this->hasMany(ProductImage::class,'product_id','id');
        
    }

    public function rating()
    {

        return $this->hasMany(Rating::class,'product_id','id')->where('status','=',1);

    }

    public function related()
    {
        return $this->belongsToMany(Product::class,'related_products','product_id','related_product_id');
    }

    public function setProductTitleAttribute($value)
    {
        $this->attributes['product_title']=ucwords($value);
    }
}
