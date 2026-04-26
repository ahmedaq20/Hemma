<?php

namespace App\Http\Requests\Kitchens;

use Illuminate\Foundation\Http\FormRequest;

class StoreKitchenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:kitchens,name'],
            'chef_id' => ['nullable', 'exists:users,id'],
        ];
    }
}

