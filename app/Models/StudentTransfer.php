<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTransfer extends Model
{
    protected $fillable = [
        'student_id',
        'from_school_id',
        'from_room_id',
        'from_room_section_id',
        'to_school_id',
        'to_room_id',
        'to_room_section_id',
        'reason',
        'transferred_at',
        'transferred_by',
    ];

    protected function casts(): array
    {
        return [
            'transferred_at' => 'datetime',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function fromSchool()
    {
        return $this->belongsTo(School::class, 'from_school_id');
    }

    public function fromRoom()
    {
        return $this->belongsTo(Room::class, 'from_room_id');
    }

    public function fromSection()
    {
        return $this->belongsTo(RoomSection::class, 'from_room_section_id');
    }

    public function toSchool()
    {
        return $this->belongsTo(School::class, 'to_school_id');
    }

    public function toRoom()
    {
        return $this->belongsTo(Room::class, 'to_room_id');
    }

    public function toSection()
    {
        return $this->belongsTo(RoomSection::class, 'to_room_section_id');
    }
}

