<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $guarded=[];

    public function Category()
    {
        return $this->belongsTo(Category::class,'category_id','id');
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name']=ucwords($value);
    } 
}
