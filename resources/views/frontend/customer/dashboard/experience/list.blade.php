@include('frontend.layout.header2')

<main id="main" role="main">
    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            @include('frontend.layout.menu.dashboard-menu')

            <div class="row g-4">
                <!-- Left: Existing Experiences and Reorder -->
                <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="experience-list-heading">
                    <section class="profile-wrap mb-4" aria-labelledby="experience-list-heading">
                        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                            <h5 id="experience-list-heading" class="mb-0">Your Experiences</h5>
                            <small class="text-muted">Drag to reorder</small>
                        </div>

                        <ul id="experienceListLeft" class="list-group bg-light p-2 rounded" role="list"
                            aria-live="polite">
                            @forelse($experiences as $experience)
                                @php
                                    $start = $experience->start_date ? $experience->start_date->format('M Y') : '';
                                    $end = $experience->is_current
                                        ? 'Present'
                                        : ($experience->end_date
                                            ? $experience->end_date->format('M Y')
                                            : '');
                                @endphp
                                <li class="list-group-item d-flex align-items-center mb-2" draggable="true"
                                    data-id="{{ $experience->id }}" role="listitem"
                                    aria-label="{{ $experience->job_title }} at {{ $experience->company_name }}">
                                    <span class="drag-handle me-3 text-muted" aria-hidden="true">
                                        <i class="fa-solid fa-grip-vertical"></i>
                                    </span>
                                    <div class="flex-grow-1">
                                        <strong class="exp-title">{{ $experience->job_title }}</strong><br>
                                        <small class="exp-sub text-muted">
                                            {{ $experience->company_name }}
                                            @if ($start || $end)
                                                — {{ $start }} @if ($start || $end)
                                                    -
                                                @endif {{ $end }}
                                            @endif
                                        </small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button type="button" class="btn btn-link p-0 item-menu-toggle"
                                            aria-label="Options for {{ $experience->job_title }}"><i
                                                class="fa-solid fa-ellipsis"></i></button>
                                        <div class="item-menu bg-white border p-2 position-absolute end-0 d-none shadow-sm rounded"
                                            style="min-width:190px; z-index:50;" role="menu" aria-hidden="true">
                                            <a href="#" class="d-block edit-item small py-1" role="menuitem"> <i
                                                    class="fa-solid fa-pen me-2"></i> Edit</a>
                                            <a href="#" class="d-block delete-item small py-1 text-danger"
                                                role="menuitem"> <i class="fa-solid fa-trash me-2"></i> Delete</a>
                                            <a href="#" class="d-block move-up small py-1" role="menuitem"> <i
                                                    class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                                            <a href="#" class="d-block move-down small py-1" role="menuitem"> <i
                                                    class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">No experiences yet. Add your first one.</li>
                            @endforelse
                        </ul>
                        <small class="text-muted">Use the ⋯ menu for quick actions.</small>
                    </section>
                </aside>

                <!-- Right: Create / Edit Form -->
                <div class="col-12 col-md-8 col-lg-9">
                    <div class="common-wrapper" role="region" aria-labelledby="manage-experience-title">
                        <h2 id="manage-experience-title" class="common-title mb-4">Manage Experiences</h2>

                        <form id="experienceForm" method="post" class="mb-4" novalidate>
                            <input type="hidden" id="experienceId" name="experience_id" value="">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="jobTitle">Job Title <span
                                                class="input-require">*</span></label>
                                        <input id="jobTitle" class="form-control" type="text" name="job_title"
                                            placeholder="Lead UX Designer" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="companyName">Company Name <span
                                                class="input-require">*</span></label>
                                        <input id="companyName" class="form-control" type="text" name="company_name"
                                            placeholder="Company A" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="input-label mb-1" for="startDate">Duration <span
                                            class="input-require">*</span></label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input id="startDate" class="form-control date-input" type="month"
                                                name="start_date" required>
                                        </div>
                                        <div class="col-6">
                                            <input id="endDate" class="form-control date-input" type="month"
                                                name="end_date" placeholder="MM/YYYY">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="location">Location</label>
                                        <input id="location" class="form-control" type="text" name="location"
                                            placeholder="City, Country (optional)">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="currentCheckbox"
                                            name="is_current" value="1">
                                        <label class="form-check-label" for="currentCheckbox">I currently work
                                            here</label>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="employmentType">Employment Type</label>
                                        <select id="employmentType" name="employment_type"
                                            class="form-select input-fill-option" aria-label="Employment type">
                                            <option value="">Select type (optional)</option>
                                            <option value="Full-time">Full-time</option>
                                            <option value="Part-time">Part-time</option>
                                            <option value="Contract">Contract</option>
                                            <option value="Internship">Internship</option>
                                            <option value="Freelance">Freelance</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="description">Description</label>
                                        <textarea id="description" class="form-control" name="description" rows="4"
                                            placeholder="Describe your responsibilities and achievements."></textarea>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <button type="button" id="resetFormBtn" class="btn btn-outline-secondary">
                                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                                    </button>
                                    <button type="submit" id="saveBtn" class="btn btn-primary">
                                        <i class="fa-solid fa-save me-1"></i> Save
                                    </button>
                                </div>
                            </div>
                            @csrf
                        </form>

                        <div id="experienceMessage" class="mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Toastr loader (CDN fallback) -->
