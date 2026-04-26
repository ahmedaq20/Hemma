<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminPassword = env('ADMIN_SEEDER_PASSWORD', 'ChangeMe@Admin2024!');

        $user = User::create([
            'name'     => env('ADMIN_SEEDER_NAME', 'sohaib alaqad'),
            'username' => env('ADMIN_SEEDER_USERNAME', 'salaqad'),
            'phone'    => env('ADMIN_SEEDER_PHONE', '0000000000'),
            'email'    => env('ADMIN_SEEDER_EMAIL', 'salaqad@massarpal.org'),
            'password' => bcrypt($adminPassword),
        ]);

        $role = Role::create(['name' => 'مدير النظام']);

        $permissions = Permission::pluck('id','id')->all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);
    }
}
