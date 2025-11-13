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
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Build your career with innovative projects and a supportive team</p>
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
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h4>Career Growth</h4>
                        <p>Clear career paths, mentorship programs, and opportunities for advancement in a growing company.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Learning & Development</h4>
                        <p>Access to training programs, conferences, and resources to continuously develop your skills.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Health & Wellness</h4>
                        <p>Comprehensive health insurance, wellness programs, and mental health support for all employees.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h4>Flexible Work</h4>
                        <p>Remote work options, flexible hours, and work-life balance to suit your lifestyle.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Great Team Culture</h4>
                        <p>Collaborative environment, team building activities, and a supportive community of professionals.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4>Competitive Compensation</h4>
                        <p>Attractive salary packages, performance bonuses, and comprehensive benefits for all team members.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Careers Section -->
    <section class="careers-section">
        <div class="container">
            <!-- Section Header -->
            <div class="row justify-content-center mb-6">
                <div class="col-lg-8 text-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 mb-3 rounded-pill fw-normal">We're Hiring</span>
                    <h2 class="display-5 fw-bold text-dark mb-3">Open <span class="text-primary">Positions</span></h2>
                    <p class="lead text-muted mb-4">Be part of something great. We're always looking for talented individuals to join our growing team of innovators and problem-solvers.</p>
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
                <!-- Job Card 1 -->
                <div class="col-lg-8">
                    <div class="job-card job-card-primary">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-normal">Full-time</span>
                                        <span class="text-muted small"><i class="far fa-clock me-1"></i> Posted 2 days ago</span>
                                    </div>
                                    <h3 class="h4 mb-3">Senior Full-Stack Developer</h3>
                                    <div class="d-flex flex-wrap gap-4 text-muted mb-4">
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon primary">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <div>
                                                <div class="small">Location</div>
                                                <div class="fw-medium">Remote / Dhaka</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon primary">
                                                <i class="fas fa-briefcase"></i>
                                            </div>
                                            <div>
                                                <div class="small">Department</div>
                                                <div class="fw-medium">Engineering</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon primary">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div>
                                                <div class="small">Salary</div>
                                                <div class="fw-medium">$90K - $130K</div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted mb-4">We're looking for an experienced Full-Stack Developer to join our growing team. You'll work on challenging projects using modern technologies like React, Node.js, and cloud services.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="skill-tag">React</span>
                                        <span class="skill-tag">Node.js</span>
                                        <span class="skill-tag">AWS</span>
                                        <span class="skill-tag">TypeScript</span>
                                        <span class="skill-tag">MongoDB</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column w-100 w-lg-auto gap-2 mt-3 mt-lg-0">
                                    <a href="#" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                                        <i class="far fa-eye me-2"></i> View Details
                                    </a>
                                    <a href="contact.html" class="btn btn-primary d-flex align-items-center justify-content-center">
                                        <i class="far fa-paper-plane me-2"></i> Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Card 2 -->
                <div class="col-lg-8">
                    <div class="job-card job-card-success">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-normal">Full-time</span>
                                        <span class="text-muted small"><i class="far fa-clock me-1"></i> Posted 1 week ago</span>
                                    </div>
                                    <h3 class="h4 mb-3">UI/UX Designer</h3>
                                    <div class="d-flex flex-wrap gap-4 text-muted mb-4">
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon success">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <div>
                                                <div class="small">Location</div>
                                                <div class="fw-medium">Mirpur</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon success">
                                                <i class="fas fa-briefcase"></i>
                                            </div>
                                            <div>
                                                <div class="small">Department</div>
                                                <div class="fw-medium">Design</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon success">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div>
                                                <div class="small">Salary</div>
                                                <div class="fw-medium">$80K - $110K</div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted mb-4">Join our design team to create beautiful and intuitive user interfaces. We're looking for someone passionate about user experience and modern design principles.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="skill-tag">Figma</span>
                                        <span class="skill-tag">Sketch</span>
                                        <span class="skill-tag">Adobe XD</span>
                                        <span class="skill-tag">UI/UX</span>
                                        <span class="skill-tag">Prototyping</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column w-100 w-lg-auto gap-2 mt-3 mt-lg-0">
                                    <a href="#" class="btn btn-outline-success d-flex align-items-center justify-content-center">
                                        <i class="far fa-eye me-2"></i> View Details
                                    </a>
                                    <a href="contact.html" class="btn btn-success d-flex align-items-center justify-content-center">
                                        <i class="far fa-paper-plane me-2"></i> Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Card 3 -->
                <div class="col-lg-8">
                    <div class="job-card job-card-warning">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-4">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-normal">Full-time</span>
                                        <span class="text-muted small"><i class="far fa-clock me-1"></i> Posted 3 days ago</span>
                                    </div>
                                    <h3 class="h4 mb-3">DevOps Engineer</h3>
                                    <div class="d-flex flex-wrap gap-4 text-muted mb-4">
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon warning">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                            <div>
                                                <div class="small">Location</div>
                                                <div class="fw-medium">Remote / Uttara</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon warning">
                                                <i class="fas fa-briefcase"></i>
                                            </div>
                                            <div>
                                                <div class="small">Department</div>
                                                <div class="fw-medium">Operations</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="job-meta-icon warning">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div>
                                                <div class="small">Salary</div>
                                                <div class="fw-medium">$95K - $140K</div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted mb-4">We're seeking a skilled DevOps Engineer to streamline our deployment processes and optimize our cloud infrastructure for maximum performance and reliability.</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="skill-tag">AWS</span>
                                        <span class="skill-tag">Docker</span>
                                        <span class="skill-tag">Kubernetes</span>
                                        <span class="skill-tag">CI/CD</span>
                                        <span class="skill-tag">Terraform</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column w-100 w-lg-auto gap-2 mt-3 mt-lg-0">
                                    <a href="#" class="btn btn-outline-warning d-flex align-items-center justify-content-center">
                                        <i class="far fa-eye me-2"></i> View Details
                                    </a>
                                    <a href="contact.html" class="btn btn-warning d-flex align-items-center justify-content-center">
                                        <i class="far fa-paper-plane me-2"></i> Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="row mt-6">
                <div class="col-12">
                    <div class="cta-section">
                        <div class="cta-content">
                            <h3 class="h2 fw-bold mb-4">Think You'd Be a Good Fit?</h3>
                            <p class="lead">We're always on the lookout for talented individuals who are passionate about making an impact. Even if you don't see the perfect role, we'd love to hear from you.</p>
                            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                                <a href="contact.html" class="btn btn-light btn-lg px-4 py-3 fw-medium d-inline-flex align-items-center">
                                    <i class="far fa-paper-plane me-2"></i> Send Your Resume
                                </a>
                                <a href="contact.html" class="btn btn-outline-light btn-lg px-4 py-3 fw-medium d-inline-flex align-items-center">
                                    <i class="fas fa-comments me-2"></i> Talk to Our Team
                                </a>
                            </div>
                            <div class="mt-4 small opacity-75">
                                <i class="fas fa-info-circle me-1"></i> We'll review your application and get back to you soon
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Culture Section -->
    <section class="culture-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Work Culture</h2>
                    <p class="text-muted">What makes TechSolutions a great place to work</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Innovation First</h4>
                        <p>We encourage experimentation and provide resources to turn innovative ideas into reality.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Collaborative Environment</h4>
                        <p>Teamwork is at our core. We believe great things happen when we work together.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Continuous Learning</h4>
                        <p>We invest in our team's growth with training, workshops, and learning opportunities.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h4>Work-Life Balance</h4>
                        <p>Flexible schedules and remote options to help you maintain a healthy work-life balance.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4>Recognition & Rewards</h4>
                        <p>We celebrate achievements and reward outstanding performance and contributions.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="culture-card">
                        <div class="culture-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Supportive Community</h4>
                        <p>A caring environment where everyone supports each other's growth and success.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/career.js') }}"></script>
@endpush
