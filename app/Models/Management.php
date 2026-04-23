<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

class Management extends Model
{
    protected $fillable = [
        'rice_name',
        'category',
        'price_per_kilo',
        'stock',
    ];

    public function getTotalPriceAttribute()
    {
        return $this->price_per_kilo * $this->stock;
        return $this->hasMany(Order::class);
    }

}
