<?php

namespace App\Http\Requests\Kitchens;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInventoryLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kitchen_id' => ['required', 'exists:kitchens,id'],
            'resource_id' => ['required', 'exists:resources,id'],
            'type' => ['required', Rule::in(config('massar.inventory_log_types', ['in', 'out']))],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}

