@extends('backend.admin.layouts.app')

@section('title', 'Testimonials')

@section('content')
<div class="container-fluid mt-5 p-0">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-2">
                <div style="width: 100%;">
                    <h1 class="h3 mb-0 text-gray-800">Testimonials</h1>
                    <p class="text-muted mb-0">Manage testimonials for your platform</p>
                </div>
                <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add Testimonial
                </a>
            </div>

            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <form method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control me-2" 
                                       placeholder="Search testimonials..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-2">
                                <select class="form-select" style="width: auto; min-width: 120px;" onchange="filterStatus(this)">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Approved</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                                </select>
                                <select class="form-select" style="width: auto;" onchange="filterType(this)">
                                    <option value="">All Types</option>
                                    <option value="saas" {{ request('type') == 'saas' ? 'selected' : '' }}>SaaS Platform</option>
                                    <option value="instructor" {{ request('type') == 'instructor' ? 'selected' : '' }}>Instructor</option>
                                    <option value="student" {{ request('type') == 'student' ? 'selected' : '' }}>Student</option>
                                    <option value="course" {{ request('type') == 'course' ? 'selected' : '' }}>Course</option>
                                    <option value="recruiter_vendor" {{ request('type') == 'recruiter_vendor' ? 'selected' : '' }}>Recruiter/Vendor</option>
                                    <option value="organization" {{ request('type') == 'organization' ? 'selected' : '' }}>Organization</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($testimonials->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <th>Rating</th>
                                        <th>Content</th>
                                        <th>Status</th>
                                        <th>Featured</th>
                                        <th>Created</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($testimonials as $testimonial)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input testimonial-checkbox" 
                                                   value="{{ $testimonial->id }}">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ $testimonial->student_name }}</h6>
                                                    <small class="text-muted">{{ $testimonial->student_position ?? 'Student' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($testimonial->course)
                                                <span class="badge bg-info">{{ $testimonial->course->title }}</span>
                                            @else
                                                <span class="text-muted">General</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $testimonial->type_label }}</span>
                                        </td>
                                        <td>
                                            <div class="text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star{{ $i <= $testimonial->rating ? '-fill' : '' }}"></i>
                                                @endfor
                                            </div>
                                        </td>
                                        <td>
                                            <div style="max-width: 200px;">
                                                {{ Str::limit($testimonial->content, 80) }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($testimonial->is_approved)
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($testimonial->is_featured)
                                                <span class="badge bg-primary">Featured</span>
                                            @else
                                                <span class="badge bg-light text-dark">Regular</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $testimonial->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.testimonials.show', $testimonial) }}">
                                                            <i class="bi bi-eye me-2"></i>View
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.testimonials.edit', $testimonial) }}">
                                                            <i class="bi bi-pencil me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item text-danger delete-btn" 
                                                           href="#" 
                                                           data-url="{{ route('admin.testimonials.destroy', $testimonial) }}">
                                                            <i class="bi bi-trash me-2"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer bg-white">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <select class="form-select" style="width: auto;" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="approve">Approve</option>
                                            <option value="reject">Reject</option>
                                            <option value="feature">Feature</option>
                                            <option value="unfeature">Unfeature</option>
                                            <option value="delete">Delete</option>
                                        </select>
                                        <button type="button" class="btn btn-outline-primary" onclick="executeBulkAction()">
                                            Apply
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-end">
                                        {{ $testimonials->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-chat-quote display-1 text-muted"></i>
                            <h4 class="mt-3">No Testimonials Found</h4>
                            <p class="text-muted">Start by creating your first testimonial.</p>
                            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Add Testimonial
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function filterStatus(select) {
    const url = new URL(window.location);
    if (select.value) {
        url.searchParams.set('status', select.value);
    } else {
        url.searchParams.delete('status');
    }
    window.location = url;
}

function filterType(select) {
    const url = new URL(window.location);
    if (select.value) {
        url.searchParams.set('type', select.value);
    } else {
        url.searchParams.delete('type');
    }
    window.location = url;
}

document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.testimonial-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

function executeBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const checkedBoxes = document.querySelectorAll('.testimonial-checkbox:checked');
    
    if (!action) {
        alert('Please select an action');
        return;
    }
    
    if (checkedBoxes.length === 0) {
        alert('Please select at least one testimonial');
        return;
    }
    
    if (action === 'delete' && !confirm('Are you sure you want to delete selected testimonials?')) {
        return;
    }
    
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    fetch('{{ route("admin.testimonials.bulk-action") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ action, ids })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
}

// Handle individual delete
document.addEventListener('click', function(e) {
    if (e.target.closest('.delete-btn')) {
        e.preventDefault();
        const btn = e.target.closest('.delete-btn');
        const url = btn.dataset.url;
        
        if (confirm('Are you sure you want to delete this testimonial?')) {
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to delete testimonial');
                }
            })
            .catch(error => {
                alert('Error deleting testimonial');
            });
        }
    }
});
</script>
@endpush