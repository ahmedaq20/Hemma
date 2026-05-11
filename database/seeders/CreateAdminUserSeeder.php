<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $adminPassword = env('ADMIN_SEEDER_PASSWORD', 'password');
        $adminUsername = env('ADMIN_SEEDER_USERNAME', 'ahmedaq20');
        $adminEmail = env('ADMIN_SEEDER_EMAIL', 'ahmedaq20@massarpal.org');

        $user = User::query()
            ->where('username', $adminUsername)
            ->orWhere('email', $adminEmail)
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => env('ADMIN_SEEDER_NAME', 'Ahmed Qwaider'),
                'username' => $adminUsername,
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
            ]);
        }

        $role = Role::findOrCreate('مدير النظام', 'web');

        $permissions = Permission::where('guard_name', 'web')->get();

        $role->syncPermissions($permissions);

        $user->syncRoles([$role]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
