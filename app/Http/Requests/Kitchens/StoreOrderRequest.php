<?php

namespace App\Http\Requests\Kitchens;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kitchen_id' => ['required', 'exists:kitchens,id'],
            'status' => ['nullable', Rule::in(['pending', 'approved'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.resource_id' => ['required', 'integer', 'exists:resources,id', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
