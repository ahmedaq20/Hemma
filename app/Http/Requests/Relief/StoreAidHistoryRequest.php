<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;

class StoreAidHistoryRequest extends FormRequest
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
            'aid_type' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'delivered_at' => ['required', 'date'],
        ];
    }
}
