<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create super admin user with super admin role if it doesn't exist
        $superAdmin = User::firstOrNew(['email' => 'superadmin@example.com']);
        if (!$superAdmin->exists) {
            $superAdmin->fill([
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'phone' => '+1234567890',
                'address' => '1 Super Admin Street',
                'last_login_at' => now(),
                'last_login_ip' => '127.0.0.1',
            ])->save();
            $superAdmin->assignRole('super admin');
        }

        // Create admin user with admin role if it doesn't exist
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        if (!$admin->exists) {
            $admin->fill([
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'phone' => '+1234567891',
                'address' => '123 Admin Street',
                'last_login_at' => now()->subDays(1),
                'last_login_ip' => '127.0.0.1',
            ])->save();
            $admin->assignRole('admin');
        }

        // Create manager user with manager role if it doesn't exist
        $manager = User::firstOrNew(['email' => 'manager@example.com']);
        if (!$manager->exists) {
            $manager->fill([
                'name' => 'Manager User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'phone' => '+1234567892',
                'address' => '456 Manager Ave',
                'last_login_at' => now()->subDays(2),
                'last_login_ip' => '127.0.0.1',
            ])->save();
            $manager->assignRole('manager');
        }

        // Create regular user if it doesn't exist
        $user = User::firstOrNew(['email' => 'user@example.com']);
        if (!$user->exists) {
            $user->fill([
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'phone' => '+1234567893',
                'address' => '202 User Road',
                'last_login_at' => now()->subDays(3),
                'last_login_ip' => '127.0.0.1',
            ])->save();
            $user->assignRole('user');
        }

        // Create regular users with random roles
        User::factory(20)->create()->each(function ($user) {
            $roles = ['user', 'admin', 'manager'];
            $role = $roles[array_rand($roles)];
            $user->assignRole($role);
            
            // Update last login for some users
            if (rand(0, 1)) {
                $user->update([
                    'last_login_at' => now()->subDays(rand(1, 30)),
                    'last_login_ip' => '192.168.'.rand(1, 255).'.'.rand(1, 255)
                ]);
            }
        });
    }
}
