@extends('frontend.layout.app')

@section('title', 'My Certificates')

@push('styles')
<style>
.certificates-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
}

.certificate-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    transition: var(--transition);
    overflow: hidden;
    position: relative;
}

.certificate-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.certificate-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--success-color));
}

.certificate-icon {
    width: 60px;
    height: 60px;
    border-radius: var(--border-radius);
    background: linear-gradient(135deg, var(--primary-color), var(--success-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-right: 1rem;
    flex-shrink: 0;
}

.certificate-number {
    font-family: 'Courier New', monospace;
    font-size: 0.875rem;
    color: var(--text-muted);
    background: var(--light-bg);
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    display: inline-block;
}

.certificates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
}

.expiry-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.expiry-soon {
    background: #fef3c7;
    color: #92400e;
}

.expiry-valid {
    background: #d1fae5;
    color: #065f46;
}

@media (max-width: 768px) {
    .certificates-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')
<section class="certificates-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">My Certificates</h1>
            <p class="lead mb-0">View and manage your earned certificates</p>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-award"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalCertificates }}</div>
                            <div class="stat-label">Total Certificates</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $recentCertificates }}</div>
                            <div class="stat-label">Recent (30 days)</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-3">
                <div class="stat-card">
                    <div class="stat-content">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $expiringSoon }}</div>
                            <div class="stat-label">Expiring Soon</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="filters-section">
    <div class="container">
        <div class="filter-card">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Search Certificates</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="searchInput" placeholder="Search by certificate or course title...">
                        </div>
                        <div class="search-results" id="searchResults"></div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select class="form-select" id="sortFilter">
                            <option value="latest">Latest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="title">By Title</option>
                        </select>
                    </div>
                    <div class="col-md-4">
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

<section class="certificates-container">
    <div class="container">
        @if($certificates->count() > 0)
            <div class="certificates-grid">
                @foreach($certificates as $certificate)
                    <div class="certificate-card fade-in-up">
                        @if($certificate->expires_at)
                            @if($certificate->expires_at <= now()->addDays(30))
                                <div class="expiry-badge expiry-soon">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Expires {{ $certificate->expires_at->diffForHumans() }}
                                </div>
                            @else
                                <div class="expiry-badge expiry-valid">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Valid until {{ $certificate->expires_at->format('M Y') }}
                                </div>
                            @endif
                        @endif

                        <div class="card-body p-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="certificate-icon">
                                    <i class="bi bi-award-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-2">
                                        <a href="{{ route('customer.certificates.show', $certificate->id) }}" class="text-decoration-none">
                                            {{ $certificate->title }}
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-2">{{ $certificate->course->title ?? 'N/A' }}</p>
                                    <div class="certificate-number mb-2">
                                        #{{ $certificate->certificate_number }}
                                    </div>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        Issued {{ $certificate->issued_at->format('M d, Y') }}
                                    </small>
                                </div>
                            </div>

                            @if($certificate->description)
                                <p class="card-text text-muted small mb-3">{{ Str::limit($certificate->description, 100) }}</p>
                            @endif

                            <div class="d-flex gap-2">
                                <a href="{{ route('customer.certificates.show', $certificate->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </a>
                                <a href="{{ route('customer.certificates.download', $certificate->id) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-download me-1"></i>Download PDF
                                </a>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="shareCertificate({{ $certificate->id }})">
                                    <i class="bi bi-share me-1"></i>Share
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $certificates->appends(request()->query())->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-award"></i>
                </div>
                <h6>No Certificates Found</h6>
                <p>You haven't earned any certificates yet. Complete courses to earn certificates!</p>
                <a href="{{ route('customer.courses.index') }}" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Browse Courses
                </a>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
window.shareCertificate = function(certificateId) {
    if (navigator.share) {
        navigator.share({
            title: 'My Certificate',
            text: 'Check out my certificate!',
            url: window.location.origin + '/customer/certificates/' + certificateId
        });
    } else {
        // Fallback for browsers that don't support Web Share API
        const url = window.location.origin + '/customer/certificates/' + certificateId;
        navigator.clipboard.writeText(url).then(() => {
            if (window.customerDashboard) {
                window.customerDashboard.showToast('Certificate link copied to clipboard!', 'success');
            }
        });
    }
};

document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();

            if (query.length >= 2) {
                searchTimeout = setTimeout(async () => {
                    try {
                        const response = await fetch(`/customer/certificates/search?q=${encodeURIComponent(query)}`);
                        const certificates = await response.json();

                        if (certificates.length === 0) {
                            searchResults.innerHTML = '<div class="search-result-item">No certificates found</div>';
                        } else {
                            searchResults.innerHTML = certificates.map(cert => `
                                <div class="search-result-item" onclick="window.location.href='/customer/certificates/${cert.id}'">
                                    <div class="fw-semibold">${cert.title}</div>
                                    <div class="text-muted small">${cert.course_title} • ${cert.issued_date}</div>
                                    <div class="text-muted small">#${cert.certificate_number}</div>
                                </div>
                            `).join('');
                        }

                        searchResults.style.display = 'block';
                    } catch (error) {
                        console.error('Search error:', error);
                    }
                }, 300);
            } else {
                searchResults.style.display = 'none';
            }
        });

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
        applyFiltersBtn.addEventListener('click', () => {
            const filters = {
                sort: document.getElementById('sortFilter')?.value || 'latest',
                search: document.getElementById('searchInput')?.value || ''
            };

            const url = new URL(window.location);
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    url.searchParams.set(key, filters[key]);
                } else {
                    url.searchParams.delete(key);
                }
            });

            window.history.pushState({}, '', url);
            window.location.reload();
        });
    }

    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', () => {
            document.getElementById('searchInput').value = '';
            document.getElementById('sortFilter').value = 'latest';

            const url = new URL(window.location);
            url.search = '';
            window.history.pushState({}, '', url);

            window.location.reload();
        });
    }

    if (exportBtn) {
        exportBtn.addEventListener('click', async () => {
            try {
                const response = await fetch('/customer/certificates/export');
                const result = await response.json();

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
                    window.customerDashboard.showToast('Certificates exported successfully!', 'success');
                }
            } catch (error) {
                console.error('Export error:', error);
                if (window.customerDashboard) {
                    window.customerDashboard.showToast('Export failed. Please try again.', 'error');
                }
            }
        });
    }

    // Animate elements
    document.querySelectorAll('.stat-card').forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in-up');
        }, index * 100);
    });

    document.querySelectorAll('.certificate-card').forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in-up');
        }, 200 + (index * 50));
    });
});
</script>
@endpush
