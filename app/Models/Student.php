<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'id_number',
        'name',
        'name_ar',
        'name_en',
        'date_of_birth',
        'previous_school',
        'phone',
        'address',
        'gender',
        'grade_level',
        'academic_track',
        'is_sgaza_matched',
        'sgaza_synced_at',
        'room_id',
        'room_section_id',
        'school_id',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_sgaza_matched' => 'boolean',
            'sgaza_synced_at' => 'datetime',
        ];
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function section()
    {
        return $this->belongsTo(RoomSection::class, 'room_section_id');
    }

    public function attendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function transfers()
    {
        return $this->hasMany(StudentTransfer::class);
    }
}
