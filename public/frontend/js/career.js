
// Enhanced Career Page JavaScript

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
const benefitElements = document.querySelectorAll('.benefits-section .fade-in');
const cultureElements = document.querySelectorAll('.culture-section .fade-in');

const fadeInOnScroll = function () {
    fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
        }
    });

    // Enhanced benefits animations
    benefitElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                element.classList.add('floating');
                // Add glow effect after animation completes
                setTimeout(() => {
                    element.classList.add('benefit-glow');
                }, 800 + (index * 100));
            }, index * 150);
        }
    });

    // Enhanced culture animations
    cultureElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                element.classList.add('floating');
                // Add glow effect after animation completes
                setTimeout(() => {
                    element.classList.add('culture-glow');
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
    // Add hover effects for benefit cards
    const benefitCards = document.querySelectorAll('.benefit-card');
    benefitCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-20px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Add hover effects for culture cards
    const cultureCards = document.querySelectorAll('.culture-card');
    cultureCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-20px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Add mouse move effect for enhanced interactivity
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        benefitElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        cultureElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });
    });

    // Add click animation for all interactive elements
    const allInteractiveElements = document.querySelectorAll('.benefit-card, .culture-card');
    allInteractiveElements.forEach(element => {
        element.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });

    // Add parallax effect to background elements
    const benefitsSection = document.querySelector('.benefits-section');
    const cultureSection = document.querySelector('.culture-section');

    [benefitsSection, cultureSection].forEach(section => {
        if (section) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rect = section.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const speed = 0.5;
                    const yPos = -(scrolled * speed);
                    section.style.setProperty('bg-position', `center ${yPos * 0.1}px`);
                }
            });
        }
    });
});
