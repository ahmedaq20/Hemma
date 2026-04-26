<?php

namespace App\Http\Requests\Education;

use App\Models\Employee;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends StoreEmployeeRequest
{
    public function rules(): array
    {
        /** @var Employee|null $employee */
        $employee = $this->route('employee');

        return [
            'id_number' => ['required', 'string', 'size:9', Rule::unique('employees', 'id_number')->ignore($employee?->id)],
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
}
