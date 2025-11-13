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
            
            <!-- Web Development -->
            <div class="row align-items-center mb-5 fade-in">
                <div class="col-lg-6">
                    <div class="service-detail-card">
                        <div class="card-body p-5">
                            <div class="service-icon-large">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h3 class="card-title">Web Development</h3>
                            <p class="card-text">We create responsive, high-performance websites and web applications that deliver exceptional user experiences across all devices.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i> Custom web applications</li>
                                <li><i class="fas fa-check text-success me-2"></i> E-commerce solutions</li>
                                <li><i class="fas fa-check text-success me-2"></i> Content Management Systems</li>
                                <li><i class="fas fa-check text-success me-2"></i> Progressive Web Apps</li>
                            </ul>
                            <a href="#" class="btn btn-primary mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://i.postimg.cc/T2WnY3Nk/Web-Development.jpg" alt="Web Development" class="img-fluid rounded shadow">
                </div>
            </div>
            
            <!-- Mobile App Development -->
            <div class="row align-items-center mb-5 fade-in">
                <div class="col-lg-6 order-lg-2">
                    <div class="service-detail-card">
                        <div class="card-body p-5">
                            <div class="service-icon-large">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3 class="card-title">Mobile App Development</h3>
                            <p class="card-text">Native and cross-platform mobile applications designed to engage users and deliver value on iOS and Android platforms.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i> iOS & Android development</li>
                                <li><i class="fas fa-check text-success me-2"></i> React Native & Flutter</li>
                                <li><i class="fas fa-check text-success me-2"></i> UI/UX design</li>
                                <li><i class="fas fa-check text-success me-2"></i> App store deployment</li>
                            </ul>
                            <a href="#" class="btn btn-primary mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <img src="https://i.postimg.cc/ZqFDQLpp/Mobile-App-Development.jpg" alt="Mobile App Development" class="img-fluid rounded shadow">
                </div>
            </div>
            
            <!-- Cloud Solutions -->
            <div class="row align-items-center mb-5 fade-in">
                <div class="col-lg-6">
                    <div class="service-detail-card">
                        <div class="card-body p-5">
                            <div class="service-icon-large">
                                <i class="fas fa-cloud"></i>
                            </div>
                            <h3 class="card-title">Cloud Solutions</h3>
                            <p class="card-text">Scalable cloud infrastructure and migration services to optimize performance, reduce costs, and enhance business agility.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i> Cloud migration</li>
                                <li><i class="fas fa-check text-success me-2"></i> AWS, Azure & Google Cloud</li>
                                <li><i class="fas fa-check text-success me-2"></i> DevOps implementation</li>
                                <li><i class="fas fa-check text-success me-2"></i> Infrastructure as Code</li>
                            </ul>
                            <a href="#" class="btn btn-primary mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://i.postimg.cc/MKS5CBZ7/Cloud-Solutions.jpg" alt="Cloud Solutions" class="img-fluid rounded shadow">
                </div>
            </div>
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
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">1</div>
                        <h4>Discovery</h4>
                        <p>We begin by understanding your business goals, challenges, and requirements.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">2</div>
                        <h4>Planning</h4>
                        <p>We create a detailed project plan with timelines, milestones, and deliverables.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">3</div>
                        <h4>Development</h4>
                        <p>Our team builds your solution using agile methodologies and best practices.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 fade-in">
                    <div class="process-step">
                        <div class="step-number">4</div>
                        <h4>Delivery</h4>
                        <p>We deploy your solution and provide ongoing support and maintenance.</p>
                    </div>
                </div>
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
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="pricing-card">
                        <h4>Starter</h4>
                        <div class="price">$99<span class="price-period">/month</span></div>
                        <p>Perfect for small businesses</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Basic Website</li>
                            <li><i class="fas fa-check"></i> 5 Pages</li>
                            <li><i class="fas fa-check"></i> Mobile Responsive</li>
                            <li><i class="fas fa-times text-muted"></i> E-commerce</li>
                            <li><i class="fas fa-times text-muted"></i> Advanced Features</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary">Get Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="pricing-card popular">
                        <div class="popular-badge">Most Popular</div>
                        <h4>Professional</h4>
                        <div class="price">$299<span class="price-period">/month</span></div>
                        <p>Ideal for growing businesses</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Custom Website</li>
                            <li><i class="fas fa-check"></i> 15 Pages</li>
                            <li><i class="fas fa-check"></i> Mobile Responsive</li>
                            <li><i class="fas fa-check"></i> Basic E-commerce</li>
                            <li><i class="fas fa-check"></i> CMS Integration</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Get Started</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 fade-in">
                    <div class="pricing-card">
                        <h4>Enterprise</h4>
                        <div class="price">Custom</div>
                        <p>For large organizations</p>
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Full Customization</li>
                            <li><i class="fas fa-check"></i> Unlimited Pages</li>
                            <li><i class="fas fa-check"></i> Advanced E-commerce</li>
                            <li><i class="fas fa-check"></i> API Integration</li>
                            <li><i class="fas fa-check"></i> Dedicated Support</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary">Contact Us</a>
                    </div>
                </div>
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
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button faq-header" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How long does a typical project take?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    Project timelines vary based on complexity. A simple website might take 2-4 weeks, while complex applications can take 3-6 months. We provide detailed timelines during the discovery phase.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button faq-header collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    Do you provide ongoing support?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    Yes, we offer various support packages to ensure your solution continues to perform optimally. Our support includes maintenance, updates, and technical assistance.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button faq-header collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Can you work with our existing team?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    Absolutely! We often collaborate with in-house teams, providing expertise where needed and integrating seamlessly with your existing workflows.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button faq-header collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    What technologies do you work with?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    We work with a wide range of technologies including React, Angular, Vue.js, Node.js, Python, PHP, .NET, AWS, Azure, and many more. We choose the best technology stack for your specific needs.
                                </div>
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
    <script src="{{ asset('frontend/js/services.js') }}"></script>
@endpush