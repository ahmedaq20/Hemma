<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkAssignBeneficiariesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $projectId = $this->route('project')?->id ?? $this->route('project') ?? $this->input('project_id');

        if ($projectId) {
            $this->merge(['project_id' => $projectId]);
        }
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'assignment_method' => ['required', Rule::in(['location', 'filters', 'manual'])],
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
            'beneficiary_ids' => ['nullable', 'array'],
            'beneficiary_ids.*' => ['integer', 'exists:people,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $method = $this->input('assignment_method');

            if ($method === 'location' && ! $this->filled('area_id') && ! $this->filled('zone_id')) {
                $validator->errors()->add('area_id', __('يجب اختيار منطقة أو حي على الأقل في التنسيب حسب الموقع.'));
            }

            if ($method === 'manual' && empty($this->input('beneficiary_ids', []))) {
                $validator->errors()->add('beneficiary_ids', __('يجب اختيار مستفيد واحد على الأقل في التنسيب اليدوي.'));
            }
        });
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
