<?php

namespace App\Models;

use App\Enums\PersonStatus;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = [
        'id_number',
        'first_name',
        'second_name',
        'third_name',
        'last_name',
        'mother_name',
        'phone',
        'gender',
        'marital_status',
        'displacement_place',
        'housing_address',
        'origin_gov_id',
        'origin_gov_name',
        'origin_reg_id',
        'origin_reg_name',
        'date_of_birth',
        'is_sgaza_matched',
        'sgaza_synced_at',
        'status',
        'area_id',
        'zone_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => PersonStatus::class,
            'is_sgaza_matched' => 'boolean',
            'sgaza_synced_at' => 'datetime',
            'date_of_birth' => 'date',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->second_name,
            $this->third_name,
            $this->last_name,
        ])));
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function health()
    {
        return $this->hasOne(PersonHealth::class);
    }

    public function families()
    {
        return $this->hasMany(Family::class, 'head_person_id');
    }

    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class, 'beneficiary_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_person', 'person_id', 'project_id')->withTimestamps();
    }

    public function cycles()
    {
        return $this->belongsToMany(Cycle::class, 'cycle_person', 'person_id', 'cycle_id')->withTimestamps();
    }
}
