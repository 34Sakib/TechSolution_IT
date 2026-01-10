<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar Toggle Button -->
<button class="sidebar-toggle" id="sidebarToggle" type="button">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('welcome') }}"><h3><i class="fas fa-code me-2"></i> CodexLabAsia</h3></a>
    </div>

    <div class="sidebar-menu">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- User & Team Dropdown -->
            <li class="nav-item">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/users*', 'admin/team-members*') ? 'active' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#userMenu"
                   role="button"
                   aria-expanded="{{ request()->is('admin/users*', 'admin/team-members*') ? 'true' : 'false' }}">
                    <i class="fas fa-users"></i>
                    <span>User & Team</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('admin/users*', 'admin/team-members*') ? 'show' : '' }}" id="userMenu">
                    <ul class="sub-menu">
                        <li><a class="{{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users ({{ \App\Models\User::count() }})</a></li>
                        <li><a class="{{ request()->is('admin/team-members*') ? 'active' : '' }}" href="{{ route('admin.team-members.index') }}">Team Members ({{ \App\Models\TeamMember::count() }})</a></li>
                    </ul>
                </div>
            </li>

            <!-- Projects & Stats Dropdown -->
            <li class="nav-item">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/projects*', 'admin/stats*') ? 'active' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#projectMenu"
                   role="button"
                   aria-expanded="{{ request()->is('admin/projects*', 'admin/stats*') ? 'true' : 'false' }}">
                    <i class="fas fa-project-diagram"></i>
                    <span>Projects & Stats</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('admin/projects*', 'admin/stats*') ? 'show' : '' }}" id="projectMenu">
                    <ul class="sub-menu">
                        <li><a class="{{ request()->is('admin/projects*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">Projects ({{ \App\Models\Project::count() }})</a></li>
                        <li><a class="{{ request()->is('admin/stats*') ? 'active' : '' }}" href="{{ route('admin.stats.index') }}">Stats ({{ \App\Models\Stat::count() }})</a></li>
                    </ul>
                </div>
            </li>

            <!-- Career Management -->
            @can('job_listing_management_access')
            <li class="nav-item">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/job-listings*', 'admin/job-applications*') ? 'active' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#careerMenu"
                   role="button"
                   aria-expanded="{{ request()->is('admin/job-listings*', 'admin/job-applications*') ? 'true' : 'false' }}">
                    <i class="fas fa-briefcase"></i>
                    <span>Career</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('admin/job-listings*', 'admin/job-applications*') ? 'show' : '' }}" id="careerMenu">
                    <ul class="sub-menu">
                        <li>
                            <a class="nav-link {{ request()->is('admin/job-listings*') ? 'active' : '' }}" 
                               href="{{ route('admin.job-listings.index') }}">
                                <i class="fas fa-list"></i>
                                <span>Job Listings</span>
                            </a>
                        </li>
                        @can('job_application_management_access')
                        <li>
                            <a class="nav-link {{ request()->is('admin/job-applications*') ? 'active' : '' }}" 
                               href="{{ route('admin.job-applications.index') }}">
                                <i class="fas fa-file-alt"></i>
                                <span>Job Applications</span>
                                <span class="badge bg-primary float-end">{{ \App\Models\JobApplication::count() }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcan

            <!-- Website Content Dropdown -->
            <li class="nav-item">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/services*', 'admin/service-details*', 'admin/processes*', 'admin/about-hero*', 'admin/faqs*', 'admin/mission-vision*', 'admin/values*', 'admin/timeline-events*', 'admin/testimonials*', 'admin/pricing-plans*', 'admin/benefits*', 'admin/cultures*', 'admin/portfolios*', 'admin/hero-sections*') ? 'active' : '' }}" 
                   data-bs-toggle="collapse" 
                   data-bs-target="#contentMenu"
                   role="button"
                   aria-expanded="{{ request()->is('admin/services*', 'admin/service-details*', 'admin/processes*', 'admin/about-hero*', 'admin/faqs*', 'admin/mission-vision*', 'admin/values*', 'admin/timeline-events*', 'admin/testimonials*', 'admin/pricing-plans*', 'admin/benefits*', 'admin/cultures*', 'admin/portfolios*', 'admin/hero-sections*') ? 'true' : 'false' }}">
                    <i class="fas fa-cogs"></i>
                    <span>Website Content</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('admin/services*', 'admin/service-details*', 'admin/processes*', 'admin/about-hero*', 'admin/faqs*', 'admin/mission-vision*', 'admin/values*', 'admin/timeline-events*', 'admin/testimonials*', 'admin/pricing-plans*', 'admin/benefits*', 'admin/cultures*', 'admin/portfolios*', 'admin/hero-sections*') ? 'show' : '' }}" id="contentMenu">
                    <ul class="sub-menu">
                        @can('hero_section_management_access')
                        <li><a class="{{ request()->is('admin/hero-sections*') ? 'active' : '' }}" href="{{ route('hero-sections.index') }}">Hero Section ({{ \App\Models\HeroSection::count() }})</a></li>
                        @endcan
                        
                        <li><a class="{{ request()->is('admin/services*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">Services ({{ \App\Models\Service::count() }})</a></li>
                        
                        @can('service_management_access')
                        <li><a class="{{ request()->is('admin/service-details*') ? 'active' : '' }}" href="{{ route('admin.service-details.index') }}">Service Details ({{ \App\Models\ServiceDetail::count() }})</a></li>
                        @endcan

                        @can('process_management_access')
                        <li><a class="{{ request()->is('admin/processes*') ? 'active' : '' }}" href="{{ route('admin.processes.index') }}">Our Process ({{ \App\Models\Process::count() }})</a></li>
                        @endcan

                        @can('about_hero_view')
                        <li><a class="{{ request()->is('admin/about-hero*') ? 'active' : '' }}" href="{{ route('admin.about-hero.index') }}">About Hero ({{ \App\Models\AboutHero::count() }})</a></li>
                        @endcan

                        @can('faq_management_access')
                        <li><a class="{{ request()->is('admin/faqs*') ? 'active' : '' }}" href="{{ route('admin.faqs.index') }}">FAQs ({{ \App\Models\FAQ::count() }})</a></li>
                        @endcan
                        
                        @can('mission_vision_view')
                        <li><a class="{{ request()->is('admin/mission-vision*') ? 'active' : '' }}" href="{{ route('admin.mission-vision.index') }}">Mission & Vision ({{ \App\Models\MissionVision::count() }})</a></li>
                        @endcan

                        @can('value_management_access')
                        <li><a class="{{ request()->is('admin/values*') ? 'active' : '' }}" href="{{ route('admin.values.index') }}">Core Values ({{ \App\Models\Value::count() }})</a></li>
                        @endcan

                        @can('timeline_management_access')
                        <li><a class="{{ request()->is('admin/timeline-events*') ? 'active' : '' }}" href="{{ route('admin.timeline-events.index') }}">Timeline Events ({{ \App\Models\TimelineEvent::count() }})</a></li>
                        @endcan

                        @can('testimonial_management_access')
                        <li><a class="{{ request()->is('admin/testimonials*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}">Testimonials ({{ \App\Models\Testimonial::count() }})</a></li>
                        @endcan

                        @can('pricing_plan_management_access')
                        <li><a class="{{ request()->is('admin/pricing-plans*') ? 'active' : '' }}" href="{{ route('admin.pricing-plans.index') }}">Pricing Plans ({{ \App\Models\PricingPlan::count() }})</a></li>
                        @endcan

                        @can('benefit_management_access')
                        <li><a class="{{ request()->is('admin/benefits*') ? 'active' : '' }}" href="{{ route('admin.benefits.index') }}">Benefits ({{ \App\Models\Benefit::count() }})</a></li>
                        @endcan

                        @can('culture_management_access')
                        <li><a class="{{ request()->is('admin/cultures*') ? 'active' : '' }}" href="{{ route('admin.cultures.index') }}">Cultures ({{ \App\Models\Culture::count() }})</a></li>
                        @endcan

                        @can('portfolio_management_access')
                        <li><a class="{{ request()->is('admin/portfolios*') ? 'active' : '' }}" href="{{ route('admin.portfolios.index') }}">Portfolios ({{ \App\Models\Portfolio::count() }})</a></li>
                        @endcan

                    </ul>
                </div>
            </li>

            <!-- Contact Info Dropdown -->  
            @canany(['office_hour_management_access', 'contact_information_management_access', 'contact_form_management_access', 'map_section_management_access'])  
            <li class="nav-item">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/office-hours*', 'admin/contact-information*', 'admin/contact-forms*', 'admin/map-sections*') ? 'active' : '' }}"  
                   data-bs-toggle="collapse"  
                   data-bs-target="#contactInfoMenu"
                   role="button"
                   aria-expanded="{{ request()->is('admin/office-hours*', 'admin/contact-information*', 'admin/contact-forms*', 'admin/map-sections*') ? 'true' : 'false' }}">
                    <i class="fas fa-address-book"></i>
                    <span>Contact Info</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('admin/office-hours*', 'admin/contact-information*', 'admin/contact-forms*', 'admin/map-sections*') ? 'show' : '' }}" id="contactInfoMenu">  
                    <ul class="sub-menu">
                        @can('office_hour_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/office-hours*') ? 'active' : '' }}"  
                               href="{{ route('admin.office-hours.index') }}">
                                <i class="far fa-clock"></i>
                                <span>Office Hours</span>
                            </a>
                        </li>  
                        @endcan
                        
                        @can('contact_information_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/contact-information*') ? 'active' : '' }}"  
                               href="{{ route('admin.contact-information.index') }}">
                                <i class="fas fa-info-circle"></i>
                                <span>Contact Information</span>
                            </a>
                        </li>  
                        @endcan
                        
                        @can('map_section_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/map-sections*') ? 'active' : '' }}"  
                               href="{{ route('admin.map-sections.index') }}">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>Map Sections</span>
                            </a>
                        </li>  
                        @endcan
                        
                        @can('contact_form_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/contact-forms*') ? 'active' : '' }}"  
                               href="{{ route('admin.contact-forms.index') }}">
                                <i class="fas fa-envelope"></i>
                                <span>Contact Forms</span>
                                <span class="badge bg-warning float-end">{{ \App\Models\ContactForm::where('is_read', false)->count() }}</span>  
                            </a>
                        </li>  
                        @endcan
                    </ul>  
                </div>  
            </li>
            @endcan

            <!-- Settings -->
            @can('settings_management')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.footer-settings.index') }}">
                    <i class="fas fa-cog"></i>
                    <span>Footer Settings</span>
                </a>
            </li>
            @endcan

        </ul>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.getElementById('page-content-wrapper');
    
    function toggleSidebar() {
        sidebar.classList.toggle('mobile-open');
        sidebarOverlay.classList.toggle('active');
        
        // Prevent body scroll when sidebar is open on mobile
        if (sidebar.classList.contains('mobile-open')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }
    
    function closeSidebar() {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    // Toggle sidebar with button
    sidebarToggle.addEventListener('click', toggleSidebar);
    
    // Close sidebar with overlay
    sidebarOverlay.addEventListener('click', closeSidebar);
    
    // Close sidebar on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('mobile-open')) {
            closeSidebar();
        }
    });
    
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth > 992) {
                closeSidebar();
            }
        }, 250);
    });
    
    // Initialize Bootstrap collapse components for sidebar dropdowns
    const sidebarDropdowns = document.querySelectorAll('.sidebar .collapse');
    sidebarDropdowns.forEach(collapseElement => {
        new bootstrap.Collapse(collapseElement, {
            toggle: false
        });
    });
    
    // Handle dropdown toggles in sidebar with proper Bootstrap integration
    const dropdownToggles = document.querySelectorAll('.sidebar .dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const targetId = this.getAttribute('data-bs-target') || this.getAttribute('href');
            const targetMenu = document.querySelector(targetId);
            
            if (targetMenu) {
                const bsCollapse = bootstrap.Collapse.getInstance(targetMenu);
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                
                // Close all other dropdowns first
                dropdownToggles.forEach(otherToggle => {
                    if (otherToggle !== this) {
                        const otherId = otherToggle.getAttribute('data-bs-target') || otherToggle.getAttribute('href');
                        const otherMenu = document.querySelector(otherId);
                        if (otherMenu) {
                            const otherBsCollapse = bootstrap.Collapse.getInstance(otherMenu);
                            if (otherBsCollapse) {
                                otherBsCollapse.hide();
                            }
                            otherToggle.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
                
                // Toggle current dropdown using Bootstrap
                if (bsCollapse) {
                    if (isExpanded) {
                        bsCollapse.hide();
                        this.setAttribute('aria-expanded', 'false');
                    } else {
                        bsCollapse.show();
                        this.setAttribute('aria-expanded', 'true');
                    }
                }
            }
        });
    });
    
    // Listen to Bootstrap collapse events to update aria-expanded
    sidebarDropdowns.forEach(collapseElement => {
        collapseElement.addEventListener('show.bs.collapse', function() {
            const toggle = document.querySelector(`[data-bs-target="#${this.id}"]`) || 
                           document.querySelector(`[href="#${this.id}"]`);
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
        
        collapseElement.addEventListener('hide.bs.collapse', function() {
            const toggle = document.querySelector(`[data-bs-target="#${this.id}"]`) || 
                           document.querySelector(`[href="#${this.id}"]`);
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });
});
</script>
