@include('frontend.layout.header2')

<main id="main" role="main" class="pt-5">

    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
           @include('frontend.layout.menu.dashboard-menu')

            <div class="row g-4">
                <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="profile-heading">
                    <div class="profile-thumb position-relative mb-4">
                        <img src="{{ asset('img/proflie/p-02.png') }}" alt="Candidate portrait" class="w-100 rounded">
                        <div class="video-icon position-absolute" aria-hidden="true">
                            <span><i class="fa-solid fa-play"></i></span>
                        </div>
                    </div>

                    <section class="profile-wrap mb-4" aria-labelledby="skills-heading">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <div class="d-flex gap-3 align-items-center">
                                <span class="profile-score-svg position-relative" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 64 64" fill="none"><path d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z" fill="#27D0B0"/></svg>
                                </span>
                                <div>
                                    <h4 id="skills-heading" class="mb-0">Your Skills</h4>
                                    <small class="text-muted">Drag to reorder</small>
                                </div>
                            </div>
                        </div>

                        <ul id="skillListLeft" class="list-group bg-light p-2 rounded" role="list" aria-label="Saved skills">
                            @forelse($skills as $skill)
                                <li class="list-group-item d-flex align-items-center mb-2"
                                    draggable="true"
                                    data-id="{{ $skill->id }}"
                                    data-name="{{ $skill->name }}"
                                    data-category="{{ $skill->category }}"
                                    data-proficiency="{{ $skill->proficiency }}"
                                    data-description="{{ $skill->description }}"
                                    data-metadata='@json($skill->metadata)'
                                    role="listitem">
                                    <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
                                    <div class="flex-grow-1">
                                        <strong class="skill-title">{{ $skill->name }}</strong><br>
                                        <small class="skill-sub text-muted">
                                            {{ ucfirst($skill->proficiency) }}
                                        </small>
                                    </div>
                                    <div class="item-actions ms-2 position-relative">
                                        <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for {{ $skill->name }}"><i class="fa-solid fa-ellipsis"></i></button>
                                        <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                                            <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="{{ $skill->id }}"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                                            <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="{{ $skill->id }}"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                                            <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                                            <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">No skills added yet.</li>
                            @endforelse
                        </ul>
                        <small class="text-muted">Use the three-dot menu for quick actions.</small>
                    </section>
                </aside>

                <div class="col-12 col-md-8 col-lg-9">
                    <div class="common-wrapper" role="region" aria-labelledby="manage-skill-title">
                        <h2 id="manage-skill-title" class="common-title mb-4">Manage Skills</h2>

                        <!-- Suggested / reuse skills from admin (click to add to your profile) -->
                        <div class="mb-4">
                            <h3 class="h5">Suggested skills</h3>

                            <!-- Category filter for suggested skills -->
                            <div class="mb-2 d-flex gap-2 align-items-center">
                                <label for="reuseCategoryFilter" class="small mb-0 text-muted">Filter by category</label>
                                <select id="reuseCategoryFilter" class="form-select form-select-sm w-auto ms-2">
                                    <option value="">All categories</option>
                                    @foreach($categories ?? [] as $cat)
                                        <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="suggestedSkillsWrap" class="d-flex flex-wrap gap-2 mt-2" role="list" aria-label="Suggested skills">
                                <div class="text-muted">Loading suggested skills...</div>
                            </div>
                            <small class="text-muted d-block mt-2">Click "Add" to copy a suggested skill to your profile. Duplicate skills are prevented.</small>
                        </div>
                        
                        <form id="skillForm" action="{{ route('customer.skills.store') }}" method="post" enctype="multipart/form-data" class="mb-4" novalidate>
                            @csrf
                            <input type="hidden" id="editingId" name="editing_id" value="">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="name">Skill Name <span class="input-require">*</span></label>
                                        <input id="name" class="form-control" type="text" name="name" placeholder="e.g., JavaScript" maxlength="255" required>
                                    </div>
                                </div>



                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="category">Category</label>
                                        <select id="category" name="category" class="form-select" placeholder="e.g., Programming Language">
                                            <option value="">Select or type a category</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted d-block mt-1">Choose an existing category or type a new one.</small>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="input-item">
                                        <label class="input-label" for="proficiency">Proficiency <span class="input-require">*</span></label>
                                        <select id="proficiency" name="proficiency" class="form-select" required>
                                            <option value="">Select level</option>
                                            <option value="beginner">Beginner</option>
                                            <option value="intermediate">Intermediate</option>
                                            <option value="advanced">Advanced</option>
                                            <option value="expert">Expert</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-item">
                                        <label class="input-label" for="description">Description</label>
                                        <textarea id="description" class="form-control" name="description" rows="4" placeholder="Optional summary or notes about this skill"></textarea>
                                    </div>
                                </div>

                                

                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <a class="btn btn-outline-secondary" href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-arrow-left me-1"></i> Back to dashboard</a>
                                    <button type="button" id="cancelEditBtn" class="btn btn-outline-secondary d-none">Cancel edit</button>
                                    <button type="submit" id="saveSkillBtn" class="btn btn-primary">
                                        <i class="fa-solid fa-save me-1"></i>
                                        <span class="btn-text">Save Skill</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div id="skillMessage" class="mt-3" role="status" aria-live="polite"></div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</main>

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
    /* Align Select2 single selection to Bootstrap form-control height */
    .select2-container--default .select2-selection--single {
        height: calc(1.5em + .75rem + 2px);
        padding: .375rem .75rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 1.2;
    }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Require jQuery for Select2. If jQuery is not present, Select2 will not initialize.
        if (typeof jQuery === 'undefined' || typeof jQuery.fn === 'undefined') {
            console.warn('Select2 initialization skipped: jQuery not found.');
            return;
        }
        // Initialize category select as tags (allows typing new categories)
        if (jQuery && jQuery.fn.select2) {
            jQuery('#category').select2({
                tags: true,
                placeholder: 'Select or type a category',
                width: '100%',
                allowClear: true,
                createTag: function (params) {
                    var term = jQuery.trim(params.term);
                    if (term === '') {
                        return null;
                    }
                    return {
                        id: term,
                        text: term,
                        newTag: true
                    };
                }
            });

            // Make reuseCategoryFilter nicer with Select2 (keeps "All categories" option)
            jQuery('#reuseCategoryFilter').select2({
                placeholder: 'All categories',
                width: '220px',
                allowClear: true,
                minimumResultsForSearch: Infinity
            });

            // When a category is selected from the form select, keep the underlying input value consistent
            // (Select2 already sets the value attribute on the select element; backend receives the chosen string)
        } else {
            console.warn('Select2 not available; skipping initialization.');
        }
    });
    </script>

    @include('frontend.customer.dashboard.skills.script')
@endpush



@include('frontend.layout.footer')

