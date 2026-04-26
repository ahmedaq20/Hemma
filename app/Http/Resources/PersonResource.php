<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_number' => $this->id_number,
            'first_name' => $this->first_name,
            'second_name' => $this->second_name,
            'third_name' => $this->third_name,
            'last_name' => $this->last_name,
            'mother_name' => $this->mother_name,
            'full_name' => $this->full_name,
            'status' => $this->status?->value ?? $this->status,
            'gender' => $this->gender,
            'marital_status' => $this->marital_status,
            'displacement_place' => $this->displacement_place,
            'origin_address' => [
                'gov_id' => $this->origin_gov_id,
                'gov_name' => $this->origin_gov_name,
                'reg_id' => $this->origin_reg_id,
                'reg_name' => $this->origin_reg_name,
            ],
            'area' => $this->area?->name,
            'zone' => $this->zone?->name,
            'health' => [
                'health_status' => $this->health?->health_status,
                'damage_type' => $this->health?->damage_type,
            ],
        ];
    }
}