<script>
    (function ensureToastr() {
        if (!window.toastr) {
            var l = document.createElement('link');
            l.rel = 'stylesheet';
            l.href = 'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css';
            document.head.appendChild(l);

            var s = document.createElement('script');
            s.src = 'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js';
            s.async = true;
            document.body.appendChild(s);
        }
    })();
</script>

<script>
    (function() {
        'use strict';

        const $ = sel => document.querySelector(sel);
        const $$ = sel => Array.from(document.querySelectorAll(sel));

        const listEl = $('#experienceListLeft');
        const form = $('#experienceForm');
        const saveBtn = $('#saveBtn');
        const resetFormBtn = $('#resetFormBtn');
        const msg = $('#experienceMessage');

        const experienceId = $('#experienceId');
        const jobTitle = $('#jobTitle');
        const companyName = $('#companyName');
        const startDate = $('#startDate');
        const endDate = $('#endDate');
        const location = $('#location');
        const isCurrent = $('#currentCheckbox');
        const employmentType = $('#employmentType');
        const description = $('#description');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            '{{ csrf_token() }}';
        const routes = {
            base: '{{ url('customer/experiences') }}',
            store: '{{ route('customer.experiences.store') }}',
            reorder: '{{ route('customer.experiences.reorder') }}'
        };

        function showMessage(text, type = 'success') {
            // Configure toastr if available
            if (window.toastr) {
                window.toastr.options = Object.assign({
                    closeButton: true,
                    progressBar: true,
                    newestOnTop: true,
                    positionClass: 'toast-top-right',
                    timeOut: 2500,
                    extendedTimeOut: 1500
                }, window.toastr.options || {});
                var fn = type === 'success' ? 'success' : (type === 'info' ? 'info' : (type === 'warning' ?
                    'warning' : 'error'));
                if (typeof window.toastr[fn] === 'function') {
                    window.toastr[fn](text);
                }
            }
            // Inline fallback
            if (msg) {
                msg.textContent = text;
                msg.className = (type === 'success' ? 'text-success' : (type === 'info' ? 'text-primary' : (type ===
                    'warning' ? 'text-warning' : 'text-danger')));
            }
        }

        function clearMessage() {
            msg.textContent = '';
            msg.className = '';
        }

        function setLoading(loading) {
            if (loading) {
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
            } else {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fa-solid fa-save me-1"></i> Save';
            }
        }

        function toISODateFromMonth(val) {
            // Accepts "YYYY-MM" and returns "YYYY-MM-01"
            if (!val) return '';
            return /^\d{4}-\d{2}$/.test(val) ? (val + '-01') : val;
        }

        function monthFromDate(val) {
            // Accepts "YYYY-MM-DD" returns "YYYY-MM"
            if (!val) return '';
            const m = /^(\d{4})-(\d{2})/.exec(val);
            return m ? `${m[1]}-${m[2]}` : val;
        }

        function formatDisplayRange(start, end, is_current) {
            const startDisp = start ? new Date(start).toLocaleString('en-US', {
                month: 'short',
                year: 'numeric'
            }) : '';
            let endDisp = '';
            if (is_current) {
                endDisp = 'Present';
            } else if (end) {
                endDisp = new Date(end).toLocaleString('en-US', {
                    month: 'short',
                    year: 'numeric'
                });
            }
            if (!startDisp && !endDisp) return '';
            return `${startDisp}${startDisp || endDisp ? ' - ' : ''}${endDisp}`;
        }

        function menuInit(container) {
            container.querySelectorAll('.item-menu-toggle').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const menu = this.parentElement.querySelector('.item-menu');
                    if (!menu) return;
                    menu.classList.toggle('d-none');
                });
            });
        }

        function closeAllMenus() {
            document.querySelectorAll('.item-menu').forEach(m => m.classList.add('d-none'));
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.item-actions')) {
                closeAllMenus();
            }
        });

        // Drag & drop reorder
        let dragSrc = null;

        function attachDnD(li) {
            li.addEventListener('dragstart', function(event) {
                dragSrc = this;
                this.classList.add('dragging');
                try {
                    event.dataTransfer.setData('text/plain', this.dataset.id);
                } catch (e) {}
            });
            li.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
            });
            li.addEventListener('drop', function(e) {
                e.preventDefault();
                if (dragSrc && dragSrc !== this) {
                    listEl.insertBefore(dragSrc, this);
                    saveOrderDebounced();
                }
            });
            li.addEventListener('dragend', function() {
                this.classList.remove('dragging');
            });
        }

        function saveOrder() {
            if (!listEl) return;
            const order = Array.from(listEl.querySelectorAll('li[data-id]')).map(li => parseInt(li.dataset.id, 10));
            if (!order.length) return;

            fetch(routes.reorder, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    order
                })
            }).then(async (r) => {
                const json = await r.json().catch(() => ({}));
                if (!r.ok || json.status !== 'success') {
                    showMessage('Failed to reorder experiences.', 'error');
                } else {
                    showMessage('Order updated.', 'success');
                }
            }).catch(() => {
                showMessage('Failed to reorder experiences.', 'error');
            });
        }

        let reorderTimer = null;

        function saveOrderDebounced() {
            if (reorderTimer) clearTimeout(reorderTimer);
            reorderTimer = setTimeout(saveOrder, 300);
        }

        function liTemplate(exp) {
            const range = formatDisplayRange(exp.start_date, exp.end_date, !!exp.is_current);
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex align-items-center mb-2';
            li.setAttribute('role', 'listitem');
            li.setAttribute('draggable', 'true');
            li.dataset.id = exp.id;

            li.innerHTML = `
                <span class="drag-handle me-3 text-muted" aria-hidden="true">
                    <i class="fa-solid fa-grip-vertical"></i>
                </span>
                <div class="flex-grow-1">
                    <strong class="exp-title">${exp.job_title || ''}</strong><br>
                    <small class="exp-sub text-muted">${exp.company_name || ''}${range ? ' — ' + range : ''}</small>
                </div>
                <div class="item-actions ms-2 position-relative">
                    <button type="button" class="btn btn-link p-0 item-menu-toggle" aria-label="Options">
                        <i class="fa-solid fa-ellipsis"></i>
                    </button>
                    <div class="item-menu bg-white border p-2 position-absolute end-0 d-none shadow-sm rounded"
                        style="min-width:190px; z-index:50;" role="menu" aria-hidden="true">
                        <a href="#" class="d-block edit-item small py-1" role="menuitem">
                            <i class="fa-solid fa-pen me-2"></i> Edit
                        </a>
                        <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem">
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
            attachDnD(li);
            return li;
        }

        function attachListActions() {
            if (!listEl) return;
            listEl.addEventListener('click', function(e) {
                const target = e.target;
                const li = target.closest('li[data-id]');
                if (!li) return;

                if (target.closest('.edit-item')) {
                    e.preventDefault();
                    closeAllMenus();
                    startEdit(li.dataset.id);
                } else if (target.closest('.delete-item')) {
                    e.preventDefault();
                    closeAllMenus();
                    confirmDelete(li.dataset.id, li);
                } else if (target.closest('.move-up')) {
                    e.preventDefault();
                    closeAllMenus();
                    const prev = li.previousElementSibling;
                    if (prev) {
                        listEl.insertBefore(li, prev);
                        saveOrderDebounced();
                    }
                } else if (target.closest('.move-down')) {
                    e.preventDefault();
                    closeAllMenus();
                    const next = li.nextElementSibling;
                    if (next) {
                        listEl.insertBefore(next, li);
                        saveOrderDebounced();
                    }
                }
            });
        }

        async function startEdit(id) {
            try {
                const res = await fetch(`${routes.base}/${id}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });
                if (!res.ok) throw new Error('Failed to fetch experience');
                const exp = await res.json();

                experienceId.value = exp.id || '';
                jobTitle.value = exp.job_title || '';
                companyName.value = exp.company_name || '';
                startDate.value = monthFromDate(exp.start_date);
                endDate.value = monthFromDate(exp.end_date);
                location.value = exp.location || '';
                isCurrent.checked = !!exp.is_current;
                employmentType.value = exp.employment_type || '';
                description.value = exp.description || '';

                toggleEndDate();
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            } catch (e) {
                showMessage('Could not load experience for editing.', 'error');
            }
        }

        function confirmDelete(id, li) {
            const proceed = () => {
                fetch(`${routes.base}/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        _method: 'DELETE'
                    })
                }).then(async (r) => {
                    const json = await r.json().catch(() => ({}));
                    if (r.ok && json.status === 'success') {
                        li.remove();
                        showMessage('Experience deleted successfully.', 'success');
                    } else {
                        showMessage(json.message || 'Failed to delete experience.', 'error');
                    }
                }).catch(() => {
                    showMessage('Failed to delete experience.', 'error');
                });
            };

            if (window.Swal) {
                Swal.fire({
                    title: 'Delete this experience?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) proceed();
                });
            } else {
                if (confirm('Delete this experience?')) proceed();
            }
        }

        function toggleEndDate() {
            if (isCurrent.checked) {
                endDate.disabled = true;
                endDate.value = '';
            } else {
                endDate.disabled = false;
            }
        }

        if (isCurrent) {
            isCurrent.addEventListener('change', toggleEndDate);
            toggleEndDate();
        }

        if (resetFormBtn) {
            resetFormBtn.addEventListener('click', function() {
                form.reset();
                experienceId.value = '';
                toggleEndDate();
                clearMessage();
            });
        }

        if (form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                clearMessage();

                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    showMessage('Please correct the highlighted fields before saving.', 'error');
                    return;
                }

                const isEdit = !!experienceId.value;
                const payload = {
                    job_title: jobTitle.value.trim(),
                    company_name: companyName.value.trim(),
                    start_date: startDate.value ? startDate.value : null,
                    end_date: isCurrent.checked ? null : (endDate.value ? endDate.value : null),
                    is_current: isCurrent.checked ? 1 : 0,
                    location: location.value ? location.value.trim() : null,
                    employment_type: employmentType.value || null,
                    description: description.value ? description.value.trim() : null
                };

                // Controller supports month format; send as YYYY-MM (it will normalize)
                setLoading(true);
                try {
                    const res = await fetch(isEdit ? `${routes.base}/${experienceId.value}` : routes
                        .store, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify(isEdit ? {
                                ...payload,
                                _method: 'PUT'
                            } : payload)
                        });

                    const data = await res.json();

                    if (!res.ok || data.status !== 'success') {
                        const errs = data.errors || {};
                        const firstErr = Object.values(errs)[0]?.[0] || 'Failed to save experience.';
                        showMessage(firstErr, 'error');
                        return;
                    }

                    const exp = data.experience || data.education || null; // backward safety
                    if (!exp) {
                        showMessage('Saved, but response was unexpected.', 'error');
                        return;
                    }

                    // Update list
                    if (isEdit) {
                        const li = listEl.querySelector(`li[data-id="${exp.id}"]`);
                        const newLi = liTemplate(exp);
                        if (li) {
                            listEl.replaceChild(newLi, li);
                        }
                        showMessage('Experience updated successfully.', 'success');
                    } else {
                        // Remove placeholder if exists
                        listEl.querySelectorAll('li:not([data-id])').forEach(n => n.remove());
                        const newLi = liTemplate(exp);
                        listEl.appendChild(newLi);
                        showMessage('Experience created successfully.', 'success');
                    }

                    // Re-bind menus
                    menuInit(listEl);

                    // Reset form after create; keep after edit
                    if (!isEdit) {
                        form.reset();
                        experienceId.value = '';
                        toggleEndDate();
                    }
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                } catch (err) {
                    showMessage('An unexpected error occurred while saving.', 'error');
                } finally {
                    setLoading(false);
                }
            });
        }

        // Initialize existing list items
        if (listEl) {
            listEl.querySelectorAll('li[draggable="true"]').forEach(attachDnD);
            menuInit(listEl);
            attachListActions();

            // Observe new nodes
            new MutationObserver(mutations => {
                mutations.forEach(m => {
                    m.addedNodes.forEach(node => {
                        if (node.nodeType === 1 && node.matches('li[draggable="true"]')) {
                            attachDnD(node);
                            menuInit(node);
                        }
                    });
                });
            }).observe(listEl, {
                childList: true
            });
        }
    })();
</script>

@include('frontend.layout.footer')
