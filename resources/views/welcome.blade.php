@extends('frontend.layouts.master')

@push('styles')
      <link rel="stylesheet" href="{{ asset('frontend/css/home.css') }}">
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInLeft">Innovative IT Solutions for Your Business</h1>
                    <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">We provide cutting-edge technology services to help your business grow and succeed in the digital age.</p>
                    <div class="animate__animated animate__fadeInUp animate__delay-2s">
                        <a href="#" class="btn btn-light btn-lg me-3 pulse">Get Started</a>
                        <a href="#" class="btn btn-outline-light btn-lg">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center animate__animated animate__fadeInRight animate__delay-1s">
                    <img src="https://i.postimg.cc/7ZdMHJMY/Tech-Solutions.jpgs" alt="IT Solutions" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Services</h2>
                    <p class="text-muted">We offer a wide range of IT services to meet your business needs</p>
                </div>
            </div>
            <div class="row">
                @php
                    $services = \App\Models\Service::active()->ordered()->get();
                @endphp
                
                @forelse($services as $service)
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="card service-card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            @if($service->icon)
                                <div class="service-icon mb-4">
                                    <i class="{{ $service->icon }} fa-3x text-primary"></i>
                                </div>
                            @endif
                            <h4 class="h5">{{ $service->title }}</h4>
                            <p class="text-muted">{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No services available at the moment. Please check back later.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="250">0</div>
                        <p class="text-muted">Projects Completed</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="150">0</div>
                        <p class="text-muted">Happy Clients</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="50">0</div>
                        <p class="text-muted">Team Members</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="15">0</div>
                        <p class="text-muted">Years Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">What Our Clients Say</h2>
                    <p class="text-muted">Don't just take our word for it</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="testimonial-card">
                        <p class="mb-4">"TechSolutions transformed our outdated systems and helped us achieve 40% growth in operational efficiency. Their team is professional and highly skilled."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://via.placeholder.com/70/3498db/ffffff?text=JD" alt="Client" class="client-img">
                            <div>
                                <h5 class="mb-0">John Doe</h5>
                                <p class="text-muted mb-0">CEO, InnovateCorp</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="testimonial-card">
                        <p class="mb-4">"The mobile app developed by TechSolutions has significantly improved our customer engagement. The user experience is seamless and intuitive."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://via.placeholder.com/70/e74c3c/ffffff?text=AS" alt="Client" class="client-img">
                            <div>
                                <h5 class="mb-0">Alice Smith</h5>
                                <p class="text-muted mb-0">Marketing Director, GrowthTech</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 fade-in">
                    <div class="testimonial-card">
                        <p class="mb-4">"Their cloud migration service was flawless. We experienced zero downtime during the transition, and our systems are now more scalable than ever."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://via.placeholder.com/70/2ecc71/ffffff?text=RB" alt="Client" class="client-img">
                            <div>
                                <h5 class="mb-0">Robert Brown</h5>
                                <p class="text-muted mb-0">CTO, DataSystems</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5" style="background-color: #032a50; color: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="mb-3">Ready to Transform Your Business?</h2>
                    <p class="mb-4 mb-lg-0">Get started with our expert IT solutions today and take your business to the next level.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('contact.index') }}" class="btn btn-light btn-lg">Get Started Now</a>
                </div>
            </div>
        </div>
    </section>

@endsection


@push('scripts')
    <script src="{{ asset('frontend/js/home.js') }}"></script>
@endpush
