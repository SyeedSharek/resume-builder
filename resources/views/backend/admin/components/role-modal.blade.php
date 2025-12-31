@php
    $modalId = $modalId ?? 'roleModal';
    $modalTitle = $title ?? 'Change User Role';
    // create safe ids for elements
    $formId = 'roleForm-' . $modalId;
    $selectId = 'role-select-' . $modalId;
    $saveBtnId = 'saveRole-' . $modalId;
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $modalTitle }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="{{ $formId }}">
                    <div class="mb-3">
                        <label for="{{ $selectId }}" class="form-label">Select Role</label>
                        <select class="form-select" id="{{ $selectId }}" name="role_id" required>
                            <option value="">{{ __('Choose Role') }}</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="{{ $saveBtnId }}">Save Changes</button>
            </div>
        </div>
    </div>
</div>