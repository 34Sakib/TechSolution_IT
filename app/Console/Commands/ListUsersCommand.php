<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ListUsersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:list-users-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all users and their roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $headers = ['ID', 'Name', 'Email', 'Roles', 'Status', 'Last Login'];
        
        $users = \App\Models\User::with('roles')->get()->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name')->implode(', '),
                'status' => $user->is_active ? 'Active' : 'Inactive',
                'last_login' => $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never',
            ];
        });
        
        $this->table($headers, $users);
        
        $this->info("\nTotal users: " . $users->count());
        
        // Also show admin users
        $this->info("\nAdmin Users:");
        $admins = \App\Models\Admin::with('roles')->get();
        
        $adminData = $admins->map(function($admin) {
            return [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'roles' => $admin->roles->pluck('name')->implode(', '),
            ];
        });
        
        $this->table(['ID', 'Name', 'Email', 'Roles'], $adminData);
        $this->info("\nTotal admin users: " . $admins->count());
    }
}
