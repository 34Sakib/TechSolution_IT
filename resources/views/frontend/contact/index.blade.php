@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/contact.css') }}">
@endpush
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Get In Touch</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">We're here to help you transform your business with technology</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Contact Us</h2>
                    <p class="text-muted fs-5">Reach out to start your digital transformation journey</p>
                </div>
            </div>
            
            <div class="row">
                <!-- Contact Information -->
                <div class="col-lg-4 mb-5">
                    <div class="contact-info-wrapper fade-in">
                        <h3 class="mb-4">Contact Information</h3>
                        <p class="text-muted mb-4">Feel free to reach out to us through any of the following channels</p>
                        
                        <div class="contact-info-card">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h5>Our Office</h5>
                            <p class="mb-0">Mirpur<br>Innovation District<br>Dhaka, Bangladesh </p>
                        </div>
                        
                        <div class="contact-info-card">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h5>Phone Number</h5>
                            <p class="mb-0">01111111111</p>
                        </div>
                        
                        <div class="contact-info-card">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h5>Email Address</h5>
                            <p class="mb-0">info@techsolutions.com<br>support@techsolutions.com</p>
                        </div>
                        
                        <!-- Office Hours -->
                        <div class="office-hours">
                            <h4><i class="far fa-clock me-2"></i>Office Hours</h4>
                            <table class="hours-table">
                                <tr>
                                    <td>Monday - Friday</td>
                                    <td>9:00 AM - 6:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Saturday</td>
                                    <td>10:00 AM - 4:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Sunday</td>
                                    <td>Closed</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-form-card fade-in">
                        <h3 class="mb-4">Send us a Message</h3>
                        <p class="text-muted mb-4">Fill out the form below and we'll get back to you within 24 hours</p>
                        
                        <div class="alert-success" id="successMessage">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle fa-2x me-3"></i>
                                <div>
                                    <h5 class="mb-1">Message Sent Successfully!</h5>
                                    <p class="mb-0">Thank you for contacting us. We'll get back to you within 24 hours.</p>
                                </div>
                            </div>
                        </div>
                        
                        <form id="contactForm" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="firstName" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="firstName" placeholder="Enter your first name" required>
                                        <div class="invalid-feedback">
                                            Please provide your first name.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="lastName" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="lastName" placeholder="Enter your last name" required>
                                        <div class="invalid-feedback">
                                            Please provide your last name.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" placeholder="Enter your email address" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email address.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="company" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="company" placeholder="Enter your company name">
                            </div>
                            
                            <div class="form-group">
                                <label for="subject" class="form-label">Subject *</label>
                                <select class="form-control" id="subject" required>
                                    <option value="" selected disabled>Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="web">Web Development</option>
                                    <option value="mobile">Mobile App Development</option>
                                    <option value="cloud">Cloud Solutions</option>
                                    <option value="support">Technical Support</option>
                                    <option value="career">Career Opportunities</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a subject.
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" rows="5" placeholder="Tell us about your project or inquiry..." required></textarea>
                                <div class="invalid-feedback">
                                    Please provide a message.
                                </div>
                            </div>
                            
                            <div class="form-group form-check mb-4">
                                <input type="checkbox" class="form-check-input" id="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Subscribe to our newsletter for updates and insights
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block text-white">Find Us</h2>
                    <p class="mb-4 text-white-50">Visit our office or connect with us remotely</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="map-container fade-in">
                        <!-- In a real implementation, you would embed a Google Map or similar here -->
                        <div style="width:100%;height:100%;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);display:flex;align-items:center;justify-content:center;color:white;">
                            <div class="text-center p-4">
                                <i class="fas fa-map-marked-alt fa-4x mb-4"></i>
                                <h4>Our Location</h4>
                                <p class="mb-3">123 Tech Street, Innovation District</p>
                                <p>San Francisco, CA 94105</p>
                                <div class="mt-4">
                                    <button class="btn btn-light btn-sm me-2">
                                        <i class="fas fa-directions me-1"></i> Get Directions
                                    </button>
                                    <button class="btn btn-outline-light btn-sm">
                                        <i class="fas fa-street-view me-1"></i> Street View
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Frequently Asked Questions</h2>
                    <p class="text-muted">Quick answers to common questions</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button faq-header" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How quickly do you respond to inquiries?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    We typically respond to all inquiries within 24 hours during business days. For urgent matters, please call our office directly at 01111111111.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button faq-header collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    Do you offer free consultations?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    Yes, we offer free initial consultations to discuss your project requirements and determine how we can help you achieve your goals. This includes a detailed analysis of your needs and a preliminary project scope.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button faq-header collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    What industries do you work with?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    We work with businesses across various industries including healthcare, finance, education, retail, e-commerce, and technology. Our solutions are tailored to meet the specific needs and compliance requirements of each industry.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item fade-in">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button faq-header collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    Do you provide ongoing support after project completion?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body faq-body">
                                    Absolutely! We offer various support packages to ensure your solution continues to perform optimally. This includes maintenance, updates, security patches, and technical assistance. We believe in building long-term partnerships with our clients.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Section -->
    <section class="social-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="section-title d-inline-block">Connect With Us</h2>
                    <p class="mb-4 fs-5">Follow us on social media for updates, insights, and industry news</p>
                    
                    <div class="social-links">
                        <a href="#" class="social-link" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="social-link" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/contact.js') }}"></script>
@endpush