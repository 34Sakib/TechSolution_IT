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
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="testimonial-card">
                        <p class="mb-4">"TechSolutions delivered beyond our expectations. Their team was professional, communicative, and delivered a solution that has significantly improved our operational efficiency."</p>
                        <div class="client-info">
                            <img src="https://via.placeholder.com/100/3498db/ffffff?text=JD" alt="John Davis" class="client-img">
                            <div class="client-details">
                                <h5>John Davis</h5>
                                <p>CEO, InnovateCorp</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="testimonial-card">
                        <p class="mb-4">"The mobile app developed by TechSolutions has been a game-changer for our business. User engagement has increased by 45% since launch, and the feedback has been overwhelmingly positive."</p>
                        <div class="client-info">
                            <img src="https://via.placeholder.com/100/e74c3c/ffffff?text=SM" alt="Sarah Miller" class="client-img">
                            <div class="client-details">
                                <h5>Sarah Miller</h5>
                                <p>Product Manager, GrowthTech</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="testimonial-card">
                        <p class="mb-4">"Their cloud migration expertise helped us reduce infrastructure costs by 30% while improving system performance. The transition was seamless with zero downtime."</p>
                        <div class="client-info">
                            <img src="https://via.placeholder.com/100/2ecc71/ffffff?text=RB" alt="Robert Brown" class="client-img">
                            <div class="client-details">
                                <h5>Robert Brown</h5>
                                <p>CTO, DataSystems Inc.</p>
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
                        <div class="stat-number" data-count="250">0</div>
                        <p>Projects Completed</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="150">0</div>
                        <p>Happy Clients</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="stat-item">
                        <div class="stat-number" data-count="98">0</div>
                        <p>Success Rate</p>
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