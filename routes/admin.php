<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\TeamMemberController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\StatController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\FooterSettingController;
use App\Http\Controllers\Backend\ServiceDetailController;
use App\Http\Controllers\Backend\ProcessController;
use App\Http\Controllers\Backend\FAQController;
use App\Http\Controllers\Backend\AboutHeroController;
use App\Http\Controllers\Backend\MissionVisionController;
use App\Http\Controllers\Backend\ValueController;
use App\Http\Controllers\Backend\TimelineEventController;
use App\Http\Controllers\Backend\PricingPlanController;
use App\Http\Controllers\Backend\BenefitController;
use App\Http\Controllers\Backend\CultureController;
use App\Http\Controllers\Backend\JobListingController;
use App\Http\Controllers\Backend\JobApplicationController;
use App\Http\Controllers\Backend\ContactInformationController;
use App\Http\Controllers\Backend\OfficeHourController;
use App\Http\Controllers\Backend\ContactFormController;
use App\Http\Controllers\Backend\MapSectionController;
use App\Http\Controllers\Backend\PortfolioController;
use App\Http\Controllers\HeroSectionController;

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

    // Process Management
    Route::middleware(['permission:process_management_access'])->group(function () {
        Route::resource('processes', ProcessController::class)
            ->names([
                'index' => 'admin.processes.index',
                'create' => 'admin.processes.create',
                'store' => 'admin.processes.store',
                'show' => 'admin.processes.show',
                'edit' => 'admin.processes.edit',
                'update' => 'admin.processes.update',
                'destroy' => 'admin.processes.destroy',
            ]);
    });

    // Stats Management
    Route::middleware(['permission:stat_management_access'])->group(function () {
        Route::resource('stats', StatController::class)
            ->names([
                'index' => 'admin.stats.index',
                'create' => 'admin.stats.create',
                'store' => 'admin.stats.store',
                'show' => 'admin.stats.show',
                'edit' => 'admin.stats.edit',
                'update' => 'admin.stats.update',
                'destroy' => 'admin.stats.destroy',
            ]);
        
        // Explicit route for viewing a single stat
        Route::get('stats/{stat}/view', [StatController::class, 'show'])->name('admin.stats.view');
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
        
        // Route for getting available services (without service details)
        Route::get('services/available', [ServiceController::class, 'getAvailableServices'])->name('admin.services.available');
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

    // Testimonials Management
    Route::middleware(['permission:testimonial_management_access'])->group(function () {
        Route::resource('testimonials', TestimonialController::class)
            ->names([
                'index' => 'admin.testimonials.index',
                'create' => 'admin.testimonials.create',
                'store' => 'admin.testimonials.store',
                'show' => 'admin.testimonials.show',
                'edit' => 'admin.testimonials.edit',
                'update' => 'admin.testimonials.update',
                'destroy' => 'admin.testimonials.destroy',
            ]);
        
        // Additional route for viewing a testimonial
        Route::get('testimonials/{testimonial}/view', [TestimonialController::class, 'show'])
            ->name('admin.testimonials.show');
    });

    // FAQ Management
    Route::middleware(['permission:faq_management_access'])->group(function () {
        Route::resource('faqs', FAQController::class)
            ->names([
                'index' => 'admin.faqs.index',
                'create' => 'admin.faqs.create',
                'store' => 'admin.faqs.store',
                'show' => 'admin.faqs.show',
                'edit' => 'admin.faqs.edit',
                'update' => 'admin.faqs.update',
                'destroy' => 'admin.faqs.destroy',
            ]);
    });

    // About Hero Management
Route::middleware(['permission:about_hero_view'])->group(function () {

    Route::resource('about-hero', AboutHeroController::class)->names([
        'index' => 'admin.about-hero.index',
        'store' => 'admin.about-hero.store',
        'update' => 'admin.about-hero.update',
        'show' => 'admin.about-hero.show',
        'edit' => 'admin.about-hero.edit',
        'destroy' => 'admin.about-hero.destroy',
    ])->only(['index', 'store', 'update', 'show', 'edit', 'destroy']);

});


    // Mission & Vision Section
    Route::middleware(['permission:mission_vision_view'])->group(function () {
        // View routes
        Route::get('mission-vision', [MissionVisionController::class, 'index'])
            ->name('admin.mission-vision.index');
            
        Route::get('mission-vision/{id}', [MissionVisionController::class, 'show'])
            ->name('admin.mission-vision.show');
            
        Route::get('mission-vision/{id}/edit', [MissionVisionController::class, 'edit'])
            ->name('admin.mission-vision.edit')
            ->middleware('permission:mission_vision_edit');
            
        // Create/Update/Delete routes with specific permissions
        Route::middleware(['permission:mission_vision_create'])->group(function () {
            Route::post('mission-vision', [MissionVisionController::class, 'store'])
                ->name('admin.mission-vision.store');
        });
        
        Route::middleware(['permission:mission_vision_edit'])->group(function () {
            Route::put('mission-vision/{id}', [MissionVisionController::class, 'update'])
                ->name('admin.mission-vision.update');
        });
        
        Route::middleware(['permission:mission_vision_delete'])->group(function () {
            Route::delete('mission-vision/{id}', [MissionVisionController::class, 'destroy'])
                ->name('admin.mission-vision.destroy');
        });
        
        // Additional route for getting mission/vision data for frontend
        Route::get('mission-vision/get-data', [MissionVisionController::class, 'getMissionVision'])
            ->name('admin.mission-vision.get-data');
    });

    // Footer Settings
Route::middleware(['permission:settings_management'])->group(function () {
    Route::resource('footer-settings', FooterSettingController::class)
        ->only(['index', 'store', 'update', 'show', 'edit'])
        ->names('admin.footer-settings');
});


    // Service Details Management
    Route::middleware(['permission:service_management_access'])->group(function () {
        // Custom routes must come before resource routes to avoid conflicts
        Route::get('service-details/available-services', [ServiceDetailController::class, 'getAvailableServices'])
            ->name('admin.service-details.available-services');
            
        Route::get('service-details/data', [ServiceDetailController::class, 'getData'])
            ->name('admin.service-details.data');
            
        Route::post('service-details/generate-slug', [ServiceDetailController::class, 'generateSlug'])
            ->name('admin.service-details.generate-slug');
            
        // Resource routes
        Route::resource('service-details', ServiceDetailController::class)
            ->except(['show'])
            ->names('admin.service-details');
            
        // Add show route for viewing service details
        Route::get('service-details/{service_detail}', [ServiceDetailController::class, 'show'])
            ->name('admin.service-details.show');
    });
    
    // Values Management
    Route::middleware(['permission:value_management_access'])->group(function () {
        Route::resource('values', ValueController::class)
            ->names([
                'index' => 'admin.values.index',
                'create' => 'admin.values.create',
                'store' => 'admin.values.store',
                'show' => 'admin.values.show',
                'edit' => 'admin.values.edit',
                'update' => 'admin.values.update',
                'destroy' => 'admin.values.destroy',
            ]);
    });

    // Timeline Events Management
    Route::middleware(['permission:timeline_management_access'])->group(function () {
        Route::resource('timeline-events', TimelineEventController::class)
            ->names([
                'index' => 'admin.timeline-events.index',
                'create' => 'admin.timeline-events.create',
                'store' => 'admin.timeline-events.store',
                'show' => 'admin.timeline-events.show',
                'edit' => 'admin.timeline-events.edit',
                'update' => 'admin.timeline-events.update',
                'destroy' => 'admin.timeline-events.destroy',
            ]);
    });
    
    Route::prefix('job-applications')->name('admin.job-applications.')->group(function () {
        // Index - List all job applications
        Route::get('/', [JobApplicationController::class, 'index'])
            ->name('index')
            ->middleware('permission:job_application_management_access');
            
        // View application details
        Route::get('{application}', [JobApplicationController::class, 'show'])
            ->name('show')
            ->middleware('permission:job_application_show');
            
        // Update application status
        Route::put('{application}', [JobApplicationController::class, 'update'])
            ->name('update')
            ->middleware('permission:job_application_edit');
            
        // Delete application
        Route::delete('{application}', [JobApplicationController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:job_application_delete');
            
        // Download resume
        Route::get('{application}/download-resume', [JobApplicationController::class, 'downloadResume'])
            ->name('downloadResume')
            ->middleware('permission:job_application_download');
            
        // Download cover letter
        Route::get('{application}/download-cover-letter', [JobApplicationController::class, 'downloadCoverLetter'])
            ->name('downloadCoverLetter')
            ->middleware('permission:job_application_download');
            
        // Update status via AJAX
        Route::post('{application}/update-status', [JobApplicationController::class, 'updateStatus'])
            ->name('update-status')
            ->middleware('permission:job_application_edit');
    });

    // Job Listings Management
    Route::middleware(['permission:job_listing_management_access'])->group(function () {
        Route::resource('job-listings', JobListingController::class)
            ->names([
                'index' => 'admin.job-listings.index',
                'create' => 'admin.job-listings.create',
                'store' => 'admin.job-listings.store',
                'edit' => 'admin.job-listings.edit',
                'update' => 'admin.job-listings.update',
                'destroy' => 'admin.job-listings.destroy',
                'show' => 'admin.job-listings.show',
            ]);
    });

    // Benefits Management
    Route::middleware(['permission:benefit_management_access'])->group(function () {
        Route::resource('benefits', BenefitController::class)
            ->names([
                'index' => 'admin.benefits.index',
                'create' => 'admin.benefits.create',
                'store' => 'admin.benefits.store',
                'show' => 'admin.benefits.show',
                'edit' => 'admin.benefits.edit',
                'update' => 'admin.benefits.update',
                'destroy' => 'admin.benefits.destroy'
            ]);
    });

    // Pricing Plans Management
    Route::middleware(['permission:pricing_plan_management_access'])->group(function () {
        Route::resource('pricing-plans', PricingPlanController::class)
            ->names([
                'index' => 'admin.pricing-plans.index',
                'create' => 'admin.pricing-plans.create',
                'store' => 'admin.pricing-plans.store',
                'show' => 'admin.pricing-plans.show',
                'edit' => 'admin.pricing-plans.edit',
                'update' => 'admin.pricing-plans.update',
                'destroy' => 'admin.pricing-plans.destroy',
            ]);
    });

    // Culture Management
    Route::middleware(['permission:culture_management_access'])->group(function () {
        Route::resource('cultures', CultureController::class)->names([
            'index' => 'admin.cultures.index',
            'create' => 'admin.cultures.create',
            'store' => 'admin.cultures.store',
            'show' => 'admin.cultures.show',
            'edit' => 'admin.cultures.edit',
            'update' => 'admin.cultures.update',
            'destroy' => 'admin.cultures.destroy'
        ]);
    });

    // Contact Information Management
    Route::middleware(['permission:contact_information_management_access'])->group(function () {
        Route::resource('contact-information', ContactInformationController::class)
            ->names([
                'index' => 'admin.contact-information.index',
                'create' => 'admin.contact-information.create',
                'store' => 'admin.contact-information.store',
                'show' => 'admin.contact-information.show',
                'edit' => 'admin.contact-information.edit',
                'update' => 'admin.contact-information.update',
                'destroy' => 'admin.contact-information.destroy',
            ]);
    
        // Update status
        Route::post('contact-information/{contactInformation}/update-status', [ContactInformationController::class, 'updateStatus'])
            ->name('admin.contact-information.update-status');
    });

    // Contact Forms Management
    Route::middleware(['permission:contact_form_management_access'])->group(function () {
        Route::get('contact-forms', [ContactFormController::class, 'index'])
            ->name('admin.contact-forms.index');
        Route::get('contact-forms/{contactForm}', [ContactFormController::class, 'show'])
            ->name('admin.contact-forms.show');
        Route::get('contact-forms/{contactForm}/edit', [ContactFormController::class, 'edit'])
            ->name('admin.contact-forms.edit');
        Route::put('contact-forms/{contactForm}', [ContactFormController::class, 'update'])
            ->name('admin.contact-forms.update');
        Route::delete('contact-forms/{contactForm}', [ContactFormController::class, 'destroy'])
            ->name('admin.contact-forms.destroy');

        // Mark as read
        Route::post('contact-forms/{contactForm}/mark-read', [ContactFormController::class, 'markAsRead'])
            ->name('admin.contact-forms.mark-read');
        
        // Reply to customer
        Route::post('contact-forms/{contactForm}/reply', [ContactFormController::class, 'reply'])
            ->name('admin.contact-forms.reply');
    });

    // Map Sections Management
    Route::middleware(['permission:map_section_management_access'])->group(function () {
        Route::get('map-sections', [MapSectionController::class, 'index'])
            ->name('admin.map-sections.index');
            
        Route::middleware(['permission:map_section_create'])->group(function () {
            Route::post('map-sections', [MapSectionController::class, 'store'])
                ->name('admin.map-sections.store');
        });
        
        Route::middleware(['permission:map_section_show'])->group(function () {
            Route::get('map-sections/{mapSection}', [MapSectionController::class, 'show'])
                ->name('admin.map-sections.show');
        });
        
        Route::middleware(['permission:map_section_edit'])->group(function () {
            Route::get('map-sections/{mapSection}/edit', [MapSectionController::class, 'edit'])
                ->name('admin.map-sections.edit');
            Route::put('map-sections/{mapSection}', [MapSectionController::class, 'update'])
                ->name('admin.map-sections.update');
            Route::post('map-sections/update-sort-order', [MapSectionController::class, 'updateSortOrder'])
                ->name('admin.map-sections.update-sort-order');
        });
        
        Route::middleware(['permission:map_section_delete'])->group(function () {
            Route::delete('map-sections/{mapSection}', [MapSectionController::class, 'destroy'])
                ->name('admin.map-sections.destroy');
        });
    });

    // Office Hours Management
    Route::middleware(['permission:office_hour_management_access'])->group(function () {
        Route::resource('office-hours', OfficeHourController::class)
            ->names([
                'index' => 'admin.office-hours.index',
                'create' => 'admin.office-hours.create',
                'store' => 'admin.office-hours.store',
                'show' => 'admin.office-hours.show',
                'edit' => 'admin.office-hours.edit',
                'update' => 'admin.office-hours.update',
                'destroy' => 'admin.office-hours.destroy',
            ]);
        
        // DataTables AJAX endpoint
        Route::get('office-hours/data', [OfficeHourController::class, 'index'])
            ->name('admin.office-hours.data')
            ->middleware('permission:office_hour_management_access');
        
        // Update status
        Route::post('office-hours/{officeHour}/update-status', [OfficeHourController::class, 'updateStatus'])
            ->name('admin.office-hours.update-status')
            ->middleware('permission:office_hour_edit');
        
        // Bulk update for office hours
        Route::post('office-hours/bulk-update', [OfficeHourController::class, 'bulkUpdate'])
            ->name('admin.office-hours.bulk-update')
            ->middleware('permission:office_hour_edit');
    });

    // Portfolio Management
    Route::middleware(['permission:portfolio_management_access'])->group(function () {
        Route::resource('portfolios', PortfolioController::class)
            ->except(['create'])
            ->names([
                'index' => 'admin.portfolios.index',
                'store' => 'admin.portfolios.store',
                'show' => 'admin.portfolios.show',
                'edit' => 'admin.portfolios.edit',
                'update' => 'admin.portfolios.update',
                'destroy' => 'admin.portfolios.destroy',
            ]);
        
        // DataTables AJAX endpoint
        Route::get('portfolios/data', [PortfolioController::class, 'getData'])
            ->name('admin.portfolios.data');
    });

    // Hero Section Management
    Route::middleware(['permission:hero_section_management_access'])->group(function () {
        Route::resource('hero-sections', HeroSectionController::class)
            ->names([
                'index' => 'hero-sections.index',
                'store' => 'hero-sections.store',
                'edit' => 'hero-sections.edit',
                'update' => 'hero-sections.update',
                'destroy' => 'hero-sections.destroy',
            ])->except(['create', 'show']);
    });
});
