@extends('frontend.layout.app')

@section('title', $resignationLetter->title)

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

.resignation-letter-header {
    background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
    color: white;
    padding: 3rem 0;
    position: relative;
    overflow: hidden;
}

.resignation-letter-header::before {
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

.resignation-letter-content {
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

.resignation-letter-text {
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

.status-submitted {
    background: var(--success-color);
    color: white;
}

.status-approved {
    background: var(--primary-color);
    color: white;
}

.status-rejected {
    background: var(--danger-color);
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
    .resignation-letter-header {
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
                <li class="breadcrumb-item"><a href="{{ route('customer.resignation-letters.index') }}">Resignation Letters</a></li>
                <li class="breadcrumb-item active">{{ $resignationLetter->title }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Resignation Letter Header -->
<section class="resignation-letter-header">
    <div class="container">
        <div class="header-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">{{ $resignationLetter->title }}</h1>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="status-badge status-{{ $resignationLetter->status ?? 'draft' }}">
                            {{ ucfirst($resignationLetter->status ?? 'draft') }}
                        </span>
                        <span class="text-white-50">
                            <i class="bi bi-calendar"></i>
                            Created {{ $resignationLetter->created_at->format('M d, Y') }}
                        </span>
                        <span class="text-white-50">
                            <i class="bi bi-clock"></i>
                            Updated {{ $resignationLetter->updated_at->diffForHumans() }}
                        </span>
                    </div>
                    <div class="mb-3">
                        <h5 class="text-white-75 mb-1">{{ $resignationLetter->company_name }}</h5>
                        @if($resignationLetter->position)
                            <p class="text-white-50 mb-1">{{ $resignationLetter->position }}</p>
                        @endif
                        @if($resignationLetter->resignation_date)
                            <p class="text-white-50 mb-1">
                                <i class="bi bi-calendar-event"></i>
                                Resignation Date: {{ $resignationLetter->resignation_date->format('M d, Y') }}
                            </p>
                        @endif
                        @if($resignationLetter->last_working_day)
                            <p class="text-white-50 mb-0">
                                <i class="bi bi-calendar-x"></i>
                                Last Working Day: {{ $resignationLetter->last_working_day->format('M d, Y') }}
                            </p>
                        @endif
                    </div>
                </div>
                
                <div class="col-lg-4 text-lg-end">
                    <div class="action-buttons">
                        <a href="{{ route('customer.resignation-letters.edit', $resignationLetter->id) }}" class="btn-edit">
                            <i class="bi bi-pencil"></i>
                            Edit
                        </a>
                        <button type="button" class="btn-duplicate" onclick="duplicateResignationLetter({{ $resignationLetter->id }})">
                            <i class="bi bi-files"></i>
                            Duplicate
                        </button>
                        <button type="button" class="btn-delete" onclick="deleteResignationLetter({{ $resignationLetter->id }})">
                            <i class="bi bi-trash"></i>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Resignation Letter Content -->
<section class="resignation-letter-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="content-section">
                    <div class="resignation-letter-text">{{ $resignationLetter->content }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function duplicateResignationLetter(id) {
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
                        window.location.href = '{{ route("customer.resignation-letters.index") }}';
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

function deleteResignationLetter(id) {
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
                        window.location.href = '{{ route("customer.resignation-letters.index") }}';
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