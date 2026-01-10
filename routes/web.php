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
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// About Us Route
Route::get('/about-us', [AboutusController::class, 'index'])->name('about.index');

// Portfolio Routes
Route::prefix('portfolio')->name('frontend.portfolio.')->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('index');
    Route::get('/{id}', [PortfolioController::class, 'show'])->name('show');
});

// Career Routes
Route::get('/career', [CareerController::class, 'index'])->name('career.index');
Route::get('/career/{slug}', [CareerController::class, 'show'])->name('career.details');

// Job Application Routes
Route::get('/career/{job}/apply', [CareerController::class, 'apply'])->name('job-applications.create');
Route::post('/career/apply', [CareerController::class, 'storeApplication'])->name('job-applications.store');
Route::get('/career/thank-you', function () {
    return view('frontend.career.thank-you');
})->name('career.thank-you');

// Contact Routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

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

