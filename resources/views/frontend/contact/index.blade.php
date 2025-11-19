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
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">We're here to help you transform
                        your business with technology</p>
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

                        @php
                            // Define icon classes for different contact types
                            $contactIcons = [
                                'address' => 'map-marker-alt',
                                'phone' => 'phone',
                                'email' => 'envelope',
                                'whatsapp' => 'whatsapp',
                                'skype' => 'skype',
                                'website' => 'globe',
                                'default' => 'info-circle',
                            ];
                        @endphp

                        @foreach ($contactInfo as $type => $contacts)
                            @foreach ($contacts as $contact)
                                <div class="contact-info-card">
                                    <div class="contact-icon">
                                        <i class="fas fa-{{ $contactIcons[$type] ?? $contactIcons['default'] }}"></i>
                                    </div>
                                    <h5>{{ ucfirst($type) }}</h5>
                                    @if ($contact->is_link)
                                        <p class="mb-0">
                                            <a href="{{ $contact->value }}" target="_blank">
                                                {{ $contact->title }}
                                            </a>
                                        </p>
                                    @else
                                        <p class="mb-0">{!! nl2br(e($contact->value)) !!}</p>
                                    @endif
                                </div>
                            @endforeach
                        @endforeach

                        <!-- Office Hours -->
                        @if ($officeHours->isNotEmpty())
                            <div class="office-hours">
                                <h4><i class="far fa-clock me-2"></i>Office Hours</h4>
                                <table class="hours-table">
                                    @foreach ($officeHours as $hour)
                                        <tr>
                                            <td>{{ $hour->day }}</td>
                                            <td>
                                                @if ($hour->is_closed)
                                                    <span class="text-danger">Closed</span>
                                                @else
                                                    {{ $hour->opening_time }} - {{ $hour->closing_time }}
                                                    @if ($hour->is_break_time)
                                                        <br><small class="text-muted">Break: {{ $hour->break_start }} -
                                                            {{ $hour->break_end }}</small>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                        @endif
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
                                    <p class="mb-0">Thank you for contacting us. We'll get back to you within 24 hours.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <form id="contactForm" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="firstName" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="firstName" name="first_name"
                                            placeholder="Enter your first name" required>
                                        <div class="invalid-feedback">
                                            Please provide your first name.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="lastName" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="lastName" name="last_name"
                                            placeholder="Enter your last name" required>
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
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Enter your email address" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email address.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" name="phone"
                                            placeholder="Enter your phone number">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="company" class="form-label">Company Name</label>
                                <input type="text" class="form-control" id="company" name="company"
                                    placeholder="Enter your company name">
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">Subject *</label>
                                <select class="form-control" id="subject" name="subject" required>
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
                                <textarea class="form-control" id="message" name="message" rows="5"
                                    placeholder="Tell us about your project or inquiry..." required></textarea>
                                <div class="invalid-feedback">
                                    Please provide a message.
                                </div>
                            </div>

                            <div class="form-group form-check mb-4">
                                <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter"
                                    value="1">
                                <label class="form-check-label" for="newsletter">
                                    Subscribe to our newsletter for updates and insights
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span class="spinner-border spinner-border-sm me-2 d-none" role="status"
                                    aria-hidden="true"></span>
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
                    @if ($mapSections->count() > 0)
                        @foreach ($mapSections as $index => $mapSection)
                            <div class="map-container fade-in {{ $index > 0 ? 'mt-4' : '' }}">
                                @if ($mapSection->map_embed_url)
                                    <iframe src="{{ $mapSection->map_embed_url }}" width="100%" height="450"
                                        style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                @else
                                    <div
                                        style="width:100%;height:450px;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);display:flex;align-items:center;justify-content:center;color:white;border-radius: 8px;">
                                        <div class="text-center p-4">
                                            <i class="fas fa-map-marked-alt fa-4x mb-4"></i>
                                            <h4>{{ $mapSection->title ?: 'Our Location' }}</h4>
                                            @php
                                                $addressParts = [];
                                                if ($mapSection->address) {
                                                    $addressParts[] = $mapSection->address;
                                                }
                                                if ($mapSection->city) {
                                                    $addressParts[] = $mapSection->city;
                                                }
                                                if ($mapSection->state) {
                                                    $addressParts[] = $mapSection->state;
                                                }
                                                if ($mapSection->postal_code) {
                                                    $addressParts[] = $mapSection->postal_code;
                                                }
                                                if ($mapSection->country) {
                                                    $addressParts[] = $mapSection->country;
                                                }
                                                $fullAddress = implode(', ', $addressParts);
                                            @endphp
                                            @if ($fullAddress)
                                                <p class="mb-3">{{ $fullAddress }}</p>
                                            @endif
                                            @if ($mapSection->latitude && $mapSection->longitude)
                                                <p class="small">Coordinates: {{ $mapSection->latitude }},
                                                    {{ $mapSection->longitude }}</p>
                                            @endif
                                            <div class="mt-4">
                                                @if ($mapSection->directions_url)
                                                    <a href="{{ $mapSection->directions_url }}" target="_blank"
                                                        class="btn btn-light btn-sm me-2">
                                                        <i class="fas fa-directions me-1"></i> Get Directions
                                                    </a>
                                                @endif
                                                @if ($mapSection->street_view_url)
                                                    <a href="{{ $mapSection->street_view_url }}" target="_blank"
                                                        class="btn btn-outline-light btn-sm">
                                                        <i class="fas fa-street-view me-1"></i> Street View
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($mapSection->description)
                                    <div class="mt-3 text-center">
                                        <p class="text-muted">{{ $mapSection->description }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="map-container fade-in">
                            <div
                                style="width:100%;height:450px;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);display:flex;align-items:center;justify-content:center;color:white;border-radius: 8px;">
                                <div class="text-center p-4">
                                    <i class="fas fa-map-marked-alt fa-4x mb-4"></i>
                                    <h4>Our Location</h4>
                                    <p class="mb-3">Visit our office or connect with us remotely</p>
                                    <p>Map information will be available soon</p>
                                </div>
                            </div>
                        </div>
                    @endif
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
                        @forelse($faqs as $index => $faq)
                            <div class="accordion-item faq-item fade-in">
                                <h2 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button faq-header {{ $index > 0 ? 'collapsed' : '' }}"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $index }}">
                                        {{ $faq->question }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}"
                                    class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                    data-bs-parent="#faqAccordion">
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

    <!-- Social Section -->
    <section class="social-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="section-title d-inline-block">Connect With Us</h2>
                    <p class="mb-4 fs-5">Follow us on social media for updates, insights, and industry news</p>

                    <div class="social-links">
                        @if ($footerSettings->facebook_url && $footerSettings->facebook_url != '#')
                            <a href="{{ $footerSettings->facebook_url }}" class="social-link" title="Facebook"
                                target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif

                        @if ($footerSettings->twitter_url && $footerSettings->twitter_url != '#')
                            <a href="{{ $footerSettings->twitter_url }}" class="social-link" title="Twitter"
                                target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        @endif

                        @if ($footerSettings->linkedin_url && $footerSettings->linkedin_url != '#')
                            <a href="{{ $footerSettings->linkedin_url }}" class="social-link" title="LinkedIn"
                                target="_blank">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        @endif

                        @if ($footerSettings->instagram_url && $footerSettings->instagram_url != '#')
                            <a href="{{ $footerSettings->instagram_url }}" class="social-link" title="Instagram"
                                target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/contact.js') }}"></script>
@endpush
