    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>TechSolutions</h5>
                    <p class="mb-4">We provide innovative IT solutions to help businesses thrive in the digital era.
                        Our team of experts is dedicated to delivering exceptional results.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('welcome') }}">Home</a></li>
                        <li><a href="{{ route('about.index') }}">About Us</a></li>
                        <li><a href="{{ route('services.index') }}">Services</a></li>
                        <li><a href="{{ route('portfolio.index') }}">Portfolio</a></li>
                        <li><a href="{{ route('contact.index') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Services</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile App Development</a></li>
                        <li><a href="#">Cloud Solutions</a></li>
                        <li><a href="#">Cybersecurity</a></li>
                        <li><a href="#">IT Consulting</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Dhaka, Bangladesh
                        </li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> 01111111111</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@techsolutions.com</li>
                    </ul>
                </div>
            </div>
            <div class="row copyright">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} TechSolutions. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>
