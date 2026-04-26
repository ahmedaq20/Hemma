<?php

namespace App\Http\Requests\Education;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_number' => ['required', 'string', 'size:9', 'unique:employees,id_number'],
            'name' => ['required', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'second_name' => ['nullable', 'string', 'max:255'],
            'third_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'school_id' => ['required', 'exists:schools,id'],
            'job_title' => ['required', 'string', 'max:255'],
            'scientific_degree' => ['required', Rule::in(config('massar.employee_scientific_degrees', ['diploma', 'bachelor', 'master', 'doctorate']))],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'old_housing_address' => ['nullable', 'string', 'max:500'],
            'new_housing_address' => ['nullable', 'string', 'max:500'],
            'is_sgaza_matched' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $idNumber = preg_replace('/\D+/', '', (string) $this->input('id_number'));
        $firstName = trim((string) $this->input('first_name'));
        $secondName = trim((string) $this->input('second_name'));
        $thirdName = trim((string) $this->input('third_name'));
        $lastName = trim((string) $this->input('last_name'));
        $fullName = trim(implode(' ', array_filter([$firstName, $secondName, $thirdName, $lastName])));

        $this->merge([
            'id_number' => $idNumber,
            'first_name' => $firstName,
            'second_name' => $secondName,
            'third_name' => $thirdName,
            'last_name' => $lastName,
            'name' => $fullName,
            'is_sgaza_matched' => $this->boolean('is_sgaza_matched'),
        ]);
    }
}
