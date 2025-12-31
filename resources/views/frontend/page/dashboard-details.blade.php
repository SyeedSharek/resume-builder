<?php include "header2.php"; ?>

<main id="main" role="main" class="pt-5">

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            <?php include "dashboard-menu.php"; ?>

            <div class="row g-4">
                <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="profile-heading">


                    <section class="profile-wrap mb-4" aria-labelledby="score-heading">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                            <span class="profile-score-svg position-relative" aria-hidden="true">
                                <!-- simplified inline svg -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64"
                                    fill="none">
                                    <path
                                        d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z"
                                        fill="#27D0B0" />
                                </svg>
                            </span>
                            <div class="profile-content">
                                <h4 id="score-heading" class="mb-0">Rezi Score</h4>
                                <p class="mb-0 text-muted">88 — Good profile for Product Design roles</p>
                            </div>
                        </div>

                        <div class="existing-experiences mb-3" aria-label="Saved experiences">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Your Experiences</h5>
                                <small class="text-muted">Drag to reorder</small>
                            </div>

                            <ul id="experienceListLeft" class="list-group bg-light p-2 rounded" role="list">
                                <li class="list-group-item d-flex align-items-center mb-2" draggable="true" data-id="1"
                                    role="listitem">
                                    <span class="drag-handle me-3 text-muted" aria-hidden="true"><i
                                            class="fa-solid fa-grip-vertical"></i></span>
                                    <div class="flex-grow-1">
                                        <strong class="exp-title">Senior Product Designer</strong><br>
                                        <small class="exp-sub text-muted">PixelNest Studio — Feb 2022 - Present</small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button class="btn btn-link p-0 item-menu-toggle"
                                            aria-label="Options for Senior Product Designer"><i
                                                class="fa-solid fa-ellipsis"></i></button>
                                        <div class="item-menu bg-white border p-2 position-absolute end-0 d-none"
                                            style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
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

                                <li class="list-group-item d-flex align-items-center mb-2" draggable="true" data-id="2"
                                    role="listitem">
                                    <span class="drag-handle me-3 text-muted" aria-hidden="true"><i
                                            class="fa-solid fa-grip-vertical"></i></span>
                                    <div class="flex-grow-1">
                                        <strong class="exp-title">UX Designer</strong><br>
                                        <small class="exp-sub text-muted">BrightBank — Aug 2019 - Jan 2022</small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button class="btn btn-link p-0 item-menu-toggle"
                                            aria-label="Options for UX Designer"><i
                                                class="fa-solid fa-ellipsis"></i></button>
                                        <div class="item-menu bg-white border p-2 position-absolute end-0 d-none"
                                            style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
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

                                <li class="list-group-item d-flex align-items-center mb-2" draggable="true" data-id="3"
                                    role="listitem">
                                    <span class="drag-handle me-3 text-muted" aria-hidden="true"><i
                                            class="fa-solid fa-grip-vertical"></i></span>
                                    <div class="flex-grow-1">
                                        <strong class="exp-title">Design Intern</strong><br>
                                        <small class="exp-sub text-muted">Nova Labs — Jun 2018 - Jul 2019</small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button class="btn btn-link p-0 item-menu-toggle"
                                            aria-label="Options for Design Intern"><i
                                                class="fa-solid fa-ellipsis"></i></button>
                                        <div class="item-menu bg-white border p-2 position-absolute end-0 d-none"
                                            style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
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
                            </ul>
                            <small class="text-muted">Use the three-dot menu for quick actions.</small>
                        </div>

                        <div class="label-wrap d-flex justify-content-between align-items-center gap-3 border-top pt-3">
                            <label class="input-label mb-0">Sort by Date</label>
                            <div class="toggle-switch">
                                <label class="switch" aria-hidden="true">
                                    <input type="checkbox" checked>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </section>
                </aside>

                <div class="col-12 col-md-8 col-lg-9">
                    <div class="common-wrapper" role="region" aria-labelledby="manage-experience-details-title">
                        <h2 id="manage-experience-details-title" class="common-title mb-4">Manage Experience Details</h2>

                        <form id="experienceForm" method="post" enctype="multipart/form-data" class="mb-4" novalidate>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="jobTitle">Job Title <span
                                                class="input-require">*</span></label>
                                        <input id="jobTitle" class="form-control" type="text" name="job_title"
                                            placeholder="e.g., Senior Product Designer" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="company">Company <span
                                                class="input-require">*</span></label>
                                        <input id="company" class="form-control" type="text" name="company"
                                            placeholder="e.g., PixelNest Studio" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="location">Location</label>
                                        <input id="location" class="form-control" type="text" name="location"
                                            placeholder="City, Country (optional)">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="input-label" for="startDate">Start Date <span
                                                    class="input-require">*</span></label>
                                            <input id="startDate" class="form-control" type="month" name="start_date"
                                                required>
                                        </div>
                                        <div class="col-6">
                                            <label class="input-label" for="endDate">End Date</label>
                                            <input id="endDate" class="form-control" type="month" name="end_date"
                                                placeholder="MM/YYYY">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="currentCheckbox"
                                            name="currently_working" value="1">
                                        <label class="form-check-label" for="currentCheckbox">I currently work
                                            here</label>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="input-item">
                                        <label class="input-label" for="employmentType">Employment Type</label>
                                        <select id="employmentType" name="employment_type" class="form-select"
                                            aria-label="Employment type">
                                            <option value="">Select type (optional)</option>
                                            <option>Full-time</option>
                                            <option>Part-time</option>
                                            <option>Contract</option>
                                            <option>Internship</option>
                                            <option>Freelance</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="input-item">
                                        <label class="input-label" for="industry">Industry</label>
                                        <input id="industry" class="form-control" type="text" name="industry"
                                            placeholder="Fintech, SaaS, Healthcare">
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="input-item">
                                        <label class="input-label" for="salary">Salary (optional)</label>
                                        <input id="salary" class="form-control" type="text" name="salary"
                                            placeholder="$90,000 / year">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="jobUrl">Job URL (if applicable)</label>
                                        <input id="jobUrl" class="form-control" type="url" name="job_url"
                                            placeholder="https://example.com/company/job-posting">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="technologies">Technologies / Tools Used</label>
                                        <input id="technologies" class="form-control" type="text" name="technologies"
                                            placeholder="Figma, Sketch, Adobe XD — comma separated">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="summary">Short Role Summary <span
                                                class="input-require">*</span></label>
                                        <textarea id="summary" class="form-control" name="summary" rows="4"
                                            placeholder="High-level summary of your role and main responsibilities."
                                            required></textarea>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label">Key Achievements / Responsibilities</label>
                                        <div class="input-details">
                                            <ul id="achievementsList" class="mb-0">
                                                <li class="d-flex gap-2 align-items-center mb-2">
                                                    <span class="text-muted">1.</span>
                                                    <input class="form-control" type="text" name="achievements[]"
                                                        placeholder="Led design of onboarding flow, improving activation by 18%.">
                                                </li>
                                                <li class="d-flex gap-2 align-items-center mb-2">
                                                    <span class="text-muted">2.</span>
                                                    <input class="form-control" type="text" name="achievements[]"
                                                        placeholder="Built a reusable design system adopted across 12+ pages.">
                                                </li>
                                            </ul>

                                            <div
                                                class="bottom-wrap d-flex justify-content-between align-items-center mt-3">
                                                <div class="small text-muted"><i class="fa-solid fa-lightbulb me-1"></i>
                                                    Use short, quantified bullets for impact.</div>
                                                <div class="d-flex gap-2">
                                                    <button type="button" id="addAchievementBtn"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="fa-solid fa-plus"></i> Add bullet
                                                    </button>
                                                    <button type="button" id="aiSuggestBtn"
                                                        class="btn btn-outline-secondary btn-sm">
                                                        <i class="fa-solid fa-robot"></i> AI suggest
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="companyLogo">Company Logo / Image
                                            (optional)</label>
                                        <input id="companyLogo" class="form-control" type="file" name="company_logo"
                                            accept="image/*" aria-describedby="companyLogoHelp">
                                        <small id="companyLogoHelp" class="form-text text-muted">PNG, JPG up to
                                            2MB</small>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 d-flex align-items-end">
                                    <div
                                        class="label-wrap d-flex justify-content-between align-items-center gap-3 w-100 border-top pt-3">
                                        <label class="input-label mb-0">Visible on CV</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" id="visibleOnCv" type="checkbox"
                                                name="visible" checked>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <a class="btn btn-outline-secondary" href="dashboard.php"><i
                                            class="fa-solid fa-arrow-left me-1"></i> Back to dashboard</a>
                                    <button type="submit" name="save_experience" class="btn btn-primary"><i
                                            class="fa-solid fa-save me-1"></i> Save Details</button>
                                </div>
                            </div>
                        </form>

                        <div id="experienceMessage" class="mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</main>

