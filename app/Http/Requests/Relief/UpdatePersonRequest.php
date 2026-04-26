<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $personId = $this->route('person')?->id ?? $this->route('person');

        return [
            'id_number' => ['required', 'digits:9', Rule::unique('people', 'id_number')->ignore($personId)],
            'first_name' => ['required', 'string', 'max:255'],
            'second_name' => ['nullable', 'string', 'max:255'],
            'third_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[+\d\s\-().]+$/'],
            'gender' => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'displacement_place' => ['nullable', 'string', 'max:255'],
            'housing_address' => ['nullable', 'string', 'max:255'],
            'origin_gov_id' => ['nullable', 'integer'],
            'origin_gov_name' => ['nullable', 'string', 'max:255'],
            'origin_reg_id' => ['nullable', 'integer'],
            'origin_reg_name' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'is_sgaza_matched' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(['approved', 'not-approved'])],
            'area_id' => ['required', 'exists:areas,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'health_status' => ['nullable', Rule::in(config('massar.health_statuses'))],
            'damage_type' => ['nullable', Rule::in(config('massar.damage_types'))],
            'family_members' => ['nullable', 'array'],
            'family_members.*.id_number' => ['nullable', 'digits:9'],
            'family_members.*.first_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.second_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.third_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.last_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.mother_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.relationship' => ['required_with:family_members.*.first_name,family_members.*.id_number', Rule::in(config('massar.family_relationships'))],
            'family_members.*.gender' => ['nullable', 'string', 'max:50'],
            'family_members.*.date_of_birth' => ['nullable', 'date'],
            'family_members.*.marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'family_members.*.health_status' => ['nullable', Rule::in(config('massar.health_statuses'))],
            'family_members.*.damage_type' => ['nullable', Rule::in(config('massar.damage_types'))],
            'family_members.*.housing_address' => ['nullable', 'string', 'max:255'],
            'family_members.*.origin_gov_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.origin_reg_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.is_sgaza_matched' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'رقم الهاتف يحتوي على أحرف غير مسموحة.',
        ];
    }
}
