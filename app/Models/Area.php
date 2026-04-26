<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = [
        'name',
        'boundary_coordinates',
        'center_lat',
        'center_lng',
    ];

    protected function casts(): array
    {
        return [
            'boundary_coordinates' => 'array',
            'center_lat' => 'float',
            'center_lng' => 'float',
        ];
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function zones()
    {
        return $this->hasMany(Zone::class);
    }
}
