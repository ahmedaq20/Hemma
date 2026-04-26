<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cycle extends Model
{
    protected $fillable = ['name'];

    public function people()
    {
        return $this->belongsToMany(Person::class, 'cycle_person', 'cycle_id', 'person_id')->withTimestamps();
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
