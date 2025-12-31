@include('frontend.layout.header2')

<main id="main" role="main" class="pt-5">
    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            @include('frontend.layout.menu.dashboard-menu')

            <div class="row g-4">
                <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="profile-heading">
                    <section class="profile-wrap mb-4" aria-labelledby="score-heading">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                            <span class="profile-score-svg position-relative" aria-hidden="true">
                                <!-- simplified inline svg -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64" fill="none">
                                    <path d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z" fill="#27D0B0" />
                                </svg>
                            </span>
                            <div class="profile-content">
                                <h4 id="score-heading" class="mb-0">Rezi Score</h4>
                                <p class="mb-0 text-muted">90 — Strong profile with verified credentials</p>
                            </div>
                        </div>

                        <div class="existing-experiences mb-3" aria-label="Saved certifications">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Your Certifications</h5>
                                <small class="text-muted">Drag to reorder</small>
                            </div>

                            <ul id="certListLeft" class="list-group bg-light p-2 rounded" role="list" aria-live="polite">
                                @foreach($certifications as $cert)
                                    <li class="list-group-item d-flex align-items-center mb-2" draggable="true" data-id="{{ $cert->id }}" data-issue="{{ $cert->issue_date?->format('Y-m-d') }}" role="listitem">
                                        <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
                                        <div class="flex-grow-1">
                                            <strong class="cert-title">{{ $cert->name }}</strong><br>
                                            <small class="cert-sub text-muted">{{ $cert->issuing_organization }} — Issued {{ $cert->issue_date?->format('M Y') }}</small>
                                        </div>
                                        <div class="item-actions ms-2 position-relative">
                                            <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for {{ $cert->name }}"><i class="fa-solid fa-ellipsis"></i></button>
                                            <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                                                <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="{{ $cert->id }}"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                                                <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="{{ $cert->id }}"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                                                <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                                                <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            <small class="text-muted">Use the three-dot menu for quick actions.</small>
                        </div>

                        <div class="label-wrap d-flex justify-content-between align-items-center gap-3 border-top pt-3">
                            <label class="input-label mb-0">Sort by Date</label>
                            <div class="toggle-switch">
                                <label class="switch" aria-hidden="true">
                                    <input type="checkbox" id="sortByDateCheckbox" checked aria-label="Sort by date">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </section>
                </aside>

                <div class="col-12 col-md-8 col-lg-9">
                    <div class="common-wrapper" role="region" aria-labelledby="manage-cert-title">
                        <h2 id="manage-cert-title" class="common-title mb-4">Manage Certifications</h2>

                        <form id="certificationForm" method="post" class="mb-4" novalidate>
                            @csrf
                            <input type="hidden" id="editingId" name="editingId" value="">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="certName">Certificate Name <span class="input-require">*</span></label>
                                        <input id="certName" class="form-control" type="text" name="name" placeholder="e.g., AWS Certified Solutions Architect — Associate" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="issuer">Issuing Organization <span class="input-require">*</span></label>
                                        <input id="issuer" class="form-control" type="text" name="issuing_organization" placeholder="e.g., Amazon Web Services" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="input-label" for="issueDate">Issue Date <span class="input-require">*</span></label>
                                            <input id="issueDate" class="form-control" type="date" name="issue_date" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="input-label" for="expiryDate">Expiration Date</label>
                                            <input id="expiryDate" class="form-control" type="date" name="expiration_date" placeholder="YYYY-MM-DD">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="noExpiryCheckbox" name="no_expiry" value="1">
                                        <label class="form-check-label" for="noExpiryCheckbox">This credential does not expire</label>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="credentialId">Credential ID</label>
                                        <input id="credentialId" class="form-control" type="text" name="credential_id" placeholder="e.g., ABCDEF-123456">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="credentialUrl">Credential URL</label>
                                        <input id="credentialUrl" class="form-control" type="url" name="credential_url" placeholder="https://www.credly.com/badges/...">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="summary">Short Summary <span class="input-require">*</span></label>
                                        <textarea id="summary" class="form-control" name="description" rows="4" placeholder="Briefly describe the scope and relevance of this certification." required></textarea>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <a class="btn btn-outline-secondary" href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-arrow-left me-1"></i> Back to dashboard</a>
                                    <button type="submit" id="saveCertificationBtn" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Save Certification</button>
                                </div>
                            </div>
                        </form>

                        <div id="certificationMessage" class="mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</main>

