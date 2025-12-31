// Authentication Pages JavaScript
(function() {
    'use strict';
    
    // Password Strength Checker
    function checkPasswordStrength(password) {
        let strength = 0;
        
        // Length check
        if (password.length >= 8) strength++;
        
        // Lowercase and uppercase
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        
        // Numbers
        if (/\d/.test(password)) strength++;
        
        // Special characters
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        return strength;
    }
    
    // Update password strength indicator
    function updatePasswordStrength(input, indicator) {
        const password = input.value;
        const strength = checkPasswordStrength(password);
        
        indicator.className = 'password-strength';
        
        if (password.length === 0) {
            indicator.style.width = '0%';
            return;
        }
        
        switch (strength) {
            case 1:
                indicator.classList.add('weak');
                break;
            case 2:
                indicator.classList.add('medium');
                break;
            case 3:
            case 4:
                indicator.classList.add('strong');
                break;
            default:
                indicator.style.width = '0%';
        }
    }
    
    // Form submission handler
    function handleFormSubmission(form) {
        const submitBtn = form.querySelector('.auth-submit-btn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        
        form.addEventListener('submit', function(e) {
            // Show loading state
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
            submitBtn.disabled = true;
            
            // Validate form before submission
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Email validation
            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    isValid = false;
                    emailField.classList.add('is-invalid');
                }
            }
            
            // Password confirmation
            const password = form.querySelector('input[name="password"]');
            const passwordConfirm = form.querySelector('input[name="password_confirmation"]');
            
            if (password && passwordConfirm && password.value !== passwordConfirm.value) {
                isValid = false;
                passwordConfirm.classList.add('is-invalid');
                
                // Show error message
                let errorDiv = passwordConfirm.parentNode.querySelector('.invalid-feedback');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    passwordConfirm.parentNode.appendChild(errorDiv);
                }
                errorDiv.textContent = 'Passwords do not match';
            }
            
            if (!isValid) {
                e.preventDefault();
                // Reset button state
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
                submitBtn.disabled = false;
            }
        });
    }
    
    // Phone number formatting
    function formatPhoneNumber(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length >= 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
            } else if (value.length >= 3) {
                value = value.replace(/(\d{3})(\d{0,3})/, '($1) $2');
            }
            
            e.target.value = value;
        });
    }
    
    // Real-time validation
    function setupRealTimeValidation(form) {
        const inputs = form.querySelectorAll('input');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    }
    
    // Initialize when DOM is ready
    function initAuth() {
        // Password strength indicators
        const passwordInputs = document.querySelectorAll('input[name="password"]');
        passwordInputs.forEach(input => {
            const indicator = input.parentNode.querySelector('.password-strength');
            if (indicator) {
                input.addEventListener('input', () => updatePasswordStrength(input, indicator));
            }
        });
        
        // Phone number formatting
        const phoneInputs = document.querySelectorAll('input[type="tel"], input[name="phone"]');
        phoneInputs.forEach(formatPhoneNumber);
        
        // Form submission handling
        const authForms = document.querySelectorAll('.auth-form');
        authForms.forEach(form => {
            handleFormSubmission(form);
            setupRealTimeValidation(form);
        });
        
        // Auto-focus first input
        const firstInput = document.querySelector('.auth-form input:first-of-type');
        if (firstInput) {
            firstInput.focus();
        }
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuth);
    } else {
        initAuth();
    }
})();