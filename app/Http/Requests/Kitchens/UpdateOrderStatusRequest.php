<?php

namespace App\Http\Requests\Kitchens;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(config('massar.order_statuses', ['pending', 'approved', 'delivered']))],
        ];
    }
}

