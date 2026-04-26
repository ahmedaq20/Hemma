<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonHealth extends Model
{
    protected $table = 'person_health';

    protected $fillable = ['person_id', 'health_status', 'damage_type'];

    public $timestamps = false;

    public function person()
    {
        return $this->belongsTo(Person::class);
    }
}
