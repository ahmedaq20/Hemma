<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo_path' => $this->logo_path,
            'logo_url' => $this->logo_path ? asset('storage/'.$this->logo_path) : null,
            'address' => $this->address,
            'notes' => $this->notes,
            'status' => $this->status,
            'user_id' => $this->user_id,
            'manager' => $this->whenLoaded('manager', fn () => [
                'id' => $this->manager?->id,
                'name' => $this->manager?->name,
                'email' => $this->manager?->email,
            ]),
            'setting' => $this->whenLoaded('setting', fn () => [
                'max_students_per_room' => $this->setting?->max_students_per_room,
            ]),
            'rooms_count' => $this->whenCounted('rooms'),
            'students_count' => $this->whenCounted('students'),
            'employees_count' => $this->whenCounted('employees'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
