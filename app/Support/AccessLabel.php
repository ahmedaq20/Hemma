<?php

namespace App\Support;

class AccessLabel
{
    public static function role(string|null $name): string
    {
        if (! $name) {
            return '-';
        }

        if (\Illuminate\Support\Facades\Lang::has("permission.role-{$name}")) {
            return __("permission.role-{$name}");
        }

        if (app()->getLocale() === 'en') {
            return self::humanize($name);
        }

        return config("massar.access.roles.{$name}.label")
            ?? self::humanize($name);
    }

    public static function roleDescription(string|null $name): string
    {
        if (! $name) {
            return '';
        }

        if (app()->getLocale() === 'en') {
            return 'Custom role within the system that can be linked with appropriate permissions.';
        }

        return config("massar.access.roles.{$name}.description")
            ?? 'دور مخصص داخل النظام يمكن ربطه بالصلاحيات المناسبة.';
    }

    public static function permission(string|null $name): string
    {
        if (! $name) {
            return '-';
        }

        if (\Illuminate\Support\Facades\Lang::has("permission.{$name}")) {
            return __("permission.{$name}");
        }

        if (app()->getLocale() === 'en') {
            return self::humanize($name);
        }

        return config("massar.access.permissions.{$name}.label")
            ?? self::permissionFallbackLabel($name);
    }

    public static function permissionDescription(string|null $name): string
    {
        if (! $name) {
            return '';
        }

        if (app()->getLocale() === 'en') {
            return 'Operational permission that controls user actions within the dashboard.';
        }

        return config("massar.access.permissions.{$name}.description")
            ?? 'صلاحية تشغيلية تتحكم فيما يمكن للمستخدم فعله داخل اللوحة.';
    }

    protected static function permissionFallbackLabel(string $name): string
    {
        $parts = preg_split('/[.\-]+/', $name) ?: [];

        if (count($parts) >= 2) {
            $action = array_pop($parts);
            $resource = array_pop($parts);

            $actionLabel = self::actionLabel($action);
            $resourceLabel = self::resourceLabel($resource);

            if ($actionLabel && $resourceLabel) {
                return "{$actionLabel} {$resourceLabel}";
            }
        }

        return self::humanize($name);
    }

    protected static function actionLabel(string $action): string
    {
        return [
            'view' => 'عرض',
            'index' => 'استعراض',
            'show' => 'عرض',
            'create' => 'إضافة',
            'store' => 'إضافة',
            'edit' => 'تعديل',
            'update' => 'تعديل',
            'delete' => 'حذف',
            'destroy' => 'حذف',
            'approve' => 'اعتماد',
            'assign' => 'تنسيب',
            'deliver' => 'تسجيل تسليم',
            'manage' => 'إدارة',
            'export' => 'تصدير',
            'print' => 'طباعة',
        ][$action] ?? '';
    }

    protected static function resourceLabel(string $resource): string
    {
        return [
            'users' => 'المستخدمين',
            'user' => 'المستخدمين',
            'roles' => 'الأدوار',
            'role' => 'الأدوار',
            'permissions' => 'الصلاحيات',
            'permission' => 'الصلاحيات',
            'people' => 'المستفيدين',
            'person' => 'المستفيدين',
            'families' => 'الأسر',
            'family' => 'الأسر',
            'projects' => 'المشاريع',
            'project' => 'المشاريع',
            'cycles' => 'الدورات',
            'cycle' => 'الدورات',
            'areas' => 'المناطق',
            'area' => 'المناطق',
            'zones' => 'الأحياء',
            'zone' => 'الأحياء',
            'aid' => 'المساعدات',
            'history' => 'السجل',
            'schools' => 'المدارس',
            'school' => 'المدارس',
            'rooms' => 'الصفوف',
            'room' => 'الصفوف',
            'students' => 'الطلاب',
            'student' => 'الطلاب',
            'employees' => 'الموظفين',
            'employee' => 'الموظفين',
            'education' => 'التعليم',
            'kitchens' => 'المطابخ',
            'kitchen' => 'المطابخ',
            'resources' => 'المواد',
            'resource' => 'المواد',
            'inventory' => 'المخزون',
            'orders' => 'الطلبات',
            'order' => 'الطلبات',
            'reports' => 'التقارير',
            'report' => 'التقارير',
            'activity' => 'سجل العمليات',
            'logs' => 'السجلات',
        ][$resource] ?? '';
    }

    protected static function humanize(string $value): string
    {
        return str($value)
            ->replace(['.', '-'], ' ')
            ->headline()
            ->toString();
    }
}
