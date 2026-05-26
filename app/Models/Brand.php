<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $guarded=[];

    public function setNameAttribute($value)
    {
        $this->attributes['name']=ucwords($value);
    }

    public function product()
    {
        return $this->hasMany(Product::class,'brand_id','id');
    }
}
