<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'school_id',
        'max_students_per_room',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}

