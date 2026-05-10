<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\User;
use Database\Seeders\CreateAdminUserSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $deliveryPermission = null;
        $closeProjectPermission = null;
        $messagePermissions = [];
        $educationPermissions = [];
        $kitchenPermissions = [];
        $adminPermissions = [];
        $reliefPermissions = [];
        $reportsCenterPermission = null;
        $activityLogsPermission = null;
        $homepagePermission = null;

        if (class_exists(Permission::class)) {
            $deliveryPermission = Permission::findOrCreate('deliver-project-aid', 'web');
            Permission::findOrCreate('deliver-project-aid', 'api');
            $closeProjectPermission = Permission::findOrCreate('close-project', 'web');
            Permission::findOrCreate('close-project', 'api');

            foreach (['manage-users', 'manage-roles', 'manage-permissions'] as $permissionName) {
                $adminPermissions[$permissionName] = Permission::findOrCreate($permissionName, 'web');
                Permission::findOrCreate($permissionName, 'api');
            }

            foreach (['view-relief', 'manage-relief', 'lookup-sgaza'] as $permissionName) {
                $reliefPermissions[$permissionName] = Permission::findOrCreate($permissionName, 'web');
                Permission::findOrCreate($permissionName, 'api');
            }

            foreach (['view-messages', 'send-messages', 'reply-messages', 'delete-messages', 'message-cross-area'] as $permissionName) {
                $messagePermissions[$permissionName] = Permission::findOrCreate($permissionName, 'web');
                Permission::findOrCreate($permissionName, 'api');
            }

            foreach (['view-education', 'manage-schools', 'manage-rooms', 'manage-students', 'manage-employees', 'view-education-reports'] as $permissionName) {
                $educationPermissions[$permissionName] = Permission::findOrCreate($permissionName, 'web');
                Permission::findOrCreate($permissionName, 'api');
            }

            foreach (['view-kitchens', 'manage-kitchens', 'manage-kitchen-resources', 'manage-kitchen-inventory', 'manage-kitchen-orders', 'view-kitchens-reports'] as $permissionName) {
                $kitchenPermissions[$permissionName] = Permission::findOrCreate($permissionName, 'web');
                Permission::findOrCreate($permissionName, 'api');
            }

            $reportsCenterPermission = Permission::findOrCreate('view-reports-center', 'web');
            Permission::findOrCreate('view-reports-center', 'api');
            $activityLogsPermission = Permission::findOrCreate('view-activity-logs', 'web');
            Permission::findOrCreate('view-activity-logs', 'api');
            $homepagePermission = Permission::findOrCreate('manage-homepage', 'web');
            Permission::findOrCreate('manage-homepage', 'api');
        }

        foreach (['super-admin', 'relief-manager', 'field-officer', 'viewer'] as $role) {
            if (class_exists(Role::class)) {
                $webRole = Role::findOrCreate($role, 'web');
                Role::findOrCreate($role, 'api');

                if ($deliveryPermission && in_array($role, ['super-admin', 'field-officer'], true)) {
                    $webRole->givePermissionTo($deliveryPermission);
                }

                if ($closeProjectPermission && $role === 'super-admin') {
                    $webRole->givePermissionTo($closeProjectPermission);
                }

                if ($role === 'super-admin') {
                    $webRole->givePermissionTo(collect($adminPermissions)->values()->all());
                    $webRole->givePermissionTo(collect($reliefPermissions)->values()->all());
                    $webRole->givePermissionTo(collect($messagePermissions)->values()->all());
                    $webRole->givePermissionTo(collect($educationPermissions)->values()->all());
                    $webRole->givePermissionTo(collect($kitchenPermissions)->values()->all());
                    if ($reportsCenterPermission) {
                        $webRole->givePermissionTo($reportsCenterPermission);
                    }
                    if ($activityLogsPermission) {
                        $webRole->givePermissionTo($activityLogsPermission);
                    }
                    if ($homepagePermission) {
                        $webRole->givePermissionTo($homepagePermission);
                    }
                }

                if ($role === 'relief-manager') {
                    $webRole->givePermissionTo(collect($reliefPermissions)->values()->all());
                    $webRole->givePermissionTo(array_values(array_filter($messagePermissions, fn ($permission, $name) => $name !== 'message-cross-area', ARRAY_FILTER_USE_BOTH)));
                    $webRole->givePermissionTo(array_values(array_filter($educationPermissions, fn ($permission, $name) => in_array($name, ['view-education', 'manage-schools', 'manage-rooms', 'manage-students', 'manage-employees', 'view-education-reports'], true), ARRAY_FILTER_USE_BOTH)));
                    $webRole->givePermissionTo(array_values(array_filter($kitchenPermissions, fn ($permission, $name) => in_array($name, ['view-kitchens', 'manage-kitchens', 'manage-kitchen-resources', 'manage-kitchen-inventory', 'manage-kitchen-orders', 'view-kitchens-reports'], true), ARRAY_FILTER_USE_BOTH)));
                    if ($reportsCenterPermission) {
                        $webRole->givePermissionTo($reportsCenterPermission);
                    }
                    if ($homepagePermission) {
                        $webRole->givePermissionTo($homepagePermission);
                    }
                }

                if ($role === 'field-officer') {
                    if (isset($reliefPermissions['view-relief'])) {
                        $webRole->givePermissionTo($reliefPermissions['view-relief']);
                    }
                    if (isset($reliefPermissions['lookup-sgaza'])) {
                        $webRole->givePermissionTo($reliefPermissions['lookup-sgaza']);
                    }
                    $webRole->givePermissionTo(array_values(array_filter($messagePermissions, fn ($permission, $name) => in_array($name, ['view-messages', 'send-messages', 'reply-messages'], true), ARRAY_FILTER_USE_BOTH)));
                    $webRole->givePermissionTo(array_values(array_filter($educationPermissions, fn ($permission, $name) => in_array($name, ['view-education', 'manage-students', 'view-education-reports'], true), ARRAY_FILTER_USE_BOTH)));
                    $webRole->givePermissionTo(array_values(array_filter($kitchenPermissions, fn ($permission, $name) => in_array($name, ['view-kitchens', 'manage-kitchen-orders', 'view-kitchens-reports'], true), ARRAY_FILTER_USE_BOTH)));
                    if ($reportsCenterPermission) {
                        $webRole->givePermissionTo($reportsCenterPermission);
                    }
                }

                if ($role === 'viewer' && isset($messagePermissions['view-messages'])) {
                    if (isset($reliefPermissions['view-relief'])) {
                        $webRole->givePermissionTo($reliefPermissions['view-relief']);
                    }
                    $webRole->givePermissionTo($messagePermissions['view-messages']);
                    if (isset($educationPermissions['view-education'])) {
                        $webRole->givePermissionTo($educationPermissions['view-education']);
                    }
                    if (isset($educationPermissions['view-education-reports'])) {
                        $webRole->givePermissionTo($educationPermissions['view-education-reports']);
                    }
                    if (isset($kitchenPermissions['view-kitchens'])) {
                        $webRole->givePermissionTo($kitchenPermissions['view-kitchens']);
                    }
                    if (isset($kitchenPermissions['view-kitchens-reports'])) {
                        $webRole->givePermissionTo($kitchenPermissions['view-kitchens-reports']);
                    }
                    if ($reportsCenterPermission) {
                        $webRole->givePermissionTo($reportsCenterPermission);
                    }
                }
            }
        }

        $area = Area::firstOrCreate(['name' => 'المنطقة الوسطى']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@massar.test'],
            [
                'name' => 'Massar Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'area_id' => $area->id,
            ]
        );

        if (blank($admin->username)) {
            $admin->forceFill(['username' => 'admin'])->save();
        }

        method_exists($admin, 'assignRole') && $admin->assignRole('super-admin');

        $this->call([
            HomepageSectionSeeder::class,
            //DemoSeeder::class,
            CreateAdminUserSeeder::class
        ]);
    }
}
