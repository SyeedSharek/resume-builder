@extends('frontend.customer.dashboard.layouts.app')

@section('content')
    <div class="row g-4">
        <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="projects-heading">
            <section class="profile-wrap mb-4" aria-labelledby="score-heading">
                <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                    <span class="profile-score-svg position-relative" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 64 64" fill="none">
                            <path d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z" fill="#27D0B0"/>
                        </svg>
                    </span>
                    <div class="profile-content">
                        <h4 id="score-heading" class="mb-0">Projects</h4>
                        <p class="mb-0 text-muted">Track and manage your portfolio projects</p>
                    </div>
                </div>

                <div class="existing-projects mb-3" aria-label="Saved projects">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 id="projects-heading" class="mb-0">Your Projects</h5>
                        <small class="text-muted">Drag to reorder</small>
                    </div>

                    <ul id="project-items" class="list-group bg-light p-2 rounded" role="list" aria-live="polite">
                        @forelse($projects as $proj)
                            <li class="list-group-item d-flex align-items-center mb-2"
                                draggable="true"
                                data-id="{{ $proj->id }}"
                                data-start="{{ $proj->start_date?->format('Y-m-d') }}"
                                data-end="{{ $proj->end_date?->format('Y-m-d') }}">
                                <span class="drag-handle me-3 text-muted" aria-hidden="true">
                                    <i class="fa-solid fa-grip-vertical"></i>
                                </span>
                                <div class="flex-grow-1">
                                    <strong class="proj-title">{{ $proj->title }} @if($proj->role) — {{ $proj->role }} @endif</strong><br>
                                    <small class="proj-sub text-muted">
                                        {{ $proj->start_date?->format('M Y') }}
                                        @if ($proj->end_date)
                                            — {{ $proj->end_date?->format('M Y') }}
                                        @else
                                            — Present
                                        @endif
                                        @if($proj->status)
                                            <span class="badge bg-light text-dark ms-2">{{ $proj->status }}</span>
                                        @endif
                                    </small>
                                </div>
                                <div class="item-actions ms-2 position-relative">
                                    <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for {{ $proj->title }}">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                                        <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="{{ $proj->id }}">
                                            <i class="fa-solid fa-pen me-2"></i> Edit
                                        </a>
                                        <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="{{ $proj->id }}">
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
                            </li>
                        @empty
                            <li class="list-group-item text-muted">You have not added any project yet.</li>
                        @endforelse
                    </ul>
                    <small class="text-muted">Use the three-dot menu for quick actions.</small>
                </div>

                <div class="label-wrap d-flex justify-content-between align-items-center gap-3 border-top pt-3">
                    <label class="input-label mb-0" for="sortByDateCheckbox">Sort by Date</label>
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
            <div class="common-wrapper" role="region" aria-labelledby="manage-project-title">
                <h2 id="manage-project-title" class="common-title mb-4">Manage Project</h2>

                <form id="project-form" method="post" class="mb-4" novalidate>
                    @csrf
                    <input type="hidden" id="project-id" name="project_id" value="">
                    <input type="hidden" id="user_id" name="user_id" value="{{ auth()->id() }}">

                    <div class="row g-3">



                        <div class="col-12 col-md-8">
                            <div class="input-item">
                                <label class="input-label" for="title">Project Title <span class="input-require">*</span></label>
                                <input id="title" class="form-control" type="text" name="title" placeholder="E.g., Inventory Management Dashboard" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="input-item">
                                <label class="input-label" for="role">Your Role / Position</label>
                                <input id="role" class="form-control" type="text" name="role" placeholder="E.g., Lead Developer / UX Designer">
                            </div>
                        </div>



                        <div class="col-12 col-md-6">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="input-label" for="start_date">Start Date</label>
                                    <input id="start_date" class="form-control" type="date" name="start_date">
                                </div>
                                <div class="col-6">
                                    <label class="input-label" for="end_date">End Date</label>
                                    <input id="end_date" class="form-control" type="date" name="end_date">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="input-item">
                                <label class="input-label" for="status">Status <span class="input-require">*</span></label>
                                <select id="status" name="status" class="form-select" required>
                                    <option value="planned">Planned</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed" selected>Completed</option>
                                    <option value="on_hold">On Hold</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="input-item">
                                <label class="input-label" for="link">Project URL (optional)</label>
                                <input id="link" class="form-control" type="url" name="link" placeholder="https://example.com">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="input-item">
                                <label class="input-label" for="cover_image">Cover Image Path (optional)</label>
                                <input id="cover_image" class="form-control" type="text" name="cover_image" placeholder="/storage/projects/cover.jpg">
                                <small class="text-muted">Provide a stored path or URL. File uploads are not handled here.</small>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="input-item">
                                <label class="input-label" for="technologies">Technologies / Tools Used</label>
                                <input id="technologies" class="form-control" type="text" name="technologies" placeholder="React, Node.js, MySQL — comma separated">
                                <small class="text-muted">Will be stored as JSON.</small>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="input-item">
                                <label class="input-label" for="description">Short Project Description</label>
                                <textarea id="description" class="form-control" name="description" rows="4" placeholder="Brief summary of the project, your responsibilities and the goal."></textarea>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 d-flex align-items-end">
                            <div class="label-wrap d-flex justify-content-between align-items-center gap-3 w-100 border-top pt-3">
                                <label class="input-label mb-0" for="is_public">Visible on CV</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" id="is_public" type="checkbox" name="is_public" checked>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="{{ route('customer.dashboard') }}">
                                <i class="fa-solid fa-arrow-left me-1"></i> Back to dashboard
                            </a>
                            <button type="submit" id="saveProjectBtn" class="btn btn-primary">
                                <i class="fa-solid fa-save me-1"></i> Save Project
                            </button>
                        </div>
                    </div>
                </form>

                <div id="projectMessage" class="mt-3" role="status" aria-live="polite"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('frontend.customer.dashboard.projects.script')
@endpush
