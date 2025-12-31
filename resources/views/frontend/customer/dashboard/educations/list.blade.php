@extends('frontend.customer.dashboard.layouts.app')
@section('content')
    <div class="row g-4">
        <aside class="col-12 col-md-4 col-lg-3" aria-labelledby="education-heading">
            <section class="profile-wrap mb-4" aria-labelledby="score-heading">
                <div class="profile-score d-flex gap-3 align-items-center pb-3 mb-3 border-bottom">
                    <span class="profile-score-svg position-relative" aria-hidden="true">
                        <!-- small svg -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 64 64" fill="none"><path d="M17.816 5.79992C17.2358 4.72807 15.8916 4.32319 14.8623 4.97591C8.648 8.9165 3.96056 14.8945 1.62875 21.921C-0.935503 29.6478 -0.458242 38.0616 2.96335 45.4489C6.38494 52.8362 12.4936 58.6417 20.0454 61.6831C27.5972 64.7245 36.0243 64.7732 43.6108 61.8193C51.1972 58.8653 57.3725 53.1309 60.8793 45.7836C64.386 38.4363 64.9605 30.0286 62.4857 22.2726C60.0109 14.5166 54.673 7.9955 47.5588 4.03711C41.0896 0.437551 33.5939 -0.796699 26.3511 0.502485C25.1514 0.717681 24.435 1.92492 24.7323 3.10693L24.9414 3.93816C25.2387 5.12018 26.4374 5.82772 27.6399 5.62887C33.5781 4.64689 39.699 5.69571 44.996 8.64305C50.9384 11.9494 55.3971 17.3964 57.4642 23.8749C59.5314 30.3533 59.0515 37.3761 56.1224 43.5132C53.1933 49.6503 48.0351 54.4402 41.6983 56.9076C35.3614 59.375 28.3224 59.3343 22.0145 56.7938C15.7066 54.2534 10.6042 49.4042 7.74615 43.2337C4.88815 37.0631 4.4895 30.0353 6.63138 23.5811C8.54067 17.8279 12.3407 12.9161 17.3794 9.62402C18.3997 8.95735 18.8044 7.62551 18.2241 6.55367L17.816 5.79992Z" fill="#27D0B0"/></svg>
                    </span>
                    <div class="profile-content">
                        <h4 id="score-heading" class="mb-0">Profile</h4>
                        <p class="mb-0 text-muted">Manage your academic records</p>
                    </div>
                </div>

                <div class="existing-educations mb-3" aria-label="Saved educations">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Your Education</h5>
                        <small class="text-muted">Drag to reorder</small>
                    </div>

                    <ul id="education-items" class="list-group bg-light p-2 rounded" role="list" aria-live="polite">
                        @forelse($educations as $edu)
                            <li class="list-group-item d-flex align-items-center mb-2" draggable="true" data-id="{{ $edu->id }}" data-start="{{ $edu->start_date?->format('Y-m-d') }}" data-end="{{ $edu->end_date?->format('Y-m-d') }}">
                                <span class="drag-handle me-3 text-muted" aria-hidden="true"><i class="fa-solid fa-grip-vertical"></i></span>
                                <div class="flex-grow-1">
                                    <strong class="edu-title">{{ $edu->degree }} — {{ $edu->institution_name }}</strong><br>
                                    <small class="edu-sub text-muted">{{ $edu->field_of_study }} — {{ $edu->start_date?->format('M Y') }} @if($edu->is_current) — Present @else — {{ $edu->end_date?->format('M Y') }} @endif</small>
                                </div>
                                <div class="item-actions ms-2 position-relative">
                                    <button class="btn btn-link p-0 item-menu-toggle" aria-label="Options for {{ $edu->institution_name }}"><i class="fa-solid fa-ellipsis"></i></button>
                                    <div class="item-menu bg-white border p-2 position-absolute end-0 d-none" style="min-width:180px; z-index:50;" role="menu" aria-hidden="true">
                                        <a href="#" class="d-block edit-item small py-1" role="menuitem" data-id="{{ $edu->id }}"><i class="fa-solid fa-pen me-2"></i> Edit</a>
                                        <a href="#" class="d-block delete-item small py-1 text-danger" role="menuitem" data-id="{{ $edu->id }}"><i class="fa-solid fa-trash me-2"></i> Delete</a>
                                        <a href="#" class="d-block move-up small py-1" role="menuitem"><i class="fa-solid fa-arrow-up me-2"></i> Move up</a>
                                        <a href="#" class="d-block move-down small py-1" role="menuitem"><i class="fa-solid fa-arrow-down me-2"></i> Move down</a>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">You have not added any education yet.</li>
                        @endforelse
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
            <div class="common-wrapper" role="region" aria-labelledby="manage-edu-title">
                <h2 id="manage-edu-title" class="common-title mb-4">Manage Education</h2>

                <form id="education-form" method="post" class="mb-4" novalidate>
                    @csrf
                    <input type="hidden" id="education-id" name="education_id" value="">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="input-item">
                                <label class="input-label" for="institution">Institution <span class="input-require">*</span></label>
                                <input id="institution" class="form-control" type="text" name="institution" placeholder="e.g., University of Example" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="input-item">
                                <label class="input-label" for="degree">Degree <span class="input-require">*</span></label>
                                <input id="degree" class="form-control" type="text" name="degree" placeholder="e.g., Bachelor of Science" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="input-item">
                                <label class="input-label" for="field_of_study">Field of Study</label>
                                <input id="field_of_study" class="form-control" type="text" name="field_of_study" placeholder="e.g., Computer Science">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="input-label" for="start_date">Start Date <span class="input-require">*</span></label>
                            <input id="start_date" class="form-control" type="date" name="start_date" required>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="input-label" for="end_date">End Date</label>
                            <input id="end_date" class="form-control" type="date" name="end_date">
                        </div>

                        <div class="col-12">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="is_current" name="is_current" value="1">
                                <label class="form-check-label" for="is_current">I currently study here</label>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="input-item">
                                <label class="input-label" for="grade">GPA / Grade</label>
                                <input id="grade" class="form-control" type="number" step="0.01" name="grade" placeholder="e.g., 3.75">
                            </div>
                        </div>

                        <div class="col-6 col-md-8">
                            <div class="input-item">
                                <label class="input-label" for="location">Location</label>
                                <input id="location" class="form-control" type="text" name="location" placeholder="City, Country">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="input-item">
                                <label class="input-label" for="description">Description</label>
                                <textarea id="description" class="form-control" name="description" rows="4" placeholder="Details about coursework, honors, activities"></textarea>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a class="btn btn-outline-secondary" href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-arrow-left me-1"></i> Back to dashboard</a>
                            <button type="submit" id="saveEducationBtn" class="btn btn-primary"><i class="fa-solid fa-save me-1"></i> Save Education</button>
                        </div>
                    </div>
                </form>

                <div id="educationMessage" class="mt-3" role="status" aria-live="polite"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('frontend.customer.dashboard.educations.script')
@endpush