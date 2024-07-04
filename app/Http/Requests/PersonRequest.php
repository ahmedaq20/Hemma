<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'id_number' => 'required|numeric',
//			'f_name' => 'required|string',
//			's_name' => 'required|string',
//			'g_name' => 'required|string',
//			'l_name' => 'required|string',
//			'wife_id_number' => 'string',
			'family_number' => 'required',
//			'address' => 'string',
			'phone' => 'numeric',
			'area_id' => 'required|exists:areas,id',
//			'class' => 'string',
//			'status' => 'required',
        ];
    }
}
