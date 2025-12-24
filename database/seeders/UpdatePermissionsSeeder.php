<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UpdatePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create branch permissions
        $branchPermissions = [
            'branch-list',
            'branch-create',
            'branch-edit',
            'branch-delete',
        ];

        // Create staff attendance permissions
        $staffPermissions = [
            'staff-attendance-list',
            'staff-attendance-create',
            'staff-attendance-edit',
            'staff-attendance-delete',
        ];

        $allNewPermissions = array_merge($branchPermissions, $staffPermissions);

        foreach ($allNewPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Update Super Admin - has all permissions
        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->givePermissionTo(Permission::all());
        }

        // Update Admin - has most permissions including all branch and staff permissions
        $admin = Role::where('name', 'Admin')->first();
        if ($admin) {
            $admin->givePermissionTo($allNewPermissions);
        }

        // Update Manager - has branch list and all staff attendance permissions
        $manager = Role::where('name', 'Manager')->first();
        if ($manager) {
            $manager->givePermissionTo([
                'branch-list',
                'staff-attendance-list',
                'staff-attendance-create',
                'staff-attendance-edit',
                'staff-attendance-delete',
            ]);
        }

        // Update User - has only list permissions
        $user = Role::where('name', 'User')->first();
        if ($user) {
            $user->givePermissionTo([
                'branch-list',
                'staff-attendance-list',
                'staff-attendance-create',
            ]);
        }

        $this->command->info('Branch and Staff Attendance permissions added successfully!');
    }
}
