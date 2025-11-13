// public/frontend/js/about.js
// Fade-in animation on scroll
const fadeElements = document.querySelectorAll('.fade-in');

const fadeInOnScroll = function () {
    fadeElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;

        if (elementTop < window.innerHeight - elementVisible) {
            element.classList.add('visible');
        }
    });
};

window.addEventListener('scroll', fadeInOnScroll);
// Initial check in case elements are already in view
fadeInOnScroll();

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
                stat.textContent = target;
                clearInterval(timer);
            } else {
                stat.textContent = Math.floor(current);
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

window.addEventListener('scroll', startCounterAnimation);
// Initial check in case stats section is already in view
startCounterAnimation();
