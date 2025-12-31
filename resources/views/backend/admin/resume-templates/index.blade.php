@extends('backend.admin.layouts.app')

@section('title', 'Resume Templates')

@section('content')
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <div style="width: 100%;">
                    <h1 class="h3 mb-0 text-gray-800">Resume Templates</h1>
                    <p class="text-muted my-2">Manage resume templates for your platform</p>
                </div>
                <a href="{{ route('admin.resumes.template.create') }}" class="btn btn-primary mobile_button">
                    <i class="bi bi-plus-circle me-2"></i>Add Template
                </a>
            </div>

            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <form method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control me-2"
                                       placeholder="Search templates..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-2">
                                <select class="form-select" style="width: auto; min-width: 120px;" onchange="filterTemplates(this)">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <select class="form-select" style="width: auto; min-width: 120px;" onchange="filterType(this)">
                                    <option value="">All Types</option>
                                    <option value="0" {{ request('type') == '0' ? 'selected' : '' }}>Free</option>
                                    <option value="1" {{ request('type') == '1' ? 'selected' : '' }}>Premium</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if($templates->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>Template</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Preview HTML</th>
                                        <th width="120">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($templates as $template)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input template-checkbox"
                                                   value="{{ $template->id }}">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @if($template->thumbnail)
                                                        
                                                        <img src="{{ asset($template->thumbnail) }}"
                                                             alt="{{ $template->name }}"
                                                             class="rounded" width="50" height="60">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                             style="width: 50px; height: 60px;">
                                                            <i class="bi bi-file-earmark-text text-muted"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ $template->name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($template->description, 50) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($template->category)
                                                <span class="badge bg-info">{{ $template->category->name }}</span>
                                            @else
                                                <span class="text-muted">Uncategorized</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($template->is_premium)
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-star-fill me-1"></i>Premium
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Free
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($template->is_premium)
                                                <strong>${{ number_format($template->price, 2) }}</strong>
                                            @else
                                                <span class="text-success">Free</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($template->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $template->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.resumes.template.show', $template) }}">
                                                            <i class="bi bi-eye me-2"></i>View
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('admin.resumes.template.edit', $template) }}">
                                                            <i class="bi bi-pencil me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.resumes.template.destroy', $template) }}"
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm('Are you sure?')">
                                                                <i class="bi bi-trash me-2"></i>Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td>
                                          <a href="{{ route('admin.resumes.template.previewHtml', $template) }}" target="_blank">
                                            Preview</a>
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
                                        <select class="form-select" style="width: auto; min-width: 140px;" id="bulkAction">
                                            <option value="">Bulk Actions</option>
                                            <option value="activate">Activate</option>
                                            <option value="deactivate">Deactivate</option>
                                            <option value="delete">Delete</option>
                                        </select>
                                        <button type="button" class="btn btn-outline-primary" onclick="executeBulkAction()">
                                            Apply
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-end">
                                        {{ $templates->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-earmark-text display-1 text-muted"></i>
                            <h4 class="mt-3">No Templates Found</h4>
                            <p class="text-muted">Start by creating your first resume template.</p>
                            <a href="{{ route('admin.resumes.template.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Add Template
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function filterTemplates(select) {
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
    const checkboxes = document.querySelectorAll('.template-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

function executeBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const checkedBoxes = document.querySelectorAll('.template-checkbox:checked');

    if (!action) {
        alert('Please select an action');
        return;
    }

    if (checkedBoxes.length === 0) {
        alert('Please select at least one template');
        return;
    }

    if (action === 'delete' && !confirm('Are you sure you want to delete selected templates?')) {
        return;
    }

    const ids = Array.from(checkedBoxes).map(cb => cb.value);

    fetch('{{ route("admin.resumes.template.bulk-action") }}', {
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
</script>
@endpush
@endsection
@push('styles')
<style>
@media (max-width: 576px) {
    .mobile_button{
        max-width: 100%;
    }
}
</style>

@endpush
