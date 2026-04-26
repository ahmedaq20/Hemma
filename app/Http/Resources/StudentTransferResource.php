<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentTransferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'from_school_id' => $this->from_school_id,
            'from_room_id' => $this->from_room_id,
            'from_room_section_id' => $this->from_room_section_id,
            'to_school_id' => $this->to_school_id,
            'to_room_id' => $this->to_room_id,
            'to_room_section_id' => $this->to_room_section_id,
            'reason' => $this->reason,
            'transferred_at' => $this->transferred_at,
            'student' => $this->whenLoaded('student', fn () => [
                'id' => $this->student?->id,
                'id_number' => $this->student?->id_number,
                'name_ar' => $this->student?->name_ar ?: $this->student?->name,
            ]),
            'from_room' => $this->whenLoaded('fromRoom', fn () => [
                'id' => $this->fromRoom?->id,
                'name' => $this->fromRoom?->name,
            ]),
            'to_room' => $this->whenLoaded('toRoom', fn () => [
                'id' => $this->toRoom?->id,
                'name' => $this->toRoom?->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

