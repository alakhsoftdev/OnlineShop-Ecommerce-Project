<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $guarded = [];

    protected $casts=
    [
        "start_at" => 'datetime',
        "expire_at" => 'datetime',
    ];

    public function SetCodeAttribute($value)
    {
        $this->attributes['code'] = strtoupper($value);
    }

    public function SetNameAttribute($value)
    {
        $this->attributes['name'] =strtoupper($value);
    }

    public function getDiscountAttribute($value)
    {
        return rtrim(rtrim($value,'0'),'.');

    }
}
