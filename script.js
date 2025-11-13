// Simulated Database (In production, this would be PHP/MySQL)
const users = {};

// Form switching
const showLoginLink = document.getElementById('showLogin');
const showSignupLink = document.getElementById('showSignup');
const signupForm = document.getElementById('signupForm');
const loginForm = document.getElementById('loginForm');

if (showLoginLink) {
    showLoginLink.addEventListener('click', () => {
        signupForm.classList.add('hidden');
        loginForm.classList.remove('hidden');
    });
}

if (showSignupLink) {
    showSignupLink.addEventListener('click', () => {
        loginForm.classList.add('hidden');
        signupForm.classList.remove('hidden');
    });
}

// Validation functions
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePassword(password) {
    const re = /^(?=.*\d).{8,}$/;
    return re.test(password);
}

// Signup form handling
const signupFormElement = document.getElementById('signup');
if (signupFormElement) {
    signupFormElement.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const name = document.getElementById('signup-name').value.trim();
        const email = document.getElementById('signup-email').value.trim();
        const password = document.getElementById('signup-password').value;
        const confirmPassword = document.getElementById('signup-confirm-password').value;

        // Clear previous errors
        document.querySelectorAll('.error').forEach(err => err.classList.remove('show'));

        let isValid = true;

        // Validate name
        if (name.length < 2) {
            document.getElementById('name-error').classList.add('show');
            isValid = false;
        }

        // Validate email
        if (!validateEmail(email)) {
            document.getElementById('signup-email-error').classList.add('show');
            isValid = false;
        }

        // Validate password
        if (!validatePassword(password)) {
            document.getElementById('signup-password-error').classList.add('show');
            isValid = false;
        }

        // Validate password match
        if (password !== confirmPassword) {
            document.getElementById('confirm-password-error').classList.add('show');
            isValid = false;
        }
        
        
        if (isValid) {
           signupFormElement.submit();
        }
    });
}

// Login form handling
const loginFormElement = document.getElementById('login');
if (loginFormElement) {
    loginFormElement.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;

        // Clear previous errors
        document.querySelectorAll('.error').forEach(err => err.classList.remove('show'));

        let isValid = true;

        // Validate email
        if (!validateEmail(email)) {
            document.getElementById('login-email-error').classList.add('show');
            isValid = false;
        }

        // Validate password
        if (password.length < 1) {
            document.getElementById('login-password-error').classList.add('show');
            isValid = false;
        }

        if (isValid) {
           loginFormElement.submit();
        }
    });
}
