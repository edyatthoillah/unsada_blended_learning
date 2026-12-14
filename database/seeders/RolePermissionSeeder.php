<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar permission
        $permissions = [
            'manage users',
            'manage roles',
            'manage courses',
            'manage materials',
            'manage assignments',
            'manage students',
            'view courses',
            'view materials',
            'submit assignments',
            'view assignments',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Buat role
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $student = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'web',
        ]);

        $instruktor = Role::firstOrCreate([
            'name' => 'instruktor',
            'guard_name' => 'web',
        ]);

        // Admin memiliki semua permission
        $admin->syncPermissions(Permission::all());

        // Student
        $student->syncPermissions([
            'view courses',
            'view materials',
            'submit assignments',
            'view assignments',
        ]);

        // Instruktor
        $instruktor->syncPermissions([
            'manage courses',
            'manage materials',
            'manage assignments',
            'manage students',
            'view courses',
            'view materials',
            'view assignments',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
