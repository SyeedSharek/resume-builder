@extends('frontend.layout.app')

@section('title', 'My Resumes')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/custom/common/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom/common/general.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom/resumes/index.css') }}">
@endpush

@section('content')
    <x-hero-section title="My Resumes"
        subtitle="Create, manage, and optimize your professional resumes with AI-powered insights" icon="bi-file-person"
        :actions="[
            [
                'type' => 'button',
                'text' => 'Create New Resume',
                'icon' => 'bi-plus-circle',
                'class' => 'btn-light btn-lg',
                'modal' => '#createResumeModal',
            ],
            [
                'type' => 'link',
                'text' => 'View Analytics',
                'icon' => 'bi-graph-up',
                'class' => 'btn-outline-light btn-lg',
                'url' => route('customer.analytics.resume'),
            ],
        ]" :search-form="[
            'action' => route('customer.resumes.index'),
            'search' => [
                'placeholder' => 'Search resumes...',
            ],
            'filters' => [
                [
                    'name' => 'status',
                    'placeholder' => 'All Status',
                    'options' => [
                        'draft' => 'Draft',
                        'active' => 'Active',
                        'public' => 'Public',
                    ],
                ],
                [
                    'name' => 'sort',
                    'placeholder' => 'Sort By',
                    'options' => [
                        'latest' => 'Latest',
                        'oldest' => 'Oldest',
                        'title' => 'Title A-Z',
                    ],
                ],
            ],
        ]" />





    <!-- Statistics Section -->
    <section class="stats-section py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-files"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number">{{ $resumes->total() }}</h3>
                            <p class="stat-label">Total Resumes</p>
                            <small class="stat-change text-success">
                                <i class="bi bi-arrow-up"></i> +2 this month
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number">{{ $resumes->where('status', 'draft')->count() }}</h3>
                            <p class="stat-label">Draft Resumes</p>
                            <small class="stat-change text-info">
                                <i class="bi bi-clock"></i> In progress
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-globe"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number">{{ $resumes->where('is_public', true)->count() }}</h3>
                            <p class="stat-label">Public Resumes</p>
                            <small class="stat-change text-success">
                                <i class="bi bi-eye"></i> {{ rand(50, 200) }} views
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon bg-info">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="stat-number">{{ $resumes->where('created_at', '>=', now()->subDays(7))->count() }}
                            </h3>
                            <p class="stat-label">This Week</p>
                            <small class="stat-change text-primary">
                                <i class="bi bi-plus"></i> Recently added
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="filters-section py-4 border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <!-- Filter Tabs -->
                    <div class="filter-tabs">
                        <a href="{{ route('customer.resumes.index') }}"
                            class="tab-item {{ !request('status') ? 'active' : '' }}">
                            <i class="bi bi-files me-2"></i>All Resumes
                            <span class="badge">{{ $resumes->total() }}</span>
                        </a>
                        <a href="{{ route('customer.resumes.index', ['status' => 'draft']) }}"
                            class="tab-item {{ request('status') == 'draft' ? 'active' : '' }}">
                            <i class="bi bi-pencil-square me-2"></i>Drafts
                            <span class="badge">{{ $resumes->where('status', 'draft')->count() }}</span>
                        </a>
                        <a href="{{ route('customer.resumes.index', ['status' => 'active']) }}"
                            class="tab-item {{ request('status') == 'active' ? 'active' : '' }}">
                            <i class="bi bi-check-circle me-2"></i>Active
                            <span class="badge">{{ $resumes->where('status', 'active')->count() }}</span>
                        </a>
                        <a href="{{ route('customer.resumes.index', ['status' => 'public']) }}"
                            class="tab-item {{ request('status') == 'public' ? 'active' : '' }}">
                            <i class="bi bi-globe me-2"></i>Public
                            <span class="badge">{{ $resumes->where('is_public', true)->count() }}</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Filter Controls -->
                    <div class="filter-controls">
                        <div class="btn-group me-3" role="group">
                            <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()"
                                title="Clear Filters">
                                <i class="bi bi-x-circle"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="refreshPage()"
                                title="Refresh">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>

                        <div class="view-controls me-3">
                            <button type="button" class="view-btn active" data-view="grid" onclick="changeView('grid')"
                                title="Grid View">
                                <i class="bi bi-grid-3x3-gap"></i>
                            </button>
                            <button type="button" class="view-btn" data-view="list" onclick="changeView('list')"
                                title="List View">
                                <i class="bi bi-list"></i>
                            </button>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="exportResumes()"><i
                                            class="bi bi-download me-2"></i>Export All</a></li>
                                <li><a class="dropdown-item" href="#" onclick="bulkActions()"><i
                                            class="bi bi-check-square me-2"></i>Bulk Actions</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('customer.analytics.resume') }}"><i
                                            class="bi bi-graph-up me-2"></i>Analytics</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Resumes Container -->


    <section class="resumes-container py-5">
        <div class="container">
            @if ($resumes->count())
                <div class="row g-4">
                    @foreach ($resumes as $resume)
                        <div class="col-md-6 col-lg-4">
                            <div class="resume-card border rounded shadow-sm h-100 p-3 position-relative">

                                {{-- Header: Thumbnail + Title + Stats --}}
                                <div class="d-flex align-items-start mb-3">
                                    <div class="resume-thumbnail me-3">

                                        <img src="{{ asset($resume->profile_image) }}" alt="Resume Image"
                                            class="rounded w-100 h-100 object-fit-cover"
                                            onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=&quot;d-flex align-items-center justify-content-center bg-light rounded w-100 h-100&quot;><i class=&quot;bi bi-file-person fs-2 text-primary&quot;></i></div>';">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="resume-title mb-1">
                                            <a href="{{ route('customer.resumes.edit', $resume->id) }}">
                                                {{ $resume->title ?: 'Untitled Resume' }}
                                            </a>
                                        </h5>
                                        <div class="text-muted small">
                                            <div><i class="bi bi-person me-1"></i>{{ $resume->first_name }}
                                                {{ $resume->last_name }}</div>
                                            <div><i class="bi bi-envelope me-1"></i>{{ $resume->email }}</div>
                                        </div>
                                        <div class="resume-stats mt-2 small text-muted">
                                            <span class="me-2"><i class="bi bi-eye"></i>
                                                {{ $resume->views_count ?? 0 }}</span>
                                            <span class="me-2"><i class="bi bi-download"></i>
                                                {{ $resume->downloads_count ?? 0 }}</span>
                                            <span><i class="bi bi-briefcase"></i> {{ rand(2, 15) }}</span>
                                        </div>
                                    </div>

                                    {{-- Dropdown Actions --}}
                                    <div class="ms-2 dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item"
                                                    href="{{ route('customer.resumes.edit', $resume->id) }}"><i
                                                        class="bi bi-pencil me-2"></i>Edit</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('customer.resume.preview', $resume->id) }}"><i
                                                        class="bi bi-eye me-2"></i>Preview</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('customer.resume.download', $resume->id) }}"><i
                                                        class="bi bi-download me-2"></i>Download</a></li>
                                            <li><a class="dropdown-item text-danger delete-resume-btn" href="#"
                                                    data-id="{{ $resume->id }}"
                                                    data-route="{{ route('customer.resumes.destroy', $resume->id) }}"><i
                                                        class="bi bi-trash me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- Content / Summary --}}
                                <div class="resume-summary mb-3 text-muted">
                                    {{ Str::limit(strip_tags($resume->summary), 120) ?: 'No summary available.' }}
                                </div>

                                {{-- Skills --}}
                                @if ($resume->skills)
                                    <div class="resume-skills mb-3">
                                        @foreach (array_slice(explode(',', $resume->skills), 0, 4) as $skill)
                                            <span class="badge bg-secondary me-1 mb-1">{{ trim($skill) }}</span>
                                        @endforeach
                                        @if (count(explode(',', $resume->skills)) > 4)
                                            <span
                                                class="badge bg-secondary mb-1">+{{ count(explode(',', $resume->skills)) - 4 }}
                                                more</span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Footer Badges --}}
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="resume-badges">
                                        <span
                                            class="badge bg-{{ $resume->status === 'published' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($resume->status ?? 'Draft') }}
                                        </span>
                                        @if ($resume->is_public)
                                            <span class="badge bg-primary">Public</span>
                                        @endif
                                        @if ($resume->is_featured)
                                            <span class="badge bg-warning text-dark">Featured</span>
                                        @endif
                                    </div>
                                    <small class="text-muted"><i
                                            class="bi bi-clock me-1"></i>{{ $resume->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $resumes->firstItem() }} to {{ $resumes->lastItem() }} of {{ $resumes->total() }}
                        resumes
                    </div>
                    <div>
                        {{ $resumes->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @else
                {{-- Empty State --}}
                <div class="empty-state text-center py-5">
                    <i class="bi bi-file-person fs-1 mb-3"></i>
                    <h3>No resumes found</h3>
                    <p class="text-muted">
                        @if (request('search'))
                            No resumes match your search criteria.
                        @else
                            Create your first resume to showcase your professional experience.
                        @endif
                    </p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createResumeModal">
                        <i class="bi bi-plus-circle me-2"></i>Create Your First Resume
                    </button>
                </div>
            @endif
        </div>
    </section>









    @include('components.customer.create-resume-modal')

    <!-- Bulk Actions Modal -->
    <div class="modal fade" id="bulkActionsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-check-square me-2"></i>Bulk Actions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Select an action to perform on <span id="selectedCount">0</span> selected resume(s):</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary" onclick="bulkDownload()">
                            <i class="bi bi-download me-2"></i>Download Selected
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="bulkChangeStatus()">
                            <i class="bi bi-pencil me-2"></i>Change Status
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="bulkMakePublic()">
                            <i class="bi bi-globe me-2"></i>Make Public
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="bulkDelete()">
                            <i class="bi bi-trash me-2"></i>Delete Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Share Resume Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-share me-2"></i>Share Resume</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Public Link</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="shareLink" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyShareLink()">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Share via</label>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary" onclick="shareViaEmail()">
                                <i class="bi bi-envelope"></i> Email
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="shareViaLinkedIn()">
                                <i class="bi bi-linkedin"></i> LinkedIn
                            </button>
                            <button type="button" class="btn btn-outline-success" onclick="shareViaWhatsApp()">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resume Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-eye me-2"></i>Resume Preview</h5>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="downloadFromPreview()">
                            <i class="bi bi-download"></i> Download
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="editFromPreview()">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="previewContent" class="resume-preview-container">
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading resume preview...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Route variables for JS file
        const RESUME_CREATE_ROUTE = "{{ route('customer.resumes.store') }}";
        const RESUME_EDIT_ROUTE = "{{ route('customer.resume.edit', '') }}";
        const RESUME_PREVIEW_ROUTE = "{{ route('customer.resume.preview', '') }}";
        const RESUME_DUPLICATE_ROUTE = "{{ route('customer.resume.duplicate', '') }}";
        const RESUME_DELETE_ROUTE = "{{ route('customer.resume.delete', '') }}";
        const RESUME_DOWNLOAD_ROUTE = "{{ route('customer.resume.download', '') }}";
        const RESUME_SHARE_ROUTE = "{{ route('customer.resume.share', '') }}";
        const RESUMES_INDEX_ROUTE = "{{ route('customer.resumes.index') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";
    </script>
    <script src="{{ asset('assets/js/custom/common/main.js') }}"></script>
    <script src="{{ asset('assets/js/custom/resumes/index.js') }}"></script>
@endpush
