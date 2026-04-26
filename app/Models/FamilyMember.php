<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    protected $fillable = [
        'family_id',
        'beneficiary_id',
        'person_id',
        'id_number',
        'first_name',
        'second_name',
        'third_name',
        'last_name',
        'mother_name',
        'relation',
        'gender',
        'date_of_birth',
        'marital_status',
        'health_status',
        'damage_type',
        'housing_address',
        'origin_gov_name',
        'origin_reg_name',
        'is_sgaza_matched',
        'sgaza_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'is_sgaza_matched' => 'boolean',
            'sgaza_synced_at' => 'datetime',
            'date_of_birth' => 'date',
        ];
    }

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function beneficiary()
    {
        return $this->belongsTo(Person::class, 'beneficiary_id');
    }
}
