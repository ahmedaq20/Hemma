<?php

return [
    'health_statuses' => [
        'good',
        'open_heart',
        'kidney',
        'cancer',
        'disabled',
    ],
    'health_status_labels' => [
        'good' => 'جيد',
        'open_heart' => 'عملية قلب مفتوح',
        'kidney' => 'مرض كلى',
        'cancer' => 'سرطان',
        'disabled' => 'إعاقة',
    ],

    'damage_types' => [
        'total',
        'partial',
    ],
    'damage_type_labels' => [
        'total' => 'كلي',
        'partial' => 'جزئي',
    ],

    'marital_statuses' => [
        'married',
        'unmarried',
        'divorced',
        'widow',
    ],
    'marital_status_labels' => [
        'married' => 'متزوج/ة',
        'unmarried' => 'أعزب/عزباء',
        'divorced' => 'مطلق/ة',
        'widow' => 'أرمل/أرملة',
    ],

    'family_relationships' => [
        'wife',
        'son',
        'daughter',
        'mother',
        'father',
        'brother',
        'sister',
        'other',
    ],
    'family_relationship_labels' => [
        'wife' => 'زوجة',
        'son' => 'ابن',
        'daughter' => 'ابنة',
        'mother' => 'أم',
        'father' => 'أب',
        'brother' => 'أخ',
        'sister' => 'أخت',
        'other' => 'أخرى',
    ],
    'person_status_labels' => [
        'approved' => 'معتمد',
        'not-approved' => 'غير معتمد',
    ],
    'project_status_labels' => [
        'open' => 'مفتوح',
        'closed' => 'مغلق',
    ],
    'room_statuses' => [
        'open',
        'closed',
    ],
    'room_status_labels' => [
        'open' => 'مفتوح',
        'closed' => 'مغلق',
    ],
    'section_statuses' => [
        'active',
        'inactive',
    ],
    'section_status_labels' => [
        'active' => 'نشطة',
        'inactive' => 'غير نشطة',
    ],
    'school_statuses' => [
        'active',
        'inactive',
    ],
    'school_status_labels' => [
        'active' => 'نشطة',
        'inactive' => 'غير نشطة',
    ],
    'room_types' => [
        'kindergarten',
        'primary',
        'preparatory',
        'secondary',
    ],
    'room_type_labels' => [
        'kindergarten' => 'رياض أطفال',
        'primary' => 'ابتدائي',
        'preparatory' => 'إعدادي',
        'secondary' => 'ثانوي',
    ],
    'education_tracks' => [
        'scientific',
        'literary',
        'sharia',
        'industrial',
    ],
    'education_track_labels' => [
        'scientific' => 'علمي',
        'literary' => 'أدبي',
        'sharia' => 'شرعي',
        'industrial' => 'صناعي',
    ],
    'grade_levels' => [
        'kg1',
        'kg2',
        '1',
        '2',
        '3',
        '4',
        '5',
        '6',
        '7',
        '8',
        '9',
        '10',
        '11',
        '12',
    ],
    'grade_level_labels' => [
        'kg1' => 'بستان',
        'kg2' => 'تمهيدي',
        '1' => 'الصف الأول',
        '2' => 'الصف الثاني',
        '3' => 'الصف الثالث',
        '4' => 'الصف الرابع',
        '5' => 'الصف الخامس',
        '6' => 'الصف السادس',
        '7' => 'الصف السابع',
        '8' => 'الصف الثامن',
        '9' => 'الصف التاسع',
        '10' => 'الصف العاشر',
        '11' => 'الصف الحادي عشر',
        '12' => 'الصف الثاني عشر',
    ],
    'employee_scientific_degrees' => [
        'diploma',
        'bachelor',
        'master',
        'doctorate',
    ],
    'employee_scientific_degree_labels' => [
        'diploma' => 'دبلوم',
        'bachelor' => 'بكالوريوس',
        'master' => 'ماجستير',
        'doctorate' => 'دكتوراه',
    ],
    'attendance_statuses' => [
        'present',
        'absent',
        'excused',
    ],
    'attendance_status_labels' => [
        'present' => 'حاضر',
        'absent' => 'غائب',
        'excused' => 'غياب بعذر',
    ],
    'kitchen_resource_types' => [
        'food',
        'tools',
        'fuel',
        'other',
    ],
    'kitchen_resource_type_labels' => [
        'food' => 'مواد غذائية',
        'tools' => 'أدوات',
        'fuel' => 'وقود',
        'other' => 'أخرى',
    ],
    'inventory_log_types' => [
        'in',
        'out',
    ],
    'inventory_log_type_labels' => [
        'in' => 'إدخال',
        'out' => 'صرف',
    ],
    'order_statuses' => [
        'pending',
        'approved',
        'delivered',
    ],
    'order_status_labels' => [
        'pending' => 'قيد الانتظار',
        'approved' => 'معتمد',
        'delivered' => 'تم التسليم',
    ],

    'sgaza' => [
        'connection' => env('SGAZA_DB_CONNECTION', 'sgaza'),
        'tables' => [
            'people' => env('SGAZA_TABLE', 'sgaza'),
            'gov' => env('SGAZA_GOV_TABLE', 'gov'),
            'reg' => env('SGAZA_REG_TABLE', 'reg'),
        ],
        'cache_ttl_minutes' => env('SGAZA_CACHE_TTL', 60),
    ],

    'access' => [
        'roles' => [
            'super-admin' => [
                'label' => 'مدير النظام',
                'description' => 'صلاحية كاملة على جميع أقسام اللوحة والإعدادات والبيانات.',
            ],
            'relief-manager' => [
                'label' => 'مدير الإغاثة',
                'description' => 'يدير ملفات الإغاثة والمشاريع والتنسبات دون الدخول في إعدادات النظام العامة.',
            ],
            'field-officer' => [
                'label' => 'موظف ميداني',
                'description' => 'يتابع العمل الميداني ويؤكد تسليم المساعدات للمستفيدين.',
            ],
            'viewer' => [
                'label' => 'مستخدم للاطلاع',
                'description' => 'يمكنه الاطلاع على البيانات المصرح بها دون تعديلها.',
            ],
        ],
        'permissions' => [
            'manage-users' => [
                'label' => 'إدارة المستخدمين',
                'description' => 'إضافة وتعديل حسابات المستخدمين وربطهم بالمناطق والأدوار المناسبة.',
            ],
            'manage-roles' => [
                'label' => 'إدارة الأدوار',
                'description' => 'إنشاء وتعديل مجموعات الصلاحيات التي تُمنح للمستخدمين.',
            ],
            'manage-permissions' => [
                'label' => 'إدارة الصلاحيات',
                'description' => 'عرض وضبط الصلاحيات التفصيلية المتاحة داخل النظام.',
            ],
            'view-relief' => [
                'label' => 'عرض الإغاثة',
                'description' => 'الوصول إلى شاشات الإغاثة واستعراض المستفيدين والأسر والمشاريع.',
            ],
            'manage-relief' => [
                'label' => 'إدارة الإغاثة',
                'description' => 'إضافة وتعديل بيانات الإغاثة وتنفيذ التنسيب وإدارة المشاريع والسجلات.',
            ],
            'lookup-sgaza' => [
                'label' => 'فحص السجل المدني',
                'description' => 'جلب بيانات الهوية الأساسية من قاعدة السجل الخارجي عند الإدخال.',
            ],
            'deliver-project-aid' => [
                'label' => 'تسجيل تسليم المساعدة',
                'description' => 'تأكيد أن المستفيد استلم المساعدة أو الطرد المخصص له داخل المشروع.',
            ],
            'close-project' => [
                'label' => 'إغلاق المشروع',
                'description' => 'إغلاق المشروع يدويًا ومنع أي تنسيب أو تسليم إضافي عليه.',
            ],
            'view-messages' => [
                'label' => 'عرض المراسلات',
                'description' => 'الوصول إلى صندوق الرسائل وقراءة الرسائل المسموح بها.',
            ],
            'send-messages' => [
                'label' => 'إرسال رسائل',
                'description' => 'إنشاء رسائل جديدة وإرسالها إلى المستخدمين المسموح مراسلتهم.',
            ],
            'reply-messages' => [
                'label' => 'الرد على الرسائل',
                'description' => 'إرسال ردود مباشرة على الرسائل المستلمة أو الصادرة.',
            ],
            'delete-messages' => [
                'label' => 'حذف الرسائل',
                'description' => 'حذف الرسائل من قائمة المستخدم دون حذفها من بقية الأطراف.',
            ],
            'message-cross-area' => [
                'label' => 'مراسلة خارج المنطقة',
                'description' => 'السماح بإرسال رسائل لمستخدمين من مناطق إدارية مختلفة.',
            ],
            'view-education' => [
                'label' => 'عرض التعليم',
                'description' => 'الوصول إلى شاشات التعليم واستعراض المدارس والصفوف والطلاب والموظفين.',
            ],
            'manage-schools' => [
                'label' => 'إدارة المدارس',
                'description' => 'إضافة وتعديل وحذف المدارس وإعداداتها الأساسية.',
            ],
            'manage-rooms' => [
                'label' => 'إدارة الصفوف',
                'description' => 'إضافة وتعديل وحذف الصفوف داخل المدارس.',
            ],
            'manage-students' => [
                'label' => 'إدارة الطلاب',
                'description' => 'إضافة وتعديل وحذف سجلات الطلاب وتنسيبهم للمدارس والصفوف.',
            ],
            'manage-employees' => [
                'label' => 'إدارة الموظفين التعليميين',
                'description' => 'إضافة وتعديل وحذف الكادر الوظيفي في المدارس.',
            ],
            'view-education-reports' => [
                'label' => 'عرض تقارير التعليم',
                'description' => 'الوصول إلى تقارير الحضور والنقل والكثافة مع التصدير والطباعة.',
            ],
            'view-kitchens' => [
                'label' => 'عرض المطابخ',
                'description' => 'الوصول إلى شاشات المطابخ واستعراض الطلبات والمخزون.',
            ],
            'manage-kitchens' => [
                'label' => 'إدارة المطابخ',
                'description' => 'إضافة وتعديل وحذف المطابخ وربط المسؤولين بها.',
            ],
            'manage-kitchen-resources' => [
                'label' => 'إدارة مواد المخزون',
                'description' => 'تعريف المواد والوحدات المستخدمة في المطبخ.',
            ],
            'manage-kitchen-inventory' => [
                'label' => 'إدارة حركات المخزون',
                'description' => 'تسجيل إدخال/صرف المواد ومتابعة الأرصدة.',
            ],
            'manage-kitchen-orders' => [
                'label' => 'إدارة طلبات المطابخ',
                'description' => 'إنشاء الطلبات وتحديث حالتها وتسليمها مع خصم المواد.',
            ],
            'view-kitchens-reports' => [
                'label' => 'عرض تقارير المطابخ',
                'description' => 'الوصول إلى تقارير المخزون والاستهلاك والطلبات مع التصدير والطباعة.',
            ],
            'view-reports-center' => [
                'label' => 'عرض مركز التقارير الموحد',
                'description' => 'الوصول إلى لوحة التقارير الجامعة للإغاثة والتعليم والمطابخ والمراسلات.',
            ],
            'view-activity-logs' => [
                'label' => 'عرض سجل العمليات',
                'description' => 'الوصول إلى سجل تدقيق العمليات الحساسة وتفاصيلها الكاملة.',
            ],
        ],
    ],
];
