<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    //
    protected $fillable = ["code","description","amount","is_active","start_at","end_at"];

    protected $casts = [
        'is_active'=> 'bool',
        'start_at'=>'datetime',
        'end_at'=>'datetime',
        'amount'=>'decimal:2'
    ];


    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
