<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_number' => $this->id_number,
            'name' => $this->name,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'date_of_birth' => $this->date_of_birth,
            'previous_school' => $this->previous_school,
            'phone' => $this->phone,
            'address' => $this->address,
            'gender' => $this->gender,
            'grade_level' => $this->grade_level,
            'academic_track' => $this->academic_track,
            'is_sgaza_matched' => $this->is_sgaza_matched,
            'school_id' => $this->school_id,
            'room_id' => $this->room_id,
            'room_section_id' => $this->room_section_id,
            'school' => $this->whenLoaded('school', fn () => [
                'id' => $this->school?->id,
                'name' => $this->school?->name,
            ]),
            'room' => $this->whenLoaded('room', fn () => [
                'id' => $this->room?->id,
                'name' => $this->room?->name,
                'status' => $this->room?->status,
            ]),
            'section' => $this->whenLoaded('section', fn () => [
                'id' => $this->section?->id,
                'name' => $this->section?->name,
                'status' => $this->section?->status,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
