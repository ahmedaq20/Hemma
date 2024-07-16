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
        $user = User::create([
            'name' => 'sohaib alaqad',
            'username' => 'salaqad',
            'phone' => '0597746573',
            'email' => 'salaqad@gmail.com',
            'password' => bcrypt('sohaib@alaqad')
        ]);

        $role = Role::create(['name' => 'مدير النظام']);

        $permissions = Permission::pluck('id','id')->all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);
    }
}
