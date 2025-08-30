<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = ["subtotal","total","discount_total","applied_coupon_code","user_id"];

    public function items()
    {
        return $this->hasMany(OrderItems::class);
    }
}
