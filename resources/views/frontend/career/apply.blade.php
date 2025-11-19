@extends('frontend.layouts.master')
@section('title', 'Apply for ' . $job->title . ' - ' . config('app.name'))

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/css/apply.css') }}">
<style>
    .job-summary {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
    }
    .job-summary h3 {
        color: #2c3e50;
        margin-bottom: 15px;
    }
    .job-meta {
        margin-bottom: 15px;
    }
    .job-meta-item {
        display: flex;
        margin-bottom: 8px;
        align-items: center;
    }
    .job-meta-item i {
        width: 24px;
        color: #3498db;
        margin-right: 10px;
    }
    .required-field::after {
        content: " *";
        color: #e74c3c;
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="job-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('welcome') }}"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('career.index') }}">Careers</a></li>
                <li class="breadcrumb-item active" aria-current="page">Apply Now</li>
            </ol>
        </nav>
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1>Apply for {{ $job->title }}</h1>
                <p class="lead">{{ $job->short_description ?? 'Join our team and help build the future of technology' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Application Form -->
<section class="application-section py-5">
    <div class="container">
        <div class="row">
            <!-- Job Summary -->
            <div class="col-lg-4 mb-4">
                <div class="job-summary">
                    <h3>Job Summary</h3>
                    <div class="job-meta">
                        <div class="job-meta-item">
                            <i class="fas fa-briefcase"></i>
                            <span><strong>Department:</strong> {{ $job->department }}</span>
                        </div>
                        <div class="job-meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Location:</strong> 
                                {{ $job->is_remote ? 'Remote' : $job->location }}
                                {{ $job->is_remote && $job->location ? ' - ' . $job->location : '' }}
                            </span>
                        </div>
                        <div class="job-meta-item">
                            <i class="far fa-clock"></i>
                            <span><strong>Job Type:</strong> {{ ucfirst($job->job_type) }}</span>
                        </div>
                        <div class="job-meta-item">
                            <i class="far fa-calendar-alt"></i>
                            <span><strong>Posted:</strong> {{ $job->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="job-meta-item">
                            <i class="far fa-calendar-times"></i>
                            <span><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->application_deadline)->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <a href="{{ route('career.details', $job->slug) }}" class="btn btn-outline-primary w-100">
                        <i class="far fa-eye me-2"></i> View Job Details
                    </a>
                </div>

                <!-- Application Tips -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-lightbulb me-2"></i>Application Tips</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Ensure your resume is up-to-date</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Highlight relevant experience</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Double-check for any errors</li>
                            <li><i class="fas fa-check-circle text-success me-2"></i> Customize your cover letter</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Application Form -->
            <div class="col-lg-8">
                <div class="application-card">
                    <div class="application-header">
                        <h2 class="application-title">Job Application</h2>
                        <p class="application-subtitle">Complete the form below to apply for <strong>{{ $job->title }}</strong></p>
                    </div>
                    <div class="application-body">
                        <meta name="csrf-token" content="{{ csrf_token() }}">
                        <form id="jobApplicationForm" action="{{ route('job-applications.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="job_listing_id" value="{{ $job->id }}">

                            <!-- Personal Information -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-user"></i>
                                    Personal Information
                                </h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label required-field">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label required-field">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label required-field">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label required-field">Phone</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="location" class="form-label required-field">Location</label>
                                    <input type="text" class="form-control" id="location" name="location" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="linkedin" class="form-label">LinkedIn Profile</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fab fa-linkedin"></i></span>
                                            <input type="url" class="form-control" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/username">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="portfolio" class="form-label">Portfolio/Website</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                            <input type="url" class="form-control" id="portfolio" name="portfolio" placeholder="https://yourportfolio.com">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Professional Experience -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-briefcase"></i>
                                    Professional Experience
                                </h3>
                                <div class="mb-3">
                                    <label for="current_role" class="form-label required-field">Current/Most Recent Role</label>
                                    <input type="text" class="form-control" id="current_role" name="current_role" required>
                                </div>
                                <div class="mb-3">
                                    <label for="experience" class="form-label required-field">Years of Experience</label>
                                    <select class="form-select" id="experience" name="experience" required>
                                        <option value="" selected disabled>Select years of experience</option>
                                        <option value="0-1 years">0-1 years</option>
                                        <option value="1-3 years">1-3 years</option>
                                        <option value="3-5 years">3-5 years</option>
                                        <option value="5-7 years">5-7 years</option>
                                        <option value="7-10 years">7-10 years</option>
                                        <option value="10+ years">10+ years</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label required-field">Skills</label>
                                    <div id="skills-container">
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control skill-input" name="skills[]" placeholder="Add a skill" required>
                                            <button type="button" class="btn btn-outline-secondary add-skill"><i class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Add at least 3 skills relevant to this position</small>
                                </div>
                            </div>

                            <!-- Documents -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-file-alt"></i>
                                    Documents
                                </h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="resume" class="form-label required-field">Resume/CV</label>
                                        <div class="file-upload">
                                            <input type="file" class="form-control" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                                            <div class="file-upload-label" id="resume-label">Choose file (PDF, DOC, DOCX - Max 5MB)</div>
                                        </div>
                                        <div class="form-text">Your resume should be in PDF or Word format and not exceed 5MB</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cover_letter" class="form-label">Cover Letter (Optional)</label>
                                        <div class="file-upload">
                                            <input type="file" class="form-control" id="cover_letter" name="cover_letter" accept=".pdf,.doc,.docx">
                                            <div class="file-upload-label" id="cover-letter-label">Choose file (Optional)</div>
                                        </div>
                                        <div class="form-text">Tell us why you're a great fit for this role</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-info-circle"></i>
                                    Additional Information
                                </h3>
                                <div class="mb-3">
                                    <label for="additional_info" class="form-label">Why are you interested in this position? (Optional)</label>
                                    <textarea class="form-control" id="additional_info" name="additional_info" rows="4" placeholder="Tell us what excites you about this role and why you'd be a great fit..."></textarea>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="privacy_policy" required>
                                    <label class="form-check-label" for="privacy_policy">
                                        I have read and agree to the <a href="" target="_blank">Privacy Policy</a> and consent to my data being processed in accordance with the policy.
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('career.details', $job->slug) }}" class="btn btn-outline-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-2"></i> Back to Job
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i> Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add skill input field
        document.querySelector('.add-skill')?.addEventListener('click', function() {
            const container = document.getElementById('skills-container');
            const newInput = document.createElement('div');
            newInput.className = 'input-group mb-2';
            newInput.innerHTML = `
                <input type="text" class="form-control skill-input" name="skills[]" placeholder="Add another skill" required>
                <button type="button" class="btn btn-outline-danger remove-skill"><i class="fas fa-times"></i></button>
            `;
            container.appendChild(newInput);
            
            // Add event listener to the new remove button
            newInput.querySelector('.remove-skill').addEventListener('click', function() {
                container.removeChild(newInput);
            });
        });

        // File input labels
        document.getElementById('resume').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Choose file (PDF, DOC, DOCX - Max 5MB)';
            document.getElementById('resume-label').textContent = fileName;
        });

        document.getElementById('cover_letter').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Choose file (Optional)';
            document.getElementById('cover-letter-label').textContent = fileName;
        });

        // Form submission with AJAX
        const form = document.getElementById('jobApplicationForm');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';
            
            // Create FormData object
            const formData = new FormData(form);
            
            // Submit form via AJAX
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    Swal.fire({
                        title: 'Application Submitted!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'OK',
                        customClass: {
                            confirmButton: 'btn btn-primary px-4'
                        },
                        buttonsStyling: false
                    }).then(() => {
                        // Redirect to job details page after success
                        window.location.href = '{{ route("career.details", $job->slug) }}';
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while submitting your application. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary px-4'
                    },
                    buttonsStyling: false
                });
            })
            .finally(() => {
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
    });
</script>
@endpush