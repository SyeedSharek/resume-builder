@extends('frontend.layout.app')

@section('title', 'My Resignation Letters')

@push('styles')
<style>
:root {
    --primary-color: #3b82f6;
    --primary-dark: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --light-bg: #f8fafc;
    --border-color: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
    --border-radius: 8px;
}

.resignation-letters-hero {
    background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
    color: white;
    padding: 4rem 0;
    position: relative;
    overflow: hidden;
}

.resignation-letters-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.search-form {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-lg);
    margin-top: 2rem;
}

.search-input-group {
    position: relative;
}

.search-input {
    border: 2px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1rem 1rem 1rem 3rem;
    font-size: 1rem;
    transition: var(--transition);
    width: 100%;
}

.search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
    z-index: 3;
}

.btn-search {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-search:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
}

.stats-section {
    background: var(--light-bg);
    padding: 2rem 0;
    border-bottom: 1px solid var(--border-color);
}

.stat-item {
    text-align: center;
    padding: 1rem;
    opacity: 0;
    transform: translateY(20px);
    transition: var(--transition);
}

.stat-item.fade-in {
    opacity: 1;
    transform: translateY(0);
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    display: block;
}

.stat-label {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.filters-section {
    background: white;
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 0;
    z-index: 100;
}

.filter-tabs {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.tab-item {
    padding: 0.75rem 1.5rem;
    border: 2px solid var(--border-color);
    border-radius: 50px;
    background: white;
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
    position: relative;
    opacity: 0;
    transform: translateY(10px);
}

.tab-item.fade-in {
    opacity: 1;
    transform: translateY(0);
}

.tab-item:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
    text-decoration: none;
}

.tab-item.active {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.filter-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    gap: 1rem;
    align-items: center;
    opacity: 0;
    transform: translateY(10px);
    transition: var(--transition);
}

.filter-group.fade-in {
    opacity: 1;
    transform: translateY(0);
}

.filter-select {
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 0.5rem 1rem;
    background: white;
    color: var(--text-primary);
    min-width: 150px;
}

.view-controls {
    display: flex;
    gap: 0.5rem;
}

.view-btn {
    padding: 0.5rem;
    border: 1px solid var(--border-color);
    background: white;
    color: var(--text-secondary);
    border-radius: var(--border-radius);
    transition: var(--transition);
}

.view-btn:hover,
.view-btn.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.resignation-letters-container {
    padding: 2rem 0;
}

.resignation-letters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

[data-view="list"] .resignation-letters-grid {
    display: block;
}

[data-view="list"] .resignation-letter-card {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding: 1rem;
}

[data-view="list"] .resignation-letter-header {
    flex: 1;
    margin-bottom: 0;
}

[data-view="list"] .resignation-letter-content {
    margin: 0 1rem;
    flex: 2;
}

[data-view="list"] .resignation-letter-footer {
    border-top: none;
    padding-top: 0;
    flex-shrink: 0;
}

.resignation-letter-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.resignation-letter-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.resignation-letter-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.resignation-letter-icon {
    width: 50px;
    height: 50px;
    border-radius: var(--border-radius);
    background: var(--light-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: var(--danger-color);
    flex-shrink: 0;
    font-size: 1.5rem;
}

.resignation-letter-meta {
    flex: 1;
    margin-left: 1rem;
}

.resignation-letter-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
    line-height: 1.4;
}

.resignation-letter-title a {
    color: inherit;
    text-decoration: none;
}

.resignation-letter-title a:hover {
    color: var(--primary-color);
}

.company-name {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.resignation-date {
    color: var(--text-secondary);
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.resignation-letter-actions {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 36px;
    height: 36px;
    border: 1px solid var(--border-color);
    background: white;
    color: var(--text-secondary);
    border-radius: var(--border-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
    cursor: pointer;
}

.action-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.resignation-letter-content {
    color: var(--text-secondary);
    font-size: 0.875rem;
    line-height: 1.5;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.resignation-letter-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.resignation-letter-badges {
    display: flex;
    gap: 0.5rem;
}

.resignation-letter-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-draft {
    background: var(--secondary-color);
    color: white;
}

.badge-submitted {
    background: var(--success-color);
    color: white;
}

.badge-approved {
    background: var(--primary-color);
    color: white;
}

.badge-rejected {
    background: var(--danger-color);
    color: white;
}

.resignation-letter-time {
    color: var(--text-secondary);
    font-size: 0.75rem;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

.pagination {
    display: flex;
    padding-left: 0;
    list-style: none;
    border-radius: var(--border-radius);
}

.page-link {
    position: relative;
    display: block;
    padding: 0.75rem 1rem;
    margin-left: -1px;
    line-height: 1.25;
    color: var(--primary-color);
    background-color: white;
    border: 1px solid var(--border-color);
    text-decoration: none;
    transition: var(--transition);
}

.page-link:hover {
    z-index: 2;
    color: var(--primary-dark);
    background-color: var(--light-bg);
    border-color: var(--border-color);
}

.page-item.active .page-link {
    z-index: 3;
    color: white;
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.page-item.disabled .page-link {
    color: var(--text-secondary);
    pointer-events: none;
    background-color: white;
    border-color: var(--border-color);
}

.page-item:first-child .page-link {
    margin-left: 0;
    border-top-left-radius: var(--border-radius);
    border-bottom-left-radius: var(--border-radius);
}

.page-item:last-child .page-link {
    border-top-right-radius: var(--border-radius);
    border-bottom-right-radius: var(--border-radius);
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-secondary);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

@media (max-width: 768px) {
    .resignation-letters-hero {
        padding: 2rem 0;
    }
    
    .search-form {
        padding: 1rem;
    }
    
    .filter-tabs {
        justify-content: center;
    }
    
    .filter-controls {
        justify-content: center;
    }
    
    .resignation-letters-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .resignation-letter-card {
        padding: 1rem;
    }
    
    .resignation-letter-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .resignation-letter-meta {
        margin-left: 0;
    }
    
    .resignation-letter-actions {
        align-self: flex-end;
    }
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="resignation-letters-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-4 fw-bold mb-3">My Resignation Letters</h1>
            <p class="lead mb-4">Create and manage your professional resignation letters</p>
            
            <form class="search-form" method="GET" action="{{ route('customer.resignation-letters.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="search-input-group">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" 
                                   name="search" 
                                   class="form-control search-input" 
                                   placeholder="Search resignation letters..."
                                   value="{{ request('search') }}"
                                   autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select search-input">
                            <option value="">All Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort" class="form-select search-input">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title A-Z</option>
                            <option value="resignation_date" {{ request('sort') == 'resignation_date' ? 'selected' : '' }}>Resignation Date</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-search w-100">
                            <i class="bi bi-search"></i>
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $resignationLetters->total() }}</span>
                    <span class="stat-label">Total Letters</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $resignationLetters->where('status', 'draft')->count() }}</span>
                    <span class="stat-label">Drafts</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $resignationLetters->where('status', 'submitted')->count() }}</span>
                    <span class="stat-label">Submitted</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <span class="stat-number">{{ $resignationLetters->where('created_at', '>=', now()->subDays(7))->count() }}</span>
                    <span class="stat-label">This Week</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="filters-section">
    <div class="container">
        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="{{ route('customer.resignation-letters.index') }}" 
               class="tab-item {{ !request('status') ? 'active' : '' }}">
                All Letters
            </a>
            <a href="{{ route('customer.resignation-letters.index', ['status' => 'draft']) }}" 
               class="tab-item {{ request('status') == 'draft' ? 'active' : '' }}">
                Drafts
            </a>
            <a href="{{ route('customer.resignation-letters.index', ['status' => 'submitted']) }}" 
               class="tab-item {{ request('status') == 'submitted' ? 'active' : '' }}">
                Submitted
            </a>
            <a href="{{ route('customer.resignation-letters.index', ['status' => 'approved']) }}" 
               class="tab-item {{ request('status') == 'approved' ? 'active' : '' }}">
                Approved
            </a>
        </div>

        <!-- Filter Controls -->
        <div class="filter-controls">
            <div class="filter-group">
                <a href="{{ route('customer.resignation-letters.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> New Resignation Letter
                </a>
                
                <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                    <i class="bi bi-x-circle"></i> Clear Filters
                </button>
            </div>
            
            <div class="filter-group">
                <div class="view-controls">
                    <button type="button" class="view-btn active" data-view="grid" onclick="changeView('grid')">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </button>
                    <button type="button" class="view-btn" data-view="list" onclick="changeView('list')">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Resignation Letters Container -->
<section class="resignation-letters-container">
    <div class="container">
        <div id="resignation-letters-list" data-view-container data-view="grid">
            @if($resignationLetters->count() > 0)
                <div class="resignation-letters-grid">
                    @foreach($resignationLetters as $resignationLetter)
                        <div class="resignation-letter-card" data-resignation-letter-id="{{ $resignationLetter->id }}">
                            <!-- Resignation Letter Card Header -->
                            <div class="resignation-letter-header">
                                <div class="d-flex align-items-start flex-grow-1">
                                    <div class="resignation-letter-icon">
                                        <i class="bi bi-file-earmark-x"></i>
                                    </div>
                                    <div class="resignation-letter-meta">
                                        <h3 class="resignation-letter-title">
                                            <a href="javascript:void(0)" onclick="showResignationLetter({{ $resignationLetter->id }})">{{ $resignationLetter->title }}</a>
                                        </h3>
                                        <div class="company-name">{{ $resignationLetter->company_name }}</div>
                                        <div class="resignation-date">
                                            <i class="bi bi-calendar"></i>
                                            {{ $resignationLetter->resignation_date ? \Carbon\Carbon::parse($resignationLetter->resignation_date)->format('M d, Y') : 'Not set' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="resignation-letter-actions">
                                    <button type="button" 
                                            class="action-btn edit-resignation-letter" 
                                            data-resignation-letter-id="{{ $resignationLetter->id }}"
                                            title="Edit Resignation Letter">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" 
                                            class="action-btn duplicate-resignation-letter" 
                                            data-resignation-letter-id="{{ $resignationLetter->id }}"
                                            title="Duplicate Resignation Letter">
                                        <i class="bi bi-files"></i>
                                    </button>
                                    <button type="button" 
                                            class="action-btn delete-resignation-letter" 
                                            data-resignation-letter-id="{{ $resignationLetter->id }}"
                                            title="Delete Resignation Letter">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Resignation Letter Content -->
                            <div class="resignation-letter-content">
                                {{ Str::limit(strip_tags($resignationLetter->content), 150) }}
                            </div>

                            <!-- Resignation Letter Footer -->
                            <div class="resignation-letter-footer">
                                <div class="resignation-letter-badges">
                                    <span class="resignation-letter-badge badge-{{ $resignationLetter->status ?? 'draft' }}">
                                        {{ ucfirst($resignationLetter->status ?? 'draft') }}
                                    </span>
                                </div>
                                
                                <div class="d-flex align-items-center gap-2">
                                    <span class="resignation-letter-time">{{ $resignationLetter->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $resignationLetters->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-file-earmark-x"></i>
                    <h3>No resignation letters found</h3>
                    <p>Create your first resignation letter to manage your career transitions professionally.</p>
                    <a href="{{ route('customer.resignation-letters.create') }}" class="btn btn-primary">
                        Create Resignation Letter
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
class ResignationLetterManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.animateElements();
    }

    setupEventListeners() {
        // Edit buttons
        document.querySelectorAll('.edit-resignation-letter').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.dataset.resignationLetterId;
                window.location.href = `{{ route('customer.resignation-letters.index') }}/${id}/edit`;
            });
        });

        // Duplicate buttons
        document.querySelectorAll('.duplicate-resignation-letter').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.duplicateResignationLetter(btn.dataset.resignationLetterId);
            });
        });

        // Delete buttons
        document.querySelectorAll('.delete-resignation-letter').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.deleteResignationLetter(btn.dataset.resignationLetterId);
            });
        });
    }

    duplicateResignationLetter(id) {
        Swal.fire({
            title: 'Duplicate Resignation Letter?',
            text: 'This will create a copy of the resignation letter.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, duplicate it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`{{ route('customer.resignation-letters.index') }}/${id}/duplicate`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Duplicated!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#3b82f6'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                });
            }
        });
    }

    deleteResignationLetter(id) {
        Swal.fire({
            title: 'Delete Resignation Letter?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`{{ route('customer.resignation-letters.index') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#3b82f6'
                        }).then(() => {
                            document.querySelector(`[data-resignation-letter-id="${id}"]`).remove();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                });
            }
        });
    }

    animateElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.stat-item, .tab-item, .filter-group, .resignation-letter-card').forEach(el => {
            observer.observe(el);
        });
    }
}

