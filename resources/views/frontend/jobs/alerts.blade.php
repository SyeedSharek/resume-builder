@extends('frontend.layout.app')

@section('title', 'Job Alerts')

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

.alerts-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    padding: 3rem 0;
}

.alert-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    margin-bottom: 1rem;
    transition: var(--transition);
}

.alert-card:hover {
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.alert-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.alert-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.alert-meta {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.alert-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.alert-status {
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-active {
    background: var(--success-color);
    color: white;
}

.status-inactive {
    background: var(--secondary-color);
    color: white;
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
</style>
@endpush

@section('content')
<!-- Header -->
<section class="alerts-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Job Alerts</h1>
                <p class="lead mb-0">Stay updated with the latest job opportunities that match your preferences</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <button type="button" class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#createAlertModal">
                    <i class="bi bi-plus-circle"></i>
                    Create New Alert
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Alerts List -->
<section class="py-5">
    <div class="container">
        @if($alerts->count() > 0)
            @foreach($alerts as $alert)
                <div class="alert-card">
                    <div class="alert-header">
                        <div>
                            <h3 class="alert-title">{{ $alert->name }}</h3>
                            <div class="alert-meta">
                                @if($alert->keywords)
                                    <span><i class="bi bi-search"></i> {{ $alert->keywords }}</span>
                                @endif
                                @if($alert->location)
                                    <span class="ms-3"><i class="bi bi-geo-alt"></i> {{ $alert->location }}</span>
                                @endif
                                <span class="ms-3"><i class="bi bi-clock"></i> {{ ucfirst($alert->frequency) }}</span>
                                <span class="ms-3"><i class="bi bi-calendar"></i> Created {{ $alert->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="alert-actions">
                            <span class="alert-status {{ $alert->is_active ? 'status-active' : 'status-inactive' }}">
                                {{ $alert->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="editAlert({{ $alert->id }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteAlert({{ $alert->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $alerts->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-bell"></i>
                <h3>No job alerts yet</h3>
                <p>Create your first job alert to get notified about relevant opportunities.</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAlertModal">
                    Create Job Alert
                </button>
            </div>
        @endif
    </div>
</section>

<!-- Create Alert Modal -->
<div class="modal fade" id="createAlertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Job Alert</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createAlertForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alert Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g., Frontend Developer Jobs">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keywords</label>
                        <input type="text" name="keywords" class="form-control" placeholder="e.g., developer, manager, designer">
                        <div class="form-text">Separate multiple keywords with commas</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g., New York, Remote, San Francisco">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Frequency <span class="text-danger">*</span></label>
                        <select name="frequency" class="form-select" required>
                            <option value="daily">Daily</option>
                            <option value="weekly" selected>Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Alert</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Create Alert Form
document.getElementById('createAlertForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("customer.jobs.alerts.create") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showToast(data.message, 'success');
            const modal = bootstrap.Modal.getInstance(document.getElementById('createAlertModal'));
            modal.hide();
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        showToast('An error occurred. Please try again.', 'error');
    });
});

function deleteAlert(alertId) {
    if (confirm('Are you sure you want to delete this job alert?')) {
        fetch(`{{ route("customer.jobs.alerts.delete", "") }}/${alertId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast(data.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('An error occurred. Please try again.', 'error');
        });
    }
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 1rem;
        box-shadow: var(--shadow-lg);
        z-index: 9999;
        transform: translateX(100%);
        transition: var(--transition);
        border-left: 4px solid ${type === 'success' ? 'var(--success-color)' : 'var(--danger-color)'};
    `;
    
    toast.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}" style="color: ${type === 'success' ? 'var(--success-color)' : 'var(--danger-color)'}"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; color: var(--text-secondary); cursor: pointer; margin-left: auto;">
                <i class="bi bi-x"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}
</script>
@endpush