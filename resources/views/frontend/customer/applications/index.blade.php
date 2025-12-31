@extends('frontend.layout.app')

@section('title', 'My Applications')

@push('styles')
<style>
/* Applications Module Styles */
.applications-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
}

.applications-container {
    padding: 2rem 0;
}

.filter-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    margin-bottom: 2rem;
}

.application-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    transition: var(--transition);
    overflow: hidden;
}

.application-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.application-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.application-body {
    padding: 1.5rem;
}

.application-footer {
    padding: 1rem 1.5rem;
    background: var(--light-bg);
    border-top: 1px solid var(--border-color);
}

.company-logo {
    width: 50px;
    height: 50px;
    border-radius: var(--border-radius-sm);
    background: var(--light-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: var(--primary-color);
    margin-right: 1rem;
    flex-shrink: 0;
}

.job-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.company-name {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.application-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.75rem;
    color: var(--text-muted);
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending { background: #fef3c7; color: #92400e; }
.status-interview { background: #dbeafe; color: #1e40af; }
.status-accepted { background: #d1fae5; color: #065f46; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.status-withdrawn { background: #f3f4f6; color: #374151; }

.application-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    border-radius: var(--border-radius-sm);
    transition: var(--transition);
}

.search-box {
    position: relative;
}

.search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow);
    z-index: 1000;
    max-height: 300px;
    overflow-y: auto;
    display: none;
}

.search-result-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border-color);
    cursor: pointer;
    transition: var(--transition);
}

.search-result-item:hover {
    background: var(--light-bg);
}

.search-result-item:last-child {
    border-bottom: none;
}

.filter-section {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.filter-group label {
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--text-secondary);
}

.applications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
}

@media (max-width: 768px) {
    .applications-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-section {
        flex-direction: column;
        align-items: stretch;
    }
    
    .application-meta {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="applications-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">My Applications</h1>
            <p class="lead mb-0">Track and manage your job applications</p>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalApplications }}</div>
                            <div class="stat-label">Total Applications</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $pendingApplications }}</div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-info">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $interviewApplications }}</div>
                            <div class="stat-label">Interviews</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $acceptedApplications }}</div>
                            <div class="stat-label">Accepted</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $rejectedApplications }}</div>
                            <div class="stat-label">Rejected</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-secondary">
                            <i class="bi bi-arrow-left-circle"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $withdrawnApplications }}</div>
                            <div class="stat-label">Withdrawn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="filters-section">
    <div class="container">
        <div class="filter-card">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <div class="search-box">
                            <label class="form-label">Search Applications</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by job title or company...">
                            </div>
                            <div class="search-results" id="searchResults"></div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="interview">Interview</option>
                            <option value="accepted">Accepted</option>
                            <option value="rejected">Rejected</option>
                            <option value="withdrawn">Withdrawn</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select class="form-select" id="sortFilter">
                            <option value="latest">Latest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="company">Company A-Z</option>
                            <option value="status">Status</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">From Date</label>
                        <input type="date" class="form-control" id="dateFrom">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">To Date</label>
                        <input type="date" class="form-control" id="dateTo">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary" id="applyFilters">
                                <i class="bi bi-funnel me-1"></i>Apply Filters
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                                <i class="bi bi-x-lg me-1"></i>Clear
                            </button>
                            <button type="button" class="btn btn-outline-success" id="exportData">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="applications-container">
    <div class="container">
        <div id="applicationsContainer">
            @if($applications->count() > 0)
                <div class="applications-grid">
                    @foreach($applications as $application)
                        <div class="application-card fade-in-up">
                            <div class="application-header">
                                <div class="d-flex align-items-start">
                                    <div class="company-logo">
                                        {{ substr($application->jobListing->company->name ?? 'N', 0, 2) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="job-title">
                                            <a href="{{ route('customer.applications.show', $application->id) }}" class="text-decoration-none">
                                                {{ $application->jobListing->title ?? 'N/A' }}
                                            </a>
                                        </h5>
                                        <div class="company-name">{{ $application->jobListing->company->name ?? 'N/A' }}</div>
                                        <div class="application-meta">
                                            <div class="meta-item">
                                                <i class="bi bi-calendar3"></i>
                                                <span>{{ $application->created_at->format('M d, Y') }}</span>
                                            </div>
                                            @if($application->resume)
                                                <div class="meta-item">
                                                    <i class="bi bi-file-earmark-text"></i>
                                                    <span>Resume Attached</span>
                                                </div>
                                            @endif
                                            @if($application->cover_letter)
                                                <div class="meta-item">
                                                    <i class="bi bi-envelope"></i>
                                                    <span>Cover Letter</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="status-badge status-{{ $application->status }}">
                                        {{ ucfirst($application->status) }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="application-footer">
                                <div class="application-actions">
                                    <a href="{{ route('customer.applications.show', $application->id) }}" class="btn btn-outline-primary btn-action">
                                        <i class="bi bi-eye me-1"></i>View Details
                                    </a>
                                    @if($application->jobListing)
                                        <a href="{{ route('customer.jobs.show', $application->job_id) }}" class="btn btn-outline-info btn-action">
                                            <i class="bi bi-briefcase me-1"></i>View Job
                                        </a>
                                    @endif
                                    @if(!in_array($application->status, ['withdrawn', 'accepted']))
                                        <button type="button" class="btn btn-outline-danger btn-action" onclick="withdrawApplication({{ $application->id }})">
                                            <i class="bi bi-x-circle me-1"></i>Withdraw
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $applications->appends(request()->query())->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-file-earmark-x"></i>
                    </div>
                    <h6>No Applications Found</h6>
                    <p>You haven't applied to any jobs yet. Start exploring opportunities!</p>
                    <a href="{{ route('customer.jobs.index') }}" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Browse Jobs
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
class ApplicationsManager {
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
            const response = await fetch(`{{ route('customer.applications.search') }}?q=${encodeURIComponent(query)}`);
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
                <div class="search-result-item" onclick="window.location.href='{{ route('customer.applications.show', '') }}/${app.id}'">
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
            const response = await fetch('{{ route('customer.applications.export') }}');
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
}

// Global function for withdrawing applications
window.withdrawApplication = function(applicationId) {
    if (window.customerDashboard) {
        window.customerDashboard.confirmDelete('application');
        
        // Simulate withdrawal (in real implementation, make AJAX call)
        setTimeout(() => {
            fetch(`{{ route('customer.applications.destroy', '') }}/${applicationId}`, {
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

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.applicationsManager = new ApplicationsManager();
});
</script>
@endpush