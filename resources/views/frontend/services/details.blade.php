@extends('frontend.layouts.master')

@section('title', $service->meta_title ?? $service->title)

@section('meta')
    <meta name="description" content="{{ $service->meta_description ?? $service->short_description ?? 'Service details' }}">
    <meta name="keywords" content="{{ $service->meta_keywords ?? '' }}">
    <meta property="og:title" content="{{ $service->meta_title ?? $service->title }}">
    <meta property="og:description" content="{{ $service->meta_description ?? $service->short_description ?? '' }}">
    @if($service->featured_image)
    <meta property="og:image" content="{{ asset($service->featured_image) }}">
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/details.css') }}">
@endpush

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">{{ $service->title }}</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">{{ $service->short_description ?? '' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Details Section -->
    <section class="service-detail-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 fade-in">
                    <h2 class="section-title">{{ $serviceDetail->title ?? $service->title }}</h2>
                    <p class="lead">{{ $serviceDetail->short_description ?? $service->short_description ?? '' }}</p>
                    <div class="service-content">
                        {!! $serviceDetail->description ?? $service->description !!}
                    </div>
                    
                    @php
                        $technologies = $serviceDetail?->technologies ? (is_string($serviceDetail->technologies) ? json_decode($serviceDetail->technologies, true) : $serviceDetail->technologies) : [];
                        $technologies = is_array($technologies) ? $technologies : [];
                    @endphp
                    @if(count($technologies) > 0)
                    <div class="tech-stack mt-4">
                        @foreach($technologies as $tech)
                            <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                    
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg mt-3">Start Your Project</a>
                </div>
                <div class="col-lg-6 fade-in">
                    @if($serviceDetail?->featured_image)
                        <img src="{{ asset($serviceDetail->featured_image) }}" alt="{{ $service->title }}" class="img-fluid rounded shadow">
                    @elseif($service->icon)
                        <div class="text-center">
                            <i class="{{ $service->icon }} display-1 text-primary"></i>
                        </div>
                    @else
                        <img src="{{ asset('images/placeholder-service.jpg') }}" alt="{{ $service->title }}" class="img-fluid rounded shadow">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">What We Deliver</h2>
                    <p class="text-muted">Comprehensive web development solutions</p>
                </div>
            </div>
            <div class="row">
                @php
                    $features = $serviceDetail?->features ? (is_string($serviceDetail->features) ? json_decode($serviceDetail->features, true) : $serviceDetail->features) : [];
                    $features = is_array($features) ? $features : [];
                @endphp
                @if(count($features) > 0)
                <div class="col-lg-6 fade-in">
                    <div class="service-detail-card">
                        <div class="card-body p-5">
                            <h3 class="card-title mb-4">Our {{ $service->title }} Services</h3>
                            <ul class="feature-list">
                                @foreach($features as $feature)
                                    <li><i class="fas fa-check"></i> {{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
                <div class="{{ !empty($serviceDetail?->features) ? 'col-lg-6' : 'col-12' }} fade-in">
                    <div class="service-detail-card">
                        <div class="card-body p-5">
                            <h3 class="card-title mb-4">Why Choose Our {{ $service->title }}</h3>
                            <div class="row">
                                @if($serviceDetail?->meta_description)
                                <div class="col-md-6">
                                    <p>{{ $serviceDetail->meta_description }}</p>
                                </div>
                                @endif
                                @if($serviceDetail?->meta_keywords)
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach(explode(',', $serviceDetail->meta_keywords) as $keyword)
                                            <span class="badge bg-primary">{{ trim($keyword) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Development Process</h2>
                    <p class="text-muted">How we build exceptional web solutions</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h4>Discovery & Planning</h4>
                        <p>We analyze your requirements, target audience, and business goals to create a comprehensive project plan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h4>UI/UX Design</h4>
                        <p>Our designers create intuitive, user-friendly interfaces that provide exceptional user experiences.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h4>Development</h4>
                        <p>Our developers build your solution using the latest technologies and best coding practices.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h4>Testing & Launch</h4>
                        <p>We thoroughly test your website and deploy it with minimal downtime and maximum performance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Services Section -->
    <section class="related-services">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Explore Our Other Services</h2>
                    <p class="text-muted">Comprehensive IT solutions for your business</p>
                </div>
            </div>
            <div class="row">
                @forelse($relatedServices as $relatedService)
                    @php
                        $relatedDetail = $relatedService->serviceDetails->first();
                        $icon = $relatedService->icon ?: 'fas fa-cog';
                        $title = $relatedService->title;
                        $description = $relatedDetail->short_description ?? $relatedService->short_description;
                        $slug = $relatedService->slug;
                    @endphp
                    <div class="col-lg-4 col-md-6 mb-4 fade-in">
                        <div class="service-card">
                            <div class="card-body text-center p-4">
                                <div class="service-icon">
                                    <i class="{{ $icon }}"></i>
                                </div>
                                <h4 class="card-title">{{ $title }}</h4>
                                @if($description)
                                    <p class="card-text">{{ $description }}</p>
                                @endif
                                <a href="{{ route('services.show', $slug) }}" class="btn btn-outline-primary">Learn More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No related services found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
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
    <script>
        // Fade-in animation on scroll
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const fadeInOnScroll = function() {
            fadeElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        };
        
        window.addEventListener('scroll', fadeInOnScroll);
        // Initial check in case elements are already in view
        fadeInOnScroll();
    </script>
@endpush
