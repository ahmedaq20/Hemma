<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitchenResource extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'kitchen_id',
        'resource_id',
        'quantity',
        'unit',
    ];

    /**
     * Relationship with Kitchen.
     */
    public function kitchen()
    {
        return $this->belongsTo(Kitchen::class);
    }

    /**
     * Relationship with Resource.
     */
    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
