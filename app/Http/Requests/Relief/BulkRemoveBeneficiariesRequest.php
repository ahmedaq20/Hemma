<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;

class BulkRemoveBeneficiariesRequest extends FormRequest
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
            'beneficiary_ids' => ['required', 'array', 'min:1'],
            'beneficiary_ids.*' => ['integer', 'exists:people,id'],
        ];
    }
}
