<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'type', 'quantity', 'unit', 'description'];

    /**
     * Possible types for resources.
     */
    public const TYPES = ['food', 'equipment', 'other'];

    /**
     * Relationship with FoodItem.
     */
    public function foodItems()
    {
        return $this->hasMany(FoodItem::class);
    }

    /**
     * Relationship with KitchenResource.
     */
    public function kitchenResources()
    {
        return $this->hasMany(KitchenResource::class);
    }

}
