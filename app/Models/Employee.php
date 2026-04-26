<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'id_number',
        'name',
        'first_name',
        'second_name',
        'third_name',
        'last_name',
        'school_id',
        'job_title',
        'scientific_degree',
        'previous_school',
        'old_housing_address',
        'new_housing_address',
        'is_sgaza_matched',
        'sgaza_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'is_sgaza_matched' => 'boolean',
            'sgaza_synced_at' => 'datetime',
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

    public function getDisplayNameAttribute(): string
    {
        return $this->full_name !== '' ? $this->full_name : (string) $this->name;
    }

    public function getScientificDegreeLabelAttribute(): string
    {
        if (! $this->scientific_degree) {
            return '-';
        }

        return config('massar.employee_scientific_degree_labels.'.$this->scientific_degree, $this->scientific_degree);
    }

    protected $appends = [
        'full_name',
        'display_name',
        'scientific_degree_label',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
