<?php

use Illuminate\Support\Facades\Route;
use App\Models\Admin;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

Route::get('/debug/admin-permissions', function () {
    $admin = Admin::where('email', 'superadmin@admin.com')->first();
    
    if (!$admin) {
        return 'Admin user not found';
    }

    return [
        'admin' => $admin->only(['id', 'name', 'email']),
        'roles' => $admin->getRoleNames(),
        'permissions' => $admin->getAllPermissions()->pluck('name')
    ];
})->middleware(['web', 'auth:admin']);
