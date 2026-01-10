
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
});