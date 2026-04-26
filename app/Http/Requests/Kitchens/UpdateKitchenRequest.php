<?php

namespace App\Http\Requests\Kitchens;

use App\Models\Kitchen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKitchenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Kitchen|null $kitchen */
        $kitchen = $this->route('kitchen');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('kitchens', 'name')->ignore($kitchen?->id)],
            'chef_id' => ['nullable', 'exists:users,id'],
        ];
    }
}

