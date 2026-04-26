<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreviewProjectAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['nullable', 'exists:projects,id'],
            'assignment_method' => ['nullable', Rule::in(['location', 'filters', 'manual'])],
            'search' => ['nullable', 'string', 'max:255'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'zone_id' => ['nullable', 'exists:zones,id'],
            'marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'health_status' => ['nullable', Rule::in(config('massar.health_statuses'))],
            'damage_type' => ['nullable', Rule::in(config('massar.damage_types'))],
            'gender' => ['nullable', Rule::in(['ذكر', 'أنثى'])],
            'status' => ['nullable', Rule::in(['approved', 'not-approved'])],
            'children_under_age' => ['nullable', 'integer', 'min:1', 'max:120'],
            'children_min_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'senior_age' => ['nullable', 'integer', 'min:1', 'max:120'],
        ];
    }

    public function filters(): array
    {
        return $this->safe()->only([
            'search',
            'area_id',
            'zone_id',
            'marital_status',
            'health_status',
            'damage_type',
            'gender',
            'status',
            'children_under_age',
            'children_min_count',
            'senior_age',
        ]);
    }
}
