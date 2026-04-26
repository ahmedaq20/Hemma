<?php

namespace App\Http\Requests\Education;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_sections', 'name')->where(fn ($query) => $query->where('room_id', $this->input('room_id'))),
            ],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(config('massar.section_statuses', ['active', 'inactive']))],
        ];
    }
}

