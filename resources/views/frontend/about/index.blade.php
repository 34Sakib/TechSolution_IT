@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/about.css') }}">
@endpush

@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">About Us</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Learn more about our story, mission, and values</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 fade-in">
                    <h2 class="section-title">Our Story</h2>
                    <p class="lead">Founded in 2010, TechSolutions began as a small startup with a big vision: to transform businesses through innovative technology solutions.</p>
                    <p>What started as a team of three passionate developers has grown into a full-service IT company with over 50 experts across various domains. We've helped more than 200 clients achieve their digital transformation goals.</p>
                    <p>Our journey has been marked by continuous learning, adaptation to emerging technologies, and an unwavering commitment to client success. We believe that technology should be an enabler, not a barrier, to business growth.</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-primary mt-3">Get In Touch</a>
                </div>
                <div class="col-lg-6 fade-in">
                    <img src="https://i.postimg.cc/RZzc6xJC/Our-Story.jpg" alt="Our Team" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Vision Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Mission & Vision</h2>
                    <p class="text-muted">What drives us forward</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="mission-card">
                        <div class="card-body p-5 text-center">
                            <div class="mission-icon">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <h3 class="card-title">Our Mission</h3>
                            <p class="card-text">To empower businesses with cutting-edge technology solutions that drive growth, efficiency, and competitive advantage in the digital landscape.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="mission-card">
                        <div class="card-body p-5 text-center">
                            <div class="mission-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3 class="card-title">Our Vision</h3>
                            <p class="card-text">To be the leading technology partner for businesses seeking innovative digital transformation and sustainable growth in an ever-evolving technological world.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="mission-card">
                        <div class="card-body p-5 text-center">
                            <div class="mission-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h3 class="card-title">Our Promise</h3>
                            <p class="card-text">We commit to delivering exceptional value through quality solutions, transparent communication, and lasting partnerships with our clients.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Meet Our Team</h2>
                    <p class="text-muted">The talented professionals behind our success</p>
                </div>
            </div>
            <div class="col-12 mb-5">
                <h3 class="text-center mb-4">Our Team</h3>
            </div>
            
            <div class="row">
                @forelse($teamMembers as $member)
                    <div class="col-lg-3 col-md-6 mb-4 fade-in">
                        <div class="team-card h-100">
                            @if($member->image)
                                <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}" class="img-fluid w-100" style="height: 250px; object-fit: cover; border-radius: 8px 8px 0 0;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random&size=300" alt="{{ $member->name }}" class="img-fluid w-100" style="height: 250px; object-fit: cover; border-radius: 8px 8px 0 0;">
                            @endif
                            <div class="card-body p-4 d-flex flex-column">
                                <h4 class="card-title h5 mb-2">{{ $member->name }}</h4>
                                <p class="text-primary mb-3">{{ $member->position }}</p>
                                @if($member->bio)
                                    <p class="card-text flex-grow-1">{{ Str::limit($member->bio, 100) }}</p>
                                @endif
                                <div class="social-links mt-3">
                                    @if($member->linkedin)
                                        <a href="{{ $member->linkedin }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none me-2" title="LinkedIn">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    @endif
                                    @if($member->twitter)
                                        <a href="{{ $member->twitter }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none me-2" title="Twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    @endif
                                    @if($member->facebook)
                                        <a href="{{ $member->facebook }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none me-2" title="Facebook">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                    @endif
                                    @if($member->instagram)
                                        <a href="{{ $member->instagram }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" title="Instagram">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Close and open a new row after every 4 members --}}
                    @if(($loop->index + 1) % 4 === 0 && !$loop->last)
                        </div><div class="row">
                    @endif
            @empty
                <div class="col-12 text-center">
                    <p>No team members found.</p>
                </div>
            @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Values</h2>
                    <p class="text-muted">The principles that guide everything we do</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Innovation</h4>
                        <p>We constantly explore new technologies and approaches to deliver cutting-edge solutions that give our clients a competitive edge.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Collaboration</h4>
                        <p>We work closely with our clients as partners, ensuring their vision is realized through transparent communication and teamwork.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4>Excellence</h4>
                        <p>We strive for perfection in every project, paying attention to details and delivering solutions that exceed expectations.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Integrity</h4>
                        <p>We conduct business with honesty and transparency, building trust through ethical practices and reliable delivery.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Passion</h4>
                        <p>Our team is driven by a genuine love for technology and a desire to create solutions that make a real difference.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h4>Growth</h4>
                        <p>We're committed to continuous learning and improvement, both for our team and the businesses we serve.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Journey</h2>
                    <p class="text-muted">Key milestones in our growth</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="timeline">
                        <div class="timeline-item fade-in">
                            <div class="timeline-content">
                                <span class="year-badge">2010</span>
                                <h4>Company Founded</h4>
                                <p>TechSolutions was founded by three university friends with a shared vision of making advanced technology accessible to businesses of all sizes.</p>
                            </div>
                        </div>
                        <div class="timeline-item fade-in">
                            <div class="timeline-content">
                                <span class="year-badge">2013</span>
                                <h4>First Major Client</h4>
                                <p>We secured our first enterprise client, marking our transition from a small startup to a recognized player in the IT services industry.</p>
                            </div>
                        </div>
                        <div class="timeline-item fade-in">
                            <div class="timeline-content">
                                <span class="year-badge">2015</span>
                                <h4>Team Expansion</h4>
                                <p>We grew our team to 15 members and moved to our first dedicated office space to accommodate our expanding operations.</p>
                            </div>
                        </div>
                        <div class="timeline-item fade-in">
                            <div class="timeline-content">
                                <span class="year-badge">2018</span>
                                <h4>International Projects</h4>
                                <p>We began working with clients overseas, establishing our presence in the global market and adapting to international standards.</p>
                            </div>
                        </div>
                        <div class="timeline-item fade-in">
                            <div class="timeline-content">
                                <span class="year-badge">2020</span>
                                <h4>Digital Transformation Focus</h4>
                                <p>We pivoted to focus heavily on digital transformation services, helping businesses adapt to the rapidly changing digital landscape.</p>
                            </div>
                        </div>
                        <div class="timeline-item fade-in">
                            <div class="timeline-content">
                                <span class="year-badge">2023</span>
                                <h4>50+ Team Members</h4>
                                <p>We celebrated growing to over 50 team members and serving more than 200 satisfied clients across various industries.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="13">0</div>
                        <p>Years Experience</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="250">0</div>
                        <p>Projects Completed</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="50">0</div>
                        <p>Team Members</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="15">0</div>
                        <p>Awards Won</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="mb-3">Want to Join Our Team?</h3>
                    <p class="mb-0">We're always looking for talented individuals who share our passion for technology and innovation.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">View Open Positions</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/about.js') }}"></script>
@endpush