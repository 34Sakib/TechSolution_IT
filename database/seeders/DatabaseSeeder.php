<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        // Run the permission seeder first
        $this->call([
            PermissionTableSeeder::class,
        ]);

        // Then run other seeders
        $this->call([
            AdminUserSeeder::class,
            FAQPermissionsTableSeeder::class,
            AboutHeroPermissionsTableSeeder::class,
            UserSeeder::class,
        ]);
    }
}
