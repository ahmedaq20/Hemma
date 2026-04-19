<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateProjectRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cycle_id' => 'required|exists:cycles,id',
            'beneficiaries_number' => 'required|numeric|min:1',
            'beneficiaries_number_for_area' => 'required|array',
            'beneficiaries_number_for_area.*' => 'required|numeric|min:0',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $totalBeneficiaries = $this->input('beneficiaries_number');
            $areaBeneficiaries = $this->input('beneficiaries_number_for_area', []);
            $sum = array_sum($areaBeneficiaries);

            if ($sum > $totalBeneficiaries) {
                $validator->errors()->add(
                    'beneficiaries_number_for_area',
                    'يجب أن يكون مجموع المستفيدين في كافة المناطق أقل من أو يساوي إجمالي عدد المستفيدين.'
                );
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المشروع مطلوب',
            'name.string' => 'اسم المشروع يجب أن يكون نصاً',
            'name.max' => 'اسم المشروع يجب ألا يتجاوز 255 حرفاً',
            'description.string' => 'الوصف يجب أن يكون نصاً',
            'description.max' => 'الوصف يجب ألا يتجاوز 1000 حرفاً',
            'cycle_id.required' => 'الدورة مطلوبة',
            'cycle_id.exists' => 'الدورة المختارة غير صحيحة',
            'beneficiaries_number.required' => 'عدد المستفيدين مطلوب',
            'beneficiaries_number.numeric' => 'عدد المستفيدين يجب أن يكون رقماً',
            'beneficiaries_number.min' => 'عدد المستفيدين يجب أن يكون على الأقل 1',
            'beneficiaries_number_for_area.required' => 'توزيع المستفيدين على المناطق مطلوب',
            'beneficiaries_number_for_area.array' => 'توزيع المستفيدين يجب أن يكون مصفوفة',
            'beneficiaries_number_for_area.*.required' => 'عدد المستفيدين في المنطقة مطلوب',
            'beneficiaries_number_for_area.*.numeric' => 'عدد المستفيدين يجب أن يكون رقماً',
            'beneficiaries_number_for_area.*.min' => 'عدد المستفيدين لا يمكن أن يكون سالباً',
        ];
    }
}
