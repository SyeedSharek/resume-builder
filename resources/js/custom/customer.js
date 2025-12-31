/**
 * Customer Dashboard JavaScript
 * Professional and reusable components for customer interface
 */

// Check if CustomerDashboard already exists to prevent redeclaration
if (typeof window.CustomerDashboard === 'undefined') {
    window.CustomerDashboard = class {
        constructor() {
            this.init();
        }

        init() {
            this.initViewToggle();
            this.initSearch();
            this.initFilters();
            this.initModals();
            this.initTooltips();
            this.initAnimations();
            this.initLocalStorage();
        }

        // View Toggle (Grid/List)
        initViewToggle() {
            const viewToggleButtons = document.querySelectorAll('[data-view]');
            const containers = document.querySelectorAll('[data-view-container]');

            viewToggleButtons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const view = btn.dataset.view;
                    
                    // Update active button
                    viewToggleButtons.forEach(b => {
                        b.classList.remove('active', 'btn-primary');
                        b.classList.add('btn-outline-secondary');
                    });
                    btn.classList.add('active', 'btn-primary');
                    btn.classList.remove('btn-outline-secondary');

                    // Update containers
                    containers.forEach(container => {
                        if (view === 'list') {
                            container.classList.add('list-view');
                        } else {
                            container.classList.remove('list-view');
                        }
                    });

                    // Save preference
                    this.saveViewPreference(view);
                });
            });

            // Load saved preference
            this.loadViewPreference();
        }

        // Search functionality
        initSearch() {
            const searchInputs = document.querySelectorAll('[data-search]');
            
            searchInputs.forEach(input => {
                let timeout;
                input.addEventListener('input', (e) => {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        this.performSearch(e.target.value, e.target.dataset.search);
                    }, 300);
                });
            });
        }

        performSearch(query, type) {
            console.log(`Searching for "${query}" in ${type}`);
        }

        // Filter functionality
        initFilters() {
            const filterSelects = document.querySelectorAll('[data-filter]');
            
            filterSelects.forEach(select => {
                select.addEventListener('change', (e) => {
                    this.applyFilter(e.target.value, e.target.dataset.filter);
                });
            });
        }

        applyFilter(value, type) {
            const url = new URL(window.location);
            if (value) {
                url.searchParams.set(type, value);
            } else {
                url.searchParams.delete(type);
            }
            window.location.href = url.toString();
        }

        // Modal management
        initModals() {
            // Auto-focus first input in modals
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('shown.bs.modal', () => {
                    const firstInput = modal.querySelector('input, textarea, select');
                    if (firstInput) {
                        firstInput.focus();
                    }
                });
            });
        }

        // Tooltip initialization
        initTooltips() {
            if (typeof bootstrap !== 'undefined') {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
            }
        }

        // Animation initialization
        initAnimations() {
            // Intersection Observer for fade-in animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in-up');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.item-card, .stat-card, .job-card').forEach(el => {
                observer.observe(el);
            });
        }

        // Local Storage management
        initLocalStorage() {
            // Save form data on input
            document.querySelectorAll('[data-save]').forEach(input => {
                input.addEventListener('input', (e) => {
                    localStorage.setItem(e.target.dataset.save, e.target.value);
                });

                // Load saved data
                const saved = localStorage.getItem(input.dataset.save);
                if (saved) {
                    input.value = saved;
                }
            });
        }

        saveViewPreference(view) {
            localStorage.setItem('viewPreference', view);
        }

        loadViewPreference() {
            const saved = localStorage.getItem('viewPreference') || 'grid';
            const button = document.querySelector(`[data-view="${saved}"]`);
            if (button) {
                button.click();
            }
        }

        // Utility methods
        showNotification(message, type = 'success') {
            if (typeof toastr !== 'undefined') {
                toastr[type](message);
            } else {
                const toast = document.createElement('div');
                toast.className = `toast align-items-center text-white bg-${type} border-0 position-fixed top-0 end-0 m-3`;
                toast.style.zIndex = '9999';
                toast.innerHTML = `
                    <div class="d-flex">
                        <div class="toast-body">${message}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                `;
                document.body.appendChild(toast);
                
                if (typeof bootstrap !== 'undefined') {
                    const bsToast = new bootstrap.Toast(toast);
                    bsToast.show();
                }
                
                setTimeout(() => {
                    if (document.body.contains(toast)) {
                        document.body.removeChild(toast);
                    }
                }, 5000);
            }
        }

        confirmAction(title, text, confirmText = 'Yes', cancelText = 'Cancel') {
            return new Promise((resolve) => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#667eea',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: confirmText,
                        cancelButtonText: cancelText,
                        reverseButtons: true
                    }).then((result) => {
                        resolve(result.isConfirmed);
                    });
                } else {
                    resolve(confirm(`${title}\n${text}`));
                }
            });
        }

        async makeRequest(url, options = {}) {
            const defaultOptions = {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            };

            try {
                const response = await fetch(url, { ...defaultOptions, ...options });
                
                if (!response.ok) {
                    const error = await response.json();
                    throw new Error(error.message || 'Request failed');
                }

                return await response.json();
            } catch (error) {
                console.error('Request error:', error);
                this.showNotification(error.message || 'An error occurred', 'error');
                throw error;
            }
        }
    };
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Initialize main dashboard only if not already initialized
    if (!window.customerDashboard) {
        window.customerDashboard = new window.CustomerDashboard();
    }
});

// Global utility functions
window.deleteItem = async function(type, id) {
    if (window.customerDashboard) {
        const confirmed = await window.customerDashboard.confirmAction(
            `Delete ${type}`,
            `Are you sure you want to delete this ${type.toLowerCase()}?`,
            'Yes, delete it!'
        );
        
        if (confirmed) {
            try {
                await window.customerDashboard.makeRequest(`/customer/${type}s/${id}`, {
                    method: 'DELETE'
                });
                window.customerDashboard.showNotification(`${type} deleted successfully!`);
                setTimeout(() => location.reload(), 1000);
            } catch (error) {
                // Error already handled
            }
        }
    }
};

window.saveJob = function(jobId) {
    if (window.customerDashboard) {
        window.customerDashboard.makeRequest(`/customer/jobs/${jobId}/save`, {
            method: 'POST'
        }).then(() => {
            window.customerDashboard.showNotification('Job saved successfully!');
        }).catch(() => {
            // Error already handled
        });
    }
};

window.applyJob = function(jobId) {
    if (window.customerDashboard) {
        window.customerDashboard.confirmAction(
            'Apply for Job',
            'Are you sure you want to apply for this position?',
            'Yes, apply!'
        ).then(confirmed => {
            if (confirmed) {
                return window.customerDashboard.makeRequest(`/customer/jobs/${jobId}/apply`, {
                    method: 'POST'
                });
            }
        }).then(() => {
            window.customerDashboard.showNotification('Application submitted successfully!');
        }).catch(() => {
            // Error already handled
        });
    }
};