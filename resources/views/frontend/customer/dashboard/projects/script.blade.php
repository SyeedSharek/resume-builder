<script>
(function () {
    'use strict';

    // Element refs
    const $ = (sel) => document.querySelector(sel);
    const list = $('#project-items');
    const form = $('#project-form');
    const idInput = $('#project-id');
    const messageBox = $('#projectMessage');
    const saveBtn = $('#saveProjectBtn');
    const sortCheckbox = $('#sortByDateCheckbox');

    // Endpoints (Laravel routes)
    const baseEndpoint = "{{ url('customer/projects') }}";        // GET/PUT/DELETE /customer/projects/{id}
    const storeUrl = "{{ route('customer.projects.store') }}";             // POST
    const reorderUrl = "{{ route('customer.projects.reorder') }}";         // POST
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('#project-form input[name="_token"]')?.value || '';

    // Utilities
    function showMessage(text, type = 'success') {
        if (!messageBox) return;
        if (typeof Swal !== 'undefined' && Swal.fire) {
            Swal.fire({
                icon: type === 'success' ? 'success' : 'error',
                title: text,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: type === 'success' ? 2500 : 4000,
                timerProgressBar: true,
            });
            return;
        }
        messageBox.textContent = text;
        messageBox.className = type === 'success' ? 'text-success' : 'text-danger';
        setTimeout(() => {
            messageBox.textContent = '';
        }, 3500);
    }

    function xss(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&')
            .replace(/</g, '<')
            .replace(/>/g, '>')
            .replace(/"/g, '"')
            .replace(/'/g, '&#039;');
    }

    function formatMonthYear(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        if (isNaN(d)) return dateStr;
        return d.toLocaleString(undefined, { month: 'short', year: 'numeric' });
    }

    function toTechJsonString(input) {
        if (!input) return null;
        const arr = String(input)
            .split(',')
            .map((s) => s.trim())
            .filter((s) => s.length > 0);
        return arr.length ? JSON.stringify(arr) : null;
    }

    function fromTechValue(value) {
        // value may be JSON string or array or null
        if (!value) return '';
        try {
            const parsed = typeof value === 'string' ? JSON.parse(value) : value;
            if (Array.isArray(parsed)) return parsed.join(', ');
        } catch (_) {}
        return String(value);
    }

    // Build list item DOM node from project object
    function makeListItem(proj) {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex align-items-center mb-2';
        li.setAttribute('draggable', 'true');
        li.setAttribute('data-id', proj.id);
        li.setAttribute('data-start', proj.start_date ? String(proj.start_date).split('T')[0] : '');
        li.setAttribute('data-end', proj.end_date ? String(proj.end_date).split('T')[0] : '');

        const startLabel = formatMonthYear(proj.start_date);
        const endLabel = proj.end_date ? formatMonthYear(proj.end_date) : 'Present';
        const roleLabel = proj.role ? ' — ' + xss(proj.role) : '';
        const status = proj.status ? xss(proj.status) : '';

        li.innerHTML = `
            <span class="drag-handle me-3 text-muted" aria-hidden="true">
                <i class="fa-solid fa-grip-vertical"></i>
            </span>
            <div class="flex-grow-1">
                <strong class="proj-title">${xss(proj.title)}${roleLabel}</strong><br>
                <small class="proj-sub text-muted">
                    ${xss(startLabel)} — ${xss(endLabel)}
                    ${status ? '<span class="badge bg-light text-dark ms-2">' + status + '</span>' : ''}
                </small>
            </div>
            <div class="item-actions ms-2 position-relative">
                <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for ${xss(proj.title)}">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
                <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                    <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="${proj.id}">
                        <i class="fa-solid fa-pen me-2"></i> Edit
                    </a>
                    <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="${proj.id}">
                        <i class="fa-solid fa-trash me-2"></i> Delete
                    </a>
                    <a href="#" class="d-block move-up small py-1" role="menuitem">
                        <i class="fa-solid fa-arrow-up me-2"></i> Move up
                    </a>
                    <a href="#" class="d-block move-down small py-1" role="menuitem">
                        <i class="fa-solid fa-arrow-down me-2"></i> Move down
                    </a>
                </div>
            </div>
        `;
        attachDragHandlers(li);
        return li;
    }

    // Global click to close menus
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.item-actions')) {
            document.querySelectorAll('.item-menu').forEach((m) => m.classList.add('d-none'));
        }
    });

    function initMenuToggles() {
        document.querySelectorAll('.item-menu-toggle').forEach((btn) => {
            btn.removeEventListener('click', menuToggleHandler);
            btn.addEventListener('click', menuToggleHandler);
        });
    }

    function menuToggleHandler(e) {
        e.stopPropagation();
        const menu = this.parentElement.querySelector('.item-menu');
        if (!menu) return;
        menu.classList.toggle('d-none');
    }

    // Delegated actions for list
    list?.addEventListener('click', function (e) {
        const target = e.target;
        const li = target.closest('li[data-id]');
        if (!li) return;
        const id = li.getAttribute('data-id');

        if (target.closest('.edit-item')) {
            e.preventDefault();
            fetch(`${baseEndpoint}/${id}`, {
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            })
                .then((res) => res.json())
                .then((data) => {
                    if (data?.id) {
                        populateFormForEdit(data);
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    } else {
                        showMessage('Unable to load project', 'error');
                    }
                })
                .catch(() => showMessage('Unable to load project', 'error'));
            return;
        }

        if (target.closest('.delete-item')) {
            e.preventDefault();
            const confirmDelete = () => {
                fetch(`${baseEndpoint}/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                })
                    .then((res) => res.json())
                    .then((resp) => {
                        if (resp.status === 'success') {
                            li.remove();
                            showMessage('Project deleted');
                        } else {
                            showMessage(resp.message || 'Delete failed', 'error');
                        }
                    })
                    .catch(() => showMessage('Delete failed', 'error'));
            };

            if (typeof Swal !== 'undefined' && Swal.fire) {
                Swal.fire({
                    title: 'Delete this project?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete',
                }).then((result) => {
                    if (result.isConfirmed) confirmDelete();
                });
            } else {
                if (confirm('Delete this project?')) confirmDelete();
            }
            return;
        }

        if (target.closest('.move-up') || target.closest('.move-down')) {
            e.preventDefault();
            const movingUp = !!target.closest('.move-up');
            const sibling = movingUp ? li.previousElementSibling : li.nextElementSibling;
            if (!sibling) return;
            const parent = li.parentElement;
            if (movingUp) parent.insertBefore(li, sibling);
            else parent.insertBefore(sibling, li);
            syncOrderDebounced();
            return;
        }
    });

    // Drag & drop
    let dragSrc = null;
    function handleDragStart(e) {
        dragSrc = this;
        this.classList.add('dragging');
        try {
            e.dataTransfer.setData('text/plain', this.getAttribute('data-id'));
        } catch (_) {}
    }
    function handleDragOver(e) {
        if (e.preventDefault) e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        return false;
    }
    function handleDrop(e) {
        if (e.stopPropagation) e.stopPropagation();
        if (dragSrc !== this) {
            list.insertBefore(dragSrc, this);
            syncOrderDebounced();
        }
        return false;
    }
    function handleDragEnd() {
        this.classList.remove('dragging');
    }
    function attachDragHandlers(item) {
        item.addEventListener('dragstart', handleDragStart, false);
        item.addEventListener('dragover', handleDragOver, false);
        item.addEventListener('drop', handleDrop, false);
        item.addEventListener('dragend', handleDragEnd, false);
    }
    Array.from(list?.querySelectorAll('li') || []).forEach((item) => attachDragHandlers(item));
    new MutationObserver((muts) =>
        muts.forEach((m) =>
            m.addedNodes.forEach((n) => {
                if (n.nodeType === 1 && n.matches('li')) attachDragHandlers(n);
            })
        )
    ).observe(list || document.body, { childList: true, subtree: false });

    // Reorder sync (debounced)
    let orderTimer = null;
    function syncOrderDebounced() {
        clearTimeout(orderTimer);
        orderTimer = setTimeout(syncOrderToServer, 400);
    }
    function syncOrderToServer() {
        if (!reorderUrl) return;
        const ids = Array.from(list.querySelectorAll('li')).map((li) => parseInt(li.getAttribute('data-id')));
        fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ order: ids }),
        })
            .then((r) => r.json())
            .then((resp) => {
                if (resp.status !== 'success') showMessage(resp.message || 'Unable to save order', 'error');
                else showMessage('Order saved');
            })
            .catch(() => showMessage('Unable to save order', 'error'));
    }

    // Populate form for editing
    function populateFormForEdit(data) {
        idInput.value = data.id;

        form.querySelector('#title').value = data.title || '';
        form.querySelector('#role').value = data.role || '';

        form.querySelector('#description').value = data.description || '';
        form.querySelector('#link').value = data.link || '';
        form.querySelector('#cover_image').value = data.cover_image || '';
        form.querySelector('#technologies').value = fromTechValue(data.technologies);
        form.querySelector('#start_date').value = data.start_date ? String(data.start_date).split('T')[0] : '';
        form.querySelector('#end_date').value = data.end_date ? String(data.end_date).split('T')[0] : '';
        form.querySelector('#status').value = data.status || 'completed';
        form.querySelector('#is_public').checked = !!data.is_public;
        saveBtn.textContent = 'Update Project';
    }

    // Form submit: create or update (JSON)
    form?.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = idInput.value;

        const userIdRaw = form.querySelector('#user_id')?.value || '';
        const technologiesRaw = form.querySelector('#technologies').value;

        const payload = {
            // Foreign keys

            user_id: userIdRaw ? parseInt(userIdRaw, 10) : null,

            // Core
            title: form.querySelector('#title').value.trim(),

            description: form.querySelector('#description').value.trim() || null,
            role: form.querySelector('#role').value.trim() || null,

            // JSON field
            technologies: toTechJsonString(technologiesRaw),

            // Dates
            start_date: form.querySelector('#start_date').value || null,
            end_date: form.querySelector('#end_date').value || null,

            // Enum + media
            status: form.querySelector('#status').value,
            link: form.querySelector('#link').value.trim() || null,
            cover_image: form.querySelector('#cover_image').value.trim() || null,

            // Visibility
            is_public: form.querySelector('#is_public').checked ? 1 : 0,
        };

        const url = id ? `${baseEndpoint}/${id}` : storeUrl;
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        })
            .then(async (res) => {
                const data = await res.json().catch(() => null);
                if (!res.ok) {
                    if (data?.errors) {
                        const first = Object.values(data.errors)[0]?.[0] || 'Validation failed';
                        showMessage(first, 'error');
                    } else {
                        showMessage(data?.message || 'Save failed', 'error');
                    }
                    return;
                }
                if (data?.status === 'success') {
                    const proj = data.project;
                    if (id) {
                        const existing = list.querySelector(`li[data-id="${proj.id}"]`);
                        if (existing) existing.replaceWith(makeListItem(proj));
                        showMessage('Project updated');
                    } else {
                        list.appendChild(makeListItem(proj));
                        showMessage('Project created');
                    }
                    form.reset();
                    idInput.value = '';
                    saveBtn.textContent = 'Save Project';
                } else {
                    showMessage(data?.message || 'Save failed', 'error');
                }
            })
            .catch(() => showMessage('Save failed', 'error'));
    });

    // Sorting toggle (by start date desc)
    function parseDateFromLi(li) {
        const v = li.getAttribute('data-start') || '';
        return v ? new Date(v) : null;
    }
    function sortByDateDesc() {
        const items = Array.from(list.querySelectorAll('li'));
        items.sort((a, b) => {
            const da = parseDateFromLi(a),
                db = parseDateFromLi(b);
            if (!da && !db) return 0;
            if (!da) return 1;
            if (!db) return -1;
            return db - da;
        });
        items.forEach((i) => list.appendChild(i));
    }
    function restoreInitialOrder() {
        // No snapshot; can be implemented by reloading from server if needed.
    }
    sortCheckbox?.addEventListener('change', function () {
        if (this.checked) sortByDateDesc();
        else restoreInitialOrder();
    });

    // Init
    initMenuToggles();
})();
</script>
