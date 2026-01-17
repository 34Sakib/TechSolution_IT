@php
    $footer = \App\Models\FooterSetting::getSettings();
@endphp

<!-- Footer -->
<footer class="footer-section text-white">
    <div class="footer-overlay"></div>

    <div class="container position-relative">
        <div class="row gy-4">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                @if($footer->logo)
                    <div class="footer-logo mb-3">
                        <a href="{{ route('welcome') }}" style="text-decoration: none;">
                            <img src="{{ asset($footer->logo) }}" alt="{{ $footer->company_name }}" style="max-height: 60px;">
                        </a>
                    </div>
                @endif
                <h4 class="footer-title"><a href="{{ route('welcome') }}" style="color: inherit; text-decoration: none;">{{ $footer->company_name }}</a></h4>
                @if($footer->description)
                    <p class="footer-desc">{{ $footer->description }}</p>
                @endif

                <div class="social-icons mt-3">
                    @if($footer->facebook_url)
                        <a href="{{ $footer->facebook_url }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($footer->twitter_url)
                        <a href="{{ $footer->twitter_url }}" target="_blank"><i class="fab fa-twitter"></i></a>
                    @endif
                    @if($footer->linkedin_url)
                        <a href="{{ $footer->linkedin_url }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    @endif
                    @if($footer->instagram_url)
                        <a href="{{ $footer->instagram_url }}" target="_blank"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if($footer->youtube_url)
                        <a href="{{ $footer->youtube_url }}" target="_blank"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('welcome') }}">Home</a></li>
                    <li><a href="{{ route('about.index') }}">About Us</a></li>
                    <li><a href="{{ route('services.index') }}">Services</a></li>
                    <li><a href="{{ route('frontend.portfolio.index') }}">Portfolio</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Services</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('services.index') }}#web-development">Web Development</a></li>
                    <li><a href="{{ route('services.index') }}#mobile-app">Mobile App Development</a></li>
                    <li><a href="{{ route('services.index') }}#cloud-solutions">Cloud Solutions</a></li>
                    <li><a href="{{ route('services.index') }}#cybersecurity">Cybersecurity</a></li>
                    <li><a href="{{ route('services.index') }}#it-consulting">IT Consulting</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Contact Us</h5>
                <div class="footer-contact">
                    @if($footer->address)
                        <div class="contact-item"><i class="fas fa-map-marker-alt"></i> {{ $footer->address }}</div>
                    @endif
                    @if($footer->phone)
                        <div class="contact-item"><i class="fas fa-phone"></i> <a href="tel:{{ $footer->phone }}">{{ $footer->phone }}</a></div>
                    @endif
                    @if($footer->email)
                        <div class="contact-item"><i class="fas fa-envelope"></i> <a href="mailto:{{ $footer->email }}">{{ $footer->email }}</a></div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom text-center mt-4">
            <p class="mb-0">&copy; {{ date('Y') }} {{ $footer->company_name }}. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<style>
   /* Footer Wrapper */
.footer-section {
    background: #2c3e50;
    position: relative;
    padding: 60px 0 30px;
}

.footer-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at top right, rgba(0,102,255,0.25), transparent 60%),
                radial-gradient(circle at bottom left, rgba(102,0,255,0.25), transparent 60%);
    z-index: 0;
    opacity: 0.8;
}

.footer-title {
    font-size: 1.6rem;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 15px;
    color: #fff;
}

.footer-heading {
    font-weight: 600;
    margin-bottom: 15px;
    color: #fff;
    position: relative;
}

.footer-heading::after {
    content: "";
    width: 40px;
    height: 3px;
    background: linear-gradient(90deg, #0d6efd, #6610f2);
    position: absolute;
    bottom: -5px;
    left: 0;
    border-radius: 4px;
}

.footer-desc {
    font-size: 0.95rem;
    color: #d0d4e4;
    line-height: 1.6;
}

/* Footer Links */
.footer-links li {
    margin-bottom: 8px;
}

.footer-links a {
    color: #d0d4e4;
    text-decoration: none;
    transition: 0.3s;
}

.footer-links a:hover {
    color: #fff;
    padding-left: 4px;
}

/* Contact */
.contact-item {
    margin-bottom: 10px;
    color: #d0d4e4;
}

.footer-contact i {
    margin-right: 10px;
    color: #0d6efd;
}

.footer-contact a {
    color: #d0d4e4;
    text-decoration: none;
}

.footer-contact a:hover {
    color: #fff;
}

/* Social Icons */
.social-icons a {
    display: inline-flex;
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    justify-content: center;
    align-items: center;
    color: #fff;
    margin-right: 10px;
    font-size: 1rem;
    transition: 0.3s;
}

.social-icons a:hover {
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    box-shadow: 0 4px 12px rgba(13,110,253,0.4);
    transform: scale(1.1);
}

/* Footer Bottom */
.footer-bottom {
    margin-top: 25px;
    padding-top: 15px;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #d0d4e4;
}
 
</style>