@extends('frontend.layout.app')

@section('title', $coverLetter->title)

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

.cover-letter-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 3rem 0;
    position: relative;
    overflow: hidden;
}

.cover-letter-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.header-content {
    position: relative;
    z-index: 2;
}

.cover-letter-content {
    padding: 3rem 0;
}

.content-section {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
}

.cover-letter-text {
    line-height: 1.8;
    font-size: 1rem;
    color: var(--text-primary);
    white-space: pre-line;
}

.breadcrumb-custom {
    background: var(--light-bg);
    padding: 1rem 0;
    border-bottom: 1px solid var(--border-color);
}

.breadcrumb-custom .breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-custom .breadcrumb-item a {
    color: var(--text-secondary);
    text-decoration: none;
}

.breadcrumb-custom .breadcrumb-item a:hover {
    color: var(--primary-color);
}

.breadcrumb-custom .breadcrumb-item.active {
    color: var(--text-primary);
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-draft {
    background: var(--secondary-color);
    color: white;
}

.status-sent {
    background: var(--success-color);
    color: white;
}

.status-archived {
    background: var(--warning-color);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-edit {
    background: var(--primary-color);
    color: white;
    border: 2px solid var(--primary-color);
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
}

.btn-edit:hover {
    background: var(--primary-dark);
    color: white;
    transform: translateY(-1px);
}

.btn-duplicate {
    background: var(--success-color);
    color: white;
    border: 2px solid var(--success-color);
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-duplicate:hover {
    background: #059669;
    color: white;
    transform: translateY(-1px);
}

.btn-delete {
    background: var(--danger-color);
    color: white;
    border: 2px solid var(--danger-color);
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-delete:hover {
    background: #dc2626;
    color: white;
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .cover-letter-header {
        padding: 2rem 0;
    }
    
    .content-section {
        padding: 1.5rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>
@endpush

@section('content')
<!-- Breadcrumb -->
<section class="breadcrumb-custom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('customer.cover-letters.index') }}">Cover Letters</a></li>
                <li class="breadcrumb-item active">{{ $coverLetter->title }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Cover Letter Header -->
<section class="cover-letter-header">
    <div class="container">
        <div class="header-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">{{ $coverLetter->title }}</h1>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="status-badge status-{{ $coverLetter->status ?? 'draft' }}">
                            {{ ucfirst($coverLetter->status ?? 'draft') }}
                        </span>
                        <span class="text-white-50">
                            <i class="bi bi-calendar"></i>
                            Created {{ $coverLetter->created_at->format('M d, Y') }}
                        </span>
                        <span class="text-white-50">
                            <i class="bi bi-clock"></i>
                            Updated {{ $coverLetter->updated_at->diffForHumans() }}
                        </span>
                        <span class="text-white-50">
                            <i class="bi bi-file-earmark-check"></i>
                            Used in {{ \App\Models\JobApplication::where('cover_letter_id', $coverLetter->id)->count() }} applications
                        </span>
                    </div>
                    <div class="mb-3">
                        <h5 class="text-white-75 mb-1">{{ $coverLetter->company_name }}</h5>
                        <p class="text-white-50 mb-0">{{ $coverLetter->position }}</p>
                    </div>
                </div>
                
                <div class="col-lg-4 text-lg-end">
                    <div class="action-buttons">
                        <a href="{{ route('customer.cover-letters.edit', $coverLetter->id) }}" class="btn-edit">
                            <i class="bi bi-pencil"></i>
                            Edit
                        </a>
                        <button type="button" class="btn-duplicate" onclick="duplicateCoverLetter({{ $coverLetter->id }})">
                            <i class="bi bi-files"></i>
                            Duplicate
                        </button>
                        <button type="button" class="btn-delete" onclick="deleteCoverLetter({{ $coverLetter->id }})">
                            <i class="bi bi-trash"></i>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cover Letter Content -->
<section class="cover-letter-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="content-section">
                    <div class="cover-letter-text">{{ $coverLetter->content }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function duplicateCoverLetter(id) {
    Swal.fire({
        title: 'Duplicate Cover Letter?',
        text: 'This will create a copy of the cover letter.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, duplicate it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`{{ route('customer.cover-letters.duplicate', $coverLetter->id) }}`, {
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
                        window.location.href = '{{ route("customer.cover-letters.index") }}';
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

function deleteCoverLetter(id) {
    Swal.fire({
        title: 'Delete Cover Letter?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`{{ route('customer.cover-letters.destroy', $coverLetter->id) }}`, {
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
                        window.location.href = '{{ route("customer.cover-letters.index") }}';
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


</script>
@endpush