<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'kitchen_id',
        'resource_id',
        'type',
        'quantity',
        'created_by',
        'notes',
    ];

    public function kitchen()
    {
        return $this->belongsTo(Kitchen::class);
    }

    public function resource()
    {
        return $this->belongsTo(KitchenResource::class, 'resource_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

