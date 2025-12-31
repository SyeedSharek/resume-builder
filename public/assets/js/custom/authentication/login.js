/*
============================================================
Login Page Script
File: login.js
Location: public/assets/js/custom/authentication/login.js
============================================================

TABLE OF CONTENTS
------------------------------------------------------------
1. Demo Account Button Logic
2. Login Form Initialization
------------------------------------------------------------
*/

// 1. Demo Account Button Logic
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const demoButtons = document.querySelectorAll('.demo-btn');

function setActiveDemoButton() {
    const currentEmail = emailInput.value;
    demoButtons.forEach(btn => {
        if (btn.getAttribute('data-email') === currentEmail) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
}

// 2. Login Form Initialization
function initializeLoginForm() {
    // Setup CSRF token for AJAX requests (if using jQuery)
    if (typeof $ !== 'undefined') {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
    }

    demoButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const email = this.getAttribute('data-email');
            const password = this.getAttribute('data-password');

            emailInput.value = email;
            passwordInput.value = password;

            setActiveDemoButton();

            // Visual feedback
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    setActiveDemoButton();
}

document.addEventListener('DOMContentLoaded', function() {
    initializeLoginForm();
});
