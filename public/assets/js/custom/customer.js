/**
 * Customer Dashboard JavaScript
 * Handles interactive features and animations
 */

// Check if CustomerDashboard already exists to prevent redeclaration
if (typeof window.CustomerDashboard === 'undefined') {
    window.CustomerDashboard = class {
        constructor() {
            this.init();
        }

        init() {
            this.setupEventListeners();
            this.initializeCharts();
            this.animateElements();
            this.setupModals();
            this.initializeTooltips();
        }

        setupEventListeners() {
            // Quick action cards
            document.querySelectorAll('.quick-action-card').forEach(card => {
                card.addEventListener('click', this.handleQuickAction.bind(this));
            });

            // Activity chart period selector
            document.querySelectorAll('[data-period]').forEach(item => {
                item.addEventListener('click', this.updateActivityChart.bind(this));
            });

            // Resume actions
            document.querySelectorAll('.resume-actions .dropdown-item').forEach(item => {
                item.addEventListener('click', this.handleResumeAction.bind(this));
            });

            // Form submissions
            const eventForm = document.getElementById('eventForm');
            const resumeForm = document.getElementById('createResumeForm');

            if (eventForm) {
                eventForm.addEventListener('submit', this.handleEventSubmit.bind(this));
            }

            if (resumeForm) {
                resumeForm.addEventListener('submit', this.handleResumeSubmit.bind(this));
            }

            // Stat cards hover effects
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('mouseenter', this.animateStatCard.bind(this));
            });
        }

        handleQuickAction(event) {
            const card = event.currentTarget;
            
            // Add click animation
            card.style.transform = 'scale(0.95)';
            setTimeout(() => {
                card.style.transform = '';
            }, 150);

            // Handle specific actions
            const actionText = card.querySelector('span').textContent;
            this.showToast(`Opening ${actionText}...`, 'info');
        }

        initializeCharts() {
            const chartCanvas = document.getElementById('activityChart');
            if (!chartCanvas || typeof Chart === 'undefined') return;

            const ctx = chartCanvas.getContext('2d');
            
            // Use real data from backend or fallback to sample data
            let labels = [];
            let resumeData = [];
            
            if (typeof chartData !== 'undefined' && chartData.length > 0) {
                // Process real data from backend
                const last7Days = [];
                for (let i = 6; i >= 0; i--) {
                    const date = new Date();
                    date.setDate(date.getDate() - i);
                    last7Days.push(date.toISOString().split('T')[0]);
                }
                
                labels = last7Days.map(date => {
                    const d = new Date(date);
                    return d.toLocaleDateString('en', { weekday: 'short' });
                });
                
                resumeData = last7Days.map(date => {
                    const found = chartData.find(item => item.date === date);
                    return found ? found.count : 0;
                });
            } else {
                // Fallback sample data
                labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                resumeData = [0, 1, 0, 2, 1, 0, 1];
            }
            
            const data = {
                labels: labels,
                datasets: [
                    {
                        label: 'Resume Activity',
                        data: resumeData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            };

            this.activityChart = new Chart(ctx, {
                type: 'line',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#e2e8f0'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    elements: {
                        point: {
                            radius: 4,
                            hoverRadius: 6
                        }
                    }
                }
            });
        }

        updateActivityChart(event) {
            event.preventDefault();
            const period = event.target.dataset.period;
            
            // Update button text
            const button = document.querySelector('.dropdown-toggle');
            if (button) {
                button.innerHTML = `<i class="bi bi-calendar3 me-1"></i>Last ${period} Days`;
            }
            
            this.showToast(`Chart updated for last ${period} days`, 'success');
        }

        handleResumeAction(event) {
            event.preventDefault();
            const action = event.target.textContent.trim();
            
            if (action.includes('Delete')) {
                this.confirmDelete('resume');
            } else {
                this.showToast(`${action} action initiated`, 'info');
            }
        }

        handleEventSubmit(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            
            // Basic validation
            if (!formData.get('title') || !formData.get('start_date')) {
                this.showToast('Please fill in all required fields', 'error');
                return;
            }

            this.showLoading(event.target);
            this.showToast('Creating event...', 'info');
            
            setTimeout(() => {
                this.hideLoading(event.target);
                this.showToast('Event created successfully!', 'success');
                
                // Close modal
                if (typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('eventModal'));
                    if (modal) modal.hide();
                }
                
                event.target.reset();
                this.addEventToList(formData);
            }, 1500);
        }

        handleResumeSubmit(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            
            // Basic validation
            if (!formData.get('title') || !formData.get('template_id')) {
                this.showToast('Please fill in all required fields', 'error');
                return;
            }

            this.showLoading(event.target);
            this.showToast('Creating resume...', 'info');
            
            setTimeout(() => {
                this.hideLoading(event.target);
                this.showToast('Resume created successfully!', 'success');
                
                // Close modal
                if (typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createResumeModal'));
                    if (modal) modal.hide();
                }
                
                event.target.reset();
            }, 2000);
        }

        addEventToList(formData) {
            const eventsList = document.querySelector('.events-list');
            if (!eventsList) return;
            
            const emptyState = eventsList.querySelector('.empty-state-small');
            if (emptyState) {
                emptyState.remove();
            }

            const eventDate = new Date(formData.get('start_date'));
            const eventHtml = `
                <div class="event-item fade-in-up">
                    <div class="event-date">
                        <span class="day">${eventDate.getDate()}</span>
                        <span class="month">${eventDate.toLocaleDateString('en', { month: 'short' })}</span>
                    </div>
                    <div class="event-info">
                        <h6 class="event-title">${formData.get('title')}</h6>
                        <p class="event-time">
                            <i class="bi bi-clock me-1"></i>
                            ${eventDate.toLocaleTimeString('en', { hour: 'numeric', minute: '2-digit' })}
                        </p>
                    </div>
                    <div class="event-type">
                        <span class="badge bg-primary">${formData.get('type')}</span>
                    </div>
                </div>
            `;
            
            eventsList.insertAdjacentHTML('afterbegin', eventHtml);
        }

        animateElements() {
            // Animate stat cards on load
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in-up');
                }, index * 100);
            });

            // Animate progress bars
            setTimeout(() => {
                document.querySelectorAll('.progress-bar').forEach(bar => {
                    const width = bar.style.width;
                    bar.style.width = '0%';
                    setTimeout(() => {
                        bar.style.width = width;
                    }, 100);
                });
            }, 500);

            // Intersection Observer for scroll animations
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('fade-in-up');
                        }
                    });
                }, { threshold: 0.1 });

                document.querySelectorAll('.dashboard-card').forEach(card => {
                    observer.observe(card);
                });
            }
        }

        animateStatCard(event) {
            const card = event.currentTarget;
            const number = card.querySelector('.stat-number');
            if (!number) return;
            
            const currentValue = parseInt(number.textContent);
            
            // Animate number counting
            let start = 0;
            const duration = 1000;
            const increment = currentValue / (duration / 16);
            
            const timer = setInterval(() => {
                start += increment;
                if (start >= currentValue) {
                    number.textContent = currentValue;
                    clearInterval(timer);
                } else {
                    number.textContent = Math.floor(start);
                }
            }, 16);
        }

        setupModals() {
            // Auto-focus first input when modal opens
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('shown.bs.modal', () => {
                    const firstInput = modal.querySelector('input, textarea, select');
                    if (firstInput) {
                        firstInput.focus();
                    }
                });
            });

            // Clear forms when modal closes
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('hidden.bs.modal', () => {
                    const form = modal.querySelector('form');
                    if (form) {
                        form.reset();
                        form.classList.remove('was-validated');
                    }
                });
            });
        }

        initializeTooltips() {
            // Initialize Bootstrap tooltips
            if (typeof bootstrap !== 'undefined') {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        }

        showLoading(form) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn) return;
            
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner me-2"></span>Processing...';
            submitBtn.dataset.originalText = originalText;
            
            form.classList.add('loading');
        }

        hideLoading(form) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn) return;
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.originalText;
            
            form.classList.remove('loading');
        }

        showToast(message, type = 'info') {
            // Always use toastr for consistent notifications
            if (typeof toastr !== 'undefined') {
                const toastrType = type === 'error' ? 'error' : type;
                toastr[toastrType](message);
            } else {
                console.warn('Toastr not available, message:', message);
            }
        }



        confirmDelete(itemType) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: `Delete ${itemType}?`,
                    text: `Are you sure you want to delete this ${itemType}? This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.showToast(`${itemType} deleted successfully!`, 'success');
                    } else if (result.isDismissed) {
                        this.showToast('Delete action cancelled', 'info');
                    }
                });
            } else if (confirm(`Are you sure you want to delete this ${itemType}? This action cannot be undone.`)) {
                this.showToast(`${itemType} deleted successfully!`, 'success');
            } else {
                this.showToast('Delete action cancelled', 'info');
            }
        }
    };
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Only initialize customer dashboard if user is authenticated and on customer pages
    const isCustomerPage = window.location.pathname.includes('/customer/');
    const isAuthPage = window.location.pathname.includes('/register') || window.location.pathname.includes('/login');
    
    if (!window.customerDashboard && isCustomerPage && !isAuthPage) {
        window.customerDashboard = new window.CustomerDashboard();
    }
});

// Global utility functions with toastr alerts
window.deleteItem = function(type, id) {
    if (window.customerDashboard) {
        window.customerDashboard.confirmDelete(type);
    }
};

window.saveJob = function(jobId) {
    if (window.customerDashboard) {
        window.customerDashboard.showToast('Job saved to your favorites!', 'success');
    }
};

window.applyJob = function(jobId) {
    if (window.customerDashboard) {
        window.customerDashboard.showToast('Job application submitted successfully!', 'success');
    }
};

window.showSuccess = function(message) {
    if (window.customerDashboard) {
        window.customerDashboard.showToast(message, 'success');
    }
};

window.showError = function(message) {
    if (window.customerDashboard) {
        window.customerDashboard.showToast(message, 'error');
    }
};

window.showWarning = function(message) {
    if (window.customerDashboard) {
        window.customerDashboard.showToast(message, 'warning');
    }
};

window.showInfo = function(message) {
    if (window.customerDashboard) {
        window.customerDashboard.showToast(message, 'info');
    }
};

// Applications Manager Class
if (typeof window.ApplicationsManager === 'undefined') {
    window.ApplicationsManager = class {
        constructor() {
            this.init();
        }

        init() {
            this.setupEventListeners();
            this.animateElements();
        }

        setupEventListeners() {
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            let searchTimeout;

            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    const query = e.target.value.trim();
                    
                    if (query.length >= 2) {
                        searchTimeout = setTimeout(() => {
                            this.performSearch(query);
                        }, 300);
                    } else {
                        searchResults.style.display = 'none';
                    }
                });

                // Hide search results when clicking outside
                document.addEventListener('click', (e) => {
                    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                        searchResults.style.display = 'none';
                    }
                });
            }

            // Filter functionality
            const applyFiltersBtn = document.getElementById('applyFilters');
            const clearFiltersBtn = document.getElementById('clearFilters');
            const exportBtn = document.getElementById('exportData');

            if (applyFiltersBtn) {
                applyFiltersBtn.addEventListener('click', () => this.applyFilters());
            }

            if (clearFiltersBtn) {
                clearFiltersBtn.addEventListener('click', () => this.clearFilters());
            }

            if (exportBtn) {
                exportBtn.addEventListener('click', () => this.exportData());
            }

            // Auto-apply filters on change
            ['statusFilter', 'sortFilter'].forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('change', () => this.applyFilters());
                }
            });
        }

        async performSearch(query) {
            try {
                const response = await fetch(`/customer/applications/search?q=${encodeURIComponent(query)}`);
                const applications = await response.json();
                
                this.displaySearchResults(applications);
            } catch (error) {
                console.error('Search error:', error);
            }
        }

        displaySearchResults(applications) {
            const searchResults = document.getElementById('searchResults');
            
            if (applications.length === 0) {
                searchResults.innerHTML = '<div class="search-result-item">No applications found</div>';
            } else {
                searchResults.innerHTML = applications.map(app => `
                    <div class="search-result-item" onclick="window.location.href='/customer/applications/${app.id}'">
                        <div class="fw-semibold">${app.job_title}</div>
                        <div class="text-muted small">${app.company_name} • ${app.applied_date}</div>
                        <span class="badge status-${app.status} small">${app.status}</span>
                    </div>
                `).join('');
            }
            
            searchResults.style.display = 'block';
        }

        async applyFilters() {
            const filters = {
                status: document.getElementById('statusFilter')?.value || '',
                sort: document.getElementById('sortFilter')?.value || 'latest',
                date_from: document.getElementById('dateFrom')?.value || '',
                date_to: document.getElementById('dateTo')?.value || '',
                search: document.getElementById('searchInput')?.value || ''
            };

            // Update URL with filters
            const url = new URL(window.location);
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    url.searchParams.set(key, filters[key]);
                } else {
                    url.searchParams.delete(key);
                }
            });
            
            window.history.pushState({}, '', url);
            
            // Reload page with filters
            window.location.reload();
        }

        clearFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('sortFilter').value = 'latest';
            document.getElementById('dateFrom').value = '';
            document.getElementById('dateTo').value = '';
            
            // Clear URL parameters
            const url = new URL(window.location);
            url.search = '';
            window.history.pushState({}, '', url);
            
            window.location.reload();
        }

        async exportData() {
            try {
                const response = await fetch('/customer/applications/export');
                const result = await response.json();
                
                // Create and download JSON file
                const blob = new Blob([JSON.stringify(result.data, null, 2)], { type: 'application/json' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = result.filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
                
                if (window.customerDashboard) {
                    window.customerDashboard.showToast('Applications exported successfully!', 'success');
                }
            } catch (error) {
                console.error('Export error:', error);
                if (window.customerDashboard) {
                    window.customerDashboard.showToast('Export failed. Please try again.', 'error');
                }
            }
        }

        animateElements() {
            // Animate stat cards
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in-up');
                }, index * 100);
            });

            // Animate application cards
            document.querySelectorAll('.application-card').forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in-up');
                }, 200 + (index * 50));
            });
        }
    };
}

// Global function for withdrawing applications
window.withdrawApplication = function(applicationId) {
    if (window.customerDashboard) {
        window.customerDashboard.confirmDelete('application');
        
        // Simulate withdrawal (in real implementation, make AJAX call)
        setTimeout(() => {
            fetch(`/customer/applications/${applicationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (window.customerDashboard) {
                    window.customerDashboard.showToast(data.message || 'Application withdrawn successfully!', 'success');
                }
                setTimeout(() => window.location.reload(), 1500);
            })
            .catch(error => {
                if (window.customerDashboard) {
                    window.customerDashboard.showToast('Failed to withdraw application. Please try again.', 'error');
                }
            });
        }, 1000);
    }
};

