
// DOM Elements
const loginForm = document.getElementById('loginForm');
const loginBtn = document.getElementById('loginBtn');
const successAlert = document.getElementById('successAlert');
const errorAlert = document.getElementById('errorAlert');
const errorMessage = document.getElementById('errorMessage');
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

// Toggle Password Visibility
togglePassword.addEventListener('click', function () {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
});

// Form Validation and Submission
loginForm.addEventListener('submit', function (e) {
    e.preventDefault();

    // Hide alerts
    successAlert.style.display = 'none';
    errorAlert.style.display = 'none';

    // Validate form
    let isValid = true;
    const requiredFields = loginForm.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (isValid) {
        // Show loading state
        const spinner = loginBtn.querySelector('.spinner-border');
        spinner.classList.remove('d-none');
        loginBtn.disabled = true;
        loginBtn.innerHTML = 'Authenticating...';

        // Simulate authentication (in real app, this would be an API call)
        setTimeout(() => {
            // Get form values
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            // Simple authentication check (in real app, use secure authentication)
            if (username === 'admin' && password === 'admin123') {
                // Successful login
                successAlert.style.display = 'block';

                // Redirect to dashboard after delay
                setTimeout(() => {
                    window.location.href = 'admin-dashboard.html';
                }, 1500);
            } else {
                // Failed login
                errorMessage.textContent = 'Invalid username or password. Please try again.';
                errorAlert.style.display = 'block';

                // Reset form
                loginForm.reset();

                // Hide loading state
                spinner.classList.add('d-none');
                loginBtn.disabled = false;
                loginBtn.innerHTML = 'Sign In';

                // Shake animation for error
                loginForm.classList.add('animate__animated', 'animate__headShake');
                setTimeout(() => {
                    loginForm.classList.remove('animate__animated', 'animate__headShake');
                }, 1000);
            }
        }, 2000);
    }
});

// Real-time validation
const formInputs = loginForm.querySelectorAll('input');
formInputs.forEach(input => {
    input.addEventListener('input', function () {
        if (this.hasAttribute('required') && !this.value.trim()) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }
    });
});

// Enter key to submit form
document.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        loginForm.dispatchEvent(new Event('submit'));
    }
});

// Demo credentials hint (remove in production)
console.log('Demo Credentials:\nUsername: admin\nPassword: admin123');
