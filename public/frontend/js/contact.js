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

// Form validation and submission
const contactForm = document.getElementById('contactForm');
const submitBtn = document.getElementById('submitBtn');
const successMessage = document.getElementById('successMessage');

contactForm.addEventListener('submit', function (e) {
    e.preventDefault();

    // Validate form
    let isValid = true;
    const requiredFields = contactForm.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    // Validate email format
    const emailField = document.getElementById('email');
    if (emailField.value && !isValidEmail(emailField.value)) {
        emailField.classList.add('is-invalid');
        isValid = false;
    }

    if (isValid) {
        // Show loading state
        const spinner = submitBtn.querySelector('.spinner-border');
        if (spinner) {
            spinner.classList.remove('d-none');
        }
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Sending Message...';

        // Create FormData object
        const formData = new FormData(contactForm);
        
        // Debug: Log form data
        console.log('Form data being sent:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ':', value);
        }

        // Submit via AJAX
        fetch('/contact', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    console.error('Validation errors:', err);
                    throw err;
                });
            }
            return response.json();
        })
        .then(data => {
            // Hide loading state
            const spinner = submitBtn.querySelector('.spinner-border');
            if (spinner) {
                spinner.classList.add('d-none');
            }
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Send Message';

            if (data.success) {
                // Show success message
                successMessage.textContent = data.message;
                successMessage.style.display = 'block';
                contactForm.reset();

                // Scroll to success message
                successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });

                // Hide success message after 5 seconds
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 5000);
            } else {
                // Handle validation errors
                if (data.errors) {
                    Object.keys(data.errors).forEach(key => {
                        const field = document.getElementById(key);
                        if (field) {
                            field.classList.add('is-invalid');
                            // You can add error message display here if needed
                        }
                    });
                } else {
                    // Show general error message
                    alert(data.message || 'There was an error submitting your message. Please try again.');
                }
            }
        })
        .catch(error => {
            // Hide loading state
            const spinner = submitBtn.querySelector('.spinner-border');
            if (spinner) {
                spinner.classList.add('d-none');
            }
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Send Message';

            console.error('Error:', error);
            alert('There was an error submitting your message. Please try again.');
        });
    }
});

// Real-time validation
const formInputs = contactForm.querySelectorAll('input, select, textarea');
formInputs.forEach(input => {
    input.addEventListener('input', function () {
        if (this.hasAttribute('required') && !this.value.trim()) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }

        // Special validation for email
        if (this.type === 'email' && this.value && !isValidEmail(this.value)) {
            this.classList.add('is-invalid');
        }
    });
});

// Email validation function
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}