// Print application details
window.printApplication = function() {
    window.print();
};

// My Courses Manager Class
if (typeof window.MyCoursesManager === 'undefined') {
    window.MyCoursesManager = class {
        constructor() {
            this.init();
        }

        init() {
            this.setupEventListeners();
            this.animateElements();
        }

        setupEventListeners() {
            // Filter tabs
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.addEventListener('click', (e) => this.handleFilterTab(e));
            });

            // Search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => this.handleSearch(e));
            }

            // Sort select
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) {
                sortSelect.addEventListener('change', (e) => this.handleSort(e));
            }
        }

        handleFilterTab(e) {
            const tab = e.target;
            const status = tab.dataset.status;

            // Update active tab
            document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            // Filter courses
            this.filterCourses(status);
        }

        handleSearch(e) {
            const searchTerm = e.target.value.toLowerCase();
            this.searchCourses(searchTerm);
        }

        handleSort(e) {
            const sortBy = e.target.value;
            this.sortCourses(sortBy);
        }

        filterCourses(status) {
            const courseItems = document.querySelectorAll('.course-item');
            
            courseItems.forEach(item => {
                if (status === 'all' || item.dataset.status === status) {
                    item.style.display = 'block';
                    item.classList.add('animate-in');
                } else {
                    item.style.display = 'none';
                    item.classList.remove('animate-in');
                }
            });
        }

        searchCourses(searchTerm) {
            const courseItems = document.querySelectorAll('.course-item');
            
            courseItems.forEach(item => {
                const title = item.dataset.title;
                if (title.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        sortCourses(sortBy) {
            const grid = document.getElementById('coursesGrid');
            const items = Array.from(grid.querySelectorAll('.course-item'));
            
            items.sort((a, b) => {
                switch (sortBy) {
                    case 'title':
                        return a.dataset.title.localeCompare(b.dataset.title);
                    case 'progress':
                        const progressA = parseFloat(a.querySelector('.progress-text').textContent);
                        const progressB = parseFloat(b.querySelector('.progress-text').textContent);
                        return progressB - progressA;
                    default:
                        return 0;
                }
            });
            
            items.forEach(item => grid.appendChild(item));
        }

        animateElements() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            });

            document.querySelectorAll('.course-item').forEach(item => {
                observer.observe(item);
            });
        }
    };
}

// Export courses function
window.exportCourses = function() {
    fetch(window.location.href + '?export=true', {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        const blob = new Blob([JSON.stringify(data.courses, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = data.filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        
        if (window.customerDashboard) {
            window.customerDashboard.showToast('Courses exported successfully!', 'success');
        }
    })
    .catch(error => {
        console.error('Export error:', error);
        if (window.customerDashboard) {
            window.customerDashboard.showToast('Export failed. Please try again.', 'error');
        }
    });
};

// Certificate download function
window.downloadCertificate = function(enrollmentId) {
    window.open(`/customer/certificates/${enrollmentId}/download`, '_blank');
};