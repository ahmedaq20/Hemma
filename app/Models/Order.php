<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'kitchen_id',
        'food_type',
        'quantity',
        'status',
        'preparation_at',
        'delivered_at',
    ];

    /**
     * Possible statuses for an order.
     */
    public const STATUSES = ['pending', 'preparation', 'delivered'];

    /**
     * Relationship with Kitchen.
     */
    public function kitchen()
    {
        return $this->belongsTo(Kitchen::class);
    }

    /**
     * Relationship with FoodItems.
     */
    public function foodItems()
    {
        return $this->hasMany(FoodItem::class);
    }
}
