<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\TeamMemberController;
use App\Http\Controllers\Backend\ServiceController;

// Admin Authentication Routes
Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::middleware(['auth:admin'])->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard')
        ->middleware('permission:admin_dashboard_access');

    // Dashboard Data Endpoints
    Route::get('/dashboard/revenue-data', [AdminController::class, 'getRevenueData'])
        ->name('admin.dashboard.revenue-data')
        ->middleware('permission:admin_dashboard_access');

    // Team Members Routes
    Route::resource('team-members', TeamMemberController::class)
        ->except(['show'])
        ->names('admin.team-members');

    // User Management
    Route::middleware(['permission:user_management_access'])->group(function () {
        Route::resource('users', UserController::class)->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'show' => 'admin.users.show',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]);
    });

    // Services Management
    Route::middleware(['permission:service_management_access'])->group(function () {
        // Explicit routes for better control
        Route::get('services', [ServiceController::class, 'index'])->name('admin.services.index');
        Route::get('services/data', [ServiceController::class, 'index'])->name('admin.services.data');
        Route::get('services/create', [ServiceController::class, 'create'])->name('admin.services.create');
        Route::post('services', [ServiceController::class, 'store'])->name('admin.services.store');
        Route::get('services/{service}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
        Route::put('services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
        Route::get('services/{service}', [ServiceController::class, 'show'])->name('admin.services.show');
        Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');
    });


    // Project Management
    Route::middleware(['permission:project-list'])->group(function () {
        Route::resource('projects', ProjectController::class)->names([
            'index' => 'admin.projects.index',
            'create' => 'admin.projects.create',
            'store' => 'admin.projects.store',
            'show' => 'admin.projects.show',
            'edit' => 'admin.projects.edit',
            'update' => 'admin.projects.update',
            'destroy' => 'admin.projects.destroy',
        ]);
    });
});
