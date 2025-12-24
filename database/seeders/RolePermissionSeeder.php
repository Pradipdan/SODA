<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User permissions
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',

            // Role permissions
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',

            // Permission permissions
            'permission-list',
            'permission-create',
            'permission-edit',
            'permission-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Create roles and assign permissions

        // Super Admin - has all permissions
        $superAdmin = Role::create([
            'name' => 'Super Admin',
            'guard_name' => 'web'
        ]);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - has most permissions
        $admin = Role::create([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);
        $admin->givePermissionTo([
            'user-list',
            'user-create',
            'user-edit',
            'role-list',
            'permission-list',
        ]);

        // Manager - limited permissions
        $manager = Role::create([
            'name' => 'Manager',
            'guard_name' => 'web'
        ]);
        $manager->givePermissionTo([
            'user-list',
            'user-create',
            'user-edit',
        ]);

        // User - basic permissions
        $user = Role::create([
            'name' => 'User',
            'guard_name' => 'web'
        ]);
        $user->givePermissionTo([
            'user-list',
        ]);

        $this->command->info('Roles and permissions seeded successfully!');
    }
}
