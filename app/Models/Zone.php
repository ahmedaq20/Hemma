<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'note',
        'status',
        'number_of_persons',
        'delegate_name',
        'area_id',
    ];

    public function area()
    {
        return $this->belongsTo(\App\Models\Area::class, 'area_id', 'id');
    }

    public function persons()
    {
        return $this->hasMany(\App\Models\Person::class, 'zone_id');
    }
}
