<?php
//
//return [
//
//    /*
//    |--------------------------------------------------------------------------
//    | Validation Language Lines
//    |--------------------------------------------------------------------------
//    |
//    | The following language lines contain the default error messages used by
//    | the validator class. Some of these rules have multiple versions such
//    | as the size rules. Feel free to tweak each of these messages here.
//    |
//    */
//
//    'accepted' => 'The :attribute field must be accepted.',
//    'accepted_if' => 'The :attribute field must be accepted when :other is :value.',
//    'active_url' => 'The :attribute field must be a valid URL.',
//    'after' => 'The :attribute field must be a date after :date.',
//    'after_or_equal' => 'The :attribute field must be a date after or equal to :date.',
//    'alpha' => 'The :attribute field must only contain letters.',
//    'alpha_dash' => 'The :attribute field must only contain letters, numbers, dashes, and underscores.',
//    'alpha_num' => 'The :attribute field must only contain letters and numbers.',
//    'array' => 'The :attribute field must be an array.',
//    'ascii' => 'The :attribute field must only contain single-byte alphanumeric characters and symbols.',
//    'before' => 'The :attribute field must be a date before :date.',
//    'before_or_equal' => 'The :attribute field must be a date before or equal to :date.',
//    'between' => [
//        'array' => 'The :attribute field must have between :min and :max items.',
//        'file' => 'The :attribute field must be between :min and :max kilobytes.',
//        'numeric' => 'The :attribute field must be between :min and :max.',
//        'string' => 'The :attribute field must be between :min and :max characters.',
//    ],
//    'boolean' => 'The :attribute field must be true or false.',
//    'can' => 'The :attribute field contains an unauthorized value.',
//    'confirmed' => 'The :attribute field confirmation does not match.',
//    'contains' => 'The :attribute field is missing a required value.',
//    'current_password' => 'The password is incorrect.',
//    'date' => 'The :attribute field must be a valid date.',
//    'date_equals' => 'The :attribute field must be a date equal to :date.',
//    'date_format' => 'The :attribute field must match the format :format.',
//    'decimal' => 'The :attribute field must have :decimal decimal places.',
//    'declined' => 'The :attribute field must be declined.',
//    'declined_if' => 'The :attribute field must be declined when :other is :value.',
//    'different' => 'The :attribute field and :other must be different.',
//    'digits' => 'The :attribute field must be :digits digits.',
//    'digits_between' => 'The :attribute field must be between :min and :max digits.',
//    'dimensions' => 'The :attribute field has invalid image dimensions.',
//    'distinct' => 'The :attribute field has a duplicate value.',
//    'doesnt_end_with' => 'The :attribute field must not end with one of the following: :values.',
//    'doesnt_start_with' => 'The :attribute field must not start with one of the following: :values.',
//    'email' => 'The :attribute field must be a valid email address.',
//    'ends_with' => 'The :attribute field must end with one of the following: :values.',
//    'enum' => 'The selected :attribute is invalid.',
//    'exists' => 'The selected :attribute is invalid.',
//    'extensions' => 'The :attribute field must have one of the following extensions: :values.',
//    'file' => 'The :attribute field must be a file.',
//    'filled' => 'The :attribute field must have a value.',
//    'gt' => [
//        'array' => 'The :attribute field must have more than :value items.',
//        'file' => 'The :attribute field must be greater than :value kilobytes.',
//        'numeric' => 'The :attribute field must be greater than :value.',
//        'string' => 'The :attribute field must be greater than :value characters.',
//    ],
//    'gte' => [
//        'array' => 'The :attribute field must have :value items or more.',
//        'file' => 'The :attribute field must be greater than or equal to :value kilobytes.',
//        'numeric' => 'The :attribute field must be greater than or equal to :value.',
//        'string' => 'The :attribute field must be greater than or equal to :value characters.',
//    ],
//    'hex_color' => 'The :attribute field must be a valid hexadecimal color.',
//    'image' => 'The :attribute field must be an image.',
//    'in' => 'The selected :attribute is invalid.',
//    'in_array' => 'The :attribute field must exist in :other.',
//    'integer' => 'The :attribute field must be an integer.',
//    'ip' => 'The :attribute field must be a valid IP address.',
//    'ipv4' => 'The :attribute field must be a valid IPv4 address.',
//    'ipv6' => 'The :attribute field must be a valid IPv6 address.',
//    'json' => 'The :attribute field must be a valid JSON string.',
//    'list' => 'The :attribute field must be a list.',
//    'lowercase' => 'The :attribute field must be lowercase.',
//    'lt' => [
//        'array' => 'The :attribute field must have less than :value items.',
//        'file' => 'The :attribute field must be less than :value kilobytes.',
//        'numeric' => 'The :attribute field must be less than :value.',
//        'string' => 'The :attribute field must be less than :value characters.',
//    ],
//    'lte' => [
//        'array' => 'The :attribute field must not have more than :value items.',
//        'file' => 'The :attribute field must be less than or equal to :value kilobytes.',
//        'numeric' => 'The :attribute field must be less than or equal to :value.',
//        'string' => 'The :attribute field must be less than or equal to :value characters.',
//    ],
//    'mac_address' => 'The :attribute field must be a valid MAC address.',
//    'max' => [
//        'array' => 'The :attribute field must not have more than :max items.',
//        'file' => 'The :attribute field must not be greater than :max kilobytes.',
//        'numeric' => 'The :attribute field must not be greater than :max.',
//        'string' => 'The :attribute field must not be greater than :max characters.',
//    ],
//    'max_digits' => 'The :attribute field must not have more than :max digits.',
//    'mimes' => 'The :attribute field must be a file of type: :values.',
//    'mimetypes' => 'The :attribute field must be a file of type: :values.',
//    'min' => [
//        'array' => 'The :attribute field must have at least :min items.',
//        'file' => 'The :attribute field must be at least :min kilobytes.',
//        'numeric' => 'The :attribute field must be at least :min.',
//        'string' => 'The :attribute field must be at least :min characters.',
//    ],
//    'min_digits' => 'The :attribute field must have at least :min digits.',
//    'missing' => 'The :attribute field must be missing.',
//    'missing_if' => 'The :attribute field must be missing when :other is :value.',
//    'missing_unless' => 'The :attribute field must be missing unless :other is :value.',
//    'missing_with' => 'The :attribute field must be missing when :values is present.',
//    'missing_with_all' => 'The :attribute field must be missing when :values are present.',
//    'multiple_of' => 'The :attribute field must be a multiple of :value.',
//    'not_in' => 'The selected :attribute is invalid.',
//    'not_regex' => 'The :attribute field format is invalid.',
//    'numeric' => 'The :attribute field must be a number.',
//    'password' => [
//        'letters' => 'The :attribute field must contain at least one letter.',
//        'mixed' => 'The :attribute field must contain at least one uppercase and one lowercase letter.',
//        'numbers' => 'The :attribute field must contain at least one number.',
//        'symbols' => 'The :attribute field must contain at least one symbol.',
//        'uncompromised' => 'The given :attribute has appeared in a data leak. Please choose a different :attribute.',
//    ],
//    'present' => 'The :attribute field must be present.',
//    'present_if' => 'The :attribute field must be present when :other is :value.',
//    'present_unless' => 'The :attribute field must be present unless :other is :value.',
//    'present_with' => 'The :attribute field must be present when :values is present.',
//    'present_with_all' => 'The :attribute field must be present when :values are present.',
//    'prohibited' => 'The :attribute field is prohibited.',
//    'prohibited_if' => 'The :attribute field is prohibited when :other is :value.',
//    'prohibited_unless' => 'The :attribute field is prohibited unless :other is in :values.',
//    'prohibits' => 'The :attribute field prohibits :other from being present.',
//    'regex' => 'The :attribute field format is invalid.',
//    'required' => 'The :attribute field is required.',
//    'required_array_keys' => 'The :attribute field must contain entries for: :values.',
//    'required_if' => 'The :attribute field is required when :other is :value.',
//    'required_if_accepted' => 'The :attribute field is required when :other is accepted.',
//    'required_if_declined' => 'The :attribute field is required when :other is declined.',
//    'required_unless' => 'The :attribute field is required unless :other is in :values.',
//    'required_with' => 'The :attribute field is required when :values is present.',
//    'required_with_all' => 'The :attribute field is required when :values are present.',
//    'required_without' => 'The :attribute field is required when :values is not present.',
//    'required_without_all' => 'The :attribute field is required when none of :values are present.',
//    'same' => 'The :attribute field must match :other.',
//    'size' => [
//        'array' => 'The :attribute field must contain :size items.',
//        'file' => 'The :attribute field must be :size kilobytes.',
//        'numeric' => 'The :attribute field must be :size.',
//        'string' => 'The :attribute field must be :size characters.',
//    ],
//    'starts_with' => 'The :attribute field must start with one of the following: :values.',
//    'string' => 'The :attribute field must be a string.',
//    'timezone' => 'The :attribute field must be a valid timezone.',
//    'unique' => 'The :attribute has already been taken.',
//    'uploaded' => 'The :attribute failed to upload.',
//    'uppercase' => 'The :attribute field must be uppercase.',
//    'url' => 'The :attribute field must be a valid URL.',
//    'ulid' => 'The :attribute field must be a valid ULID.',
//    'uuid' => 'The :attribute field must be a valid UUID.',
//
//    /*
//    |--------------------------------------------------------------------------
//    | Custom Validation Language Lines
//    |--------------------------------------------------------------------------
//    |
//    | Here you may specify custom validation messages for attributes using the
//    | convention "attribute.rule" to name the lines. This makes it quick to
//    | specify a specific custom language line for a given attribute rule.
//    |
//    */
//
//    'custom' => [
//        'attribute-name' => [
//            'rule-name' => 'custom-message',
//        ],
//    ],
//
//    /*
//    |--------------------------------------------------------------------------
//    | Custom Validation Attributes
//    |--------------------------------------------------------------------------
//    |
//    | The following language lines are used to swap our attribute placeholder
//    | with something more reader friendly such as "E-Mail Address" instead
//    | of "email". This simply helps us make our message more expressive.
//    |
//    */
//
//    'attributes' => [],
//
//];


