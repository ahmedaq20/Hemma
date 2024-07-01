<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'cycle_id',
        'beneficiaries_number'
    ];

    public function cycle()
    {
        return $this->belongsTo(Cycle::class);
    }
}
