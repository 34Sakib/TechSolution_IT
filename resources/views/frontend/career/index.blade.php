@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/career.css') }}">
@endpush

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Join Our Team</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Build your career with innovative
                        projects and a supportive team</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Why Work With Us</h2>
                    <p class="text-muted">We offer more than just a job - we offer a career with purpose</p>
                </div>
            </div>
            <div class="row">
                @forelse($benefits as $benefit)
                    <div class="col-lg-4 col-md-6 mb-4 fade-in">
                        <div class="benefit-card">
                            <div class="benefit-icon">
                                @if ($benefit->icon)
                                    <i class="{{ $benefit->icon }}"></i>
                                @else
                                    <i class="fas fa-check-circle"></i>
                                @endif
                            </div>
                            <h4>{{ $benefit->title }}</h4>
                            <p>{{ $benefit->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No benefits available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Careers Section -->
    <section class="careers-section">
        <div class="container">
            <!-- Section Header -->
            <div class="row justify-content-center mb-6">
                <div class="col-lg-8 text-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 mb-3 rounded-pill fw-normal">We're
                        Hiring</span>
                    <h2 class="display-5 fw-bold text-dark mb-3">Open <span class="text-primary">Positions</span></h2>
                    <p class="lead text-muted mb-4">Be part of something great. We're always looking for talented
                        individuals to join our growing team of innovators and problem-solvers.</p>
                    <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
                        <div class="d-flex align-items-center text-muted">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Competitive Salary</span>
                        </div>
                        <div class="d-flex align-items-center text-muted">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Flexible Hours</span>
                        </div>
                        <div class="d-flex align-items-center text-muted">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Remote Options</span>
                        </div>
                    </div>
                    <div class="divider"></div>
                </div>
            </div>

            <!-- Job Listings -->
            <div class="row g-4 justify-content-center">
                @forelse($jobListings as $job)
                    @php
                        // Determine card color based on job type
                        $cardClass = 'job-card-primary';
                        $btnClass = 'btn-primary';
                        
                        if (str_contains(strtolower($job->job_type), 'part')) {
                            $cardClass = 'job-card-success';
                            $btnClass = 'btn-success';
                        } elseif (str_contains(strtolower($job->job_type), 'contract')) {
                            $cardClass = 'job-card-warning';
                            $btnClass = 'btn-warning';
                        } elseif (str_contains(strtolower($job->job_type), 'intern')) {
                            $cardClass = 'job-card-info';
                            $btnClass = 'btn-info';
                        }
                        
                        // Get first 3-5 tags or skills
                        $tags = $job->tags ? array_slice($job->tags, 0, 5) : [];
                    @endphp
                    
                    <div class="col-lg-8">
                        <div class="job-card {{ $cardClass }}">
                            <div class="card-body p-4 p-lg-5">
                                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="company-logo">
                                                <i class="fas fa-briefcase"></i>
                                            </div>
                                            <div>
                                                <h3 class="h4 mb-1">{{ $job->title }}</h3>
                                                <p class="mb-0 text-muted">{{ $job->department }} Department</p>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex flex-wrap gap-3 mb-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-map-marker-alt me-2"></i>
                                                <span>{{ $job->location }} @if($job->is_remote) / Remote @endif</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-briefcase me-2"></i>
                                                <span>{{ ucfirst($job->job_type) }}</span>
                                            </div>
                                            @if($job->salary_range)
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-money-bill-wave me-2"></i>
                                                <span>{{ $job->salary_range }}</span>
                                            </div>
                                            @endif
                                        </div>
                                        
                                        @if($job->short_description)
                                            <p class="mb-4">{{ $job->short_description }}</p>
                                        @else
                                            <p class="mb-4">{{ Str::limit(strip_tags($job->description), 200) }}</p>
                                        @endif
                                        
                                        @if(count($tags) > 0)
                                        <div class="d-flex flex-wrap gap-2 mb-4">
                                            @foreach($tags as $tag)
                                                <span class="skill-tag">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <div class="d-flex flex-column w-100 w-lg-auto gap-2 mt-3 mt-lg-0">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                            <i class="far fa-clock me-1"></i> {{ $job->created_at->diffForHumans() }}
                                        </span>
                                        <a href="{{ route('career.details', $job->slug) }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                                            <i class="far fa-eye me-2"></i> View Details
                                        </a>
                                        <a href="{{ route('job-applications.create', $job->id) }}" class="btn btn-primary d-flex align-items-center justify-content-center">
                                            <i class="far fa-paper-plane me-2"></i> Apply Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info">
                            <h4 class="alert-heading">No Open Positions</h4>
                            <p>There are currently no open positions. Please check back later or subscribe to our newsletter to be notified of new opportunities.</p>
                        </div>
                    </div>
                @endforelse
                
                <!-- Pagination -->
                @if($jobListings->hasPages())
                    <div class="col-12 mt-4">
                        <nav aria-label="Job listings pagination">
                            <ul class="pagination justify-content-center">
                                @if($jobListings->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">Previous</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $jobListings->previousPageUrl() }}" rel="prev">Previous</a>
                                    </li>
                                @endif
                                
                                @foreach($jobListings->getUrlRange(1, $jobListings->lastPage()) as $page => $url)
                                    @if($page == $jobListings->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach
                                
                                @if($jobListings->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $jobListings->nextPageUrl() }}" rel="next">Next</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">Next</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                @endif
            </div>

            <!-- CTA Section -->
            <div class="row mt-6">
                <div class="col-12">
                    <div class="cta-section">
                        <div class="cta-content">
                            <h3 class="h2 fw-bold mb-4">Think You'd Be a Good Fit?</h3>
                            <p class="lead">We're always on the lookout for talented individuals who are passionate about
                                making an impact. Even if you don't see the perfect role, we'd love to hear from you.</p>
                            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                                <a href="{{ route('contact.index') }}"
                                    class="btn btn-light btn-lg px-4 py-3 fw-medium d-inline-flex align-items-center">
                                    <i class="far fa-paper-plane me-2"></i> Send Your Resume
                                </a>
                                <a href="{{ route('contact.index') }}"
                                    class="btn btn-outline-light btn-lg px-4 py-3 fw-medium d-inline-flex align-items-center">
                                    <i class="fas fa-comments me-2"></i> Talk to Our Team
                                </a>
                            </div>
                            <div class="mt-4 small opacity-75">
                                <i class="fas fa-info-circle me-1"></i> We'll review your application and get back to you
                                soon
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Culture Section -->
    <section class="culture-section py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Work Culture</h2>
                    <p class="text-muted">What makes TechSolutions a great place to work</p>
                </div>
            </div>
            <div class="row">
                @forelse($cultures as $culture)
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            @if($culture->icon)
                                <i class="{{ $culture->icon }}"></i>
                            @else
                                <i class="fas fa-star"></i>
                            @endif
                        </div>
                        <h4>{{ $culture->title }}</h4>
                        @if($culture->description)
                            <p>{{ $culture->description }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No culture items available at the moment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/career.js') }}"></script>
@endpush
