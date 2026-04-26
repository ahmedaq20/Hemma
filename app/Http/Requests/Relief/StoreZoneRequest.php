<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreZoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $zoneId = $this->route('zone')?->id ?? $this->route('zone');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('zones', 'name')->ignore($zoneId)],
            'area_id' => ['required', 'exists:areas,id'],
        ];
    }
}
