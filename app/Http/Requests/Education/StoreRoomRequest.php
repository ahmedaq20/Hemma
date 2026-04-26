<?php

namespace App\Http\Requests\Education;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms', 'name')->where(fn ($query) => $query->where('school_id', $this->input('school_id'))),
            ],
            'school_id' => ['required', 'exists:schools,id'],
            'type' => ['required', Rule::in(config('massar.room_types', ['kindergarten', 'primary', 'preparatory', 'secondary']))],
            'track' => ['nullable', Rule::in(config('massar.education_tracks', ['scientific', 'literary', 'sharia', 'industrial']))],
            'notes' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(config('massar.room_statuses', ['open', 'closed']))],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('type') !== 'secondary') {
            $this->merge(['track' => null]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('type') === 'secondary' && blank($this->input('track'))) {
                $validator->errors()->add('track', 'الفرع مطلوب للصف الثانوي.');
            }
        });
    }
}
