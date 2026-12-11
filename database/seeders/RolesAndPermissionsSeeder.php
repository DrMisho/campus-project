<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // College Management
            'colleges.view',
            'colleges.create',
            'colleges.edit',
            'colleges.delete',
            'colleges.import_external',

            // Student & User Management
            'users.view',
            'users.manage',

            // Assessments
            'assessments.take',
            'assessments.view_own',
            'assessments.view_all',

            // Future Phase 2 & 3 Permissions
            'reviews.submit',
            'reviews.moderate',
            'audits.submit',
            'audits.approve',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Phase 1 Active Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // Reserved Phase 2 & 3 Roles
        $moderatorRole = Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'web']);
        $fieldAuditorRole = Role::firstOrCreate(['name' => 'field_auditor', 'guard_name' => 'web']);
        $employerRole = Role::firstOrCreate(['name' => 'employer', 'guard_name' => 'web']);

        $adminRole->syncPermissions(Permission::where('guard_name', 'web')->get());

        $studentRole->syncPermissions([
            'colleges.view',
            'assessments.take',
            'assessments.view_own',
            'reviews.submit',
        ]);

        $moderatorRole->syncPermissions([
            'colleges.view',
            'reviews.moderate',
        ]);

        $fieldAuditorRole->syncPermissions([
            'colleges.view',
            'audits.submit',
        ]);

        $employerRole->syncPermissions([
            'colleges.view',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
