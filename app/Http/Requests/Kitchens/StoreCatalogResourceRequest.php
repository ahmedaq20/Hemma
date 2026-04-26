<?php

namespace App\Http\Requests\Kitchens;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCatalogResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(config('massar.kitchen_resource_types', ['food', 'tools', 'fuel', 'other']))],
            'unit' => ['required', 'string', 'max:50'],
        ];
    }
}

