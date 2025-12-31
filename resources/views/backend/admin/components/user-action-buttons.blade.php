@php
    // $userId - required
    // $modalId - optional (default 'roleModal')
    $modalId = $modalId ?? 'roleModal';
@endphp

<div class="btn-group" role="group" aria-label="User actions">
    <a href="{{ route('admin.users.show', $userId) }}" class="btn btn-sm btn-outline-primary" title="View">
        <i class="bi bi-eye"></i>
    </a>

    <a href="{{ route('admin.users.edit', $userId) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
        <i class="bi bi-pencil"></i>
    </a>

    <button type="button"
            class="btn btn-sm btn-outline-info"
            data-bs-toggle="modal"
            data-bs-target="#{{ $modalId }}"
            data-user-id="{{ $userId }}"
            title="Change role">
        <i class="bi bi-shield-lock"></i>
    </button>

    <button type="button"
            class="btn btn-sm btn-outline-danger action-btn"
            data-url="{{ route('admin.users.destroy', $userId) }}"
            data-action="delete"
            data-confirm="Are you sure you want to delete this user?">
        <i class="bi bi-trash"></i>
    </button>
</div>