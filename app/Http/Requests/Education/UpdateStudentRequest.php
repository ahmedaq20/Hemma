<?php

namespace App\Http\Requests\Education;

use App\Models\Room;
use App\Models\RoomSection;
use App\Models\Student;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends StoreStudentRequest
{
    public function rules(): array
    {
        /** @var Student|null $student */
        $student = $this->route('student');

        return [
            'id_number' => ['required', 'string', 'max:50', Rule::unique('students', 'id_number')->ignore($student?->id)],
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'gender' => ['nullable', 'string', 'max:20'],
            'grade_level' => ['nullable', Rule::in(config('massar.grade_levels', []))],
            'academic_track' => ['nullable', Rule::in(config('massar.education_tracks', []))],
            'is_sgaza_matched' => ['nullable', 'boolean'],
            'school_id' => ['required', 'exists:schools,id'],
            'room_id' => [
                'nullable',
                'exists:rooms,id',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $value) {
                        return;
                    }

                    $room = Room::find($value);
                    if (! $room || (int) $room->school_id !== (int) $this->input('school_id')) {
                        $fail('الصف المحدد لا يتبع المدرسة المختارة.');
                    }
                },
            ],
            'room_section_id' => [
                'nullable',
                'exists:room_sections,id',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $value) {
                        return;
                    }

                    $section = RoomSection::find($value);
                    if (! $section || (int) $section->room_id !== (int) $this->input('room_id')) {
                        $fail('الشعبة المحددة لا تتبع الصف المختار.');
                    }
                },
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $nameAr = trim((string) $this->input('name_ar'));
        $roomId = $this->input('room_id');
        $room = $roomId ? Room::find($roomId) : null;

        $this->merge([
            'id_number' => preg_replace('/\D+/', '', (string) $this->input('id_number')),
            'name' => $nameAr,
            'name_ar' => $nameAr,
            'is_sgaza_matched' => $this->boolean('is_sgaza_matched'),
            'room_section_id' => $room ? $this->input('room_section_id') : null,
            'academic_track' => $room && $room->type === 'secondary'
                ? ($this->input('academic_track') ?: $room->track)
                : null,
        ]);
    }
}
