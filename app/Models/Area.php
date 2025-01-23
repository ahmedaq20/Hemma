<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Area
 *
 * @property $id
 * @property $name
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Area extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'map_paths'];

    protected $casts = [
        'map_paths' => 'array'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function persons()
    {
        return $this->hasMany(Person::class);
    }

    public function zones()
    {
        return $this->hasMany(Zone::class);
    }

}
