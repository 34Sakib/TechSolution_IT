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
                    <button class="filter-btn" data-filter="web">Web Development</button>
                    <button class="filter-btn" data-filter="mobile">Mobile Apps</button>
                    <button class="filter-btn" data-filter="ecommerce">E-commerce</button>
                    <button class="filter-btn" data-filter="cloud">Cloud Solutions</button>
                </div>
            </div>
            
            <!-- Portfolio Items -->
            <div class="row" id="portfolio-grid">
                <!-- Web Development Project 1 -->
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="web">
                    <div class="portfolio-card">
                        <img src="https://i.postimg.cc/fbFT1SFV/image.png" alt="FinTech Dashboard" class="portfolio-img">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>FinTech Analytics Dashboard</h4>
                                <p>A comprehensive financial analytics platform with real-time data visualization and reporting capabilities.</p>
                                <div class="portfolio-tags">
                                    <span class="portfolio-tag">React</span>
                                    <span class="portfolio-tag">Node.js</span>
                                    <span class="portfolio-tag">D3.js</span>
                                </div>
                                <div class="portfolio-actions">
                                    <a href="#" title="View Details"><i class="fas fa-eye"></i></a>
                                    <a href="#" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile App Project -->
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="mobile">
                    <div class="portfolio-card">
                        <img src="https://i.postimg.cc/tR1yLgtk/image.png" alt="Health Tracker App" class="portfolio-img">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>Health & Fitness Tracker</h4>
                                <p>A mobile application for tracking workouts, nutrition, and health metrics with AI-powered recommendations.</p>
                                <div class="portfolio-tags">
                                    <span class="portfolio-tag">React Native</span>
                                    <span class="portfolio-tag">Firebase</span>
                                    <span class="portfolio-tag">AI/ML</span>
                                </div>
                                <div class="portfolio-actions">
                                    <a href="#" title="View Details"><i class="fas fa-eye"></i></a>
                                    <a href="#" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- E-commerce Project -->
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="ecommerce">
                    <div class="portfolio-card">
                        <img src="https://i.postimg.cc/c49HfzhW/image.png" alt="E-commerce Platform" class="portfolio-img">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>Global Retail E-commerce</h4>
                                <p>A multi-vendor e-commerce platform with advanced inventory management and payment processing.</p>
                                <div class="portfolio-tags">
                                    <span class="portfolio-tag">Magento</span>
                                    <span class="portfolio-tag">PHP</span>
                                    <span class="portfolio-tag">MySQL</span>
                                </div>
                                <div class="portfolio-actions">
                                    <a href="#" title="View Details"><i class="fas fa-eye"></i></a>
                                    <a href="#" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Cloud Solution Project -->
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="cloud">
                    <div class="portfolio-card">
                        <img src="https://i.postimg.cc/G2drWPKv/image.png" alt="Cloud Migration" class="portfolio-img">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>Enterprise Cloud Migration</h4>
                                <p>Seamless migration of legacy systems to AWS cloud infrastructure with improved scalability and security.</p>
                                <div class="portfolio-tags">
                                    <span class="portfolio-tag">AWS</span>
                                    <span class="portfolio-tag">Docker</span>
                                    <span class="portfolio-tag">Kubernetes</span>
                                </div>
                                <div class="portfolio-actions">
                                    <a href="#" title="View Details"><i class="fas fa-eye"></i></a>
                                    <a href="#" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Web Development Project 2 -->
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="web">
                    <div class="portfolio-card">
                        <img src="https://i.postimg.cc/zXCmrHLG/image.png" alt="CRM System" class="portfolio-img">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>Custom CRM Solution</h4>
                                <p>A tailored customer relationship management system with automation and analytics features.</p>
                                <div class="portfolio-tags">
                                    <span class="portfolio-tag">Vue.js</span>
                                    <span class="portfolio-tag">Laravel</span>
                                    <span class="portfolio-tag">REST API</span>
                                </div>
                                <div class="portfolio-actions">
                                    <a href="#" title="View Details"><i class="fas fa-eye"></i></a>
                                    <a href="#" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile App Project 2 -->
                <div class="col-lg-4 col-md-6 portfolio-item visible" data-category="mobile">
                    <div class="portfolio-card">
                        <img src="https://i.postimg.cc/rwwfPD5t/image.png" alt="Travel App" class="portfolio-img">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>Adventure Travel Planner</h4>
                                <p>A mobile app for planning and booking adventure travel experiences with social sharing features.</p>
                                <div class="portfolio-tags">
                                    <span class="portfolio-tag">Flutter</span>
                                    <span class="portfolio-tag">Firebase</span>
                                    <span class="portfolio-tag">Maps API</span>
                                </div>
                                <div class="portfolio-actions">
                                    <a href="#" title="View Details"><i class="fas fa-eye"></i></a>
                                    <a href="#" title="Live Demo"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">Start Your Project</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Client Testimonials</h2>
                    <p class="text-muted">What our clients say about working with us</p>
                </div>
            </div>
            <div class="row">
                @forelse($testimonials as $testimonial)
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="testimonial-card">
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
                        <div class="client-info">
                            @if($testimonial->image)
                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="{{ $testimonial->client_name }}" class="client-img">
                            @else
                                @php
                                    $initials = '';
                                    $nameParts = explode(' ', $testimonial->client_name);
                                    foreach($nameParts as $part) {
                                        $initials .= strtoupper(substr($part, 0, 1));
                                    }
                                    $initials = substr($initials, 0, 2);
                                    $colors = ['#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6'];
                                    $color = $colors[array_rand($colors)];
                                @endphp
                                <div class="client-initials" style="background-color: {{ $color }}; width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem;">
                                    {{ $initials }}
                                </div>
                            @endif
                            <div class="client-details">
                                <h5>{{ $testimonial->client_name }}</h5>
                                <p>{{ $testimonial->client_position }}{{ $testimonial->company ? ', ' . $testimonial->company : '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No testimonials available at the moment.</p>
                </div>
                @endforelse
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