<script>
(function() {
    'use strict';

    // small helper
    const $ = sel => document.querySelector(sel);

    document.addEventListener('click', function(e) {
        // close item menus when clicking outside
        if (!e.target.closest('.item-actions')) {
            document.querySelectorAll('.item-menu').forEach(m => m.classList.add('d-none'));
        }
    });

    // Toggle item menus
    document.querySelectorAll('.item-menu-toggle').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = this.parentElement.querySelector('.item-menu');
            if (!menu) return;
            menu.classList.toggle('d-none');
        });
    });

    // Form behaviour
    const currentCheckbox = $('#currentCheckbox');
    const endDateInput = $('#endDate');

    function toggleEndDate() {
        if (currentCheckbox && endDateInput) {
            if (currentCheckbox.checked) {
                endDateInput.disabled = true;
                endDateInput.value = '';
            } else {
                endDateInput.disabled = false;
            }
        }
    }

    if (currentCheckbox) {
        currentCheckbox.addEventListener('change', toggleEndDate);
        toggleEndDate();
    }

    // Achievements list management
    const addAchievementBtn = $('#addAchievementBtn');
    const achievementsList = $('#achievementsList');

    if (addAchievementBtn) {
        addAchievementBtn.addEventListener('click', function() {
            const idx = achievementsList.querySelectorAll('li').length + 1;
            const li = document.createElement('li');
            li.className = 'd-flex gap-2 align-items-center mb-2';
            li.innerHTML =
                `<span class="text-muted">${idx}.</span><input class="form-control" type="text" name="achievements[]" placeholder="Describe an achievement or responsibility">`;
            achievementsList.appendChild(li);
        });
    }

    // Simple AI suggest demo (placeholder for real API)
    const aiSuggestBtn = $('#aiSuggestBtn');
    if (aiSuggestBtn) {
        aiSuggestBtn.addEventListener('click', function() {
            aiSuggestBtn.disabled = true;
            aiSuggestBtn.textContent = 'Suggesting...';
            setTimeout(() => {
                const suggestions = [
                    'Redesigned checkout flow reducing drop-off by 14%.',
                    'Created component library improving delivery speed by 30%.'
                ];
                suggestions.forEach(text => {
                    const li = document.createElement('li');
                    li.className = 'd-flex gap-2 align-items-center mb-2';
                    li.innerHTML =
                        `<span class="text-muted">${achievementsList.querySelectorAll('li').length + 1}.</span><input class="form-control" type="text" name="achievements[]" value="${text}">`;
                    achievementsList.appendChild(li);
                });
                aiSuggestBtn.disabled = false;
                aiSuggestBtn.innerHTML = '<i class="fa-solid fa-robot"></i> AI suggest';
            }, 900);
        });
    }

    // Left-column list: edit/delete/move + drag/drop
    const experienceList = $('#experienceListLeft');
    if (experienceList) {
        // delegation for edit/delete/move
        experienceList.addEventListener('click', function(e) {
            const target = e.target;
            const li = target.closest('li');
            if (!li) return;
            if (target.closest('.edit-item')) {
                e.preventDefault();
                // populate form with parsed values
                const title = li.querySelector('.exp-title')?.textContent?.trim() || '';
                const sub = li.querySelector('.exp-sub')?.textContent?.trim() || '';
                const company = (sub.split('—')[0] || sub.split('-')[0] || '').trim();
                const form = $('#experienceForm');
                if (form) {
                    form.querySelector('input[name="job_title"]').value = title;
                    form.querySelector('input[name="company"]').value = company;
                    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else if (target.closest('.delete-item')) {
                e.preventDefault();
                if (typeof Swal !== 'undefined' && Swal.fire) {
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
                        if (result.isConfirmed) {
                            li.remove();
                            Swal.fire('Deleted!', 'Experience has been deleted.', 'success');
                        }
                    });
                } else {
                    if (confirm('Delete this experience?')) {
                        li.remove();
                    }
                }
            } else if (target.closest('.move-up')) {
                e.preventDefault();
                const prev = li.previousElementSibling;
                if (prev) experienceList.insertBefore(li, prev);
            } else if (target.closest('.move-down')) {
                e.preventDefault();
                const next = li.nextElementSibling;
                if (next) experienceList.insertBefore(next, li);
            }
        });

        // Drag & drop
        let dragSrc = null;

        function handleDragStart(event) {
            dragSrc = this;
            this.classList.add('dragging');
            try {
                event.dataTransfer.setData('text/html', this.outerHTML);
            } catch (e) {}
        }

        function handleDragOver(e) {
            if (e.preventDefault) e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            return false;
        }

        function handleDrop(e) {
            if (e.stopPropagation) e.stopPropagation();
            if (dragSrc !== this) {
                experienceList.insertBefore(dragSrc, this);
            }
            return false;
        }

        function handleDragEnd() {
            this.classList.remove('dragging');
            experienceList.querySelectorAll('li').forEach(li => li.classList.remove('over'));
        }

        Array.from(experienceList.querySelectorAll('li')).forEach(item => {
            item.addEventListener('dragstart', handleDragStart, false);
            item.addEventListener('dragover', handleDragOver, false);
            item.addEventListener('drop', handleDrop, false);
            item.addEventListener('dragend', handleDragEnd, false);
        });

        // observe new nodes
        new MutationObserver(mutations => {
            mutations.forEach(m => {
                m.addedNodes.forEach(node => {
                    if (node.nodeType === 1 && node.matches('li')) {
                        node.addEventListener('dragstart', handleDragStart, false);
                        node.addEventListener('dragover', handleDragOver, false);
                        node.addEventListener('drop', handleDrop, false);
                        node.addEventListener('dragend', handleDragEnd, false);
                    }
                });
            });
        }).observe(experienceList, { childList: true });
    }

    // Simple client-side form validation feedback
    const form = $('#experienceForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                form.classList.add('was-validated');
                $('#experienceMessage').textContent = 'Please correct the highlighted fields before saving.';
                $('#experienceMessage').className = 'text-danger';
                return;
            }
            // Show a success message (placeholder for server integration)
            e.preventDefault();
            $('#experienceMessage').textContent = 'Experience details saved locally (demo).';
            $('#experienceMessage').className = 'text-success';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();
</script>

<?php include "footer.php"; ?>