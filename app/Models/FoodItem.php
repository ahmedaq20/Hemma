<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'resource_id',
        'quantity',
        'unit',
    ];

    /**
     * Relationship with Order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship with Resource.
     */
    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
