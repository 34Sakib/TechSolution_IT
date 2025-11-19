@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/services.css') }}">
@endpush

@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Our Services</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Comprehensive IT solutions to drive your business forward</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Detail Section -->
    <section class="service-hero">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">What We Offer</h2>
                    <p class="text-muted">From strategy to implementation, we've got you covered</p>
                </div>
            </div>
            
            @foreach($services as $index => $service)
                @php
                    $serviceDetail = $service->activeServiceDetails->first();
                    $isEven = $index % 2 === 1;
                    $imageUrl = $serviceDetail->featured_image ?? 'https://via.placeholder.com/800x500?text=' . urlencode($service->title);
                @endphp
                
                <div class="row align-items-center mb-5 fade-in">
                    <div class="col-lg-6 {{ $isEven ? 'order-lg-2' : '' }}">
                        <div class="service-detail-card">
                            <div class="card-body p-5">
                                <div class="service-icon-large">
                                    <i class="{{ $service->icon_class }}"></i>
                                </div>
                                <h3 class="card-title">{{ $service->title }}</h3>
                                @if($serviceDetail?->short_description)
                                    <p class="card-text">{{ $serviceDetail->short_description }}</p>
                                @elseif($service->description)
                                    <p class="card-text">{{ Str::limit(strip_tags($service->description), 200) }}</p>
                                @endif
                                
                                @php
                                    $features = $serviceDetail?->features ? (is_string($serviceDetail->features) ? json_decode($serviceDetail->features, true) : $serviceDetail->features) : [];
                                    $features = is_array($features) ? $features : [];
                                @endphp
                                @if(count($features) > 0)
                                    <ul class="list-unstyled">
                                        @foreach(array_slice($features, 0, 4) as $feature)
                                            <li><i class="fas fa-check text-success me-2"></i> {{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                
                                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-primary mt-3">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 {{ $isEven ? 'order-lg-1' : '' }}">
                        @if($serviceDetail?->featured_image)
                            <img src="{{ asset($serviceDetail->featured_image) }}" 
                                 alt="{{ $service->title }}" 
                                 class="img-fluid rounded shadow">
                        @elseif($service->icon)
                            <div class="text-center py-5">
                                <i class="{{ $service->icon_class }} display-1 text-primary"></i>
                            </div>
                        @else
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $service->title }}" 
                                 class="img-fluid rounded shadow">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Process</h2>
                    <p class="text-muted">How we deliver exceptional results</p>
                </div>
            </div>
            <div class="row">
                @forelse($processes as $process)
                    <div class="col-lg-3 col-md-6 mb-4 fade-in">
                        <div class="process-step text-center p-4 h-100">
                            <div class="step-icon mb-3">
                                @if($process->icon)
                                    <i class="{{ $process->icon }} fa-2x mb-3"></i>
                                @else
                                    <div class="step-number">{{ $process->step_number }}</div>
                                @endif
                            </div>
                            <h4 class="h5">{{ $process->title }}</h4>
                            @if($process->description)
                                <p class="mb-0">{{ $process->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No process steps available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Pricing Plans</h2>
                    <p class="text-muted">Flexible options to fit your budget</p>
                </div>
            </div>
            <div class="row justify-content-center">
                @forelse($pricingPlans as $index => $plan)
                    <div class="col-lg-4 col-md-6 mb-4 fade-in">
                        <div class="pricing-card {{ $plan->is_featured ? 'popular' : '' }}">
                            @if($plan->is_featured)
                                <div class="popular-badge">Featured</div>
                            @endif
                            
                            <h4>{{ $plan->name }}</h4>
                            <div class="price">
                                @if($plan->price > 0)
                                    ${{ number_format($plan->price, 2) }}<span class="price-period">/{{ $plan->period }}</span>
                                @else
                                    Custom
                                @endif
                            </div>
                            
                            @if($plan->description)
                                <p>{{ $plan->description }}</p>
                            @endif
                            
                            @if(!empty($plan->features) && is_array($plan->features))
                                <ul class="feature-list">
                                    @foreach($plan->features as $feature)
                                        <li><i class="fas fa-check"></i> {{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            
                            <a href="{{ $plan->button_link ?: '#' }}" 
                               class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline-primary' }}"
                               @if($plan->button_link) target="_blank" @endif>
                                {{ $plan->button_text ?: 'Get Started' }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-info">No pricing plans available at the moment. Please check back later.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Frequently Asked Questions</h2>
                    <p class="text-muted">Get answers to common questions</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        @forelse($faqs as $index => $faq)
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button faq-header {{ $index > 0 ? 'collapsed' : '' }}" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{ $index }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $index }}">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" 
                                 class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                 data-bs-parent="#faqAccordion"
                                 aria-labelledby="heading{{ $index }}">
                                <div class="accordion-body faq-body">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <p>No FAQs available at the moment. Please check back later.</p>
                        </div>
                        @endforelse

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
    <script src="{{ asset('frontend/js/services.js') }}"></script>
@endpush