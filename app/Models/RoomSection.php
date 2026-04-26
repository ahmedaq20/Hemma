<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomSection extends Model
{
    protected $fillable = [
        'room_id',
        'name',
        'capacity',
        'notes',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'room_section_id');
    }
}

