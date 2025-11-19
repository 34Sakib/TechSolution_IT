
// Simple animation for job cards
document.addEventListener('DOMContentLoaded', function () {
    const jobCards = document.querySelectorAll('.job-card');

    jobCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';

        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 200);
    });

    // Apply button animation
    const applyBtn = document.querySelector('.btn-apply');
    applyBtn.addEventListener('mouseenter', function () {
        this.style.transform = 'translateY(-2px) scale(1.02)';
    });

    applyBtn.addEventListener('mouseleave', function () {
        this.style.transform = 'translateY(0) scale(1)';
    });
});
