<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderShopShipping extends Model
{
    protected $fillable = [
        'order_id',
        'shop_id',
        'shipping_cost',
        'estimated_days',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
