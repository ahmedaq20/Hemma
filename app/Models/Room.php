<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'number_of_students',
        'school_id',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
