<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            'people-list',
            'people-create',
            'people-edit',
            'people-delete',
            'cycle-list',
            'cycle-create',
            'cycle-edit',
            'cycle-delete',
            'project-list',
            'project-create',
            'project-edit',
            'project-delete',
            'area-list',
            'area-create',
            'area-edit',
            'area-delete',
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            'search-person',
            'add-person-to-project',
            'data-check',
            'edu-follow',
            'export-data',
            'import-data',
            'kitchens-follow',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
