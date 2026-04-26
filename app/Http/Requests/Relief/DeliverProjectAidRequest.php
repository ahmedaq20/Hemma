<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;

class DeliverProjectAidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'person_id' => ['required', 'exists:people,id'],
            'project_id' => ['required', 'exists:projects,id'],
            'quantity' => ['nullable', 'numeric', 'min:0.01'],
        ];
    }
}
