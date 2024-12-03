<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kitchen extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'location', 'capacity', 'chef_id', 'chef_phone'];

    /**
     * Relationship with orders.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relationship with kitchen resources.
     */
    public function kitchenResources()
    {
        return $this->hasMany(KitchenResource::class);
    }

    /**
     * Relationship with the Chef (User).
     */
    public function chef()
    {
        return $this->belongsTo(User::class, 'chef_id');
    }
}
