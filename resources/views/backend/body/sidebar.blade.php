<!-- Sidebar Toggle Button -->
<div class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-code me-2"></i> TechSolutions</h3>
    </div>

    <div class="sidebar-menu">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <!-- User & Team Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#userMenu">
                    <i class="fas fa-users"></i> User & Team
                </a>
                <div class="collapse" id="userMenu">
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.users.index') }}">Users ({{ \App\Models\User::count() }})</a></li>
                        <li><a href="{{ route('admin.team-members.index') }}">Team Members ({{ \App\Models\TeamMember::count() }})</a></li>
                    </ul>
                </div>
            </li>

            <!-- Projects & Stats Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#projectMenu">
                    <i class="fas fa-project-diagram"></i> Projects & Stats
                </a>
                <div class="collapse" id="projectMenu">
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.projects.index') }}">Projects ({{ \App\Models\Project::count() }})</a></li>
                        <li><a href="{{ route('admin.stats.index') }}">Stats ({{ \App\Models\Stat::count() }})</a></li>
                    </ul>
                </div>
            </li>

            <!-- Career Management -->
            @can('job_listing_management_access')
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/job-listings*') ? 'active' : '' }}" 
                   data-bs-toggle="collapse" 
                   href="#careerMenu">
                    <i class="fas fa-briefcase"></i> Career
                </a>
                <div class="collapse {{ request()->is('admin/job-listings*') ? 'show' : '' }}" id="careerMenu">
                    <ul class="sub-menu">
                        <li>
                            <a class="nav-link {{ request()->is('admin/job-listings*') ? 'active' : '' }}" 
                               href="{{ route('admin.job-listings.index') }}">
                                <i class="fas fa-list"></i> Job Listings
                            </a>
                        </li>
                        @can('job_application_management_access')
                        <li>
                            <a class="nav-link {{ request()->is('admin/job-applications*') ? 'active' : '' }}" 
                               href="{{ route('admin.job-applications.index') }}">
                                <i class="fas fa-file-alt"></i> Job Applications
                                <span class="badge bg-primary float-end">{{ \App\Models\JobApplication::count() }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </li>
            @endcan

            <!-- Website Content Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#contentMenu">
                    <i class="fas fa-cogs"></i> Website Content
                </a>
                <div class="collapse" id="contentMenu">
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.services.index') }}">Services ({{ \App\Models\Service::count() }})</a></li>

                        @can('process_management_access')
                        <li><a href="{{ route('admin.processes.index') }}">Our Process ({{ \App\Models\Process::count() }})</a></li>
                        @endcan

                        @can('about_hero_view')
                        <li><a href="{{ route('admin.about-hero.index') }}">About Hero ({{ \App\Models\AboutHero::count() }})</a></li>
                        @endcan

                        @can('faq_management_access')
                        <li><a href="{{ route('admin.faqs.index') }}">FAQs ({{ \App\Models\FAQ::count() }})</a></li>
                        @endcan
                        
                        @can('mission_vision_view')
                        <li><a href="{{ route('admin.mission-vision.index') }}">Mission & Vision ({{ \App\Models\MissionVision::count() }})</a></li>
                        @endcan

                        @can('value_management_access')
                        <li><a href="{{ route('admin.values.index') }}">Core Values ({{ \App\Models\Value::count() }})</a></li>
                        @endcan

                        @can('timeline_management_access')
                        <li><a href="{{ route('admin.timeline-events.index') }}">Timeline Events ({{ \App\Models\TimelineEvent::count() }})</a></li>
                        @endcan

                        @can('testimonial_management_access')
                        <li><a href="{{ route('admin.testimonials.index') }}">Testimonials ({{ \App\Models\Testimonial::count() }})</a></li>
                        @endcan

                        @can('pricing_plan_management_access')
                        <li><a href="{{ route('admin.pricing-plans.index') }}">Pricing Plans ({{ \App\Models\PricingPlan::count() }})</a></li>
                        @endcan

                        @can('benefit_management_access')
                        <li><a href="{{ route('admin.benefits.index') }}">Benefits ({{ \App\Models\Benefit::count() }})</a></li>
                        @endcan

                        @can('culture_management_access')
                        <li><a href="{{ route('admin.cultures.index') }}">Cultures ({{ \App\Models\Culture::count() }})</a></li>
                        @endcan

                    </ul>
                </div>
            </li>

            <!-- Contact Info Dropdown -->  
            @canany(['office_hour_management_access', 'contact_information_management_access', 'contact_form_management_access', 'map_section_management_access'])  
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ request()->is('admin/office-hours*', 'admin/contact-information*', 'admin/contact-forms*', 'admin/map-sections*') ? 'active' : '' }}"  
                   data-bs-toggle="collapse"  
                   href="#contactInfoMenu">
                    <i class="fas fa-address-book"></i> Contact Info  
                </a>
                <div class="collapse {{ request()->is('admin/office-hours*', 'admin/contact-information*', 'admin/contact-forms*', 'admin/map-sections*') ? 'show' : '' }}" id="contactInfoMenu">  
                    <ul class="sub-menu">
                        @can('office_hour_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/office-hours*') ? 'active' : '' }}"  
                               href="{{ route('admin.office-hours.index') }}">
                                <i class="far fa-clock"></i> Office Hours  
                            </a>
                        </li>  
                        @endcan
                        
                        @can('contact_information_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/contact-information*') ? 'active' : '' }}"  
                               href="{{ route('admin.contact-information.index') }}">
                                <i class="fas fa-info-circle"></i> Contact Information  
                            </a>
                        </li>  
                        @endcan
                        
                        @can('map_section_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/map-sections*') ? 'active' : '' }}"  
                               href="{{ route('admin.map-sections.index') }}">
                                <i class="fas fa-map-marked-alt"></i> Map Sections  
                            </a>
                        </li>  
                        @endcan
                        
                        @can('contact_form_management_access')  
                        <li>  
                            <a class="nav-link {{ request()->is('admin/contact-forms*') ? 'active' : '' }}"  
                               href="{{ route('admin.contact-forms.index') }}">
                                <i class="fas fa-envelope"></i> Contact Forms  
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
                    <i class="fas fa-cog"></i> Footer Settings
                </a>
            </li>
            @endcan

        </ul>
    </div>
</div>
<script>
document.getElementById("sidebarToggle").addEventListener("click", function () {
    document.getElementById("sidebar").classList.toggle("collapsed");
});
</script>
