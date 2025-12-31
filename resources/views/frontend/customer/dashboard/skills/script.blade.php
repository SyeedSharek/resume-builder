<script>
(function() {
    'use strict';

    const $ = sel => document.querySelector(sel);
    const $$ = sel => Array.from(document.querySelectorAll(sel));

    const listEl = $('#skillListLeft');
    const form = $('#skillForm');
    const editingIdInput = $('#editingId');
    const messageBox = $('#skillMessage');
    const saveBtn = $('#saveSkillBtn');
    const saveBtnText = saveBtn?.querySelector('.btn-text');
    const cancelEditBtn = $('#cancelEditBtn');
    
    // Utility: check for duplicate skill in the current user's list
    function normalizeForCompare(v) {
        return (v || '').toString().trim().toLowerCase();
    }
    // Client-side duplicate check intentionally disabled.
    // Server will handle uniqueness to ensure consistent behavior across sessions/devices.
    function hasDuplicate(name, category, excludeId = null) {
        return false;
    }
    
    // Handle "Add" on suggested (reuse) skills
    function initReuseButtons() {
        document.querySelectorAll('.reuse-skill-btn').forEach(btn => {
            btn.removeEventListener('click', reuseClickHandler);
            btn.addEventListener('click', reuseClickHandler);
        });
    }
    function reuseClickHandler(e) {
        const btn = this;
        const name = btn.getAttribute('data-name') || '';
        const category = btn.getAttribute('data-category') || '';
        const proficiency = btn.getAttribute('data-proficiency') || '';

        console.log('reuseClickHandler: add suggested skill clicked', { name, category, proficiency });

        // Skipping client-side duplicate prevention here so server will always attempt to store.
        // UX-friendly feedback will come from server response when necessary.
        console.log('reuseClickHandler: proceeding to add suggested skill (duplicate check skipped)', { name, category, proficiency });

        // Prefill form and auto-submit for convenience
        form.querySelector('#name').value = name;
        // Handle category carefully: if Select2 is initialized we must use its API
        if (window.jQuery && jQuery('#category').hasClass('select2-hidden-accessible')) {
            const catVal = (category || '').toString();
            if (!catVal) {
                // Clear selection
                jQuery('#category').val(null).trigger('change');
            } else {
                // If option does not exist (tags mode), create it and select it
                if (jQuery('#category option').filter(function() { return this.value === catVal; }).length === 0) {
                    // Append new option and select it
                    const newOpt = new Option(catVal, catVal, true, true);
                    jQuery('#category').append(newOpt).trigger('change');
                } else {
                    jQuery('#category').val(catVal).trigger('change');
                }
            }
        } else {
            form.querySelector('#category').value = category;
        }
 
        form.querySelector('#proficiency').value = (proficiency || '').toLowerCase();
        form.querySelector('#description').value = '';
        editingIdInput.value = '';
        saveBtnText && (saveBtnText.textContent = 'Add Skill');
 
        // Smooth scroll to form then submit
        window.scrollTo({ top: form.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
        // Delay slightly to allow the scroll and visual update
        setTimeout(() => {
            console.log('reuseClickHandler: submitting prefilled form for', { name, category });
            // Prefer form.requestSubmit (modern browsers), fallback to submit()
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }, 250);
    }

    // Filter for suggested skills by category (wired to the select added in Blade)
    (function initReuseFilter() {
        const filter = document.getElementById('reuseCategoryFilter');
        if (!filter) return;
        filter.removeEventListener('change', reuseFilterHandler);
        filter.addEventListener('change', reuseFilterHandler);
    })();

    function reuseFilterHandler(e) {
        const val = (this.value || '').trim().toLowerCase();
        console.log('reuseFilterHandler: filtering suggested skills by', val || 'ALL');
        document.querySelectorAll('.suggested-skill-card').forEach(card => {
            const cardCat = (card.getAttribute('data-category') || '').trim().toLowerCase();
            if (!val || cardCat === val) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // initialize any existing reuse buttons on page load
    initReuseButtons();

    // Endpoints (declare before any code that references them)
    const baseEndpoint = "{{ url('customer/skills') }}";
    const storeUrl = "{{ route('customer.skills.store') }}";
    const reorderUrl = "{{ route('customer.skills.reorder') }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || (form?.querySelector('input[name="_token"]')?.value || '');

    // Fetch admin suggested skills (user_id = 1) via AJAX and render into #suggestedSkillsWrap
    function fetchSuggestedSkills() {
        const wrap = document.getElementById('suggestedSkillsWrap');
        if (!wrap) return;
        fetch(`${baseEndpoint}/suggestions`, { headers: { 'Accept': 'application/json' }})
            .then(res => res.json().catch(() => ({})))
            .then(data => {
                const items = data?.skills || [];
                if (!items.length) {
                    wrap.innerHTML = '<div class="text-muted">No suggested skills available.</div>';
                    return;
                }
                wrap.innerHTML = items.map(r => {
                    const catAttr = r.category ? `data-category="${escapeHtml(r.category)}"` : '';
                    const catText = r.category ? `${escapeHtml(r.category)} · ` : '';
                    const profText = r.proficiency ? (r.proficiency.charAt(0).toUpperCase() + r.proficiency.slice(1)) : '';
                    return `
                        <div class="card p-2 suggested-skill-card" style="min-width:180px; max-width:220px;" ${catAttr}>
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong class="d-block">${escapeHtml(r.name)}</strong>
                                    <div class="small text-muted">${catText}${escapeHtml(profText)}</div>
                                </div>
                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-sm btn-outline-primary reuse-skill-btn" data-name="${escapeHtml(r.name)}" data-category="${escapeHtml(r.category || '')}" data-category-id="${r.category_id || ''}" data-proficiency="${escapeHtml(r.proficiency || '')}">
                                    <i class="fa-solid fa-plus me-1"></i> Add
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
                // Re-initialize event handlers for new buttons
                initReuseButtons();
                // Ensure the category filter is applied to the newly rendered items
                reuseFilterHandler.call(document.getElementById('reuseCategoryFilter') || { value: '' });
            }).catch(err => {
                console.warn('Failed to load suggested skills', err);
            });
    }

    // Load suggested skills
    fetchSuggestedSkills();

    function showMessage(text, type = 'success') {
        if (typeof Swal !== 'undefined' && Swal.fire) {
            Swal.fire({
                icon: type === 'success' ? 'success' : 'error',
                title: text,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: type === 'success' ? 2400 : 4000,
                timerProgressBar: true
            });
            return;
        }
        messageBox.textContent = text;
        messageBox.className = type === 'success' ? 'text-success' : 'text-danger';
        setTimeout(() => { messageBox.textContent = ''; }, 4000);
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

    function slugify(str) {
        return String(str || '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    // Build LI element for a skill
    function makeListItem(skill) {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex align-items-center mb-2';
        li.setAttribute('draggable', 'true');
        li.setAttribute('data-id', skill.id);

        li.setAttribute('data-name', skill.name || '');

        li.setAttribute('data-category', skill.category || '');
        li.setAttribute('data-proficiency', skill.proficiency || '');
        li.setAttribute('data-description', skill.description || '');

        const category = skill.category ? escapeHtml(skill.category) + ' · ' : '';
        const prof = skill.proficiency ? (skill.proficiency.charAt(0).toUpperCase() + skill.proficiency.slice(1)) : '';

        li.innerHTML = `
            <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
            <div class="flex-grow-1">
                <strong class="skill-title">${escapeHtml(skill.name)}</strong><br>
                <small class="skill-sub text-muted">${category}${escapeHtml(prof)}</small>
            </div>
            <div class="item-actions ms-2 position-relative">
                <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for ${escapeHtml(skill.name)}"><i class="fa-solid fa-ellipsis"></i></button>
                <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                    <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="${skill.id}"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                    <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="${skill.id}"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                    <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                    <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                </div>
            </div>
        `;
        attachDragHandlers(li);
        return li;
    }

    // Toggle item menus
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.item-actions')) {
            document.querySelectorAll('.item-menu').forEach(m => m.classList.add('d-none'));
        }
    });

    function initMenuToggles(ctx=document) {
        ctx.querySelectorAll('.item-menu-toggle').forEach(btn => {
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
    initMenuToggles();

    // List delegated actions
    if (listEl) {
        listEl.addEventListener('click', function(e) {
            const target = e.target;
            const li = target.closest('li');
            if (!li) return;
            const id = li.getAttribute('data-id');

            if (target.closest('.edit-item')) {
                e.preventDefault();
                // Prefer getting latest from server; fallback to dataset if show not available
                fetch(`${baseEndpoint}/${id}`, {
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                }).then(async r => {
                    if (r.ok) return r.json();
                    // 404 or not implemented: synthesize from DOM dataset
                    return {
                        id: parseInt(id, 10),
                        name: li.getAttribute('data-name'),

                        category: li.getAttribute('data-category'),
                        proficiency: li.getAttribute('data-proficiency'),
                        description: li.getAttribute('data-description'),
                    };
                }).then(data => {
                    // Some controllers wrap {status, skill}
                    const skill = data?.skill ?? data?.data ?? data;
                    if (skill?.id) {
                        fillFormForEdit(skill);
                        window.scrollTo({ top: form.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
                    } else {
                        showMessage('Unable to load skill', 'error');
                    }
                }).catch(() => showMessage('Unable to load skill', 'error'));
            } else if (target.closest('.delete-item')) {
                e.preventDefault();
                const doDelete = () => {
                    fetch(`${baseEndpoint}/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    }).then(r => r.json().catch(() => ({}))).then(resp => {
                        if (resp?.status === 'success' || resp?.deleted || resp?.ok) {
                            li.remove();
                            showMessage('Skill deleted');
                        } else {
                            showMessage(resp?.message || 'Delete failed', 'error');
                        }
                    }).catch(() => showMessage('Delete failed', 'error'));
                };

                if (typeof Swal !== 'undefined' && Swal.fire) {
                    Swal.fire({
                        title: 'Delete this skill?',
                        text: 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) doDelete();
                    });
                } else {
                    if (confirm('Delete this skill?')) doDelete();
                }
            } else if (target.closest('.move-up')) {
                e.preventDefault();
                const prev = li.previousElementSibling;
                if (prev) listEl.insertBefore(li, prev);
                syncOrderDebounced();
            } else if (target.closest('.move-down')) {
                e.preventDefault();
                const next = li.nextElementSibling;
                if (next) listEl.insertBefore(next, li);
                syncOrderDebounced();
            }
        });
    }

    function safeParse(str) {
        try { return JSON.parse(str); } catch(e) { return null; }
    }

    // Drag & drop ordering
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
            listEl.insertBefore(dragSrc, this);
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
    $$('#skillListLeft li').forEach(item => attachDragHandlers(item));
    new MutationObserver(mutations => {
        mutations.forEach(m => {
            m.addedNodes.forEach(node => {
                if (node.nodeType === 1 && node.matches('li')) {
                    attachDragHandlers(node);
                    initMenuToggles(node);
                }
            });
        });
    }).observe(listEl, { childList: true });

    let orderTimer = null;
    function syncOrderDebounced() {
        clearTimeout(orderTimer);
        orderTimer = setTimeout(syncOrderToServer, 500);
    }
    function syncOrderToServer() {
        const ids = Array.from(listEl.querySelectorAll('li')).map(li => parseInt(li.getAttribute('data-id')));
        fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order: ids })
        }).then(r => r.json().catch(() => ({}))).then(resp => {
            if (resp?.status !== 'success') {
                showMessage(resp?.message || 'Unable to save order', 'error');
            } else {
                showMessage('Order saved');
            }
        }).catch(() => showMessage('Unable to save order', 'error'));
    }

    function fillFormForEdit(skill) {
        editingIdInput.value = skill.id;
        form.querySelector('#name').value = skill.name ?? '';

        form.querySelector('#category').value = skill.category ?? '';
        form.querySelector('#proficiency').value = (skill.proficiency ?? '').toLowerCase();
        form.querySelector('#description').value = skill.description ?? '';
       
        saveBtnText && (saveBtnText.textContent = 'Update Skill');
        cancelEditBtn?.classList.remove('d-none');
    }

    function resetForm() {
        form.reset();
        editingIdInput.value = '';
        saveBtnText && (saveBtnText.textContent = 'Save Skill');
        cancelEditBtn?.classList.add('d-none');
    }

    cancelEditBtn?.addEventListener('click', function() {
        resetForm();
    });



    // Form submission (create or update)
    form?.addEventListener('submit', function(e) {
        e.preventDefault();
 
        const editingId = editingIdInput.value;
        const nameVal = form.querySelector('#name').value.trim();
        const categoryVal = form.querySelector('#category').value.trim();
 
        // Client-side duplicate prevention removed to allow server-side handling of uniqueness.
        // Intentionally not blocking the submit here; server will return an error if duplicate.
 
        const url = editingId ? `${baseEndpoint}/${editingId}` : storeUrl;
 
        const payload = new FormData();
        payload.set('name', nameVal);
 
        if (categoryVal) payload.set('category', categoryVal);
        payload.set('proficiency', form.querySelector('#proficiency').value);
        if (form.querySelector('#description').value.trim()) payload.set('description', form.querySelector('#description').value.trim());
 
        if (editingId) payload.append('_method', 'PUT');
 
        setSaving(true);
        fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: payload
        }).then(async res => {
            let data = {};
            try { data = await res.json(); } catch(e) {}
            if (!res.ok) {
                const errMsg = data?.message || firstValidationError(data) || 'Save failed';
                throw new Error(errMsg);
            }
            return data;
        }).then(data => {
            const skill = data?.skill ?? data?.data ?? data;
            if (!skill?.id) {
                showMessage('Unexpected response', 'error');
                return;
            }
 
            if (editingId) {
                const existing = listEl.querySelector(`li[data-id="${skill.id}"]`);
                const li = makeListItem(skill);
                if (existing) existing.replaceWith(li);
                showMessage('Skill updated');
            } else {
                listEl.appendChild(makeListItem(skill));
                showMessage('Skill created');
            }
 
            resetForm();
        }).catch(err => {
            showMessage(err.message || 'Save failed', 'error');
        }).finally(() => setSaving(false));
    });

    function firstValidationError(data) {
        if (data?.errors) {
            const first = Object.values(data.errors)[0];
            if (Array.isArray(first) && first.length) return first[0];
        }
        return null;
    }

    function setSaving(saving) {
        if (!saveBtn) return;
        saveBtn.disabled = saving;
        if (saving) {
            saveBtn.dataset.original = saveBtnText?.textContent || 'Save';
            if (saveBtnText) saveBtnText.textContent = 'Saving...';
        } else {
            if (saveBtn.dataset.original && saveBtnText) {
                saveBtnText.textContent = saveBtn.dataset.original;
            }
        }
    }

})();
</script>
