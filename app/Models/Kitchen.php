<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kitchen extends Model
{
    protected $fillable = [
        'name',
        'chef_id',
    ];

    public function chef()
    {
        return $this->belongsTo(User::class, 'chef_id');
    }

    public function resources()
    {
        return $this->belongsToMany(KitchenResource::class, 'kitchen_resources', 'kitchen_id', 'resource_id')
            ->withPivot(['quantity', 'minimum_quantity'])
            ->withTimestamps();
    }

    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class);
    }

    public function orders()
    {
        return $this->hasMany(KitchenOrder::class);
    }
}
