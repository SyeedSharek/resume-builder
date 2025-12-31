/*
===========================================
COMMON JAVASCRIPT FUNCTIONS
===========================================

TABLE OF CONTENTS:
1. Hero Section Functions
2. Search Form Handlers
3. Utility Functions
4. Animation Helpers

===========================================
*/

/* ===========================================
   1. HERO SECTION FUNCTIONS
   =========================================== */

/**
 * Initialize hero section animations
 */
function initHeroAnimations() {
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
        heroContent.classList.add('fade-in');
    }
    
    // Stagger animation for action buttons
    const actionButtons = document.querySelectorAll('.hero-actions .btn');
    actionButtons.forEach((btn, index) => {
        setTimeout(() => {
            btn.classList.add('slide-up');
        }, index * 100);
    });
}

/**
 * Handle hero action button clicks
 */
function initHeroActions() {
    const actionButtons = document.querySelectorAll('.hero-actions .btn');
    actionButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Add click animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
}

/* ===========================================
   2. SEARCH FORM HANDLERS
   =========================================== */

/**
 * Initialize search form functionality
 */
function initSearchForm() {
    const searchForm = document.querySelector('.search-form');
    if (!searchForm) return;
    
    const searchInput = searchForm.querySelector('input[name="search"]');
    const filterSelects = searchForm.querySelectorAll('select');
    
    let searchTimeout;
    
    // Auto-submit on search input with debounce
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchForm.submit();
            }, 500);
        });
    }
    
    // Auto-submit on filter change
    filterSelects.forEach(select => {
        select.addEventListener('change', () => {
            searchForm.submit();
        });
    });
    
    // Enhanced search input focus effects
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.classList.add('search-focused');
        });
        
        searchInput.addEventListener('blur', function() {
            this.parentElement.classList.remove('search-focused');
        });
    }
}

/**
 * Clear search form
 */
function clearSearchForm() {
    const searchForm = document.querySelector('.search-form');
    if (!searchForm) return;
    
    const inputs = searchForm.querySelectorAll('input, select');
    inputs.forEach(input => {
        if (input.type === 'text' || input.type === 'search') {
            input.value = '';
        } else if (input.tagName === 'SELECT') {
            input.selectedIndex = 0;
        }
    });
    
    // Remove URL parameters
    const url = new URL(window.location);
    url.search = '';
    window.history.replaceState({}, '', url);
    
    // Reload page to show all results
    window.location.reload();
}

/* ===========================================
   3. UTILITY FUNCTIONS
   =========================================== */

/**
 * Show toast notification
 */
function showToast(message, type = 'info', duration = 3000) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.innerHTML = `
        <div class="toast-content">
            <i class="bi bi-${getToastIcon(type)} me-2"></i>
            <span>${message}</span>
        </div>
        <button class="toast-close" onclick="this.parentElement.remove()">
            <i class="bi bi-x"></i>
        </button>
    `;
    
    // Add to page
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }
    
    toastContainer.appendChild(toast);
    
    // Auto remove
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, duration);
}

/**
 * Get appropriate icon for toast type
 */
function getToastIcon(type) {
    const icons = {
        'success': 'check-circle',
        'error': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

/**
 * Smooth scroll to element
 */
function smoothScrollTo(element, offset = 0) {
    const targetElement = typeof element === 'string' ? document.querySelector(element) : element;
    if (!targetElement) return;
    
    const targetPosition = targetElement.offsetTop - offset;
    window.scrollTo({
        top: targetPosition,
        behavior: 'smooth'
    });
}

/**
 * Copy text to clipboard
 */
async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        showToast('Copied to clipboard!', 'success');
        return true;
    } catch (err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Copied to clipboard!', 'success');
        return true;
    }
}

/* ===========================================
   4. ANIMATION HELPERS
   =========================================== */

/**
 * Add entrance animation to elements
 */
function animateOnScroll() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
}

/**
 * Initialize all common functionality
 */
function initCommon() {
    initHeroAnimations();
    initHeroActions();
    initSearchForm();
    animateOnScroll();
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', initCommon);

// Export functions for use in other scripts
window.CommonJS = {
    showToast,
    copyToClipboard,
    smoothScrollTo,
    clearSearchForm,
    initHeroAnimations,
    initSearchForm
};