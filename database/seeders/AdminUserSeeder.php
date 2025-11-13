<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create the super-admin role (should already exist from PermissionTableSeeder)
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'admin'],
            ['name' => 'super-admin', 'guard_name' => 'admin']
        );
        
        // Create or update permissions
        $permissions = [
            // Project permissions
            'project-list', 'project-create', 'project-edit', 'project-delete', 'project-show',
            
            // User management permissions
            'user_management_access', 'user_create', 'user_edit', 'user_show', 'user_delete',
            
            // Role & Permission management
            'role_management_access', 'role_create', 'role_edit', 'role_show', 'role_delete',
            'permission_management_access', 'permission_create', 'permission_edit', 'permission_show', 'permission_delete',
            
            // Dashboard access
            'admin_dashboard_access',
            
            // Service management permissions (make sure these match exactly with what's in the controller)
            'service_management_access', 'service_create', 'service_edit', 'service_delete', 'service_show'
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Assign all permissions to super-admin role
        $superAdminRole->syncPermissions(Permission::where('guard_name', 'admin')->get());

        // Create super admin user if it doesn't exist
        $superAdmin = Admin::firstOrNew(['email' => 'superadmin@admin.com']);
        if (!$superAdmin->exists) {
            $superAdmin->fill([
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'phone' => '+1234567890',
                'last_login_at' => now(),
                'last_login_ip' => '127.0.0.1',
            ])->save();
            
            // Assign role if not already assigned
            if (!$superAdmin->hasRole($superAdminRole)) {
                $superAdmin->assignRole($superAdminRole);
            }
        }

        // Create regular admin user if it doesn't exist
        $admin = Admin::firstOrNew(['email' => 'admin@admin.com']);
        if (!$admin->exists) {
            $admin->fill([
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'phone' => '+1234567891',
                'last_login_at' => now()->subDays(1),
                'last_login_ip' => '127.0.0.1',
            ])->save();
            
            // Assign role if not already assigned
            if (!$admin->hasRole($superAdminRole)) {
                $admin->assignRole($superAdminRole);
            }
        }
    }
}
