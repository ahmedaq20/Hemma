<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenResource extends Model
{
    protected $table = 'resources';

    protected $fillable = [
        'name',
        'type',
        'unit',
    ];

    public function kitchens()
    {
        return $this->belongsToMany(Kitchen::class, 'kitchen_resources', 'resource_id', 'kitchen_id')
            ->withPivot(['quantity', 'minimum_quantity'])
            ->withTimestamps();
    }

    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class, 'resource_id');
    }

    public function orderItems()
    {
        return $this->hasMany(FoodItem::class, 'resource_id');
    }
}
