<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAreaLimit extends Model
{
    protected $fillable = ['project_id', 'area_id', 'max_people'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