// Global Functions
function clearFilters() {
    window.location.href = '{{ route("customer.resignation-letters.index") }}';
}

function changeView(view) {
    const container = document.querySelector('[data-view-container]');
    if (container) {
        container.setAttribute('data-view', view);
    }
    
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[data-view="${view}"]`).classList.add('active');
}

function showResignationLetter(id) {
    fetch(`{{ route('customer.resignation-letters.index') }}/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const resignationLetter = data.resignation_letter;
                
                Swal.fire({
                    title: resignationLetter.title,
                    html: `
                        <div class="text-start">
                            <div class="mb-3">
                                <strong>Company:</strong> ${resignationLetter.company_name}<br>
                                <strong>Position:</strong> ${resignationLetter.position || 'Not specified'}<br>
                                <strong>Resignation Date:</strong> ${resignationLetter.resignation_date ? new Date(resignationLetter.resignation_date).toLocaleDateString() : 'Not set'}<br>
                                <strong>Last Working Day:</strong> ${resignationLetter.last_working_day ? new Date(resignationLetter.last_working_day).toLocaleDateString() : 'Not set'}<br>
                                <strong>Status:</strong> <span class="badge bg-${getStatusColor(resignationLetter.status)}">${resignationLetter.status ? resignationLetter.status.charAt(0).toUpperCase() + resignationLetter.status.slice(1) : 'Draft'}</span><br>
                                <strong>Created:</strong> ${new Date(resignationLetter.created_at).toLocaleDateString()}
                            </div>
                            <div class="border-top pt-3">
                                <strong>Content:</strong><br>
                                <div class="mt-2" style="max-height: 300px; overflow-y: auto; white-space: pre-line; text-align: left;">${resignationLetter.content}</div>
                            </div>
                        </div>
                    `,
                    width: '800px',
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-pencil"></i> Edit',
                    cancelButtonText: 'Close',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6b7280',
                    showDenyButton: true,
                    denyButtonText: '<i class="bi bi-trash"></i> Delete',
                    denyButtonColor: '#ef4444'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `{{ route('customer.resignation-letters.index') }}/${id}/edit`;
                    } else if (result.isDenied) {
                        window.resignationLetterManager.deleteResignationLetter(id);
                    }
                });
            }
        })
        .catch(error => {
            Swal.fire({
                title: 'Error!',
                text: 'Could not load resignation letter details.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        });
}

function getStatusColor(status) {
    switch(status) {
        case 'submitted': return 'success';
        case 'approved': return 'primary';
        case 'rejected': return 'danger';
        default: return 'secondary';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.resignationLetterManager = new ResignationLetterManager();
});
</script>
@endpush