// Enhanced Portfolio Filtering and Animation Script

// Navbar scroll effect
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Portfolio Filtering
const filterButtons = document.querySelectorAll('.filter-btn');
const portfolioItems = document.querySelectorAll('.portfolio-item');

filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked button
        button.classList.add('active');

        const filterValue = button.getAttribute('data-filter');

        portfolioItems.forEach(item => {
            if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                item.style.display = 'block';
                setTimeout(() => {
                    item.classList.add('visible');
                }, 50);
            } else {
                item.classList.remove('visible');
                setTimeout(() => {
                    item.style.display = 'none';
                }, 500);
            }
        });
    });
});

// Enhanced Fade-in animation on scroll
const fadeElements = document.querySelectorAll('.fade-in');
const testimonialCards = document.querySelectorAll('.testimonial-card');

const fadeInOnScroll = function () {
    fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
        }
    });

    // Enhanced testimonial cards animation (matching home page)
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

// Initialize animations when page loads
document.addEventListener('DOMContentLoaded', () => {
    // Add interactive hover effects for testimonial cards (matching home page)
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
        
        testimonialCards.forEach((card, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (card.classList.contains('visible') && !card.matches(':hover')) {
                card.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });
    });

    // Add click animation for testimonial cards
    testimonialCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });

    // Add pulse animation to client images
    const clientImages = document.querySelectorAll('.client-img, .client-initials');
    clientImages.forEach(img => {
        img.addEventListener('mouseenter', function() {
            this.classList.add('client-pulse');
        });
        
        img.addEventListener('mouseleave', function() {
            this.classList.remove('client-pulse');
        });
    });
});

// Counter animation for stats
const statNumbers = document.querySelectorAll('.stat-number');

const animateCounters = function () {
    statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-count'));
        const duration = 2000; // 2 seconds
        const step = target / (duration / 16); // 60fps
        let current = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                stat.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                stat.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    });
};

// Start counter animation when stats section is in view
const statsSection = document.querySelector('.stats-section');

const startCounterOnScroll = function () {
    if (!statsSection) return;
    
    const sectionTop = statsSection.getBoundingClientRect().top;
    const sectionBottom = statsSection.getBoundingClientRect().bottom;
    
    // Check if any part of the section is in the viewport
    if (sectionTop < window.innerHeight && sectionBottom > 0) {
        animateCounters();
        window.removeEventListener('scroll', startCounterOnScroll);
    }
};

// Only add event listener if stats section exists
if (statsSection) {
    window.addEventListener('scroll', startCounterOnScroll);
    // Initial check in case stats section is already in view
    startCounterOnScroll();
}
