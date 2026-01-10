<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        
        
        // Benefits Permissions
        $benefitPermissions = [
            'benefit_management_access',
            'benefit_create',
            'benefit_edit',
            'benefit_delete',
            'benefit_show'
        ];
        
        // Pricing Plan Permissions
        $pricingPlanPermissions = [
            'pricing_plan_management_access',
            'pricing_plan_create',
            'pricing_plan_edit',
            'pricing_plan_delete',
            'pricing_plan_show'
        ];
        
        // Culture Permissions
        $culturePermissions = [
            'culture_management_access',
            'culture_create',
            'culture_edit',
            'culture_delete',
            'culture_show'
        ];
        
        // Job Application Permissions
        $jobApplicationPermissions = [
            'job_application_management_access',
            'job_application_edit',
            'job_application_delete',
            'job_application_show',
            'job_application_download'
        ];
        
        // Job Listing Permissions
        $jobListingPermissions = [
            'job_listing_management_access',
            'job_listing_create',
            'job_listing_edit',
            'job_listing_delete',
            'job_listing_show'
        ];
        
        // Contact Form Permissions
        $contactFormPermissions = [
            'contact_form_management_access',
            'contact_form_edit',
            'contact_form_delete',
            'contact_form_show'
        ];
        
        // Create job listing permissions first
        foreach ($jobListingPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create contact form permissions
        foreach ($contactFormPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Process Management Permissions
        $processPermissions = [
            'process_management_access',
            'process_create',
            'process_edit',
            'process_delete',
            'process_show'
        ];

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
            
            // Office Hour Permissions
            'office_hour_management_access',
            'office_hour_create',
            'office_hour_edit',
            'office_hour_delete',
            'office_hour_show',
            
            // Contact Information Permissions
            'contact_information_management_access',
            'contact_information_create',
            'contact_information_edit',
            'contact_information_delete',
            'contact_information_show',
        ];

        // Role Management Permissions
        $rolePermissions = [
            'role_management_access',
            'role_create',
            'role_edit',
            'role_show',
            'role_delete',
        ];

        // Process Management Permissions
        $processPermissions = [
            'process_management_access',
            'process_create',
            'process_edit',
            'process_delete',
            'process_show',
        ];

        // Stats Management Permissions
        $statPermissions = [
            'stat_management_access',
            'stat_create',
            'stat_edit',
            'stat_delete',
            'stat_show',
        ];
        
        // Mission & Vision Permissions
        $missionVisionPermissions = [
            'mission_vision_view',
            'mission_vision_create',
            'mission_vision_edit',
            'mission_vision_delete',
        ];

        // Values Management Permissions
        $valuePermissions = [
            'value_management_access',
            'value_create',
            'value_edit',
            'value_delete',
        ];

        // Timeline Management Permissions
        $timelinePermissions = [
            'timeline_management_access',
            'timeline_create',
            'timeline_edit',
            'timeline_delete',
            'timeline_show',
        ];

        // Testimonial Management Permissions
        $testimonialPermissions = [
            'testimonial_management_access',
            'testimonial_create',
            'testimonial_edit',
            'testimonial_delete',
            'testimonial_show',
        ];

        // Permission Management Permissions
        $permissionPermissions = [
            'permission_management_access',
            'permission_create',
            'permission_edit',
            'permission_show',
            'permission_delete',
        ];
        

        // Settings Management Permissions
        $settingsPermissions = [
            'settings_management',
        ];
        
        // Create settings permissions for admin guard
        foreach ($settingsPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Admin Dashboard Permissions
        $adminPermissions = [
            'admin_dashboard_access',
        ];

        // Create all permissions
        // Define Office Hour and Contact Information Permissions
        $officeHourPermissions = [
            'office_hour_management_access',
            'office_hour_create',
            'office_hour_edit',
            'office_hour_delete',
            'office_hour_show'
        ];
        
        $contactInfoPermissions = [
            'contact_information_management_access',
            'contact_information_create',
            'contact_information_edit',
            'contact_information_delete',
            'contact_information_show'
        ];
        
        $mapSectionPermissions = [
            'map_section_management_access',
            'map_section_create',
            'map_section_edit',
            'map_section_delete',
            'map_section_show'
        ];
        
        $portfolioPermissions = [
            'portfolio_management_access',
            'portfolio_create',
            'portfolio_edit',
            'portfolio_delete',
            'portfolio_show'
        ];
        
        // Hero Section Permissions
        $heroSectionPermissions = [
            'hero_section_management_access',
            'hero_section_create',
            'hero_section_edit',
            'hero_section_delete',
            'hero_section_show'
        ];
        
        $permissions = array_merge(
            $pricingPlanPermissions,
            $projectPermissions,
            $userPermissions,
            $timelinePermissions,
            $valuePermissions,
            $userPermissions,
            $rolePermissions,
            $processPermissions,
            $permissionPermissions,
            $adminPermissions,
            $statPermissions,
            $testimonialPermissions,
            $missionVisionPermissions,
            $settingsPermissions,
            $benefitPermissions,
            $jobApplicationPermissions,
            $jobListingPermissions,
            $officeHourPermissions,
            $contactInfoPermissions,
            $mapSectionPermissions,
            $portfolioPermissions,
            $heroSectionPermissions
        );

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'admin']);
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
        
        // Create testimonial permissions for admin guard
        foreach ($testimonialPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create process permissions for admin guard
        foreach ($processPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create value permissions for admin guard
        foreach ($valuePermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create and assign permissions for each benefit permission
        foreach ($benefitPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create and assign permissions for each pricing plan permission
        foreach ($pricingPlanPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create and assign permissions for each culture permission
        foreach ($culturePermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create and assign permissions for each job application permission
        foreach ($jobApplicationPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create and assign permissions for each office hour permission
        foreach ($officeHourPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create and assign permissions for each contact information permission
        foreach ($contactInfoPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create and assign permissions for each map section permission
        foreach ($mapSectionPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }
        
        // Create and assign permissions for each portfolio permission
        foreach ($portfolioPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create and assign permissions for each hero section permission
        foreach ($heroSectionPermissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'admin'],
                ['name' => $permission, 'guard_name' => 'admin']
            );
        }

        // Create Roles

        // Super Admin Role (admin guard) - has all permissions
        $superAdminAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'admin'],
            ['name' => 'super-admin', 'guard_name' => 'admin']
        );
        $superAdminAdminRole->givePermissionTo(Permission::where('guard_name', 'admin')->get());

        // Give Mission & Vision and Job Application permissions to admin role
        if (isset($adminRole) && $adminRole) {
            $adminRole->givePermissionTo($missionVisionPermissions);
            $adminRole->givePermissionTo($jobApplicationPermissions);
        }
        // Optionally, give to manager role if needed:
        if (isset($managerRole) && $managerRole) {
            $managerRole->givePermissionTo(['mission_vision_view']);
        }
        
        // Give testimonial and settings permissions to admin role
        $adminRole = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($testimonialPermissions);
            $adminRole->givePermissionTo($settingsPermissions);
            $adminRole->givePermissionTo($processPermissions);
            $adminRole->givePermissionTo($valuePermissions);
            $adminRole->givePermissionTo($timelinePermissions);
            $adminRole->givePermissionTo($benefitPermissions);
            $adminRole->givePermissionTo($pricingPlanPermissions);
            $adminRole->givePermissionTo($culturePermissions);
            $adminRole->givePermissionTo($jobListingPermissions);
            $adminRole->givePermissionTo($contactFormPermissions);
            // Assign all pricing plan permissions to admin
            $adminRole->givePermissionTo($pricingPlanPermissions);
            
            // Assign job application permissions to admin
            $adminRole->givePermissionTo([
                'job_application_management_access',
                'job_application_edit',
                'job_application_delete',
                'job_application_show'
            ]);
            
            // Assign map section permissions to admin
            $adminRole->givePermissionTo($mapSectionPermissions);
            
            // Assign portfolio permissions to admin
            $adminRole->givePermissionTo($portfolioPermissions);
            
            // Assign hero section permissions to admin
            $adminRole->givePermissionTo($heroSectionPermissions);
        }
        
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
