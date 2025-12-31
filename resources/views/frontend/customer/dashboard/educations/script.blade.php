
<script>
(function() {
    'use strict';

    // Short helpers and element refs
    const $ = sel => document.querySelector(sel);
    const list = $('#education-items');
    const form = $('#education-form');
    const idInput = $('#education-id');
    const messageBox = $('#educationMessage');
    const saveBtn = $('#saveEducationBtn');
    const sortCheckbox = $('#sortByDateCheckbox');

    // Endpoints for educations
    const baseEndpoint = "{{ url('customer/educations') }}";           // e.g. GET/PUT/DELETE /customer/educations/{id}
    const storeUrl = "{{ route('customer.educations.store') }}";               // POST
    const reorderUrl = "{{ route('customer.educations.reorder') }}";           // POST
    const csrfToken = document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content') || '';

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
                timerProgressBar: true
            });
            return;
        }
        messageBox.textContent = text;
        messageBox.className = type === 'success' ? 'text-success' : 'text-danger';
        setTimeout(() => { messageBox.textContent = ''; }, 3500);
    }

    function qEscape(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g,'&')
            .replace(/</g,'<')
            .replace(/>/g,'>')
            .replace(/"/g,'"')
            .replace(/'/g,'&#039;');
    }

    function formatMonthYear(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        if (isNaN(d)) return dateStr;
        return d.toLocaleString(undefined, { month: 'short', year: 'numeric' });
    }

    // Create list item for an education object returned by server
    function makeListItem(edu) {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex align-items-center mb-2';
        li.setAttribute('draggable', 'true');
        li.setAttribute('data-id', edu.id);
        li.setAttribute('data-start', edu.start_date ? edu.start_date.split('T')[0] : '');
        li.setAttribute('data-end', edu.end_date ? edu.end_date.split('T')[0] : '');

        const endLabel = edu.is_current ? 'Present' : (edu.end_date ? formatMonthYear(edu.end_date) : '');
        li.innerHTML = `
            <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
            <div class="flex-grow-1">
                <strong class="edu-title">${qEscape(edu.degree)} — ${qEscape(edu.institution_name)}</strong><br>
                <small class="edu-sub text-muted">${qEscape(edu.field_of_study || '')} — ${formatMonthYear(edu.start_date)} ${endLabel ? ' — ' + qEscape(endLabel) : ''}</small>
            </div>
            <div class="item-actions ms-2 position-relative">
                <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options"><i class="fa-solid fa-ellipsis"></i></button>
                <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                    <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="${edu.id}"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                    <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="${edu.id}"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                    <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                    <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                </div>
            </div>
        `;
        attachDragHandlers(li);
        return li;
    }

    // Menu toggles
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.item-actions')) {
            document.querySelectorAll('.item-menu').forEach(m => m.classList.add('d-none'));
        }
    });

    function initMenuToggles() {
        document.querySelectorAll('.item-menu-toggle').forEach(btn => {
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

    // Delegated list actions (edit / delete / move)
    list?.addEventListener('click', function(e) {
        const target = e.target;
        const li = target.closest('li[data-id]');
        if (!li) return;
        const id = li.getAttribute('data-id');

        if (target.closest('.edit-item')) {
            e.preventDefault();
            fetch(`${baseEndpoint}/${id}`, {
                credentials: 'same-origin',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            }).then(res => res.json()).then(data => {
                if (data?.id) populateFormForEdit(data);
                else showMessage('Unable to load education', 'error');
            }).catch(() => showMessage('Unable to load education', 'error'));
            return;
        }

        if (target.closest('.delete-item')) {
            e.preventDefault();
            const confirmDelete = () => {
                fetch(`${baseEndpoint}/${id}`, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).then(res => res.json()).then(resp => {
                    if (resp.status === 'success') {
                        li.remove();
                        showMessage('Education removed');
                    } else {
                        showMessage(resp.message || 'Delete failed', 'error');
                    }
                }).catch(() => showMessage('Delete failed', 'error'));
            };

            if (typeof Swal !== 'undefined' && Swal.fire) {
                Swal.fire({
                    title: 'Delete this education?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete',
                }).then(result => {
                    if (result.isConfirmed) confirmDelete();
                });
            } else {
                if (confirm('Delete this education?')) confirmDelete();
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
        try { e.dataTransfer.setData('text/plain', this.getAttribute('data-id')); } catch (_) {}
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
    Array.from(list?.querySelectorAll('li') || []).forEach(item => attachDragHandlers(item));
    new MutationObserver(muts => muts.forEach(m => m.addedNodes.forEach(n => { if (n.nodeType===1 && n.matches('li')) attachDragHandlers(n); }))).observe(list || document.body, { childList:true, subtree:false });

    // Reorder sync (debounced)
    let orderTimer = null;
    function syncOrderDebounced() {
        clearTimeout(orderTimer);
        orderTimer = setTimeout(syncOrderToServer, 400);
    }
    function syncOrderToServer() {
        const ids = Array.from(list.querySelectorAll('li')).map(li => parseInt(li.getAttribute('data-id')));
        fetch(reorderUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: JSON.stringify({ order: ids })
        }).then(r => r.json()).then(resp => {
            if (resp.status !== 'success') showMessage(resp.message || 'Unable to save order', 'error');
            else showMessage('Order saved');
        }).catch(() => showMessage('Unable to save order', 'error'));
    }

    // Populate form for editing
    function populateFormForEdit(data) {
        idInput.value = data.id;
        form.querySelector('#institution').value = data.institution_name || '';
        form.querySelector('#degree').value = data.degree || '';
        form.querySelector('#field_of_study').value = data.field_of_study || '';
        form.querySelector('#start_date').value = data.start_date ? data.start_date.split('T')[0] : '';
        form.querySelector('#end_date').value = data.end_date ? data.end_date.split('T')[0] : '';
        form.querySelector('#grade').value = data.gpa ?? '';
        form.querySelector('#description').value = data.description || '';
        form.querySelector('#location').value = data.location || '';
        form.querySelector('#is_current').checked = !!data.is_current;
        saveBtn.textContent = 'Update Education';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Form submit: create/update (JSON)
    form?.addEventListener('submit', function(e) {
        e.preventDefault();
        const id = idInput.value;
        const payload = {
            institution: form.querySelector('#institution').value.trim(),
            degree: form.querySelector('#degree').value.trim(),
            field_of_study: form.querySelector('#field_of_study').value.trim() || null,
            start_date: form.querySelector('#start_date').value || null,
            end_date: form.querySelector('#end_date').value || null,
            grade: form.querySelector('#grade').value || null,
            description: form.querySelector('#description').value || null,
            location: form.querySelector('#location').value || null,
            is_current: form.querySelector('#is_current').checked ? 1 : 0,
        };

        const url = id ? `${baseEndpoint}/${id}` : storeUrl;
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        }).then(async res => {
            const data = await res.json().catch(() => null);
            if (!res.ok) {
                if (data?.errors) {
                    const first = Object.values(data.errors)[0][0] || 'Validation failed';
                    showMessage(first, 'error');
                } else {
                    showMessage(data?.message || 'Save failed', 'error');
                }
                return;
            }
            if (data?.status === 'success') {
                const edu = data.education;
                if (id) {
                    const existing = list.querySelector(`li[data-id="${edu.id}"]`);
                    if (existing) existing.replaceWith(makeListItem(edu));
                    showMessage('Education updated');
                } else {
                    list.appendChild(makeListItem(edu));
                    showMessage('Education created');
                }
                form.reset();
                idInput.value = '';
                saveBtn.textContent = 'Save Education';
            } else {
                showMessage(data?.message || 'Save failed', 'error');
            }
        }).catch(() => showMessage('Save failed', 'error'));
    });

    // Sorting toggle (by start date desc)
    function parseDateFromLi(li) {
        const v = li.getAttribute('data-start') || '';
        return v ? new Date(v) : null;
    }
    function sortByDateDesc() {
        const items = Array.from(list.querySelectorAll('li'));
        items.sort((a,b) => {
            const da = parseDateFromLi(a), db = parseDateFromLi(b);
            if (!da && !db) return 0;
            if (!da) return 1;
            if (!db) return -1;
            return db - da;
        });
        items.forEach(i => list.appendChild(i));
    }
    function restoreInitialOrder() {
        // no server state stored locally; do nothing (could reload)
    }
    sortCheckbox?.addEventListener('change', function(){ if (this.checked) sortByDateDesc(); else restoreInitialOrder(); });

    // Init
    initMenuToggles();
})();
</script>
