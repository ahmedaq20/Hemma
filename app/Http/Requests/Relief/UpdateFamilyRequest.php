<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFamilyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $familyId = $this->route('family')?->id ?? $this->route('family');

        return [
            'family_number' => ['required', 'string', 'max:50', Rule::unique('families', 'family_number')->ignore($familyId)],
            'head_person_id' => ['required', 'exists:people,id'],
            'members' => ['nullable', 'array'],
            'members.*.id_number' => ['nullable', 'string', 'max:50'],
            'members.*.first_name' => ['required_with:members.*.relation,members.*.id_number', 'nullable', 'string', 'max:255'],
            'members.*.second_name' => ['nullable', 'string', 'max:255'],
            'members.*.third_name' => ['nullable', 'string', 'max:255'],
            'members.*.last_name' => ['nullable', 'string', 'max:255'],
            'members.*.relation' => ['required_with:members.*.first_name,members.*.id_number', 'string', 'max:100'],
        ];
    }
}
