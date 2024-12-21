<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
      'name', 'id_number', 'school_id', 'degree', 'specialization', 'job_title', 'old_school', 'last_address', 'new_address'
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

}
