<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_en', 'id_number', 'dob', 'old_school', 'last_address', 'new_address', 'phone', 'branch', 'room_id', 'school_id',
        'gender', 'level',
    ];

    protected $casts = [
        'dob'   => 'date',
        'level' => 'integer',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

}
