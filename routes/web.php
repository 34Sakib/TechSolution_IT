<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\AboutusController;
use App\Http\Controllers\Frontend\PortfolioController;
use App\Http\Controllers\Frontend\CareerController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Backend\AdminController;
use App\Models\Admin;

// Welcome Page Route
Route::get('/', [PageController::class, 'welcome'])->name('welcome');

// Services Routes
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

// About Us Route
Route::get('/about-us', [AboutusController::class, 'index'])->name('about.index');

// Portfolio Routes
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');

// Career Routes
Route::get('/career', [CareerController::class, 'index'])->name('career.index');

// Contact Routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

// Temporary debug route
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

