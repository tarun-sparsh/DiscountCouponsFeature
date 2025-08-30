<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ["name","slug"];

    public function products()
    {
        return $this->hasmMany(Product::class);
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class);
    }
}
