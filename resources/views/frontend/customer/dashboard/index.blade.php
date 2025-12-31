@extends('frontend.layout.app')
@section('title', 'Dashboard')

@section('content')
    <main class="dashboard-main">
        <div class="container-fluid px-4">
            <!-- Dashboard Header -->
            <section class="dashboard-header py-4">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="welcome-section">
                            <h1 class="welcome-title">
                                Welcome back, {{ $profile->first_name ?? $user->name }}!
                            </h1>
                            <p class="welcome-subtitle">
                                <i class="bi bi-calendar-check me-2"></i>
                                {{ now()->format('l, F j, Y') }} • Here's your career progress today
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="header-actions">
                            <button class="btn btn-primary btn-action" data-bs-toggle="modal"
                                data-bs-target="#createResumeModal">
                                <i class="bi bi-plus-circle me-2"></i>Create Resume
                            </button>
                            <div class="dropdown d-inline-block ms-2">
                                <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-2"></i>{{ $user->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('customer.profile.index') }}"><i
                                                class="bi bi-person me-2"></i>Profile</a></li>
                                    <li><a class="dropdown-item" href="{{ route('customer.settings.index') }}"><i
                                                class="bi bi-gear me-2"></i>Settings</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i
                                                class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Statistics Cards -->
            <section class="stats-section mb-4">
                <div class="row g-4">
                    <!-- Resumes Count -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="stat-content">
                                <div class="stat-icon bg-primary">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number">{{ $stats['resumes'] ?? 0 }}</h3>
                                    <p class="stat-label">Total Resumes</p>
                                    <div class="stat-trend">
                                        <i class="bi bi-arrow-up text-success"></i>
                                        <span class="text-success">+12%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-progress">
                                <div class="progress-bar" style="width: {{ min(($stats['resumes'] ?? 0) * 20, 100) }}%">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Applications Count -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                            <div class="stat-content">
                                <div class="stat-icon bg-success">
                                    <i class="bi bi-briefcase"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number">{{ $stats['applications'] ?? 0 }}</h3>
                                    <p class="stat-label">Applications</p>
                                    <div class="stat-trend">
                                        <i class="bi bi-arrow-up text-success"></i>
                                        <span class="text-success">+8%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-progress">
                                <div class="progress-bar bg-success"
                                    style="width: {{ min(($stats['applications'] ?? 0) * 15, 100) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Courses Count -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                            <div class="stat-content">
                                <div class="stat-icon bg-warning">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number">{{ $stats['courses'] ?? 0 }}</h3>
                                    <p class="stat-label">Courses</p>
                                    <div class="stat-trend">
                                        <i class="bi bi-arrow-up text-success"></i>
                                        <span class="text-success">+5%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-progress">
                                <div class="progress-bar bg-warning"
                                    style="width: {{ min(($stats['courses'] ?? 0) * 25, 100) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Completion -->
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                            <div class="stat-content">
                                <div class="stat-icon bg-info">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <div class="stat-info">
                                    <h3 class="stat-number">{{ $profileCompletion ?? 75 }}%</h3>
                                    <p class="stat-label">Profile Complete</p>
                                    <div class="stat-trend">
                                        <i class="bi bi-arrow-up text-success"></i>
                                        <span class="text-success">+3%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-progress">
                                <div class="progress-bar bg-info" style="width: {{ $profileCompletion ?? 75 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main Dashboard Content -->
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-xl-8">
                    <!-- Quick Actions -->
                    <div class="quick-actions-section mb-4" data-aos="fade-up">
                        <h5 class="section-title">
                            <i class="bi bi-lightning me-2"></i>Quick Actions
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <div class="quick-action-card" data-bs-toggle="modal"
                                    data-bs-target="#createResumeModal">
                                    <div class="action-icon bg-primary">
                                        <i class="bi bi-file-earmark-plus"></i>
                                    </div>
                                    <span>Create Resume</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="quick-action-card"
                                    onclick="window.location.href='{{ route('customer.jobs.index') }}'">
                                    <div class="action-icon bg-success">
                                        <i class="bi bi-search"></i>
                                    </div>
                                    <span>Find Jobs</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="quick-action-card"
                                    onclick="window.location.href='{{ route('customer.courses.index') }}'">
                                    <div class="action-icon bg-warning">
                                        <i class="bi bi-mortarboard"></i>
                                    </div>
                                    <span>Browse Courses</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="quick-action-card"
                                    onclick="window.location.href='{{ route('customer.profile.index') }}'">
                                    <div class="action-icon bg-info">
                                        <i class="bi bi-person-gear"></i>
                                    </div>
                                    <span>Update Profile</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Chart -->
                    <div class="dashboard-card mb-4" data-aos="fade-up">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title">
                                    <i class="bi bi-graph-up me-2"></i>Activity Overview
                                </h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-calendar3 me-1"></i>Last 30 Days
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="#" data-period="7">Last 7 Days</a></li>
                                        <li><a class="dropdown-item" href="#" data-period="30">Last 30 Days</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#" data-period="90">Last 90 Days</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="activityChart" height="80"></canvas>
                        </div>
                    </div>

                    <!-- Recent Resumes -->
                    <div class="dashboard-card" data-aos="fade-up">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title">
                                    <i class="bi bi-file-earmark-text me-2"></i>Recent Resumes
                                </h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createResumeModal">
                                    <i class="bi bi-plus-circle me-1"></i>Create New
                                </button>
                            </div>
                        </div>


                        <div class="card-body p-0">
                            @forelse($recentResumes ?? [] as $resume)
                                <div class="resume-item">
                                    <div class="resume-icon">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <div class="resume-info">
                                        <h6 class="resume-title">
                                            <a href="{{ route('customer.resumes.edit', $resume->id) }}">
                                                {{ $resume->title }}
                                            </a>
                                        </h6>
                                        <div class="resume-meta">
                                            <span class="meta-item">
                                                <i class="bi bi-clock me-1"></i>
                                                Updated {{ $resume->updated_at->diffForHumans() }}
                                            </span>
                                            <span class="meta-item">
                                                <i class="bi bi-eye me-1"></i>
                                                {{ $resume->view_count ?? 0 }} views
                                            </span>
                                        </div>
                                    </div>

                                    <div class="resume-actions">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('customer.resumes.edit', $resume->id, false) }}">
                                                        <i class="bi bi-pencil me-2"></i>Edit
                                                    </a>

                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('customer.resume.download', $resume->id), false }}">
                                                        <i class="bi bi-download me-2"></i>Download
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('customer.resume.preview', $resume->id), false }}">
                                                        <i class="bi bi-eye me-2"></i>Preview
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="event.preventDefault(); event.stopPropagation(); deleteResume({{ $resume->id }})">
                                                        <i class="bi bi-trash me-2"></i>Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>




                                </div>
                            @empty
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-file-earmark-plus"></i>
                                    </div>
                                    <h6>No resumes yet</h6>
                                    <p>Create your first resume to get started with your career journey</p>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createResumeModal">
                                        <i class="bi bi-plus-circle me-2"></i>Create Resume
                                    </button>
                                </div>
                            @endforelse
                        </div>


                    </div>

                </div>

                <!-- Right Column -->
                <div class="col-xl-4">
                    <!-- Recent Activity -->
                    <div class="dashboard-card mb-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="bi bi-activity me-2"></i>Recent Activity
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="activity-list">
                                @forelse($recentActivity ?? [] as $activity)
                                    <div class="activity-item">
                                        <div class="activity-icon bg-{{ $activity['type'] }}">
                                            <i class="bi bi-{{ $activity['icon'] }}"></i>
                                        </div>
                                        <div class="activity-content">
                                            <p class="activity-text">{{ $activity['text'] }}</p>
                                            <span class="activity-time">{{ $activity['time'] }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="activity-item">
                                        <div class="activity-icon bg-primary">
                                            <i class="bi bi-file-earmark-plus"></i>
                                        </div>
                                        <div class="activity-content">
                                            <p class="activity-text">Welcome to your dashboard!</p>
                                            <span class="activity-time">Just now</span>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Progress Tracker -->
                    <div class="dashboard-card mb-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="bi bi-target me-2"></i>Career Goals
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="progress-item mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="progress-label">Profile Completion</span>
                                    <span class="progress-value">{{ $profileCompletion ?? 75 }}%</span>
                                </div>
                                <div class="progress progress-custom">
                                    <div class="progress-bar bg-primary" style="width: {{ $profileCompletion ?? 75 }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="progress-item mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="progress-label">Job Applications</span>
                                    <span
                                        class="progress-value">{{ $stats['applications'] }}/{{ $stats['applications'] + 2 }}</span>
                                </div>
                                <div class="progress progress-custom">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ min(($stats['applications'] / max($stats['applications'] + 2, 1)) * 100, 100) }}%">
                                    </div>
                                </div>
                            </div>
                            <div class="progress-item">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="progress-label">Experience Added</span>
                                    <span class="progress-value">{{ $stats['experiences'] }}/5</span>
                                </div>
                                <div class="progress progress-custom">
                                    <div class="progress-bar bg-warning"
                                        style="width: {{ min(($stats['experiences'] / 5) * 100, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Events -->
                    <div class="dashboard-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title">
                                    <i class="bi bi-calendar-event me-2"></i>Upcoming Events
                                </h5>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#eventModal">
                                    <i class="bi bi-plus-circle me-1"></i>Add
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="events-list">
                                @forelse($upcomingEvents ?? [] as $event)
                                    <div class="event-item">
                                        <div class="event-date">
                                            <span class="day">{{ $event->start_date->format('d') }}</span>
                                            <span class="month">{{ $event->start_date->format('M') }}</span>
                                        </div>
                                        <div class="event-info">
                                            <h6 class="event-title">{{ $event->title }}</h6>
                                            <p class="event-time">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $event->start_date->format('g:i A') }}
                                            </p>
                                        </div>
                                        <div class="event-type">
                                            <span
                                                class="badge bg-{{ $event->type === 'interview' ? 'success' : ($event->type === 'deadline' ? 'danger' : 'primary') }}">
                                                {{ ucfirst($event->type) }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="empty-state-small">
                                        <i class="bi bi-calendar-plus"></i>
                                        <p>No upcoming events</p>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#eventModal">
                                            Add Event
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Event Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-calendar-plus me-2"></i>Add New Event
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="eventForm" action="{{ route('customer.events.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Event Title</label>
                            <input type="text" class="form-control" name="title" required
                                placeholder="e.g. Interview with TechCorp">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Event details..."></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Start Date & Time</label>
                                    <input type="datetime-local" class="form-control" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">End Date & Time</label>
                                    <input type="datetime-local" class="form-control" name="end_date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Event Type</label>
                                    <select class="form-select" name="type" required>
                                        <option value="interview">Interview</option>
                                        <option value="deadline">Application Deadline</option>
                                        <option value="meeting">Meeting</option>
                                        <option value="reminder">Reminder</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Priority</label>
                                    <select class="form-select" name="priority">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">
                            <i class="bi bi-plus-circle me-2"></i>Add Event
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('components.customer.create-resume-modal')
@endsection



@push('styles')
    <link href="{{ asset('assets/css/custom/customer.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/custom/dashboard/index.css') }}">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/custom/customer.js') }}"></script>
    <script src="{{ asset('assets/js/custom/dashboard/index.js') }}"></script>
@endpush

<script>
    document.addEventListener('click', function(e) {
        let link = e.target.closest('.dropdown-item');
        if (link) {
            e.preventDefault(); // default stop
            console.log('Dropdown item clicked:', link.href);
            window.location.href = link.href; // manually redirect
        }
    })
</script>
