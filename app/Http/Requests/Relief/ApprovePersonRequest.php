<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;

class ApprovePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'approved' => ['required', 'boolean'],
        ];
    }
}
