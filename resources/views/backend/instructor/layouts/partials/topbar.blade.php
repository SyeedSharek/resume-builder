<header class="bg-white shadow-sm border-bottom">
    <nav class="navbar navbar-expand-lg navbar-light px-4 py-3">
        <div class="d-flex align-items-center flex-grow-1">
            <!-- Mobile Menu Toggle -->
            <button class="btn btn-link d-md-none me-3 p-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu">
                <i class="bi bi-list fs-4"></i>
            </button>

            <!-- Page Title -->
            <div class="d-flex align-items-center me-auto">
                <h5 class="mb-0 text-dark fw-semibold">@yield('page-title', 'Dashboard')</h5>
            </div>

            <!-- Right Side Navigation -->
            <div class="d-flex align-items-center gap-3">
                <!-- Quick Stats -->
                <div class="d-none d-lg-flex align-items-center gap-3 me-3">
                    <div class="text-center">
                        <div class="fw-bold text-primary">
                            {{ \App\Models\Course::where('instructor_id', auth()->id())->count() }}</div>
                        <small class="text-muted">Courses</small>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold text-success">
                            {{ \App\Models\CourseEnrollment::whereHas('course', function ($q) {$q->where('instructor_id', auth()->id());})->distinct('user_id')->count() }}
                        </div>
                        <small class="text-muted">Students</small>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-link position-relative p-2" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell fs-5 text-muted"></i>
                        @php
                            $notifCount = \App\Models\DiscussionForum::whereHas('course', function ($q) {
                                $q->where('instructor_id', auth()->id());
                            })
                                ->whereNull('parent_id')
                                ->where('is_resolved', false)
                                ->count();
                        @endphp
                        @if ($notifCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger small">{{ $notifCount }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow" style="width: 300px;">
                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Notifications</span>
                            <small class="text-muted">{{ $notifCount }} new</small>
                        </div>
                        <div class="dropdown-divider"></div>
                        @if ($notifCount > 0)
                            <a href="{{ route('instructor.qna.index') }}" class="dropdown-item py-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle p-2 me-3">
                                        <i class="bi bi-chat-dots text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">New Questions</div>
                                        <small class="text-muted">{{ $notifCount }} unresolved discussions</small>
                                    </div>
                                </div>
                            </a>
                        @else
                            <div class="dropdown-item-text text-center py-3 text-muted">
                                <i class="bi bi-check-circle fs-4 d-block mb-2"></i>
                                All caught up!
                            </div>
                        @endif
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('instructor.qna.index') }}" class="dropdown-item text-center small">View
                            All</a>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="dropdown">
                    <button class="btn btn-link d-flex align-items-center p-0" type="button" data-bs-toggle="dropdown">

                        <div class="rounded-circle d-flex align-items-center justify-content-center overflow-hidden"
                            style="width: 40px; height: 40px;">
                            @if (auth()->user()->profile &&
                                    auth()->user()->profile->profile_photo &&
                                    file_exists(public_path(auth()->user()->profile->profile_photo)))
                                <img src="{{ asset(auth()->user()->profile->profile_photo) }}" alt="Profile Photo"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <span
                                    class="text-white fw-semibold bg-primary w-100 h-100 d-flex align-items-center justify-content-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>


                        <div class="ms-2 d-none d-md-block text-start">
                            <div class="fw-medium text-dark">{{ auth()->user()->name }}</div>
                            <small class="text-muted">Instructor</small>
                        </div>
                        <i class="bi bi-chevron-down ms-2 text-muted"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow">
                        <div class="dropdown-header">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('instructor.profile.index') }}">
                            <i class="bi bi-person me-2"></i>My Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('instructor.analytics.index') }}">
                            <i class="bi bi-bar-chart me-2"></i>Analytics
                        </a>
                        <a class="dropdown-item" href="{{ route('instructor.earnings.index') }}">
                            <i class="bi bi-cash-coin me-2"></i>Earnings
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
