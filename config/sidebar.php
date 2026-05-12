<?php

// config/sidebar.php
return [
    [
        'label' => 'الرئيسية',
        'type' => 'header',
    ],
    [
        'label' => 'لوحة التحكم',
        'route' => 'dashboard',
        'icon' => 'ti-smart-home',
        'permission' => '',
        'children' => [],
    ],
    [
        'label' => 'الصفحة الرئيسية',
        'route' => 'homepage.index',
        'icon' => 'ti-layout-navbar',
        'permission' => 'manage-homepage',
        'children' => [],
    ],
    [
        'label' => 'مركز التقارير',
        'route' => 'reports.index',
        'icon' => 'ti-chart-donut-3',
        'permission' => 'view-reports-center',
        'children' => [],
    ],
    [
        'label' => 'النظام والإدارة',
        'type' => 'header',
    ],
    [
        'label' => 'الإدارة',
        'route' => '',
        'icon' => 'ti-settings',
        'permission' => 'manage-users',
        'children' => [
            [
                'label' => 'المستخدمون',
                'route' => 'users.index',
            ],
            [
                'label' => 'الأدوار',
                'route' => 'access.roles.index',
            ],
            [
                'label' => 'الصلاحيات',
                'route' => 'access.permissions.index',
            ],
            [
                'label' => 'سجل العمليات',
                'route' => 'access.activity-logs.index',
            ],
        ],
    ],
    [
        'label' => 'المراسلات',
        'route' => 'messages.index',
        'icon' => 'ti-mail',
        'permission' => 'view-messages',
        'children' => [],
        'badge' => 'layoutUnreadMessagesCount',
    ],
    [
        'label' => 'القطاعات التشغيلية',
        'type' => 'header',
    ],
    [
        'label' => 'الإغاثة',
        'route' => '',
        'icon' => 'ti-heart-handshake',
        'permission' => 'view-relief',
        'children' => [
            [
                'label' => 'المستفيدون',
                'route' => 'relief.people.index',
            ],
            [
                'label' => 'الأسر',
                'route' => 'relief.families.index',
            ],
            [
                'label' => 'المناطق',
                'route' => 'relief.areas.index',
            ],
            [
                'label' => 'الأحياء',
                'route' => 'relief.zones.index',
            ],
            [
                'label' => 'الدورات',
                'route' => 'relief.cycles.index',
            ],
            [
                'label' => 'المشاريع',
                'route' => 'relief.projects.index',
            ],
            [
                'label' => 'تقارير الإغاثة',
                'route' => 'relief.reports.index',
            ],
        ],
    ],
    [
        'label' => 'المطابخ',
        'route' => '',
        'icon' => 'ti-building-store',
        'permission' => 'view-kitchens',
        'children' => [
            [
                'label' => 'المطابخ',
                'route' => 'kitchens.kitchens.index',
            ],
            [
                'label' => 'المواد',
                'route' => 'kitchens.resources.index',
            ],
            [
                'label' => 'المخزون',
                'route' => 'kitchens.inventory-logs.index',
            ],
            [
                'label' => 'الطلبات',
                'route' => 'kitchens.orders.index',
            ],
        ],
    ],
    [
        'label' => 'التعليم',
        'route' => '',
        'icon' => 'ti-school',
        'permission' => 'view-education',
        'children' => [
            [
                'label' => 'المدارس',
                'route' => 'education.schools.index',
            ],
            [
                'label' => 'الصفوف',
                'route' => 'education.rooms.index',
            ],
            [
                'label' => 'الطلاب',
                'route' => 'education.students.index',
            ],
            [
                'label' => 'الموظفون',
                'route' => 'education.employees.index',
            ],
        ],
    ],
];
