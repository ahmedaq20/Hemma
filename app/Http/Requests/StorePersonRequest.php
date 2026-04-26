<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePersonRequest extends FormRequest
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
            'id_number' => 'required|numeric|unique:people,id_number',
            'family_number' => 'required|numeric',
            'number_of_children_0_2' => 'required|numeric',
            'number_of_children_2_6' => 'required|numeric',
            'number_of_children_6_18' => 'required|numeric',
            'older_number' => 'required|numeric',
            'social_status' => 'required|in:married,unmarried,divorced,widow',
            'health_status' => 'required',
            'phone' => 'required|numeric|unique:people,phone',
            'phone2' => 'nullable|numeric',
            'area_id' => 'required|exists:areas,id',
            'wife_id_number' => 'nullable|string',
            'wife_id_number2' => 'nullable|string',
            'wife_id_number3' => 'nullable|string',
            'wife_id_number4' => 'nullable|string',
            'male_number' => 'required|numeric',
            'female_number' => 'required|numeric',
            'zone' => 'required|integer|min:1|max:8',
            'damage_type' => 'required|in:partial,total',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_number.required' => 'رقم الهوية مطلوب',
            'id_number.unique' => 'رقم الهوية مسجل مسبقاً',
            'id_number.numeric' => 'رقم الهوية يجب أن يكون رقماً',
            'family_number.required' => 'عدد أفراد الأسرة مطلوب',
            'family_number.numeric' => 'عدد أفراد الأسرة يجب أن يكون رقماً',
            'number_of_children_0_2.required' => 'عدد الأطفال (0-2) مطلوب',
            'number_of_children_2_6.required' => 'عدد الأطفال (2-6) مطلوب',
            'number_of_children_6_18.required' => 'عدد الأطفال (6-18) مطلوب',
            'older_number.required' => 'عدد كبار السن مطلوب',
            'social_status.required' => 'الحالة الاجتماعية مطلوبة',
            'social_status.in' => 'الحالة الاجتماعية غير صحيحة',
            'health_status.required' => 'الحالة الصحية مطلوبة',
            'phone.required' => 'رقم الجوال مطلوب',
            'phone.unique' => 'رقم الجوال مسجل مسبقاً',
            'phone.numeric' => 'رقم الجوال يجب أن يكون رقماً',
            'area_id.required' => 'المنطقة مطلوبة',
            'area_id.exists' => 'المنطقة المختارة غير صحيحة',
            'male_number.required' => 'عدد الذكور مطلوب',
            'female_number.required' => 'عدد الإناث مطلوب',
            'zone.required' => 'المربع مطلوب',
            'zone.integer' => 'المربع يجب أن يكون رقماً',
            'damage_type.required' => 'نوع الضرر مطلوب',
            'damage_type.in' => 'نوع الضرر يجب أن يكون كلي أو جزئي',
        ];
    }
}
