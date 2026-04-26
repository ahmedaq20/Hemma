<?php

namespace App\Http\Requests\Kitchens;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockThresholdRequest extends FormRequest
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
            'minimum_quantity' => ['required', 'numeric', 'min:0'],
        ];
    }
}
