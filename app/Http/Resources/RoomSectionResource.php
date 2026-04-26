<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomSectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_id' => $this->room_id,
            'name' => $this->name,
            'capacity' => $this->capacity,
            'notes' => $this->notes,
            'status' => $this->status,
            'students_count' => $this->whenCounted('students'),
            'room' => $this->whenLoaded('room', fn () => [
                'id' => $this->room?->id,
                'name' => $this->room?->name,
                'school_id' => $this->room?->school_id,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

