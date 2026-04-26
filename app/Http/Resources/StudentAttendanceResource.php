<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'school_id' => $this->school_id,
            'room_id' => $this->room_id,
            'room_section_id' => $this->room_section_id,
            'attendance_date' => optional($this->attendance_date)->format('Y-m-d'),
            'status' => $this->status,
            'notes' => $this->notes,
            'student' => $this->whenLoaded('student', fn () => [
                'id' => $this->student?->id,
                'id_number' => $this->student?->id_number,
                'name_ar' => $this->student?->name_ar ?: $this->student?->name,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

