
// Navbar scroll effect
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Enhanced Fade-in animation on scroll
const fadeElements = document.querySelectorAll('.fade-in');
const serviceCards = document.querySelectorAll('.process-step');
const testimonialCards = document.querySelectorAll('.testimonial-card');

const fadeInOnScroll = function () {
    fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
        }
    });

    // Enhanced service cards animation
    serviceCards.forEach((card, index) => {
        const elementTop = card.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                card.classList.add('visible');
                card.classList.add('floating');
            }, index * 100);
        }
    });

    // Enhanced testimonial cards animation
    testimonialCards.forEach((card, index) => {
        const elementTop = card.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                card.classList.add('visible');
                // Add glow effect after animation completes
                setTimeout(() => {
                    card.classList.add('glow-effect');
                }, 800 + (index * 100));
            }, index * 150);
        }
    });
};

window.addEventListener('scroll', fadeInOnScroll);
// Initial check in case elements are already in view
fadeInOnScroll();

// Counter animation for stats
const animateCounter = (element, target) => {
    const duration = 2000; // 2 seconds
    const start = 0;
    const startTime = performance.now();
    
    const updateCounter = (currentTime) => {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Ease out function
        const easeOutQuart = (t) => 1 - Math.pow(1 - t, 4);
        const current = Math.floor(easeOutQuart(progress) * (target - start) + start);
        
        element.textContent = current.toLocaleString();
        
        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = target.toLocaleString();
            element.classList.add('animated');
        }
    };
    
    requestAnimationFrame(updateCounter);
};

// Start counter animation when stats section is in view
const startCounterOnScroll = function () {
    const statsSection = document.querySelector('.stats-section');
    if (!statsSection) return;
    
    const sectionTop = statsSection.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    
    if (sectionTop < windowHeight - 100) {
        const counters = document.querySelectorAll('.stat-number');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'), 10);
            if (!isNaN(target)) {
                // Reset counter to 0 before starting animation
                counter.textContent = '0';
                // Start the counter animation
                animateCounter(counter, target);
            }
        });
        // Remove the scroll event listener after animation starts
        window.removeEventListener('scroll', startCounterOnScroll);
    }
};

// Initialize animations when the page loads
document.addEventListener('DOMContentLoaded', () => {
    // Initial check in case stats section is already in view
    startCounterOnScroll();
    
    // Add scroll event listener for when user scrolls to the section
    window.addEventListener('scroll', startCounterOnScroll);

    // Add hover effects for service cards
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px) scale(1.02) rotateY(5deg)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1) rotateY(0deg)';
        });
    });

    // Add interactive hover effects for testimonial cards
    testimonialCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const stars = this.querySelectorAll('.fa-star');
            stars.forEach((star, index) => {
                setTimeout(() => {
                    star.style.transform = 'scale(1.3) rotate(360deg)';
                    star.style.color = '#ffd700';
                }, index * 50);
            });
        });
        
        card.addEventListener('mouseleave', function() {
            const stars = this.querySelectorAll('.fa-star');
            stars.forEach(star => {
                star.style.transform = 'scale(1) rotate(0deg)';
                star.style.color = '';
            });
        });
    });

    // Add mouse move effect for enhanced interactivity
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        serviceCards.forEach((card, index) => {
            const offsetX = (mouseX - 0.5) * 10;
            const offsetY = (mouseY - 0.5) * 10;
            if (card.classList.contains('visible')) {
                card.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });
    });

    // Testimonial Slider Functionality
    const testimonialSlider = document.querySelector('.testimonial-slider');
    const testimonialSlides = document.querySelectorAll('.testimonial-slide');
    const prevBtn = document.getElementById('testimonialPrev');
    const nextBtn = document.getElementById('testimonialNext');
    const dots = document.querySelectorAll('.testimonial-dot');
    
    if (testimonialSlider && testimonialSlides.length > 0) {
        let currentSlide = 0;
        const totalSlides = testimonialSlides.length;
        
        // Initialize first slide
        testimonialSlides[0].classList.add('active');
        
        // Function to show specific slide
        function showSlide(index) {
            // Hide all slides
            testimonialSlides.forEach(slide => slide.classList.remove('active'));
            
            // Remove active class from all dots
            dots.forEach(dot => dot.classList.remove('active'));
            
            // Show current slide
            testimonialSlides[index].classList.add('active');
            
            // Activate corresponding dot
            if (dots[index]) {
                dots[index].classList.add('active');
            }
            
            currentSlide = index;
        }
        
        // Function to show next slide
        function nextSlide() {
            const nextIndex = (currentSlide + 1) % totalSlides;
            showSlide(nextIndex);
        }
        
        // Function to show previous slide
        function prevSlide() {
            const prevIndex = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(prevIndex);
        }
        
        // Event listeners for navigation buttons
        if (nextBtn) {
            nextBtn.addEventListener('click', nextSlide);
        }
        
        if (prevBtn) {
            prevBtn.addEventListener('click', prevSlide);
        }
        
        // Event listeners for dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
            });
        });
        
        // Auto-play functionality
        let autoPlayInterval;
        
        function startAutoPlay() {
            autoPlayInterval = setInterval(nextSlide, 6000); // Change slide every 6 seconds
        }
        
        function stopAutoPlay() {
            clearInterval(autoPlayInterval);
        }
        
        // Start auto-play
        startAutoPlay();
        
        // Pause auto-play on hover
        testimonialSlider.addEventListener('mouseenter', stopAutoPlay);
        testimonialSlider.addEventListener('mouseleave', startAutoPlay);
        
        // Pause auto-play when user interacts with navigation
        [prevBtn, nextBtn].forEach(btn => {
            if (btn) {
                btn.addEventListener('mouseenter', stopAutoPlay);
                btn.addEventListener('mouseleave', startAutoPlay);
            }
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
                stopAutoPlay();
                startAutoPlay();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
                stopAutoPlay();
                startAutoPlay();
            }
        });
        
        // Touch/swipe support for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        
        testimonialSlider.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        testimonialSlider.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    nextSlide(); // Swipe left, go to next
                } else {
                    prevSlide(); // Swipe right, go to previous
                }
                stopAutoPlay();
                startAutoPlay();
            }
        }
        
        // Add smooth height transitions for responsive behavior
        function adjustSliderHeight() {
            const activeSlide = testimonialSlides[currentSlide];
            if (activeSlide) {
                const slideHeight = activeSlide.offsetHeight;
                testimonialSlider.style.height = slideHeight + 'px';
            }
        }
        
        // Adjust height on slide change
        const originalShowSlide = showSlide;
        showSlide = function(index) {
            originalShowSlide(index);
            setTimeout(adjustSliderHeight, 50); // Allow DOM to update
        };
        
        // Initial height adjustment
        setTimeout(adjustSliderHeight, 100);
        
        // Adjust height on window resize
        window.addEventListener('resize', adjustSliderHeight);
    }
});