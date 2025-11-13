<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ====================
        // Create Permissions
        // ====================
        
        // Project Permissions
        $projectPermissions = [
            'project-list',
            'project-create',
            'project-edit',
            'project-delete',
            'project-show'
        ];

        // User Management Permissions
        $userPermissions = [
            'user_management_access',
            'user_create',
            'user_edit',
            'user_show',
            'user_delete',
        ];

        // Role Management Permissions
        $rolePermissions = [
            'role_management_access',
            'role_create',
            'role_edit',
            'role_show',
            'role_delete',
        ];

        // Permission Management Permissions
        $permissionPermissions = [
            'permission_management_access',
            'permission_create',
            'permission_edit',
            'permission_show',
            'permission_delete',
        ];

        // Admin Dashboard Permissions
        $adminPermissions = [
            'admin_dashboard_access',
        ];

        // Combine all permissions
        $allPermissionNames = array_merge(
            $projectPermissions,
            $userPermissions,
            $rolePermissions,
            $permissionPermissions,
            $adminPermissions
        );

        // Create permissions if they don't exist
        foreach ($allPermissionNames as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Create admin permissions
        foreach ($adminPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create project permissions for admin guard
        foreach ($projectPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // ====================
        // Create Roles
        // ====================
        
        // Super Admin Role (admin guard) - has all permissions
        $superAdminAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'admin'],
            ['name' => 'super-admin', 'guard_name' => 'admin']
        );
        $superAdminAdminRole->givePermissionTo(Permission::where('guard_name', 'admin')->get());
        
        // Admin Role (admin guard)
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'admin'],
            ['name' => 'admin', 'guard_name' => 'admin']
        );
        $adminRole->givePermissionTo([
            'admin_dashboard_access',
            'project-list',
            'project-create',
            'project-edit',
            'project-show',
            'user_management_access'
        ]);
        
        // HR Role (admin guard)
        $hrRole = Role::firstOrCreate(
            ['name' => 'hr', 'guard_name' => 'admin'],
            ['name' => 'hr', 'guard_name' => 'admin']
        );
        $hrRole->givePermissionTo([
            'admin_dashboard_access',
            'user_management_access',
            'user_create',
            'user_edit',
            'user_show'
        ]);
        
        // Manager Role (admin guard)
        $managerRole = Role::firstOrCreate(
            ['name' => 'manager', 'guard_name' => 'admin'],
            ['name' => 'manager', 'guard_name' => 'admin']
        );
        $managerRole->givePermissionTo([
            'admin_dashboard_access',
            'project-list',
            'project-edit',
            'project-show'
        ]);
        
        // Developer Role (admin guard)
        $developerRole = Role::firstOrCreate(
            ['name' => 'developer', 'guard_name' => 'admin'],
            ['name' => 'developer', 'guard_name' => 'admin']
        );
        $developerRole->givePermissionTo([
            'admin_dashboard_access',
            'project-list',
            'project-show'
        ]);
        
        // User Role (admin guard) - basic access
        $userRole = Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => 'admin'],
            ['name' => 'user', 'guard_name' => 'admin']
        );
        $userRole->givePermissionTo([
            'admin_dashboard_access',
            'project-show'
        ]);
        
        // Super Admin (has all permissions)
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super admin', 'guard_name' => 'web']
        );
        
        // Admin (has all project and user management permissions)
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'web']
        );
        
        // Manager (can manage projects and view users)
        $managerRole = Role::firstOrCreate(
            ['name' => 'manager', 'guard_name' => 'web']
        );
        
        // Regular user (basic access)
        $userRole = Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => 'web']
        );

        // Super Admin Role (admin guard)
        $superAdminAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'admin']
        );

        // ====================
        // Assign Permissions to Roles
        // ====================
        
        // Get all permissions for web guard
        $webPermissions = Permission::where('guard_name', 'web')->get();
        $adminGuardPermissions = Permission::where('guard_name', 'admin')->get();
        
        // Super Admin (web guard) - All web permissions
        $superAdminRole->syncPermissions($webPermissions);
        
        // Admin - Project and User management permissions
        $adminRole->syncPermissions(
            $webPermissions->whereIn('name', array_merge(
                $projectPermissions,
                $userPermissions,
                $adminPermissions
            ))
        );

        // Manager - Project management and view users
        $managerRole->syncPermissions(
            $webPermissions->whereIn('name', [
                'project-list',
                'project-create',
                'project-edit',
                'project-show',
                'user_management_access',
                'user_show',
                'admin_dashboard_access'
            ])
        );

        // Regular users - Basic access
        $userRole->syncPermissions(
            $webPermissions->whereIn('name', [
                'project-list',
                'project-show'
            ])
        );
        
        // Super Admin (admin guard) - All admin guard permissions
        $superAdminAdminRole->syncPermissions($adminGuardPermissions);
    }
}
