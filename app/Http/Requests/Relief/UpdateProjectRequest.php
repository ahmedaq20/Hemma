<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'cycle_id' => ['required', 'exists:cycles,id'],
            'beneficiaries_number' => ['required', 'integer', 'min:0'],
            'area_limits' => ['nullable', 'array'],
            'area_limits.*.area_id' => ['required', 'exists:areas,id'],
            'area_limits.*.max_people' => ['required', 'integer', 'min:1'],
        ];
    }
}
