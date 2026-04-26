<?php

namespace App\Http\Requests\Relief;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $personId = $this->route('person')?->id ?? $this->route('person');

        return [
            'id_number' => ['required', 'digits:9', Rule::unique('people', 'id_number')->ignore($personId)],
            'first_name' => ['required', 'string', 'max:255'],
            'second_name' => ['nullable', 'string', 'max:255'],
            'third_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[+\d\s\-().]+$/'],
            'gender' => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'displacement_place' => ['nullable', 'string', 'max:255'],
            'housing_address' => ['nullable', 'string', 'max:255'],
            'origin_gov_id' => ['nullable', 'integer'],
            'origin_gov_name' => ['nullable', 'string', 'max:255'],
            'origin_reg_id' => ['nullable', 'integer'],
            'origin_reg_name' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'is_sgaza_matched' => ['nullable', 'boolean'],
            'status' => ['nullable', Rule::in(['approved', 'not-approved'])],
            'area_id' => ['required', 'exists:areas,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'health_status' => ['nullable', Rule::in(config('massar.health_statuses'))],
            'damage_type' => ['nullable', Rule::in(config('massar.damage_types'))],
            'family_members' => ['nullable', 'array'],
            'family_members.*.id_number' => ['nullable', 'digits:9'],
            'family_members.*.first_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.second_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.third_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.last_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.mother_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.relationship' => ['required_with:family_members.*.first_name,family_members.*.id_number', Rule::in(config('massar.family_relationships'))],
            'family_members.*.gender' => ['nullable', 'string', 'max:50'],
            'family_members.*.date_of_birth' => ['nullable', 'date'],
            'family_members.*.marital_status' => ['nullable', Rule::in(config('massar.marital_statuses'))],
            'family_members.*.health_status' => ['nullable', Rule::in(config('massar.health_statuses'))],
            'family_members.*.damage_type' => ['nullable', Rule::in(config('massar.damage_types'))],
            'family_members.*.housing_address' => ['nullable', 'string', 'max:255'],
            'family_members.*.origin_gov_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.origin_reg_name' => ['nullable', 'string', 'max:255'],
            'family_members.*.is_sgaza_matched' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_number.required' => 'رقم هوية المستفيد مطلوب.',
            'id_number.digits' => 'رقم هوية المستفيد يجب أن يتكون من 9 أرقام.',
            'id_number.unique' => 'رقم هوية المستفيد موجود مسبقاً.',
            'first_name.required' => 'الاسم الأول مطلوب.',
            'last_name.required' => 'اسم العائلة مطلوب.',
            'phone.regex' => 'رقم الهاتف يحتوي على أحرف غير مسموحة.',
            'area_id.required' => 'يرجى اختيار المنطقة الحالية.',
            'area_id.exists' => 'المنطقة المحددة غير موجودة.',
            'zone_id.required' => 'يرجى اختيار الحي الحالي.',
            'zone_id.exists' => 'الحي المحدد غير موجود.',
            'family_members.*.id_number.digits' => 'رقم هوية فرد العائلة يجب أن يتكون من 9 أرقام.',
            'family_members.*.relationship.required_with' => 'صلة القرابة مطلوبة عند إدخال بيانات فرد العائلة.',
            'family_members.*.relationship.in' => 'صلة القرابة المحددة غير صحيحة.',
            'family_members.*.is_sgaza_matched.boolean' => 'قيمة مطابقة فرد العائلة مع السجل المدني غير صحيحة.',
            'required' => 'حقل :attribute مطلوب.',
            'required_with' => 'حقل :attribute مطلوب عند إدخال بيانات مرتبطة به.',
            'digits' => 'حقل :attribute يجب أن يتكون من :digits أرقام.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
            'max' => 'حقل :attribute تجاوز الحد المسموح.',
            'date' => 'حقل :attribute يجب أن يكون تاريخاً صالحاً.',
            'exists' => 'القيمة المحددة في :attribute غير موجودة.',
            'in' => 'القيمة المحددة في :attribute غير صحيحة.',
            'array' => 'حقل :attribute يجب أن يكون قائمة بيانات.',
            'boolean' => 'قيمة :attribute غير صحيحة.',
            'regex' => 'حقل :attribute يحتوي على صيغة غير صحيحة.',
        ];
    }

    public function attributes(): array
    {
        return $this->arabicAttributes();
    }

    protected function prepareForValidation(): void
    {
        $this->merge($this->normalizedBooleanPayload());
    }

    private function normalizedBooleanPayload(): array
    {
        $data = $this->all();
        $data['is_sgaza_matched'] = $this->toBooleanValue($data['is_sgaza_matched'] ?? 0);

        foreach (($data['family_members'] ?? []) as $index => $member) {
            $data['family_members'][$index]['is_sgaza_matched'] = $this->toBooleanValue($member['is_sgaza_matched'] ?? 0);
        }

        return $data;
    }

    private function toBooleanValue(mixed $value): int
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }

        $value = strtolower(trim((string) $value));

        return in_array($value, ['1', 'true', 'yes', 'on', 'matched', 'مطابق'], true) ? 1 : 0;
    }

    private function arabicAttributes(): array
    {
        return [
            'id_number' => 'رقم هوية المستفيد',
            'first_name' => 'الاسم الأول',
            'second_name' => 'الاسم الثاني',
            'third_name' => 'الاسم الثالث',
            'last_name' => 'اسم العائلة',
            'mother_name' => 'اسم الأم',
            'phone' => 'رقم الهاتف',
            'gender' => 'الجنس',
            'marital_status' => 'الحالة الاجتماعية',
            'displacement_place' => 'مكان النزوح',
            'housing_address' => 'عنوان السكن',
            'origin_gov_id' => 'معرف المحافظة الأصلية',
            'origin_gov_name' => 'المحافظة الأصلية',
            'origin_reg_id' => 'معرف المنطقة الأصلية',
            'origin_reg_name' => 'المنطقة الأصلية',
            'date_of_birth' => 'تاريخ الميلاد',
            'is_sgaza_matched' => 'مطابقة المستفيد مع السجل المدني',
            'status' => 'حالة الاعتماد',
            'area_id' => 'المنطقة الحالية',
            'zone_id' => 'الحي الحالي',
            'health_status' => 'الوضع الصحي',
            'damage_type' => 'نوع الضرر',
            'family_members' => 'أفراد العائلة',
            'family_members.*.id_number' => 'رقم هوية فرد العائلة',
            'family_members.*.first_name' => 'الاسم الأول لفرد العائلة',
            'family_members.*.second_name' => 'الاسم الثاني لفرد العائلة',
            'family_members.*.third_name' => 'الاسم الثالث لفرد العائلة',
            'family_members.*.last_name' => 'اسم عائلة فرد العائلة',
            'family_members.*.mother_name' => 'اسم أم فرد العائلة',
            'family_members.*.relationship' => 'صلة القرابة',
            'family_members.*.gender' => 'جنس فرد العائلة',
            'family_members.*.date_of_birth' => 'تاريخ ميلاد فرد العائلة',
            'family_members.*.marital_status' => 'الحالة الاجتماعية لفرد العائلة',
            'family_members.*.health_status' => 'الوضع الصحي لفرد العائلة',
            'family_members.*.damage_type' => 'نوع الضرر لفرد العائلة',
            'family_members.*.housing_address' => 'عنوان سكن فرد العائلة',
            'family_members.*.origin_gov_name' => 'محافظة فرد العائلة الأصلية',
            'family_members.*.origin_reg_name' => 'منطقة فرد العائلة الأصلية',
            'family_members.*.is_sgaza_matched' => 'مطابقة فرد العائلة مع السجل المدني',
        ];
    }
}
