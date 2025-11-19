@extends('frontend.layouts.master')
@section('title', $job->title . ' - ' . config('app.name'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/career_details.css') }}">

@endpush

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>{{ $job->title }}</h1>
                    <p class="lead">{{ $job->department }} Department</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Details Section -->
    <section class="job-details-section py-5">
        <div class="container">
            <div class="row">
                <!-- Main Job Content -->
                <div class="col-lg-8">
                    <div class="job-main-card">
                        <!-- Job Header -->
                        <div class="job-header">
                            <h1 class="job-title">{{ $job->title }}</h1>
                            <div class="job-meta">
                                <div class="job-meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $job->location }} @if($job->is_remote) / Remote @endif</span>
                                </div>
                                <div class="job-meta-item">
                                    <i class="fas fa-briefcase"></i>
                                    <span>{{ $job->type_display }}</span>
                                </div>
                                <div class="job-meta-item">
                                    <i class="fas fa-wallet"></i>
                                    <span>{{ $job->salary_range }}</span>
                                </div>
                                <div class="job-meta-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Apply before {{ \Carbon\Carbon::parse($job->application_deadline)->format('M d, Y') }}</span>
                                </div>
                            </div>
                            <div class="job-tags">
                                @if(!empty($job->tags) && (is_array($job->tags) || is_object($job->tags)))
                                    @foreach((array)$job->tags as $tag)
                                        @if(!empty(trim($tag)))
                                            <span class="job-tag">{{ $tag }}</span>
                                        @endif
                                    @endforeach
                                @else
                                    @if(!empty($job->department))
                                        <span class="job-tag">{{ $job->department }}</span>
                                    @endif
                                    <span class="job-tag">{{ $job->job_type }}</span>
                                    @if($job->is_remote)
                                        <span class="job-tag">Remote</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                        
                        <!-- Job Body -->
                        <div class="job-body">
                            <!-- Job Description -->
                            <div class="mb-5">
                                <h3 class="section-title">Job Description</h3>
                                <div class="job-description">
                                    {!! nl2br(e($job->description)) !!}
                                </div>
                            </div>
                            
                            @if(count($job->responsibilities_list) > 0)
                            <!-- Responsibilities -->
                            <div class="mb-5">
                                <h3 class="section-title">Key Responsibilities</h3>
                                <ul class="responsibilities-list">
                                    @foreach($job->responsibilities_list as $responsibility)
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span>{{ $responsibility }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            
                            @if(count($job->requirements_list) > 0)
                            <!-- Requirements -->
                            <div class="mb-5">
                                <h3 class="section-title">Requirements</h3>
                                <ul class="requirements-list">
                                    @foreach($job->requirements_list as $requirement)
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span>{{ $requirement }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            
                            @if(count($job->benefits_list) > 0)
                            <!-- Benefits -->
                            <div>
                                <h3 class="section-title">What We Offer</h3>
                                <div class="job-description">
                                    <ul>
                                        @foreach($job->benefits_list as $benefit)
                                        <li>{{ $benefit }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Job Sidebar -->
                <div class="col-lg-4">
                    <div class="job-sidebar-card">
                        <!-- Apply Section -->
                        <div class="sidebar-section">
                            <a href="{{ route('job-applications.create', $job->id) }}" class="btn btn-apply w-100">
                                <i class="fas fa-paper-plane me-2"></i> Apply Now
                            </a>
                            <p class="text-muted small mt-2 text-center">
                                <i class="far fa-clock me-1"></i> 
                                Apply before {{ \Carbon\Carbon::parse($job->application_deadline)->format('M d, Y') }}
                            </p>
                        </div>
                        
                        <!-- Job Overview -->
                        <div class="sidebar-section">
                            <h4 class="sidebar-title">
                                <i class="fas fa-info-circle"></i>
                                Job Overview
                            </h4>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>Department:</strong> 
                                    <span class="float-end">{{ $job->department }}</span>
                                </li>
                                <li class="mb-2">
                                    <strong>Job Type:</strong> 
                                    <span class="float-end">{{ ucfirst($job->job_type) }}
                                        @if($job->is_remote) / Remote @endif
                                    </span>
                                </li>
                                <li class="mb-2">
                                    <strong>Location:</strong> 
                                    <span class="float-end">{{ $job->location }}</span>
                                </li>
                                <li class="mb-2">
                                    <strong>Salary:</strong> 
                                    <span class="float-end">{{ $job->salary_range }}</span>
                                </li>
                                <li class="mb-2">
                                    <strong>Posted:</strong> 
                                    <span class="float-end">{{ $job->created_at->diffForHumans() }}</span>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Share Job -->
                        <div class="sidebar-section">
                            <h4 class="sidebar-title">
                                <i class="fas fa-share-alt"></i>
                                Share This Job
                            </h4>
                            @php
                                $shareText = urlencode("Check out this job opening at " . config('app.name') . ": " . $job->title);
                                $shareUrl = urlencode(route('career.details', $job->slug));
                            @endphp
                            <div class="d-flex gap-2">
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary btn-sm flex-fill"
                                   title="Share on LinkedIn">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $shareUrl }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary btn-sm flex-fill"
                                   title="Share on Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" 
                                   target="_blank" 
                                   class="btn btn-outline-primary btn-sm flex-fill"
                                   title="Share on Facebook">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="mailto:?subject={{ urlencode('Job Opportunity: ' . $job->title) }}&body={{ $shareText }}%0A%0A{{ $shareUrl }}" 
                                   class="btn btn-outline-primary btn-sm flex-fill"
                                   title="Share via Email">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedJobs->count() > 0)
    <!-- Related Jobs Section -->
    <section class="related-jobs-section py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Other Open Positions</h2>
                    <p class="text-muted">Explore more career opportunities at {{ config('app.name') }}</p>
                </div>
            </div>
            <div class="row">
                @foreach($relatedJobs as $relatedJob)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="job-card h-100">
                        <div class="job-card-header">
                            <h4 class="job-card-title">{{ $relatedJob->title }}</h4>
                            <div class="job-card-company">{{ config('app.name') }}</div>
                            <div class="job-card-meta">
                                <span><i class="fas fa-map-marker-alt me-1"></i> {{ $relatedJob->location }}@if($relatedJob->is_remote) / Remote @endif</span>
                                <span><i class="fas fa-briefcase me-1"></i> {{ ucfirst($relatedJob->job_type) }}</span>
                            </div>
                        </div>
                        <div class="job-card-body">
                            @if(strlen($relatedJob->short_description) > 0)
                                <p class="job-card-description">{{ $relatedJob->short_description }}</p>
                            @else
                                <p class="job-card-description">{{ Str::limit(strip_tags($relatedJob->description), 120) }}</p>
                            @endif
                            
                            @if(count($relatedJob->tags) > 0)
                            <div class="job-card-tags">
                                @foreach(array_slice($relatedJob->tags, 0, 3) as $tag)
                                    <span class="job-card-tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="text-muted small">
                                    <i class="far fa-clock me-1"></i> 
                                    Apply by {{ \Carbon\Carbon::parse($relatedJob->application_deadline)->format('M d, Y') }}
                                </span>
                                <a href="{{ route('career.details', $relatedJob->slug) }}" class="btn btn-sm btn-outline-primary">
                                    View Details <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($relatedJobs->hasMorePages())
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <a href="{{ route('career.index') }}" class="btn btn-primary">
                        View All Open Positions <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section class="cta-section py-5" style="background-color: #032a50; color: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="mb-3">Ready to Transform Your Business?</h2>
                    <p class="mb-4 mb-lg-0">Get started with our expert IT solutions today and take your business to the
                        next level.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact.index') }}" class="btn btn-light btn-lg">Get Started Now</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/career_details.js') }}"></script>
@endpush