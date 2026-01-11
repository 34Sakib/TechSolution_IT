@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/home.css') }}">
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                @php
                    $heroSection = \App\Models\HeroSection::active()->first();
                @endphp
                
                @if($heroSection)
                    <div class="col-lg-6 hero-content">
                        <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInLeft">{{ $heroSection->title }}</h1>
                        <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">{{ $heroSection->description }}</p>
                        <div class="animate__animated animate__fadeInUp animate__delay-2s">
                            <a href="{{ $heroSection->button1_url }}" class="btn btn-light btn-lg me-3 pulse">{{ $heroSection->button1_text }}</a>
                            <a href="{{ $heroSection->button2_url }}" class="btn btn-outline-light btn-lg">{{ $heroSection->button2_text }}</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center animate__animated animate__fadeInRight animate__delay-1s">
                        @if($heroSection->video)
                            <video class="hero-video img-fluid rounded" autoplay muted loop playsinline>
                                <source src="{{ asset($heroSection->video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            <img src="https://i.postimg.cc/dtpJf2VG/upscalemedia-transformed-(1).png" alt="IT Solutions" class="img-fluid rounded">
                        @endif
                    </div>
                @else
                    <div class="col-lg-6 hero-content">
                        <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInLeft">Innovative IT Solutions for Your
                            Business</h1>
                        <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">We provide cutting-edge
                            technology services to help your business grow and succeed in the digital age.</p>
                        <div class="animate__animated animate__fadeInUp animate__delay-2s">
                            <a href="{{ route('contact.index') }}" class="btn btn-light btn-lg me-3 pulse">Get Started</a>
                            <a href="{{ route('services.index') }}" class="btn btn-outline-light btn-lg">Learn More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center animate__animated animate__fadeInRight animate__delay-1s">
                        <img src="https://i.postimg.cc/dtpJf2VG/upscalemedia-transformed-(1).png" alt="IT Solutions"
                            class="img-fluid rounded">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Services</h2>
                    <p class="text-muted">We deliver innovative and reliable IT solutions to drive your business success</p>
                </div>
            </div>
            <div class="row">
                @php
                    $services = \App\Models\Service::active()->ordered()->get();
                @endphp

                @forelse($services as $index => $service)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="process-step text-center p-4 h-100 service-card" data-index="{{ $index }}">
                            <div class="step-icon mb-3">
                                @if($service->icon)
                                    <i class="{{ $service->icon }} fa-2x mb-3"></i>
                                @else
                                    <div class="step-number">{{ $index + 1 }}</div>
                                @endif
                            </div>
                            <h4 class="h5">{{ $service->title }}</h4>
                            @if($service->description)
                                <p class="mb-0">{{ $service->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No services available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <!-- Stats Section -->
    <section class="stats-section py-5">
        <div class="container">
            <div class="row text-center">
                @php
                    $stats = \App\Models\Stat::active()->ordered()->get();
                @endphp

                @forelse($stats as $stat)
                    <div class="col-lg-3 col-md-6 mb-4 fade-in">
                        <div class="stat-item text-white text-center p-4">
                            @if($stat->icon)
                                <div class="stat-icon mb-3">
                                    <i class="{{ $stat->icon }} fa-3x"></i>
                                </div>
                            @endif
                            <div class="stat-number display-4 fw-bold mb-2" data-count="{{ $stat->count }}">0</div>
                            <p class="h5 fw-normal mb-0">{{ $stat->title }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-white">No stats available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">What Our Clients Say</h2>
                    <p class="text-muted">Don't just take our word for it</p>
                </div>
            </div>
            <div class="row">
                @php
                    $testimonials = \App\Models\Testimonial::active()
                        ->featured()
                        ->orderBy('sort_order')
                        ->get();
                    $totalTestimonials = $testimonials->count();
                @endphp
                
                @if($totalTestimonials > 0)
                    @if($totalTestimonials > 3)
                        <!-- Slider Mode -->
                        <div class="col-12">
                            <div class="testimonial-slider-container position-relative">
                                <div class="testimonial-slider">
                                    @php
                                        $testimonialGroups = $testimonials->chunk(3);
                                    @endphp
                                    @foreach($testimonialGroups as $group)
                                    <div class="testimonial-slide">
                                        <div class="row">
                                            @foreach($group as $testimonial)
                                            <div class="col-lg-4 col-md-6 mb-4">
                                                <div class="testimonial-card h-100" data-rating="{{ $testimonial->rating }}">
                                                    <div class="mb-4">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $testimonial->rating)
                                                                <i class="fas fa-star text-warning"></i>
                                                            @else
                                                                <i class="far fa-star text-warning"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <p class="mb-4">"{{ $testimonial->content }}"</p>
                                                    <div class="d-flex align-items-center mt-auto">
                                                        <div class="flex-shrink-0">
                                                            @if($testimonial->image)
                                                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->client_name }}" 
                                                                     class="client-img rounded-circle" width="70" height="70">
                                                            @else
                                                                <div class="client-initials rounded-circle d-flex align-items-center justify-content-center" 
                                                                     style="width: 70px; height: 70px; background: linear-gradient(135deg, #3498db, #0dd9fd); color: white; font-size: 24px; font-weight: bold;">
                                                                    {{ substr($testimonial->client_name, 0, 1) }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="ms-3">
                                                            <h5 class="mb-0">{{ $testimonial->client_name }}</h5>
                                                            @if($testimonial->client_position || $testimonial->company)
                                                                <p class="text-muted mb-0">
                                                                    {{ $testimonial->client_position }}{{ $testimonial->client_position && $testimonial->company ? ', ' : '' }}
                                                                    @if($testimonial->company)
                                                                        <strong>{{ $testimonial->company }}</strong>
                                                                    @endif
                                                                </p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <!-- Slider Navigation -->
                                <button class="testimonial-nav prev" id="testimonialPrev">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="testimonial-nav next" id="testimonialNext">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                                
                                <!-- Slider Dots -->
                                <div class="testimonial-dots">
                                    @php
                                        $totalSlides = $testimonialGroups->count();
                                    @endphp
                                    @for($i = 0; $i < $totalSlides; $i++)
                                        <button class="testimonial-dot {{ $i == 0 ? 'active' : '' }}" data-slide="{{ $i }}"></button>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Grid Mode (3 or less testimonials) -->
                        @forelse($testimonials as $testimonial)
                        <div class="col-lg-4 mb-4">
                            <div class="testimonial-card h-100" data-rating="{{ $testimonial->rating }}">
                                <div class="mb-4">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $testimonial->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                                <p class="mb-4">"{{ $testimonial->content }}"</p>
                                <div class="d-flex align-items-center mt-auto">
                                    <div class="flex-shrink-0">
                                        @if($testimonial->image)
                                            <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->client_name }}" 
                                                 class="client-img rounded-circle" width="70" height="70">
                                        @else
                                            <div class="client-initials rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 70px; height: 70px; background: linear-gradient(135deg, #3498db, #0dd9fd); color: white; font-size: 24px; font-weight: bold;">
                                                {{ substr($testimonial->client_name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ms-3">
                                        <h5 class="mb-0">{{ $testimonial->client_name }}</h5>
                                        @if($testimonial->client_position || $testimonial->company)
                                            <p class="text-muted mb-0">
                                                {{ $testimonial->client_position }}{{ $testimonial->client_position && $testimonial->company ? ', ' : '' }}
                                                @if($testimonial->company)
                                                    <strong>{{ $testimonial->company }}</strong>
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center">
                            <p class="text-muted">No testimonials available at the moment.</p>
                        </div>
                        @endforelse
                    @endif
                @else
                    <div class="col-12 text-center">
                        <p class="text-muted">No testimonials available at the moment.</p>
                    </div>
                @endif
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
    <script src="{{ asset('frontend/js/home.js') }}"></script>
@endpush
