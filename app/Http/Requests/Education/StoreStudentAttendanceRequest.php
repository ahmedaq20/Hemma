<?php

namespace App\Http\Requests\Education;

use App\Models\Room;
use App\Models\RoomSection;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'attendance_date' => ['required', 'date'],
            'school_id' => ['required', 'exists:schools,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'room_section_id' => ['nullable', 'exists:room_sections,id'],
            'students' => ['required', 'array', 'min:1'],
            'students.*.student_id' => ['required', 'integer', 'exists:students,id'],
            'students.*.status' => ['required', Rule::in(config('massar.attendance_statuses', ['present', 'absent', 'excused']))],
            'students.*.notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $schoolId = (int) $this->input('school_id');
            $roomId = (int) $this->input('room_id');
            $sectionId = $this->input('room_section_id');

            $room = Room::find($roomId);
            if (! $room || (int) $room->school_id !== $schoolId) {
                $validator->errors()->add('room_id', 'الصف المحدد لا يتبع المدرسة المختارة.');
                return;
            }

            if ($sectionId) {
                $section = RoomSection::find($sectionId);
                if (! $section || (int) $section->room_id !== $roomId) {
                    $validator->errors()->add('room_section_id', 'الشعبة المحددة لا تتبع الصف المختار.');
                }
            }

            $studentIds = collect($this->input('students', []))
                ->pluck('student_id')
                ->filter()
                ->unique()
                ->values();

            $matchedCount = Student::query()
                ->whereIn('id', $studentIds)
                ->where('school_id', $schoolId)
                ->where('room_id', $roomId)
                ->when($sectionId, fn ($query) => $query->where('room_section_id', $sectionId))
                ->count();

            if ($matchedCount !== $studentIds->count()) {
                $validator->errors()->add('students', 'توجد سجلات حضور لطلاب لا يتبعون الصف/الشعبة المحددة.');
            }
        });
    }
}

