<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    protected $fillable = ['family_number', 'head_person_id'];

    public function headPerson()
    {
        return $this->belongsTo(Person::class, 'head_person_id');
    }

    public function members()
    {
        return $this->hasMany(FamilyMember::class);
    }
}
