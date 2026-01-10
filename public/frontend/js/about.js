// Enhanced about.js with beautiful animations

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
const aboutHeroElements = document.querySelectorAll('.about-hero .fade-in');
const missionVisionElements = document.querySelectorAll('.mission-vision-section .fade-in');
const teamElements = document.querySelectorAll('.team-section .fade-in');
const timelineElements = document.querySelectorAll('.timeline-section .fade-in');
const valuesElements = document.querySelectorAll('.values-section .fade-in');

const fadeInOnScroll = function () {
    fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
        }
    });

    // Enhanced about hero animations
    aboutHeroElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                element.classList.add('text-animate');
                
                // Add glow effect to image
                if (element.querySelector('.hero-image')) {
                    setTimeout(() => {
                        element.querySelector('.hero-image').classList.add('about-glow');
                    }, 500 + (index * 200));
                }
            }, index * 300);
        }
    });

    // Enhanced mission & vision animations
    missionVisionElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                // Add glow effect after animation completes
                setTimeout(() => {
                    element.classList.add('glow-effect');
                }, 800 + (index * 100));
            }, index * 150);
        }
    });

    // Enhanced team animations
    teamElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                // Add glow effect after animation completes
                setTimeout(() => {
                    element.classList.add('glow-effect');
                }, 800 + (index * 100));
            }, index * 150);
        }
    });

    // Enhanced timeline animations
    timelineElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                element.classList.add('floating');
            }, index * 200);
        }
    });

    // Enhanced values animations
    valuesElements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            setTimeout(() => {
                element.classList.add('visible');
                element.classList.add('floating');
                // Add glow effect after animation completes
                setTimeout(() => {
                    element.classList.add('glow-effect');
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
    // Add hover effects for hero image
    const heroImage = document.querySelector('.hero-image');
    if (heroImage) {
        heroImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05) translateY(-10px) rotate(2deg)';
        });
        
        heroImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) translateY(0) rotate(0deg)';
        });
    }

    // Add hover effects for hero button
    const heroButton = document.querySelector('.btn-hero');
    if (heroButton) {
        heroButton.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.05)';
        });
        
        heroButton.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    }

    // Add hover effects for value items
    const valueItems = document.querySelectorAll('.value-item');
    valueItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px) scale(1.02)';
            
            // Animate icon
            const icon = this.querySelector('.value-icon');
            if (icon) {
                icon.style.transform = 'scale(1.1)';
            }
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            
            // Reset icon
            const icon = this.querySelector('.value-icon');
            if (icon) {
                icon.style.transform = 'scale(1)';
            }
        });
    });

    // Add hover effects for team cards
    const teamCards = document.querySelectorAll('.team-card');
    teamCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-20px) scale(1.02)';
            
            // Animate social links
            const socialLinks = this.querySelectorAll('.social-links a');
            socialLinks.forEach((link, index) => {
                setTimeout(() => {
                    link.style.transform = 'translateY(-5px) scale(1.1)';
                }, index * 100);
            });
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            
            // Reset social links
            const socialLinks = this.querySelectorAll('.social-links a');
            socialLinks.forEach(link => {
                link.style.transform = 'translateY(0) scale(1)';
            });
        });
    });

    // Add hover effects for timeline items
    const timelineItems = document.querySelectorAll('.timeline-item');
    timelineItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            const content = this.querySelector('.timeline-content');
            if (content) {
                content.style.transform = 'translateY(-10px) scale(1.02)';
            }
            
            // Animate the dot
            const dot = this.querySelector('::after');
            if (dot) {
                this.style.setProperty('--dot-scale', '1.2');
            }
        });
        
        item.addEventListener('mouseleave', function() {
            const content = this.querySelector('.timeline-content');
            if (content) {
                content.style.transform = 'translateY(0) scale(1)';
            }
            
            // Reset the dot
            const dot = this.querySelector('::after');
            if (dot) {
                this.style.setProperty('--dot-scale', '1');
            }
        });
    });

    // Add mouse move effect for enhanced interactivity
    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        // About hero elements
        aboutHeroElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 10;
            const offsetY = (mouseY - 0.5) * 10;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        // Mission & vision elements
        missionVisionElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 8;
            const offsetY = (mouseY - 0.5) * 8;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        // Team elements
        teamElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        // Timeline elements
        timelineElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 8;
            const offsetY = (mouseY - 0.5) * 8;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });

        // Values elements
        valuesElements.forEach((element, index) => {
            const offsetX = (mouseX - 0.5) * 6;
            const offsetY = (mouseY - 0.5) * 6;
            if (element.classList.contains('visible') && !element.matches(':hover')) {
                element.style.transform = `translateX(${offsetX}px) translateY(${offsetY}px)`;
            }
        });
    });

    // Add click animation for all interactive elements
    const allInteractiveElements = document.querySelectorAll('.value-item, .team-card, .timeline-content, .btn-hero');
    allInteractiveElements.forEach(element => {
        element.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);
        });
    });

    // Add parallax effect to background elements
    const aboutHero = document.querySelector('.about-hero');
    const missionVisionSection = document.querySelector('.mission-vision-section');
    const teamSection = document.querySelector('.team-section');
    const timelineSection = document.querySelector('.timeline-section');
    const valuesSection = document.querySelector('.values-section');

    [aboutHero, missionVisionSection, teamSection, timelineSection, valuesSection].forEach(section => {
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

const startCounterAnimation = function () {
    const sectionTop = statsSection.getBoundingClientRect().top;

    if (sectionTop < window.innerHeight - 100) {
        animateCounters();
        window.removeEventListener('scroll', startCounterAnimation);
    }
};

if (statsSection) {
    window.addEventListener('scroll', startCounterAnimation);
    // Initial check in case stats section is already in view
    startCounterAnimation();
}
