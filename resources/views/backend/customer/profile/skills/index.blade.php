@extends('backend.customer.layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">My Skills</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($skills && $skills->count())
        <div class="list-group">
            @foreach($skills as $skill)
                <div class="list-group-item d-flex align-items-center justify-content-between">
                    <div>
                        <strong>{{ $skill->name }}</strong>
                        <div class="text-muted small">Level:
                            <span class="skill-level"
                                  data-skill-id="{{ $skill->id }}"
                                  data-update-url="{{ route('customer.skills.update', $skill->id) }}">
                                {{ $skill->pivot->level ?? ($skill->level ?? 'N/A') }}
                            </span>
                            <span class="skill-percent">%</span>
                        </div>
                    </div>

                    <div class="skill-actions">
                        <button class="btn btn-sm btn-outline-primary btn-edit" data-skill-id="{{ $skill->id }}">Edit</button>
                    </div>

                    <!-- Inline editor (hidden by default) -->
                    <div class="inline-editor d-none" id="editor-{{ $skill->id }}">
                        <div class="input-group input-group-sm" style="width:160px;">
                            <input type="number" min="0" max="100" class="form-control form-control-sm skill-input" value="{{ $skill->pivot->level ?? ($skill->level ?? '') }}" />
                            <button class="btn btn-sm btn-success btn-save">Save</button>
                            <button class="btn btn-sm btn-secondary btn-cancel">Cancel</button>
                        </div>
                        <div class="mt-1 small text-muted save-status"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No skills added yet.</p>
    @endif
</div>

@push('styles')
<style>
.skill-percent { margin-left:4px; color:#6c757d; }
.inline-editor { margin-left:auto; }
.list-group-item { position: relative; }
.skill-actions { margin-left: 12px; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Helper: find ancestor list-group-item for placement
    function findItem(el) {
        while (el && !el.classList.contains('list-group-item')) el = el.parentElement;
        return el;
    }

    // Open editor when Edit clicked
    document.querySelectorAll('.btn-edit').forEach(function(btn){
        btn.addEventListener('click', function(){
            var id = btn.getAttribute('data-skill-id');
            var item = findItem(btn);
            if (!item) return;

            // Hide edit button and show inline editor
            btn.classList.add('d-none');
            var editor = item.querySelector('#editor-' + id);
            if (!editor) {
                // Create editor next to button if not present (should be present)
                return;
            }
            editor.classList.remove('d-none');

            // Focus input
            var input = editor.querySelector('.skill-input');
            input.focus();
            input.select();
        });
    });

    // Cancel edit
    document.querySelectorAll('.btn-cancel').forEach(function(btn){
        btn.addEventListener('click', function(){
            var editor = findItem(btn).querySelector('#' + findItem(btn).querySelector('.inline-editor').id);
            if (!editor) return;
            editor.classList.add('d-none');
            // show edit button again
            var id = editor.id.replace('editor-','');
            var parent = findItem(btn);
            var editBtn = parent.querySelector('.btn-edit[data-skill-id="' + id + '"]');
            if (editBtn) editBtn.classList.remove('d-none');
            // clear status
            var status = editor.querySelector('.save-status');
            if (status) status.textContent = '';
        });
    });

    // Save edit (AJAX)
    document.querySelectorAll('.btn-save').forEach(function(btn){
        btn.addEventListener('click', function(){
            var editor = findItem(btn).querySelector('#' + findItem(btn).querySelector('.inline-editor').id);
            if (!editor) return;
            var id = editor.id.replace('editor-','');
            var input = editor.querySelector('.skill-input');
            var newVal = input.value === '' ? null : parseInt(input.value, 10);

            // Basic validation
            if (newVal !== null && (isNaN(newVal) || newVal < 0 || newVal > 100)) {
                editor.querySelector('.save-status').textContent = 'Enter a number between 0 and 100';
                return;
            }

            var parent = findItem(btn);
            var display = parent.querySelector('.skill-level');
            var updateUrl = display.getAttribute('data-update-url');

            // Show saving state
            var statusEl = editor.querySelector('.save-status');
            statusEl.textContent = 'Saving...';

            // Get CSRF token
            var csrfEl = document.querySelector('meta[name="csrf-token"]');
            var token = csrfEl ? csrfEl.getAttribute('content') : '';

            fetch(updateUrl, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ level: newVal })
            }).then(function(res){
                if (!res.ok) return res.json().then(function(body){ throw body; });
                return res.json();
            }).then(function(data){
                // Update UI
                var displayVal = (data.level === null || data.level === undefined || data.level === '') ? 'N/A' : data.level;
                display.textContent = displayVal;
                statusEl.textContent = 'Saved';
                // hide editor, show edit button
                editor.classList.add('d-none');
                var editBtn = parent.querySelector('.btn-edit[data-skill-id="' + id + '"]');
                if (editBtn) editBtn.classList.remove('d-none');
                setTimeout(function(){ statusEl.textContent = ''; }, 1500);
            }).catch(function(err){
                // Show error message
                var message = 'Save failed';
                if (err && err.message) message = err.message;
                else if (err && err.errors) {
                    // Laravel validation errors
                    var messages = [];
                    for (var k in err.errors) if (err.errors[k]) messages.push(err.errors[k].join(' '));
                    if (messages.length) message = messages.join(' ');
                }
                statusEl.textContent = message;
            });
        });
    });
});
</script>
@endpush
@endsection