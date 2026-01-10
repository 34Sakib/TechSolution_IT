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
            // Process permissions
            'process_management_access', 'process_show', 'process_create', 'process_edit', 'process_delete',
            
            // Benefits permissions
            'benefit_management_access', 'benefit_show', 'benefit_create', 'benefit_edit', 'benefit_delete',
            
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
            'service_management_access', 'service_create', 'service_edit', 'service_delete', 'service_show',
            
            // Stats management permissions
            'stat_management_access', 'stat_create', 'stat_edit', 'stat_delete', 'stat_show',
            
            // Job Application permissions
            'job_application_management_access', 'job_application_edit', 'job_application_delete', 
            'job_application_show', 'job_application_download',
            
            // Job Listing permissions
            'job_listing_management_access', 'job_listing_create', 'job_listing_edit', 
            'job_listing_delete', 'job_listing_show',
            
            // Job Listing permissions (will be assigned after creation in PermissionTableSeeder)
            'job_listing_management_access', 'job_listing_create', 'job_listing_edit', 'job_listing_delete', 'job_listing_show',
            
            // FAQ management permissions
            'faq_management_access', 'faq_create', 'faq_edit', 'faq_delete',
            
            // Pricing Plan permissions
            'pricing_plan_management_access', 'pricing_plan_create', 'pricing_plan_edit', 'pricing_plan_delete', 'pricing_plan_show',

            // Values management permissions
            'value_management_access', 'value_create', 'value_edit', 'value_delete',

            // Timeline management permissions
            'timeline_management_access', 'timeline_create', 'timeline_edit', 'timeline_delete', 'timeline_show',
            
            // Mission & Vision permissions
            'mission_vision_view', 'mission_vision_create', 'mission_vision_edit', 'mission_vision_delete',
            
            // Culture management permissions
            'culture_management_access', 'culture_create', 'culture_edit', 'culture_delete', 'culture_show',
            
            // Office Hour permissions
            'office_hour_management_access', 'office_hour_create', 'office_hour_edit', 
            'office_hour_delete', 'office_hour_show',
            
            // Contact Information permissions
            'contact_information_management_access', 'contact_information_create', 
            'contact_information_edit', 'contact_information_delete', 'contact_information_show',
            
            // Contact Form permissions
            'contact_form_management_access', 'contact_form_edit',
            'contact_form_delete', 'contact_form_show',
            
            // Map Section permissions
            'map_section_management_access', 'map_section_create',
            'map_section_edit', 'map_section_delete', 'map_section_show',
            
            // Hero Section permissions
            'hero_section_management_access', 'hero_section_create',
            'hero_section_edit', 'hero_section_delete', 'hero_section_show'
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Assign all permissions to admin role
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'admin'],
            ['name' => 'admin', 'guard_name' => 'admin']
        );
        
        // Only assign permissions that exist
        foreach ($permissions as $permission) {
            if (Permission::where('name', $permission)->where('guard_name', 'admin')->exists()) {
                $adminRole->givePermissionTo($permission);
            }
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