return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | الرسائل التالية تحتوي على رسائل الأخطاء الافتراضية التي تستخدمها
    | الفئة Validator. بعض هذه القواعد لها إصدارات متعددة مثل قواعد الحجم.
    | لا تتردد في تعديل كل من هذه الرسائل هنا.
    |
    */

    'accepted' => 'يجب قبول الحقل :attribute.',
    'accepted_if' => 'يجب قبول الحقل :attribute عندما يكون :other هو :value.',
    'active_url' => 'الحقل :attribute يجب أن يكون رابطاً صالحاً.',
    'after' => 'يجب أن يكون الحقل :attribute تاريخاً بعد :date.',
    'after_or_equal' => 'يجب أن يكون الحقل :attribute تاريخاً بعد أو يساوي :date.',
    'alpha' => 'يجب أن يحتوي الحقل :attribute على حروف فقط.',
    'alpha_dash' => 'يجب أن يحتوي الحقل :attribute على حروف وأرقام وشرطات فقط.',
    'alpha_num' => 'يجب أن يحتوي الحقل :attribute على حروف وأرقام فقط.',
    'array' => 'يجب أن يكون الحقل :attribute مصفوفة.',
    'ascii' => 'يجب أن يحتوي الحقل :attribute على أحرف ورموز أحادية البايت فقط.',
    'before' => 'يجب أن يكون الحقل :attribute تاريخاً قبل :date.',
    'before_or_equal' => 'يجب أن يكون الحقل :attribute تاريخاً قبل أو يساوي :date.',
    'between' => [
        'array' => 'يجب أن يحتوي الحقل :attribute على عدد عناصر بين :min و :max.',
        'file' => 'يجب أن يكون حجم الحقل :attribute بين :min و :max كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة الحقل :attribute بين :min و :max.',
        'string' => 'يجب أن يكون طول النص :attribute بين :min و :max حرفاً.',
    ],
    'boolean' => 'يجب أن تكون قيمة الحقل :attribute صحيحة أو خاطئة.',
    'can' => 'الحقل :attribute يحتوي على قيمة غير مصرح بها.',
    'confirmed' => 'تأكيد الحقل :attribute غير متطابق.',
    'contains' => 'الحقل :attribute يفتقد إلى قيمة مطلوبة.',
    'current_password' => 'كلمة المرور غير صحيحة.',
    'date' => 'الحقل :attribute يجب أن يكون تاريخاً صالحاً.',
    'date_equals' => 'الحقل :attribute يجب أن يكون تاريخاً مساوياً لـ :date.',
    'date_format' => 'الحقل :attribute لا يتطابق مع الصيغة :format.',
    'decimal' => 'يجب أن يحتوي الحقل :attribute على :decimal أرقام عشرية.',
    'declined' => 'يجب رفض الحقل :attribute.',
    'declined_if' => 'يجب رفض الحقل :attribute عندما يكون :other هو :value.',
    'different' => 'يجب أن يكون الحقل :attribute مختلفاً عن :other.',
    'digits' => 'يجب أن يحتوي الحقل :attribute على :digits أرقام.',
    'digits_between' => 'يجب أن يحتوي الحقل :attribute بين :min و :max أرقام.',
    'dimensions' => 'الحقل :attribute يحتوي على أبعاد صورة غير صالحة.',
    'distinct' => 'الحقل :attribute يحتوي على قيمة مكررة.',
    'doesnt_end_with' => 'يجب أن لا ينتهي الحقل :attribute بأحد القيم التالية: :values.',
    'doesnt_start_with' => 'يجب أن لا يبدأ الحقل :attribute بأحد القيم التالية: :values.',
    'email' => 'الحقل :attribute يجب أن يكون بريد إلكتروني صالح.',
    'ends_with' => 'يجب أن ينتهي الحقل :attribute بأحد القيم التالية: :values.',
    'enum' => 'الحقل :attribute المحدد غير صالح.',
    'exists' => 'الحقل :attribute المحدد غير صالح.',
    'extensions' => 'يجب أن يكون الحقل :attribute ملفاً بإحدى الامتدادات التالية: :values.',
    'file' => 'يجب أن يكون الحقل :attribute ملفاً.',
    'filled' => 'يجب أن يحتوي الحقل :attribute على قيمة.',
    'gt' => [
        'array' => 'يجب أن يحتوي الحقل :attribute على أكثر من :value عنصر.',
        'file' => 'يجب أن يكون حجم الحقل :attribute أكبر من :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة الحقل :attribute أكبر من :value.',
        'string' => 'يجب أن يكون طول النص :attribute أكبر من :value حرفاً.',
    ],
    'gte' => [
        'array' => 'يجب أن يحتوي الحقل :attribute على :value عنصر أو أكثر.',
        'file' => 'يجب أن يكون حجم الحقل :attribute أكبر من أو يساوي :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة الحقل :attribute أكبر من أو تساوي :value.',
        'string' => 'يجب أن يكون طول النص :attribute أكبر من أو يساوي :value حرفاً.',
    ],
    'hex_color' => 'يجب أن يكون الحقل :attribute لوناً سداسياً صالحاً.',
    'image' => 'يجب أن يكون الحقل :attribute صورة.',
    'in' => 'الحقل :attribute غير صالح.',
    'in_array' => 'الحقل :attribute غير موجود في :other.',
    'integer' => 'يجب أن يكون الحقل :attribute عدداً صحيحاً.',
    'ip' => 'يجب أن يكون الحقل :attribute عنوان IP صالحاً.',
    'ipv4' => 'يجب أن يكون الحقل :attribute عنوان IPv4 صالحاً.',
    'ipv6' => 'يجب أن يكون الحقل :attribute عنوان IPv6 صالحاً.',
    'json' => 'يجب أن يكون الحقل :attribute نص JSON صالحاً.',
    'lowercase' => 'يجب أن يكون الحقل :attribute بحروف صغيرة.',
    'lt' => [
        'array' => 'يجب أن يحتوي الحقل :attribute على أقل من :value عنصر.',
        'file' => 'يجب أن يكون حجم الحقل :attribute أقل من :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة الحقل :attribute أقل من :value.',
        'string' => 'يجب أن يكون طول النص :attribute أقل من :value حرفاً.',
    ],
    'lte' => [
        'array' => 'يجب أن لا يحتوي الحقل :attribute على أكثر من :value عنصر.',
        'file' => 'يجب أن يكون حجم الحقل :attribute أقل من أو يساوي :value كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة الحقل :attribute أقل من أو تساوي :value.',
        'string' => 'يجب أن يكون طول النص :attribute أقل من أو يساوي :value حرفاً.',
    ],
    'mac_address' => 'يجب أن يكون الحقل :attribute عنوان MAC صالحاً.',
    'max' => [
        'array' => 'يجب أن لا يحتوي الحقل :attribute على أكثر من :max عنصر.',
        'file' => 'يجب أن لا يتجاوز حجم الحقل :attribute :max كيلوبايت.',
        'numeric' => 'يجب أن لا تكون قيمة الحقل :attribute أكبر من :max.',
        'string' => 'يجب أن لا يتجاوز طول النص :attribute :max حرفاً.',
    ],
    'max_digits' => 'يجب أن لا يحتوي الحقل :attribute على أكثر من :max رقم.',
    'mimes' => 'يجب أن يكون الحقل :attribute ملفاً من نوع: :values.',
    'mimetypes' => 'يجب أن يكون الحقل :attribute ملفاً من نوع: :values.',
    'min' => [
        'array' => 'يجب أن يحتوي الحقل :attribute على :min عنصر على الأقل.',
        'file' => 'يجب أن يكون حجم الحقل :attribute على الأقل :min كيلوبايت.',
        'numeric' => 'يجب أن تكون قيمة الحقل :attribute على الأقل :min.',
        'string' => 'يجب أن يكون طول النص :attribute على الأقل :min حرفاً.',
    ],
    'min_digits' => 'يجب أن يحتوي الحقل :attribute على الأقل :min رقم.',
    'missing' => 'يجب أن يكون الحقل :attribute مفقوداً.',
    'not_in' => 'الحقل :attribute المحدد غير صالح.',
    'unique' => 'الحقل :attribute مستخدم بالفعل.',
    'url' => 'يجب أن يكون الحقل :attribute رابطاً صالحاً.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [],

];
