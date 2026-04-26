<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_number' => $this->id_number,
            'name' => $this->name,
            'first_name' => $this->first_name,
            'second_name' => $this->second_name,
            'third_name' => $this->third_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'job_title' => $this->job_title,
            'scientific_degree' => $this->scientific_degree,
            'scientific_degree_label' => $this->scientific_degree_label,
            'previous_school' => $this->previous_school,
            'old_housing_address' => $this->old_housing_address,
            'new_housing_address' => $this->new_housing_address,
            'is_sgaza_matched' => $this->is_sgaza_matched,
            'sgaza_synced_at' => $this->sgaza_synced_at,
            'school_id' => $this->school_id,
            'school' => $this->whenLoaded('school', fn () => [
                'id' => $this->school?->id,
                'name' => $this->school?->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
