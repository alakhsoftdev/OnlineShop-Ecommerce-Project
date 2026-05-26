<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    public function getFirstNameAttribute($value)
    {
        return ucwords($value);
    }
    public function getLastNameAttribute($value)
    {
        return ucwords($value);
    }

    public function getCreatedAtAttribute($value)
    {
        return date('d M Y',strtotime($value));
    }

    public function getApartmentAttribute($value)
    {
        return ucwords($value); 
    }

    public function getStateAttribute($value)
    {
        return ucwords($value); 
    }

    public function getCityAttribute($value)
    {
        return ucwords($value); 
    }

    public function getStatusAttribute($value)
    {
        return ucwords($value); 
    }
}
