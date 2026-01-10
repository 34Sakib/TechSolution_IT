// Enhanced services.js with beautiful animations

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
const processSteps = document.querySelectorAll('.process-step');
const pricingCards = document.querySelectorAll('.pricing-card');
const serviceDetailCards = document.querySelectorAll('.service-detail-card');

const fadeInOnScroll = function () {
    fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
        }
    });

    // Enhanced service detail cards animation
    serviceDetailCards.forEach((card, index) => {
        const elementTop = card.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                card.classList.add('visible');
                card.classList.add('service-floating');
                // Add glow effect after animation completes
                setTimeout(() => {
                    card.classList.add('service-glow');
                }, 800 + (index * 100));
            }, index * 150);
        }
    });

    // Enhanced process steps animation
    processSteps.forEach((step, index) => {
        const elementTop = step.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                step.classList.add('visible');
                step.classList.add('floating');
            }, index * 100);
        }
    });

    // Enhanced pricing cards animation
    pricingCards.forEach((card, index) => {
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
    // Add hover effects for service detail cards
    serviceDetailCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-20px) scale(1.02) rotateY(5deg)';
            
            // Animate features list
            const features = this.querySelectorAll('.list-unstyled li');
            features.forEach((feature, index) => {
                setTimeout(() => {
                    feature.style.transform = 'translateX(10px)';
                    feature.style.color = '#3498db';
                }, index * 50);
            });
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1) rotateY(0deg)';
            
            // Reset features list
            const features = this.querySelectorAll('.list-unstyled li');
            features.forEach(feature => {
                feature.style.transform = 'translateX(0)';
                feature.style.color = '';
            });
        });
    });

    // Add hover effects for process steps
    processSteps.forEach(step => {
        step.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px) scale(1.02) rotateY(5deg)';
        });
        
        step.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1) rotateY(0deg)';
        });
    });

    // Add interactive hover effects for pricing cards
    pricingCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const features = this.querySelectorAll('.feature-list li');
            features.forEach((feature, index) => {
                setTimeout(() => {
                    feature.style.transform = 'translateX(10px)';
                    feature.style.color = '#3498db';
                }, index * 50);
            });
        });
        
        card.addEventListener('mouseleave', function() {
            const features = this.querySelectorAll('.feature-list li');
            features.forEach(feature => {
                feature.style.transform = 'translateX(0)';
                feature.style.color = '';
            });
        });
    });

    // Add mouse move effect for enhanced interactivity
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        serviceDetailCards.forEach((card, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (card.classList.contains('visible') && !card.matches(':hover')) {
                card.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        processSteps.forEach((step, index) => {
            const offsetX = (mouseX - 0.5) * 8;
            const offsetY = (mouseY - 0.5) * 8;
            if (step.classList.contains('visible') && !step.matches(':hover')) {
                step.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        pricingCards.forEach((card, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (card.classList.contains('visible') && !card.matches(':hover')) {
                card.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });
    });

    // Add click animation for service detail cards and pricing cards
    [...serviceDetailCards, ...pricingCards].forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });

    // Add number counting animation for process steps
    const stepNumbers = document.querySelectorAll('.step-number');
    stepNumbers.forEach(number => {
        const finalNumber = parseInt(number.textContent);
        if (!isNaN(finalNumber)) {
            let currentNumber = 0;
            const increment = finalNumber / 30;
            const timer = setInterval(() => {
                currentNumber += increment;
                if (currentNumber >= finalNumber) {
                    currentNumber = finalNumber;
                    clearInterval(timer);
                }
                number.textContent = Math.floor(currentNumber);
            }, 50);
        }
    });
});
