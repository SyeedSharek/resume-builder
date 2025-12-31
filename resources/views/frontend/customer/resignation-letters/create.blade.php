@extends('frontend.layout.app')

@section('title', 'Create New Resignation Letter')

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

.create-header {
    background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
    color: white;
    padding: 3rem 0;
    position: relative;
    overflow: hidden;
}

.create-header::before {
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

.create-content {
    padding: 3rem 0;
}

.form-section {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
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

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-create {
    background: var(--primary-color);
    color: white;
    border: 2px solid var(--primary-color);
    padding: 0.75rem 2rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-create:hover {
    background: var(--primary-dark);
    color: white;
    transform: translateY(-1px);
}

.btn-cancel {
    background: var(--secondary-color);
    color: white;
    border: 2px solid var(--secondary-color);
    padding: 0.75rem 2rem;
    border-radius: var(--border-radius);
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
}

.btn-cancel:hover {
    background: #475569;
    color: white;
    transform: translateY(-1px);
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
    .create-header {
        padding: 2rem 0;
    }
    
    .form-section {
        padding: 1.5rem;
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
                <li class="breadcrumb-item active">Create New</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Create Header -->
<section class="create-header">
    <div class="container">
        <div class="header-content text-center">
            <h1 class="display-5 fw-bold mb-3">Create New Resignation Letter</h1>
            <p class="lead mb-0">Write a professional resignation letter for your career transition</p>
        </div>
    </div>
</section>

<!-- Create Content -->
<section class="create-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-section">
                    <form id="createResignationLetterForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" required 
                                           placeholder="e.g., Resignation Letter - Software Developer">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="draft" selected>Draft</option>
                                        <option value="submitted">Submitted</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control" required 
                                           placeholder="e.g., Google Inc.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Position</label>
                                    <input type="text" name="position" class="form-control" 
                                           placeholder="e.g., Senior Software Developer">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Manager Name</label>
                                    <input type="text" name="manager_name" class="form-control" 
                                           placeholder="e.g., John Smith">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Resignation Date</label>
                                    <input type="date" name="resignation_date" class="form-control">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Working Day</label>
                                    <input type="date" name="last_working_day" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Reason</label>
                                    <input type="text" name="reason" class="form-control" 
                                           placeholder="e.g., Career advancement">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="15" required 
                                      placeholder="Write your resignation letter content here..."></textarea>
                            <div class="form-text">Write a professional resignation letter that maintains positive relationships.</div>
                        </div>
                        
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('customer.resignation-letters.index') }}" class="btn-cancel">
                                <i class="bi bi-x-circle"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn-create" id="createButton">
                                <i class="bi bi-plus-circle"></i>
                                Create Resignation Letter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('createResignationLetterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    console.log('Form submitted');
    
    const formData = new FormData(this);
    const createButton = document.getElementById('createButton');
    
    // Log form data
    for (let [key, value] of formData.entries()) {
        console.log(key, value);
    }
    
    // Set loading state
    createButton.disabled = true;
    createButton.innerHTML = '<span class="loading-spinner"></span> Creating...';
    
    console.log('Sending request to:', '{{ route("customer.resignation-letters.store") }}');
    
    fetch('{{ route("customer.resignation-letters.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.text().then(text => {
            console.log('Raw response:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                throw new Error('Invalid JSON response: ' + text);
            }
        });
    })
    .then(data => {
        console.log('Parsed data:', data);
        if (data.success) {
            Swal.fire({
                title: 'Success!',
                text: 'Resignation letter created successfully!',
                icon: 'success',
                confirmButtonColor: '#3b82f6'
            }).then(() => {
                window.location.href = '{{ route("customer.resignation-letters.index") }}';
            });
        } else {
            console.error('Server error:', data);
            Swal.fire({
                title: 'Error!',
                text: data.message || 'Error creating resignation letter',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'An error occurred: ' + error.message,
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    })
    .finally(() => {
        // Reset button state
        createButton.disabled = false;
        createButton.innerHTML = '<i class="bi bi-plus-circle"></i> Create Resignation Letter';
    });
});
</script>
@endpush