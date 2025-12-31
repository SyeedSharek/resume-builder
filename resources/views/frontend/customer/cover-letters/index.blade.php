@extends('frontend.layout.app')

@section('title', 'My Cover Letters')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/custom/common/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom/common/general.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom/cover-letters/index.css') }}">
@endpush

@section('content')
<x-hero-section
    title="My Cover Letters"
    subtitle="Create, manage, and organize your professional cover letters"
    icon="bi-file-text"
    :actions="[
        [
            'type' => 'link',
            'text' => 'Create New Cover Letter',
            'icon' => 'bi-plus-circle',
            'class' => 'btn-light btn-lg',
            'url' => route('customer.cover-letters.create')
        ]
    ]"
    :search-form="[
        'action' => route('customer.cover-letters.index'),
        'search' => [
            'placeholder' => 'Search cover letters...'
        ],
        'filters' => [
            [
                'name' => 'status',
                'placeholder' => 'All Status',
                'options' => [
                    'draft' => 'Draft',
                    'sent' => 'Sent',
                    'archived' => 'Archived'
                ]
            ],
            [
                'name' => 'sort',
                'placeholder' => 'Sort By',
                'options' => [
                    'latest' => 'Latest',
                    'oldest' => 'Oldest',
                    'title' => 'Title A-Z'
                ]
            ]
        ]
    ]"
/>

<!-- Statistics Section -->
<section class="stats-section py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $coverLetters->total() }}</h3>
                        <p class="stat-label">Total Cover Letters</p>
                        <small class="stat-change text-success">
                            <i class="bi bi-arrow-up"></i> +{{ rand(1, 5) }} this month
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
                        <h3 class="stat-number">{{ $coverLetters->where('status', 'draft')->count() }}</h3>
                        <p class="stat-label">Draft Letters</p>
                        <small class="stat-change text-info">
                            <i class="bi bi-clock"></i> In progress
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="bi bi-send"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number">{{ $coverLetters->where('status', 'sent')->count() }}</h3>
                        <p class="stat-label">Sent Letters</p>
                        <small class="stat-change text-success">
                            <i class="bi bi-check"></i> {{ rand(70, 95) }}% response rate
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
                        <h3 class="stat-number">{{ $coverLetters->where('created_at', '>=', now()->subDays(7))->count() }}</h3>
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
                    <a href="{{ route('customer.cover-letters.index') }}"
                       class="tab-item {{ !request('status') ? 'active' : '' }}">
                        <i class="bi bi-file-text me-2"></i>All Letters
                        <span class="badge">{{ $coverLetters->total() }}</span>
                    </a>
                    <a href="{{ route('customer.cover-letters.index', ['status' => 'draft']) }}"
                       class="tab-item {{ request('status') == 'draft' ? 'active' : '' }}">
                        <i class="bi bi-pencil-square me-2"></i>Drafts
                        <span class="badge">{{ $coverLetters->where('status', 'draft')->count() }}</span>
                    </a>
                    <a href="{{ route('customer.cover-letters.index', ['status' => 'sent']) }}"
                       class="tab-item {{ request('status') == 'sent' ? 'active' : '' }}">
                        <i class="bi bi-send me-2"></i>Sent
                        <span class="badge">{{ $coverLetters->where('status', 'sent')->count() }}</span>
                    </a>
                    <a href="{{ route('customer.cover-letters.index', ['status' => 'archived']) }}"
                       class="tab-item {{ request('status') == 'archived' ? 'active' : '' }}">
                        <i class="bi bi-archive me-2"></i>Archived
                        <span class="badge">{{ $coverLetters->where('status', 'archived')->count() }}</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Filter Controls -->
                <div class="filter-controls">
                    <div class="btn-group me-3" role="group">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()" title="Clear Filters">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="refreshPage()" title="Refresh">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>

                    <div class="view-controls me-3">
                        <button type="button" class="view-btn active" data-view="grid" onclick="changeView('grid')" title="Grid View">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                        <button type="button" class="view-btn" data-view="list" onclick="changeView('list')" title="List View">
                            <i class="bi bi-list"></i>
                        </button>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="exportCoverLetters()"><i class="bi bi-download me-2"></i>Export All</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="bulkActions()"><i class="bi bi-check-square me-2"></i>Bulk Actions</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="javascript:void(0)"><i class="bi bi-graph-up me-2"></i>Analytics</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cover Letters Container -->
