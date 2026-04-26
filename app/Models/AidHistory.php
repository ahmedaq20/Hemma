<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AidHistory extends Model
{
    protected $table = 'aid_history';

    protected $fillable = [
        'person_id',
        'project_id',
        'aid_type',
        'quantity',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivered_at' => 'datetime',
        ];
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
