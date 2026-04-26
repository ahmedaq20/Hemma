<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $areaId = $this->route('area')?->id ?? $this->route('area');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('areas', 'name')->ignore($areaId)],
            'boundary_coordinates' => ['nullable', 'array', 'min:3'],
            'boundary_coordinates.*' => ['required', 'array', 'size:2'],
            'boundary_coordinates.*.0' => ['required', 'numeric', 'between:-90,90'],
            'boundary_coordinates.*.1' => ['required', 'numeric', 'between:-180,180'],
            'center_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'center_lng' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $coordinates = $this->input('boundary_coordinates');

        if (is_string($coordinates) && $coordinates !== '') {
            $decoded = json_decode($coordinates, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['boundary_coordinates' => $decoded]);
            }
        }
    }
}
