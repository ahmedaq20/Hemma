<?php

// config/sidebar.php
return [
    [
        'label' => 'لوحة التحكم',
        'route' => 'dashboard.old',
        'icon' => 'ti-smart-home',
        'permission' => '',
        'children' => [],
    ],
    [
        'label' => 'الداعمين',
        'route' => 'partners.index',
        'icon' => 'ti-heart-handshake',
        'permission' => '',
        'children' => [],
    ],
    [
        'label' => 'الدورات',
        'route' => 'cycles.index',
        'icon' => 'ti-circles-relation',
        'permission' => 'cycle-list',
        'children' => [],
    ],
    [
        'label' => 'المشاريع',
        'route' => 'projects.index',
        'icon' => 'ti-brand-superhuman',
        'permission' => 'project-list',
        'children' => [],
    ],
    [
        'label' => 'السجل المدني',
        'route' => 'ctz.index',
        'icon' => 'ti-user-search',
        'permission' => 'search-person',
        'children' => [],
    ],
    [
        'label' => 'المناطق',
        'route' => 'areas.index',
        'icon' => 'ti-map-share',
        'permission' => 'area-list',
        'children' => [],
    ],

    [
        'label' => 'قطاع الإغاثة',
        'route' => '',
        'icon' => 'ti-heart-handshake',
        'permission' => 'people-list',
        'children' => [
            [
                'label' => 'المستفيدين',
                'route' => 'people.index',
            ],
            [
                'label' => 'المربعات السكنية',
                'route' => 'zones.index',
            ],
        ],
    ],
    [
        'label' => 'قطاع التعليم',
        'route' => '',
        'icon' => 'ti-school',
        'permission' => 'edu-follow',
        'children' => [
            [
                'label' => 'المدارس',
                'route' => 'schools.index',
            ],
            [
                'label' => 'المدرسين والموظفين',
                'route' => 'employees.index',
            ],
            [
                'label' => 'الطلاب',
                'route' => 'students.index',
            ],
        ],
    ],
    [
        'label' => 'المطابخ المجتمعية',
        'route' => '',
        'icon' => 'ti-soup',
        'permission' => 'kitchens-follow',
        'children' => [
            [
                'label' => 'مستودع الموارد',
                'route' => 'resources.index',
            ],
            [
                'label' => 'التكيات',
                'route' => 'kitchens.index',
            ],
            [
                'label' => 'الطلبات',
                'route' => '',
            ],
        ],
    ],
    [
        'label' => 'المستخدمين',
        'route' => 'user.index',
        'icon' => 'ti-users ',
        'permission' => 'user-list',
        'children' => [],
    ],
    [
        'label' => 'أعضاء اللجان',
        'route' => 'members.index',
        'icon' => 'ti-user-square',
        'permission' => 'member-list',
        'children' => [],
    ],
    [
        'label' => 'الاذونات والأدوار',
        'route' => 'roles.index',
        'icon' => 'ti-settings',
        'permission' => 'role-list',
        'children' => [
            [
                'label' => 'الأذونات',
                'route' => '',
            ],
            [
                'label' => 'الأدوار',
                'route' => 'roles.index',
            ],
        ],
    ],
    [
        'label' => ' تنسيب مستفيدين لمشروع',
        'route' => 'ptp.index',
        'icon' => 'ti-user-share',
        'permission' => 'add-person-to-project',
        'children' => [],
    ],
    [
        'label' => 'البريد والمراسلات',
        'route' => 'messages.index',
        'icon' => 'ti-messages',
        'permission' => '',
        'children' => [],
    ],
];