<script>
(function() {
    'use strict';

    const $ = sel => document.querySelector(sel);
    const certList = $('#certListLeft');
    const form = $('#certificationForm');
    const editingIdInput = $('#editingId');
    const messageBox = $('#certificationMessage');

    // Endpoints
    const baseEndpoint = "{{ url('customer/certifications') }}";
    const storeUrl = "{{ route('customer.certifications.store') }}";
    const reorderUrl = "{{ route('customer.certifications.reorder') }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value || '';

    const sortCheckbox = $('#sortByDateCheckbox');
    let originalOrder = Array.from(certList.querySelectorAll('li')).map(li => li.getAttribute('data-id'));

    function parseDateFromLi(li) {
        const v = li.getAttribute('data-issue') || '';
        return v ? new Date(v) : null;
    }

    function sortListByDateDesc() {
        const items = Array.from(certList.querySelectorAll('li'));
        items.sort((a, b) => {
            const da = parseDateFromLi(a);
            const db = parseDateFromLi(b);
            if (!da && !db) return 0;
            if (!da) return 1;
            if (!db) return -1;
            return db - da;
        });
        items.forEach(i => certList.appendChild(i));
    }

    function restoreOriginalOrder() {
        const items = Array.from(certList.querySelectorAll('li'));
        items.sort((a, b) => {
            return originalOrder.indexOf(a.getAttribute('data-id')) - originalOrder.indexOf(b.getAttribute('data-id'));
        });
        items.forEach(i => certList.appendChild(i));
    }

    if (sortCheckbox) {
        sortCheckbox.addEventListener('change', function() {
            if (this.checked) {
                sortListByDateDesc();
            } else {
                restoreOriginalOrder();
            }
        });
    }

    function showMessage(text, type = 'success') {
        // Prefer SweetAlert2 toast if available
        if (typeof Swal !== 'undefined' && Swal.fire) {
            Swal.fire({
                icon: type === 'success' ? 'success' : 'error',
                title: text,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: type === 'success' ? 3000 : 4000,
                timerProgressBar: true
            });
            return;
        }
        // Fallback to inline message
        messageBox.textContent = text;
        messageBox.className = type === 'success' ? 'text-success' : 'text-danger';
        setTimeout(() => { messageBox.textContent = ''; }, 4000);
    }

    // Helper to create list item DOM from certificate object
    function makeListItem(cert) {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex align-items-center mb-2';
        li.setAttribute('draggable', 'true');
        li.setAttribute('data-id', cert.id);
        li.setAttribute('data-issue', cert.issue_date ? cert.issue_date.split('T')[0] : '');

        li.innerHTML = `
            <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
            <div class="flex-grow-1">
                <strong class="cert-title">${escapeHtml(cert.name)}</strong><br>
                <small class="cert-sub text-muted">${escapeHtml(cert.issuing_organization)} — Issued ${formatDate(cert.issue_date)}</small>
            </div>
            <div class="item-actions ms-2 position-relative">
                <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for ${escapeHtml(cert.name)}"><i class="fa-solid fa-ellipsis"></i></button>
                <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                    <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="${cert.id}"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                    <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="${cert.id}"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                    <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                    <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                </div>
            </div>
        `;
        attachDragHandlers(li);
        return li;
    }

    function escapeHtml(unsafe) {
        if (unsafe === null || unsafe === undefined) return '';
        return String(unsafe)
            .replace(/&/g, '&')
            .replace(/</g, '<')
            .replace(/>/g, '>')
            .replace(/"/g, '"')
            .replace(/'/g, '&#039;');
    }

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        if (isNaN(d)) return dateStr;
        return d.toLocaleString(undefined, { month: 'short', year: 'numeric' });
    }

    // Toggle item menus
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

    // Delegated click handling for edit/delete/move
    certList.addEventListener('click', function(e) {
        const target = e.target;
        const li = target.closest('li');
        if (!li) return;
        const id = li.getAttribute('data-id');

        if (target.closest('.edit-item')) {
            e.preventDefault();
            // load data from DOM or request from server (we'll fetch to be accurate)
            fetch(`${baseEndpoint}/${id}`, {
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            }).then(r => r.json()).then(data => {
                if (data?.id) {
                    fillFormForEdit(data);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    showMessage('Unable to load certification', 'error');
                }
            }).catch(() => showMessage('Unable to load certification', 'error'));
        } else if (target.closest('.delete-item')) {
            e.preventDefault();
            // Use SweetAlert2 for confirmation
            if (typeof Swal !== 'undefined' && Swal.fire) {
                Swal.fire({
                    title: 'Delete this certification?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`${baseEndpoint}/${id}`, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        }).then(r => r.json()).then(resp => {
                            if (resp.status === 'success') {
                                li.remove();
                                showMessage('Certification deleted');
                            } else {
                                showMessage(resp.message || 'Delete failed', 'error');
                            }
                        }).catch(() => showMessage('Delete failed', 'error'));
                    }
                });
            } else {
                // fallback to native confirm if Swal isn't available
                if (!confirm('Delete this certification?')) return;
                fetch(`${baseEndpoint}/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                }).then(r => r.json()).then(resp => {
                    if (resp.status === 'success') {
                        li.remove();
                        showMessage('Certification deleted');
                    } else {
                        showMessage(resp.message || 'Delete failed', 'error');
                    }
                }).catch(() => showMessage('Delete failed', 'error'));
            }
        } else if (target.closest('.move-up')) {
            e.preventDefault();
            const prev = li.previousElementSibling;
            if (prev) certList.insertBefore(li, prev);
            syncOrderDebounced();
        } else if (target.closest('.move-down')) {
            e.preventDefault();
            const next = li.nextElementSibling;
            if (next) certList.insertBefore(next, li);
            syncOrderDebounced();
        }
    });

    // Drag & drop handlers with order sync
    let dragSrc = null;

    function handleDragStart(e) {
        dragSrc = this;
        this.classList.add('dragging');
        try { e.dataTransfer.setData('text/plain', this.getAttribute('data-id')); } catch (err) {}
    }

    function handleDragOver(e) {
        if (e.preventDefault) e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        return false;
    }

    function handleDrop(e) {
        if (e.stopPropagation) e.stopPropagation();
        if (dragSrc !== this) {
            certList.insertBefore(dragSrc, this);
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

    Array.from(certList.querySelectorAll('li')).forEach(item => attachDragHandlers(item));

    // Observe dynamically added items
    new MutationObserver(mutations => {
        mutations.forEach(m => {
            m.addedNodes.forEach(node => {
                if (node.nodeType === 1 && node.matches('li')) attachDragHandlers(node);
            });
        });
    }).observe(certList, { childList: true });

    // Debounced order sync
    let orderTimer = null;
    function syncOrderDebounced() {
        clearTimeout(orderTimer);
        orderTimer = setTimeout(syncOrderToServer, 500);
    }

    function syncOrderToServer() {
        const ids = Array.from(certList.querySelectorAll('li')).map(li => parseInt(li.getAttribute('data-id')));
        fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order: ids })
        }).then(r => r.json()).then(resp => {
            if (resp.status !== 'success') {
                showMessage(resp.message || 'Unable to save order', 'error');
            } else {
                // update local original order to reflect server-saved order
                originalOrder = ids.map(id => String(id));
                showMessage('Order saved');
            }
        }).catch(() => showMessage('Unable to save order', 'error'));
    }

    // Fill form for edit
    function fillFormForEdit(cert) {
        editingIdInput.value = cert.id;
        form.querySelector('input[name="name"]').value = cert.name || '';
        form.querySelector('input[name="issuing_organization"]').value = cert.issuing_organization || '';
        form.querySelector('input[name="issue_date"]').value = cert.issue_date ? cert.issue_date.split('T')[0] : '';
        form.querySelector('input[name="expiration_date"]').value = cert.expiration_date ? cert.expiration_date.split('T')[0] : '';
        form.querySelector('input[name="credential_id"]').value = cert.credential_id || '';
        form.querySelector('input[name="credential_url"]').value = cert.credential_url || '';
        form.querySelector('textarea[name="description"]').value = cert.description || '';
        $('#saveCertificationBtn').textContent = 'Update Certification';
    }

    // Fetch single certificate endpoint - provide route in controller (we'll rely on show via GET /customer/certification/{id})
    // If not available, controller returns 404 — safe fallback handled in UI.

    // Form submission (create or update)
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const editingId = editingIdInput.value;
        const formData = new FormData(form);

        // if no expiry checked, clear expiration_date
        if (form.querySelector('#noExpiryCheckbox')?.checked) {
            formData.set('expiration_date', '');
        }

        const url = editingId ? `${baseEndpoint}/${editingId}` : storeUrl;
        const method = editingId ? 'POST' : 'POST'; // we'll use POST with _method override for PUT, since some servers may block PUT
        if (editingId) formData.append('_method', 'PUT');

        fetch(url, {
            method: method,
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: formData
        }).then(async res => {
            const data = await res.json();
            if (!res.ok) {
                if (data.errors) {
                    const first = Object.values(data.errors)[0][0];
                    showMessage(first, 'error');
                } else {
                    showMessage(data.message || 'Save failed', 'error');
                }
                return;
            }
            if (data.status === 'success') {
                const cert = data.certificate;
                if (editingId) {
                    // replace existing li
                    const existing = certList.querySelector(`li[data-id="${cert.id}"]`);
                    if (existing) existing.replaceWith(makeListItem(cert));
                    showMessage('Certificate updated');
                } else {
                    // append
                    certList.appendChild(makeListItem(cert));
                    showMessage('Certificate created');
                }
                // reset form
                form.reset();
                editingIdInput.value = '';
                $('#saveCertificationBtn').textContent = 'Save Certification';
            } else {
                showMessage(data.message || 'Save failed', 'error');
            }
        }).catch(() => showMessage('Save failed', 'error'));
    });

    // initialize menu toggles
    initMenuToggles();

})();
</script>

@include('frontend.layout.footer')
