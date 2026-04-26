<?php

namespace App\Http\Requests\Education;

use App\Models\Room;
use App\Models\RoomSection;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;

class TransferStudentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'exists:students,id', 'distinct'],
            'to_school_id' => ['required', 'exists:schools,id'],
            'to_room_id' => ['required', 'exists:rooms,id'],
            'to_room_section_id' => ['nullable', 'exists:room_sections,id'],
            'reason' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $toSchoolId = (int) $this->input('to_school_id');
            $toRoomId = (int) $this->input('to_room_id');
            $toSectionId = $this->input('to_room_section_id');

            $room = Room::find($toRoomId);
            if (! $room || (int) $room->school_id !== $toSchoolId) {
                $validator->errors()->add('to_room_id', 'الصف الهدف لا يتبع المدرسة المختارة.');
                return;
            }

            if ($toSectionId) {
                $section = RoomSection::find($toSectionId);
                if (! $section || (int) $section->room_id !== $toRoomId) {
                    $validator->errors()->add('to_room_section_id', 'الشعبة الهدف لا تتبع الصف الهدف.');
                }
            }

            $students = Student::query()
                ->whereIn('id', $this->input('student_ids', []))
                ->get(['id', 'school_id', 'room_id']);

            if ($students->count() !== count($this->input('student_ids', []))) {
                $validator->errors()->add('student_ids', 'بعض الطلاب المحددين غير متاحين.');
            }
        });
    }
}

