<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    protected $fillable = [
        'order_id',
        'resource_id',
        'quantity',
    ];

    public function order()
    {
        return $this->belongsTo(KitchenOrder::class, 'order_id');
    }

    public function resource()
    {
        return $this->belongsTo(KitchenResource::class, 'resource_id');
    }
}

