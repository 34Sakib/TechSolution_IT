@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/portfolio.css') }}">
@endpush

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Our Portfolio</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Explore our successful projects and client success stories</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="portfolio-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Featured Projects</h2>
                    <p class="text-muted">A showcase of our diverse work across different industries</p>
                </div>
            </div>
            
            <!-- Filter Buttons -->
            <div class="row">
                <div class="col-12 text-center filter-buttons">
                    <button class="filter-btn active" data-filter="all">All Projects</button>
                    @foreach($categories as $category)
                        <button class="filter-btn" data-filter="{{ Str::slug($category) }}">{{ $category }}</button>
                    @endforeach
                </div>
            </div>
            
            <!-- Portfolio Items -->
            <div class="row" id="portfolio-grid">
                @forelse($portfolios as $portfolio)
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="{{ Str::slug($portfolio->category) }}">
                    <div class="portfolio-card">
                        @if($portfolio->image)
                            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="portfolio-img">
                        @else
                            <img src="https://via.placeholder.com/400x300/cccccc/666666?text={{ urlencode($portfolio->title) }}" alt="{{ $portfolio->title }}" class="portfolio-img">
                        @endif
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>{{ $portfolio->title }}</h4>
                                <p>{{ Str::limit($portfolio->description, 100) }}</p>
                                @if($portfolio->technologies_array)
                                    <div class="portfolio-tags">
                                        @foreach(array_slice($portfolio->technologies_array, 0, 3) as $tech)
                                            <span class="portfolio-tag">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="portfolio-actions">
                                    <a href="{{ route('frontend.portfolio.show', $portfolio->id) }}" title="View Details"><i class="fas fa-eye"></i></a>
                                    @if($portfolio->project_url)
                                        <a href="{{ $portfolio->project_url }}" target="_blank" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No portfolios available at the moment.</p>
                </div>
                @endforelse
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Start Your Project</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Client Testimonials</h2>
                    <p class="text-muted">What our clients say about working with us</p>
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
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                @forelse($stats as $stat)
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        @if($stat->icon)
                            <div class="stat-icon mb-2">
                                <i class="{{ $stat->icon }} fa-2x"></i>
                            </div>
                        @endif
                        <div class="stat-number" data-count="{{ $stat->count }}">0</div>
                        <p>{{ $stat->title }}</p>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <p class="text-center">No stats available at the moment.</p>
                </div>
                @endforelse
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
    <script src="{{ asset('frontend/js/portfolio.js') }}"></script>
@endpush