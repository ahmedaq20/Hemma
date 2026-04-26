<?php

namespace App\Http\Requests\Education;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBulkStudentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'school_id' => ['required', 'exists:schools,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'students' => ['required', 'array', 'min:1'],
            'students.*.id_number' => ['required', 'string', 'max:50', 'distinct', 'unique:students,id_number'],
            'students.*.name' => ['required', 'string', 'max:255'],
            'students.*.name_ar' => ['required', 'string', 'max:255'],
            'students.*.name_en' => ['nullable', 'string', 'max:255'],
            'students.*.date_of_birth' => ['nullable', 'date'],
            'students.*.previous_school' => ['nullable', 'string', 'max:255'],
            'students.*.phone' => ['nullable', 'string', 'max:50'],
            'students.*.address' => ['nullable', 'string', 'max:500'],
            'students.*.gender' => ['nullable', 'string', 'max:20'],
            'students.*.grade_level' => ['nullable', Rule::in(config('massar.grade_levels', []))],
            'students.*.academic_track' => ['nullable', Rule::in(config('massar.education_tracks', []))],
            'students.*.is_sgaza_matched' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $room = Room::find($this->input('room_id'));
            $schoolId = (int) $this->input('school_id');

            if (! $room || (int) $room->school_id !== $schoolId) {
                $validator->errors()->add('room_id', 'الصف المحدد لا يتبع المدرسة المختارة.');
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $schoolId = (int) $this->input('school_id');
        $roomId = (int) $this->input('room_id');
        $room = $roomId ? Room::find($roomId) : null;

        $students = collect($this->input('students', []))
            ->map(function ($student) use ($schoolId, $roomId, $room) {
                $idNumber = preg_replace('/\D+/', '', (string) ($student['id_number'] ?? ''));
                $nameAr = trim((string) ($student['name_ar'] ?? ''));

                return array_merge($student, [
                    'id_number' => $idNumber,
                    'name' => $nameAr,
                    'name_ar' => $nameAr,
                    'school_id' => $schoolId,
                    'room_id' => $roomId,
                    'is_sgaza_matched' => (bool) ($student['is_sgaza_matched'] ?? false),
                    'academic_track' => $room && $room->type === 'secondary'
                        ? $room->track
                        : null,
                ]);
            })
            ->values()
            ->all();

        $this->merge([
            'school_id' => $schoolId,
            'room_id' => $roomId,
            'students' => $students,
        ]);
    }
}