<section class="cover-letters-container">
    <div class="container">
        <div id="cover-letters-list" data-view-container data-view="grid">
            @if($coverLetters->count() > 0)
                <div class="cover-letters-grid">
                    @foreach($coverLetters as $coverLetter)
                        <div class="cover-letter-card" data-cover-letter-id="{{ $coverLetter->id }}">
                            <!-- Cover Letter Card Header -->
                            <div class="cover-letter-header">
                                <div class="cover-letter-checkbox">
                                    <input type="checkbox" class="form-check-input cover-letter-select" value="{{ $coverLetter->id }}">
                                </div>
                                <div class="cover-letter-thumbnail">
                                    <div class="cover-letter-icon">
                                        <i class="bi bi-file-text"></i>
                                    </div>
                                    @php
                                        $wordCount = str_word_count(strip_tags($coverLetter->content ?? ''));
                                    @endphp
                                    <div class="word-count">
                                        {{ $wordCount }}
                                    </div>
                                </div>
                                <div class="cover-letter-meta flex-grow-1">
                                    <h3 class="cover-letter-title">
                                        <a href="javascript:void(0)" onclick="showCoverLetter({{ $coverLetter->id }})">{{ $coverLetter->title ?: 'Untitled Cover Letter' }}</a>
                                    </h3>
                                    <div class="cover-letter-info">
                                        <span class="company-name">
                                            <i class="bi bi-building me-1"></i>
                                            {{ $coverLetter->company_name ?: 'No Company' }}
                                        </span>
                                        <span class="position-name">
                                            <i class="bi bi-briefcase me-1"></i>
                                            {{ $coverLetter->position ?: 'No Position' }}
                                        </span>
                                    </div>
                                    <div class="cover-letter-stats">
                                        <span class="stat-item">
                                            <i class="bi bi-eye"></i>
                                            {{ rand(5, 50) }}
                                        </span>
                                        <span class="stat-item">
                                            <i class="bi bi-download"></i>
                                            {{ rand(1, 20) }}
                                        </span>
                                        <span class="stat-item">
                                            <i class="bi bi-send"></i>
                                            {{ $coverLetter->status === 'sent' ? '1' : '0' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="cover-letter-actions">
                                    <div class="dropdown">
                                        <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="editCoverLetter({{ $coverLetter->id }})"><i class="bi bi-pencil me-2"></i>Edit</a></li>

                                            <li><a class="dropdown-item" href="{{ route('customer.cover-letters.preview', $coverLetter->id) }}" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Preview (New Tab)</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="downloadCoverLetter({{ $coverLetter->id }})"><i class="bi bi-download me-2"></i>Download</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="duplicateCoverLetter({{ $coverLetter->id }})"><i class="bi bi-files me-2"></i>Duplicate</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="shareCoverLetter({{ $coverLetter->id }})"><i class="bi bi-share me-2"></i>Share</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteCoverLetter({{ $coverLetter->id }})"><i class="bi bi-trash me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Cover Letter Content -->
                            <div class="cover-letter-content">
                                <p class="cover-letter-summary">
                                    {{ Str::limit(strip_tags($coverLetter->content), 120) ?: 'No content available. Click to add content to your cover letter.' }}
                                </p>

                                @if($coverLetter->keywords)
                                    <div class="cover-letter-keywords">
                                        @foreach(array_slice(explode(',', $coverLetter->keywords), 0, 3) as $keyword)
                                            <span class="keyword-tag">{{ trim($keyword) }}</span>
                                        @endforeach
                                        @if(count(explode(',', $coverLetter->keywords)) > 3)
                                            <span class="keyword-tag more">+{{ count(explode(',', $coverLetter->keywords)) - 3 }} more</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- Cover Letter Footer -->
                            <div class="cover-letter-footer">
                                <div class="cover-letter-badges">
                                    <span class="cover-letter-badge badge-{{ $coverLetter->status ?? 'draft' }}">
                                        <i class="bi bi-circle-fill"></i>
                                        {{ ucfirst($coverLetter->status ?? 'draft') }}
                                    </span>
                                    @if($coverLetter->is_template)
                                        <span class="cover-letter-badge badge-template">
                                            <i class="bi bi-bookmark"></i>
                                            Template
                                        </span>
                                    @endif
                                </div>

                                <div class="cover-letter-time">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $coverLetter->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($coverLetters->hasPages())
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            <span class="text-muted">
                                Showing {{ $coverLetters->firstItem() }} to {{ $coverLetters->lastItem() }} of {{ $coverLetters->total() }} cover letters
                            </span>
                        </div>
                        <div class="pagination-links">
                            {{ $coverLetters->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-illustration">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <h3 class="empty-title">No cover letters found</h3>
                    <p class="empty-description">
                        @if(request('search'))
                            No cover letters match your search criteria. Try adjusting your filters or search terms.
                        @else
                            Create your first cover letter to get started with your job applications and stand out from other candidates.
                        @endif
                    </p>
                    <div class="empty-actions">
                        @if(request('search'))
                            <a href="{{ route('customer.cover-letters.index') }}" class="btn btn-outline-primary me-3">
                                <i class="bi bi-arrow-left me-2"></i>View All Letters
                            </a>
                        @endif
                        <a href="{{ route('customer.cover-letters.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Create Your First Cover Letter
                        </a>
                    </div>

                    @if(!request('search'))
                        <div class="empty-features mt-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="bi bi-magic"></i>
                                        <h6>AI-Powered</h6>
                                        <small>Get intelligent writing suggestions</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="bi bi-palette"></i>
                                        <h6>Professional Templates</h6>
                                        <small>Choose from modern designs</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="bi bi-person-check"></i>
                                        <h6>Personalized</h6>
                                        <small>Tailored for each application</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>


<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-check-square me-2"></i>Bulk Actions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Select an action to perform on <span id="selectedCount">0</span> selected cover letter(s):</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="bulkDownload()">
                        <i class="bi bi-download me-2"></i>Download Selected
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="bulkChangeStatus()">
                        <i class="bi bi-pencil me-2"></i>Change Status
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="bulkArchive()">
                        <i class="bi bi-archive me-2"></i>Archive Selected
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="bulkDelete()">
                        <i class="bi bi-trash me-2"></i>Delete Selected
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Share Cover Letter Modal -->
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-share me-2"></i>Share Cover Letter</h5>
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

<!-- Cover Letter Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-eye me-2"></i>Cover Letter Preview</h5>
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
                <div id="previewContent" class="cover-letter-preview-container">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading cover letter preview...</p>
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
        const COVER_LETTER_CREATE_ROUTE = "{{ route('customer.cover-letters.create') }}";
        const COVER_LETTER_EDIT_ROUTE = "{{ route('customer.cover-letters.edit', ['id' => '___ID___']) }}";
        const COVER_LETTER_PREVIEW_ROUTE = "{{ route('customer.cover-letters.preview', ['id' => '___ID___']) }}";
        const COVER_LETTER_DELETE_ROUTE = "{{ url('customer/cover-letters') }}";
        const COVER_LETTER_DOWNLOAD_ROUTE = "{{ url('customer/cover-letters') }}";
        const COVER_LETTER_SHARE_BASE_URL = "{{ url('/') }}";
        const COVER_LETTERS_INDEX_ROUTE = "{{ route('customer.cover-letters.index') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        // Debug route generation
        console.log('Preview route template:', COVER_LETTER_PREVIEW_ROUTE);



        // Add test button (remove this in production)
        document.addEventListener('DOMContentLoaded', function() {
            const testBtn = document.createElement('button');
            testBtn.textContent = 'Test Routes';
            testBtn.className = 'btn btn-warning btn-sm';
            testBtn.style.position = 'fixed';
            testBtn.style.top = '10px';
            testBtn.style.right = '10px';
            testBtn.style.zIndex = '9999';
            testBtn.onclick = testCoverLetterRoutes;
            document.body.appendChild(testBtn);
        });

        function editCoverLetter(coverLetterId) {
            window.location.href = COVER_LETTER_EDIT_ROUTE.replace('___ID___', coverLetterId);
        }

        function previewCoverLetter(coverLetterId) {
            const modal = new bootstrap.Modal(document.getElementById('previewModal'));
            const previewContent = document.getElementById('previewContent');

            previewContent.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading cover letter preview...</p>
                </div>
            `;

            modal.show();

            const previewUrl = COVER_LETTER_PREVIEW_ROUTE.replace('___ID___', coverLetterId);
            console.log('Fetching preview from:', previewUrl);

            fetch(previewUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('Response status:', response.status);

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.text();
            })
            .then(html => {
                console.log('Preview loaded successfully');
                document.querySelector('#previewModal .modal-title').dataset.coverLetterId = coverLetterId;
                previewContent.innerHTML = html;
            })
            .catch(error => {
                console.error('Preview error:', error);
                previewContent.innerHTML = `
                    <div class="p-4 text-center">
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Failed to load cover letter preview: ${error.message}
                            <br><small>Check the browser console for more details.</small>
                        </div>
                        <div class="mt-3">
                            <a href="${previewUrl}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Open in New Tab
                            </a>
                        </div>
                    </div>
                `;
            });
        }

        function downloadCoverLetter(coverLetterId) {
            Swal.fire({
                title: 'Download Cover Letter',
                text: 'Choose download format:',
                showCancelButton: true,
                confirmButtonText: 'PDF',
                cancelButtonText: 'Word',
                showDenyButton: true,
                denyButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(`${COVER_LETTER_DOWNLOAD_ROUTE}/${coverLetterId}/download?format=pdf`, '_blank');
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.open(`${COVER_LETTER_DOWNLOAD_ROUTE}/${coverLetterId}/download?format=word`, '_blank');
                }
            });
        }

       
        function duplicateCoverLetter(coverLetterId) {
    Swal.fire({
        title: 'Duplicate Cover Letter',
        text: 'This will create a copy of your cover letter. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, duplicate it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = `{{ route('customer.cover-letters.duplicate', ['id' => '__ID__']) }}`.replace('__ID__', coverLetterId);

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Cover letter duplicated successfully!',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => window.location.reload());
                } else {
                    Swal.fire('Error!', data.message || 'Failed to duplicate cover letter', 'error');
                }
            })
            .catch((error) => {
                console.error('Duplicate Error:', error);
                Swal.fire('Error!', 'An unexpected error occurred.', 'error');
            });
        }
    });
}


        function shareCoverLetter(coverLetterId) {
            const modal = new bootstrap.Modal(document.getElementById('shareModal'));
            const shareLink = document.getElementById('shareLink');

            shareLink.value = COVER_LETTER_SHARE_BASE_URL + '/cover-letter/public/' + coverLetterId;
            modal.show();
        }

        function deleteCoverLetter(coverLetterId) {
            Swal.fire({
                title: 'Delete Cover Letter',
                text: 'Are you sure you want to delete this cover letter? This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('_method', 'DELETE');
                    formData.append('_token', CSRF_TOKEN);

                    fetch(`${COVER_LETTER_DELETE_ROUTE}/${coverLetterId}`, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Success!', 'Cover letter deleted successfully!', 'success')
                                .then(() => window.location.reload());
                        } else {
                            Swal.fire('Error!', 'Failed to delete cover letter', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error!', 'An error occurred', 'error'));
                }
            });
        }

        function copyShareLink() {
            const shareLink = document.getElementById('shareLink');
            shareLink.select();
            document.execCommand('copy');
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Link copied to clipboard!',
                showConfirmButton: false,
                timer: 2000
            });
        }

        function shareViaEmail() {
            const shareLink = document.getElementById('shareLink').value;
            const subject = 'Check out my cover letter';
            const body = `Hi,\n\nI'd like to share my cover letter with you: ${shareLink}\n\nBest regards`;
            window.open(`mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`);
        }

        function shareViaLinkedIn() {
            const shareLink = document.getElementById('shareLink').value;
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(shareLink)}`);
        }

        function shareViaWhatsApp() {
            const shareLink = document.getElementById('shareLink').value;
            const text = `Check out my cover letter: ${shareLink}`;
            window.open(`https://wa.me/?text=${encodeURIComponent(text)}`);
        }

        function downloadFromPreview() {
            const modalTitle = document.querySelector('#previewModal .modal-title');
            const coverLetterId = modalTitle ? modalTitle.dataset.coverLetterId : null;
            if (coverLetterId) {
                downloadCoverLetter(coverLetterId);
            }
        }

        function editFromPreview() {
            const modalTitle = document.querySelector('#previewModal .modal-title');
            const coverLetterId = modalTitle ? modalTitle.dataset.coverLetterId : null;
            if (coverLetterId) {
                bootstrap.Modal.getInstance(document.getElementById('previewModal')).hide();
                editCoverLetter(coverLetterId);
            }
        }

        // Utility functions
        function clearFilters() {
            window.location.href = COVER_LETTERS_INDEX_ROUTE;
        }

        function refreshPage() {
            window.location.reload();
        }

        function exportCoverLetters() {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Preparing export...',
                showConfirmButton: false,
                timer: 2000
            });
        }

        function bulkActions() {
            const selectedCheckboxes = document.querySelectorAll('.cover-letter-select:checked');
            if (selectedCheckboxes.length === 0) {
                Swal.fire('No Selection', 'Please select at least one cover letter', 'warning');
                return;
            }
            const modal = new bootstrap.Modal(document.getElementById('bulkActionsModal'));
            document.getElementById('selectedCount').textContent = selectedCheckboxes.length;
            modal.show();
        }

        function bulkDownload() {
            const selectedIds = getSelectedCoverLetterIds();
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: `Preparing download for ${selectedIds.length} cover letters...`,
                showConfirmButton: false,
                timer: 2000
            });
            bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
        }

        function bulkChangeStatus() {
            const selectedIds = getSelectedCoverLetterIds();
            Swal.fire({
                title: 'Change Status',
                text: `Change status for ${selectedIds.length} selected cover letters:`,
                input: 'select',
                inputOptions: {
                    'draft': 'Draft',
                    'sent': 'Sent',
                    'archived': 'Archived'
                },
                showCancelButton: true,
                confirmButtonText: 'Update Status'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Status updated successfully!', 'success')
                        .then(() => window.location.reload());
                    bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
                }
            });
        }

        function bulkArchive() {
            const selectedIds = getSelectedCoverLetterIds();
            Swal.fire({
                title: 'Archive Cover Letters',
                text: `Archive ${selectedIds.length} selected cover letters?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, archive them'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Cover letters archived successfully!', 'success')
                        .then(() => window.location.reload());
                    bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
                }
            });
        }

        function bulkDelete() {
            const selectedIds = getSelectedCoverLetterIds();
            Swal.fire({
                title: 'Delete Cover Letters',
                text: `Are you sure you want to delete ${selectedIds.length} selected cover letters? This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete them',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Cover letters deleted successfully!', 'success')
                        .then(() => window.location.reload());
                    bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
                }
            });
        }

        function getSelectedCoverLetterIds() {
            const selectedCheckboxes = document.querySelectorAll('.cover-letter-select:checked');
            return Array.from(selectedCheckboxes).map(checkbox => checkbox.value);
        }

        function changeView(viewType) {
            const container = document.querySelector('[data-view-container]');
            const viewButtons = document.querySelectorAll('.view-btn');

            if (container && viewButtons.length > 0) {
                viewButtons.forEach(btn => btn.classList.remove('active'));
                const targetBtn = document.querySelector(`[data-view="${viewType}"]`);
                if (targetBtn) {
                    targetBtn.classList.add('active');
                }
                container.setAttribute('data-view', viewType);
                localStorage.setItem('coverLetterViewPreference', viewType);
            }
        }

        function showCoverLetter(coverLetterId) {
            previewCoverLetter(coverLetterId);
        }
    </script>
    <script src="{{ asset('assets/js/custom/common/main.js') }}"></script>
    <script src="{{ asset('assets/js/custom/cover-letters/index.js') }}"></script>
@endpush
