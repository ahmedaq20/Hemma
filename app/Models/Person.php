<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Person
 *
 * @property $id
 * @property $id_number
 * @property $f_name
 * @property $s_name
 * @property $g_name
 * @property $l_name
 * @property $wife_id_number
 * @property $family_number
 * @property $address
 * @property $phone
 * @property $area_id
 * @property $class
 * @property $status
 * @property $created_at
 * @property $updated_at
 *
 * @property Area $area
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Person extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['id_number', 'f_name', 's_name', 'g_name', 'l_name', 'wife_id_number', 'family_number', 'address', 'phone', 'phone2', 'area_id', 'class','social_status','health_status', 'status', 'created_by',
        'wife_id_number2',
        'wife_id_number3',
        'wife_id_number4',
        'number_of_children_0_2',
        'number_of_children_2_6',
        'number_of_children_6_18',
        'older_number',
        'male_number',
        'female_number',
        'zone_id',
        'damage_type',
        ];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function area()
    {
        return $this->belongsTo(\App\Models\Area::class, 'area_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function zone()
    {
        return $this->belongsTo(\App\Models\Zone::class, 'zone_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'projects_persons', 'person_id', 'project_id')
            ->withTimestamps();
    }
}
