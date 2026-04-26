<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'cycle_id',
        'beneficiaries_number',
        'status',
        'closed_at',
        'closed_by',
        'closed_reason',
    ];

    protected function casts(): array
    {
        return [
            'closed_at' => 'datetime',
        ];
    }

    public function cycle()
    {
        return $this->belongsTo(Cycle::class);
    }

    public function people()
    {
        return $this->belongsToMany(Person::class, 'project_person', 'project_id', 'person_id')->withTimestamps();
    }

    public function areaLimits()
    {
        return $this->hasMany(ProjectAreaLimit::class);
    }

    public function aidHistories()
    {
        return $this->hasMany(AidHistory::class);
    }

    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }
}
