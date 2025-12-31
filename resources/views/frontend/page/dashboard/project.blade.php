@include('frontend.layout.header2')

<main id="main" role="main" class="pt-5">

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
                        @include('frontend.layout.menu.dashboard-menu')


            <div class="row g-4">
                <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="projects-heading">

                    <section class="profile-wrap mb-4" aria-labelledby="score-heading">
                        <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                            <span class="profile-score-svg position-relative" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64"
                                    fill="none">
                                    <path
                                        d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z"
                                        fill="#27D0B0" />
                                </svg>
                            </span>
                            <div class="profile-content">
                                <h4 id="score-heading" class="mb-0">Rezi Score</h4>
                                <p class="mb-0 text-muted">92 — Improve your project descriptions</p>
                            </div>
                        </div>

                        <div class="existing-projects mb-3" aria-label="Saved projects">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Your Projects</h5>
                                <small class="text-muted">Drag to reorder</small>
                            </div>

                            <ul id="projectListLeft" class="list-group bg-light p-2 rounded" role="list">
                                <li class="list-group-item d-flex align-items-center mb-2" draggable="true" data-id="1"
                                    role="listitem">
                                    <span class="drag-handle me-3 text-muted" aria-hidden="true"><i
                                            class="fa-solid fa-grip-vertical"></i></span>
                                    <div class="flex-grow-1">
                                        <strong class="proj-title">Inventory Management Dashboard</strong><br>
                                        <small class="proj-sub text-muted">Lead Developer — Jun 2022 - Present</small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button class="btn btn-link p-0 item-menu-toggle"
                                            aria-label="Options for Inventory Management Dashboard"><i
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
                                        <strong class="proj-title">Marketing Website Redesign</strong><br>
                                        <small class="proj-sub text-muted">UX Designer — Jan 2021 - May 2022</small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button class="btn btn-link p-0 item-menu-toggle"
                                            aria-label="Options for Marketing Website Redesign"><i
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
                    <div class="common-wrapper" role="region" aria-labelledby="manage-project-title">
                        <h2 id="manage-project-title" class="common-title mb-4">Manage Project</h2>

                        <form id="projectForm" method="post" enctype="multipart/form-data" class="mb-4" novalidate>
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="projectTitle">Project Title <span
                                                class="input-require">*</span></label>
                                        <input id="projectTitle" class="form-control" type="text" name="project_title"
                                            placeholder="E.g., Inventory Management Dashboard" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="projectRole">Your Role / Position <span
                                                class="input-require">*</span></label>
                                        <input id="projectRole" class="form-control" type="text" name="role"
                                            placeholder="E.g., Lead Developer / UX Designer" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="projectClient">Client / Company (optional)</label>
                                        <input id="projectClient" class="form-control" type="text" name="client"
                                            placeholder="E.g., Acme Corp">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="input-label" for="projectStart">Start Date <span
                                                    class="input-require">*</span></label>
                                            <input id="projectStart" class="form-control" type="month" name="start_date"
                                                required>
                                        </div>
                                        <div class="col-6">
                                            <label class="input-label" for="projectEnd">End Date</label>
                                            <input id="projectEnd" class="form-control" type="month" name="end_date"
                                                placeholder="MM/YYYY">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="currentProjectCheckbox"
                                            name="currently_working" value="1">
                                        <label class="form-check-label" for="currentProjectCheckbox">I currently work
                                            on this project</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="projectUrl">Project URL (if applicable)</label>
                                        <input id="projectUrl" class="form-control" type="url" name="project_url"
                                            placeholder="https://example.com">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="projectTechnologies">Technologies / Tools Used</label>
                                        <input id="projectTechnologies" class="form-control" type="text"
                                            name="technologies" placeholder="React, Node.js, MySQL — comma separated">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="projectDescription">Short Project Description <span
                                                class="input-require">*</span></label>
                                        <textarea id="projectDescription" class="form-control" name="description" rows="4"
                                            placeholder="Brief summary of the project, your responsibilities and the goal."
                                            required></textarea>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label">Key Achievements / Responsibilities</label>
                                        <div class="input-details">
                                            <ul id="achievementsListProject" class="mb-0">
                                                <li class="d-flex gap-2 align-items-center mb-2">
                                                    <span class="text-muted">1.</span>
                                                    <input class="form-control" type="text" name="achievements[]"
                                                        placeholder="E.g., Reduced page load time by 40% through optimization.">
                                                </li>
                                                <li class="d-flex gap-2 align-items-center mb-2">
                                                    <span class="text-muted">2.</span>
                                                    <input class="form-control" type="text" name="achievements[]"
                                                        placeholder="E.g., Implemented CI/CD pipeline to automate deployments.">
                                                </li>
                                            </ul>

                                            <div
                                                class="bottom-wrap d-flex justify-content-between align-items-center mt-3">
                                                <div class="small text-muted"><i class="fa-solid fa-lightbulb me-1"></i>
                                                    Use short, quantified bullets for impact.</div>
                                                <div class="d-flex gap-2">
                                                    <button type="button" id="addAchievementBtnProject"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="fa-solid fa-plus"></i> Add bullet
                                                    </button>
                                                    <button type="button" id="aiSuggestBtnProject"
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
                                        <label class="input-label" for="projectImage">Project Image / Screenshot
                                            (optional)</label>
                                        <input id="projectImage" class="form-control" type="file" name="project_image"
                                            accept="image/*" aria-describedby="projectImageHelp">
                                        <small id="projectImageHelp" class="form-text text-muted">PNG, JPG up to 2MB</small>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 d-flex align-items-end">
                                    <div
                                        class="label-wrap d-flex justify-content-between align-items-center gap-3 w-100 border-top pt-3">
                                        <label class="input-label mb-0">Visible on CV</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" id="visibleOnCvProject" type="checkbox"
                                                name="visible" checked>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <a class="btn btn-outline-secondary" href="dashboard.php"><i
                                            class="fa-solid fa-arrow-left me-1"></i> Back to dashboard</a>
                                    <button type="submit" name="save_project" class="btn btn-primary"><i
                                            class="fa-solid fa-save me-1"></i> Save Project</button>
                                </div>
                            </div>
                        </form>

                        <div id="projectMessage" class="mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function() {
    'use strict';

    const $ = sel => document.querySelector(sel);

    // Close any item menus when clicking outside
    document.addEventListener('click', function(e) {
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

    // Form behaviour: current project toggle -> disable end date
    const currentProjectCheckbox = $('#currentProjectCheckbox');
    const projectEndInput = $('#projectEnd');

    function toggleProjectEndDate() {
        if (currentProjectCheckbox && projectEndInput) {
            if (currentProjectCheckbox.checked) {
                projectEndInput.disabled = true;
                projectEndInput.value = '';
            } else {
                projectEndInput.disabled = false;
            }
        }
    }

    if (currentProjectCheckbox) {
        currentProjectCheckbox.addEventListener('change', toggleProjectEndDate);
        toggleProjectEndDate();
    }

    // Achievements list management for projects
    const addAchievementBtn = $('#addAchievementBtnProject');
    const achievementsList = $('#achievementsListProject');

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

    // Simple AI suggest demo (placeholder)
    const aiSuggestBtn = $('#aiSuggestBtnProject');
    if (aiSuggestBtn) {
        aiSuggestBtn.addEventListener('click', function() {
            aiSuggestBtn.disabled = true;
            aiSuggestBtn.textContent = 'Suggesting...';
            setTimeout(() => {
                const suggestions = [
                    'Designed and implemented a responsive dashboard used by 200+ daily users.',
                    'Optimized database queries, reducing report generation time by 60%.'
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

    // Left-column list interactions (edit/delete/move + drag/drop)
    const projectList = $('#projectListLeft');
    if (projectList) {
        projectList.addEventListener('click', function(e) {
            const target = e.target;
            const li = target.closest('li');
            if (!li) return;
            if (target.closest('.edit-item')) {
                e.preventDefault();
                const title = li.querySelector('.proj-title')?.textContent?.trim() || '';
                const sub = li.querySelector('.proj-sub')?.textContent?.trim() || '';
                // Basic parsing to fill the form
                const role = (sub.split('—')[0] || sub.split('-')[0] || '').trim();
                const form = $('#projectForm');
                form.querySelector('input[name="project_title"]').value = title;
                form.querySelector('input[name="role"]').value = role;
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            } else if (target.closest('.delete-item')) {
                e.preventDefault();
                Swal.fire({
                    title: 'Delete this project?',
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
                        Swal.fire('Deleted!', 'Project has been deleted.', 'success');
                    }
                });
            } else if (target.closest('.move-up')) {
                e.preventDefault();
                const prev = li.previousElementSibling;
                if (prev) projectList.insertBefore(li, prev);
            } else if (target.closest('.move-down')) {
                e.preventDefault();
                const next = li.nextElementSibling;
                if (next) projectList.insertBefore(next, li);
            }
        });

        // Drag & drop
        let dragSrc = null;

        function handleDragStart() {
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
                projectList.insertBefore(dragSrc, this);
            }
            return false;
        }

        function handleDragEnd() {
            this.classList.remove('dragging');
            projectList.querySelectorAll('li').forEach(li => li.classList.remove('over'));
        }

        Array.from(projectList.querySelectorAll('li')).forEach(item => {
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
        }).observe(projectList, {
            childList: true
        });
    }

    // Client-side form validation feedback
    const form = $('#projectForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopPropagation();

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                $('#projectMessage').textContent =
                    'Please correct the highlighted fields before saving.';
                $('#projectMessage').className = 'text-danger';
                return;
            }

            const formData = new FormData(form);
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving...';

            fetch('{{ route('customer.project.store') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errorData => {
                        throw new Error(JSON.stringify(errorData));
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.errors) {
                    // Handle validation errors
                    let errorMessages = '';
                    for (const key in data.errors) {
                        errorMessages += `${data.errors[key][0]}<br>`;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        html: errorMessages,
                    });
                    form.classList.add('was-validated');
                } else if (data.message) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                    });
                    form.reset();
                    form.classList.remove('was-validated');
                    // Optionally, add the new project to the list on the left
                    const project = data.project;
                    if (project) {
                        const li = document.createElement('li');
                        li.className = 'list-group-item d-flex align-items-center mb-2';
                        li.setAttribute('data-id', project.id);
                        li.innerHTML = `
                            <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
                            <div class="flex-grow-1">
                                <strong class="proj-title">${project.title}</strong><br>
                                <small class="proj-sub text-muted">${project.role} — ${new Date(project.start_date).toLocaleString('default', { month: 'short' })} ${new Date(project.start_date).getFullYear()} - ${project.end_date ? new Date(project.end_date).toLocaleString('default', { month: 'short' }) + ' ' + new Date(project.end_date).getFullYear() : 'Present'}</small>
                            </div>
                            <div class="item-actions ms-2 position-relative">
                                <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for ${project.title}"><i class="fa-solid fa-ellipsis"></i></button>
                                <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                                    <a href="#" class="d-block edit-item small py-1" role="menuitem"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                                    <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                                    <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                                    <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                                </div>
                            </div>
                        `;
                        projectList.appendChild(li);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong! Please try again later.',
                });
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fa-solid fa-save me-1"></i> Save Project';
            });
        });
    }
})();
</script>

@include('frontend.layout.footer')
