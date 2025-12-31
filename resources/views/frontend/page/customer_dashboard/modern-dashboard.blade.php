@include('frontend.layout.header2')

<main>
    <!-- ========================================
     MODERN CUSTOMER DASHBOARD
     Professional dashboard with statistics, charts, and productivity tools
========================================= -->

    <!-- Dashboard Header -->
    <section class="dashboard-header bg-gradient-primary py-4 mt-5">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="dashboard-welcome mt-3">
                        <h1 class="mb-2 ml-3">
                            <span style="color: #0097E1; font-size: inherit;">Welcome back,</span>
                            <span
                                style="color: #021B5B; font-size: inherit;">{{ $profile->first_name ?? $user->name }}!</span>
                            👋
                        </h1>

                        <p class="text-white-50 mb-0">
                            Here's what's happening with your career journey today.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="dashboard-actions mr-3">
                        <button class="btn btn-light btn-lg me-2" data-bs-toggle="modal"
                            data-bs-target="#createResumeModal">
                            <i class="fas fa-plus me-2"></i>Create Resume
                        </button>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-light dropdown-toggle" type="button"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i>{{ $user->name }}
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}"><i
                                            class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Cards -->
    <section class="dashboard-stats py-4">
        <div class="container-fluid">
            <div class="row g-4">
                <!-- Resumes Count -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="stat-card bg-white rounded-3 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stat-content">
                                <h3 class="stat-number text-primary mb-1">{{ $stats['resumes'] }}</h3>
                                <p class="stat-label text-muted mb-0">Total Resumes</p>
                            </div>
                            <div class="stat-icon">
                                <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-file-alt text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                        <div class="stat-progress mt-3">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-primary"
                                    style="width: {{ min($stats['resumes'] * 20, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Experience Count -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="stat-card bg-white rounded-3 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stat-content">
                                <h3 class="stat-number text-success mb-1">{{ $stats['experiences'] }}</h3>
                                <p class="stat-label text-muted mb-0">Work Experiences</p>
                            </div>
                            <div class="stat-icon">
                                <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-briefcase text-success fs-4"></i>
                                </div>
                            </div>
                        </div>
                        <div class="stat-progress mt-3">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-success"
                                    style="width: {{ min($stats['experiences'] * 25, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Projects Count -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="stat-card bg-white rounded-3 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stat-content">
                                <h3 class="stat-number text-warning mb-1">{{ $stats['projects'] }}</h3>
                                <p class="stat-label text-muted mb-0">Projects</p>
                            </div>
                            <div class="stat-icon">
                                <div class="icon-wrapper bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-project-diagram text-warning fs-4"></i>
                                </div>
                            </div>
                        </div>
                        <div class="stat-progress mt-3">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-warning"
                                    style="width: {{ min($stats['projects'] * 30, 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Completion -->
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="stat-card bg-white rounded-3 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="stat-content">
                                <h3 class="stat-number text-info mb-1">{{ $profileCompletion }}%</h3>
                                <p class="stat-label text-muted mb-0">Profile Complete</p>
                            </div>
                            <div class="stat-icon">
                                <div class="icon-wrapper bg-info bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-user-check text-info fs-4"></i>
                                </div>
                            </div>
                        </div>
                        <div class="stat-progress mt-3">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-info" style="width: {{ $profileCompletion }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Dashboard Content -->
    <section class="dashboard-content py-4">
        <div class="container-fluid">
            <div class="row g-4">

                <!-- Left Column -->
                <div class="col-xl-8">

                    <!-- Recent Activity Chart -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-line text-primary me-2"></i>
                                    Activity Overview
                                </h5>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown">
                                        Last 30 Days
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Last 7 Days</a></li>
                                        <li><a class="dropdown-item" href="#">Last 30 Days</a></li>
                                        <li><a class="dropdown-item" href="#">Last 90 Days</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="activityChart" height="100"></canvas>
                        </div>
                    </div>

                    <!-- Recent Resumes -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-file-alt text-primary me-2"></i>
                                    Recent Resumes
                                </h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createResumeModal">
                                    <i class="fas fa-plus me-1"></i>Create New
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @forelse($recentResumes as $resume)
                            <div class="resume-item d-flex align-items-center p-3 border-bottom">
                                <div class="resume-icon me-3">
                                    <div class="icon-wrapper bg-primary bg-opacity-10 rounded p-2">
                                        <i class="fas fa-file-alt text-primary"></i>
                                    </div>
                                </div>
                                <div class="resume-info flex-grow-1">
                                    <h6 class="mb-1">
                                        <a href="{{ route('customer.resume.edit', $resume->id) }}"
                                            class="text-decoration-none text-dark">
                                            {{ $resume->title }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Updated {{ $resume->updated_at->diffForHumans() }}
                                    </small>
                                </div>
                                <div class="resume-actions">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item"
                                                    href="{{ route('customer.resume.edit', $resume->id) }}"><i
                                                        class="fas fa-edit me-2"></i>Edit</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('customer.resume.download', $resume->id) }}"><i
                                                        class="fas fa-download me-2"></i>Download</a></li>
                                            <li><a class="dropdown-item"
                                                    href="{{ route('customer.resume.preview', $resume->id) }}"
                                                    target="_blank"><i class="fas fa-eye me-2"></i>Preview</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item text-danger" href="#"
                                                    onclick="deleteResume({{ $resume->id }})"><i
                                                        class="fas fa-trash me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5">
                                <i class="fas fa-file-alt text-muted fs-1 mb-3"></i>
                                <h6 class="text-muted">No resumes yet</h6>
                                <p class="text-muted small">Create your first resume to get started</p>
                                <button class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createResumeModal">
                                    <i class="fas fa-plus me-2"></i>Create Resume
                                </button>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-xl-4">

                    <!-- Todo List -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-tasks text-success me-2"></i>
                                    Todo List
                                </h5>
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                    data-bs-target="#todoModal">
                                    <i class="fas fa-plus me-1"></i>Add
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0" style="max-height: 300px; overflow-y: auto;">
                            <div id="todoList">
                                @forelse($recentTodos as $todo)
                                <div class="todo-item d-flex align-items-center p-3 border-bottom"
                                    data-todo-id="{{ $todo->id }}">
                                    <div class="form-check me-3">
                                        <input class="form-check-input todo-checkbox" type="checkbox"
                                            {{ $todo->is_completed ? 'checked' : '' }}>
                                    </div>
                                    <div class="todo-content flex-grow-1">
                                        <h6
                                            class="mb-1 {{ $todo->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $todo->title }}
                                        </h6>
                                        @if($todo->due_date)
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            Due {{ $todo->due_date->format('M d') }}
                                        </small>
                                        @endif
                                    </div>
                                    <div class="todo-priority">
                                        <span
                                            class="badge bg-{{ $todo->priority === 'high' ? 'danger' : ($todo->priority === 'medium' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($todo->priority) }}
                                        </span>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-tasks text-muted fs-3 mb-2"></i>
                                    <p class="text-muted small mb-0">No tasks yet. Add your first todo!</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Mini Calendar -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar text-info me-2"></i>
                                    Calendar
                                </h5>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#eventModal">
                                    <i class="fas fa-plus me-1"></i>Event
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="miniCalendar"></div>

                            <!-- Upcoming Events -->
                            <div class="upcoming-events mt-3">
                                <h6 class="text-muted mb-2">Upcoming Events</h6>
                                @forelse($upcomingEvents as $event)
                                <div class="event-item d-flex align-items-center mb-2 p-2 bg-light rounded">
                                    <div class="event-color me-2"
                                        style="width: 4px; height: 30px; background: {{ $event->color }}; border-radius: 2px;">
                                    </div>
                                    <div class="event-info flex-grow-1">
                                        <h6 class="mb-0 small">{{ $event->title }}</h6>
                                        <small class="text-muted">{{ $event->start_date->format('M d, g:i A') }}</small>
                                    </div>
                                </div>
                                @empty
                                <p class="text-muted small mb-0">No upcoming events</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Todo Modal -->
    <div class="modal fade" id="todoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="todoForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Priority</label>
                                    <select class="form-select" name="priority" required>
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Due Date</label>
                                    <input type="date" class="form-control" name="due_date">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Add Todo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Event Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="eventForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="datetime-local" class="form-control" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="datetime-local" class="form-control" name="end_date">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Type</label>
                                    <select class="form-select" name="type" required>
                                        <option value="reminder">Reminder</option>
                                        <option value="interview">Interview</option>
                                        <option value="deadline">Deadline</option>
                                        <option value="meeting">Meeting</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Color</label>
                                    <input type="color" class="form-control form-control-color" name="color"
                                        value="#3788d8">
                                </div>
                            </div>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="all_day" id="allDay">
                            <label class="form-check-label" for="allDay">All Day Event</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Add Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Resume Modal -->
    <div class="modal fade" id="createResumeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Resume</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="createResumeForm" action="{{ route('customer.resumes.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Resume Title</label>
                                    <input type="text" class="form-control" name="title" required
                                        placeholder="e.g. Software Developer Resume">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Template</label>
                                    <select class="form-select" name="template_id" required>
                                        <option value="">Choose Template</option>
                                        <option value="1">Modern Professional</option>
                                        <option value="2">Classic Elegant</option>
                                        <option value="3">Creative Bold</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="first_name" required
                                        value="{{ $profile->first_name ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" required
                                        value="{{ $profile->last_name ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required
                                        value="{{ $user->email }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone"
                                        value="{{ $profile->phone ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Resume</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</main>

@include('frontend.layout.footer')

@push('styles')
<style>
/* Dashboard Styles */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    position: relative;
    overflow: hidden;
}

.bg-gradient-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
    opacity: 0.3;
}

.dashboard-header .container-fluid {
    position: relative;
    z-index: 1;
}

.stat-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-number {
    font-size: 2.2rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.icon-wrapper {
    width: 65px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.icon-wrapper::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.3s ease;
    opacity: 0.1;
}

.stat-card:hover .icon-wrapper::before {
    transform: translate(-50%, -50%) scale(1.2);
}

.card {
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.todo-item {
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.todo-item:hover {
    background-color: #f8f9fa;
    border-left-color: #667eea;
    transform: translateX(5px);
}

.todo-checkbox {
    transform: scale(1.2);
}

.event-item {
    transition: all 0.2s ease;
    border-radius: 8px;
    position: relative;
    overflow: hidden;
}

.event-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: var(--event-color, #667eea);
}

.event-item:hover {
    background-color: #e9ecef !important;
    transform: translateX(3px);
}

.event-color {
    border-radius: 3px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

#miniCalendar {
    font-size: 0.875rem;
}

.fc-event {
    border-radius: 6px;
    border: none;
    padding: 2px 6px;
    font-size: 0.75rem;
    font-weight: 500;
}

.resume-item {
    transition: all 0.2s ease;
    border-radius: 8px;
    position: relative;
}

.resume-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #667eea;
    transform: scaleY(0);
    transition: transform 0.2s ease;
}

.resume-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.resume-item:hover::before {
    transform: scaleY(1);
}

.resume-info a:hover {
    color: #667eea !important;
    transition: color 0.2s ease;
}

/* Chart Container */
#activityChart {
    max-height: 300px;
}

/* Progress bars */
.progress {
    height: 6px;
    border-radius: 10px;
    background-color: rgba(0, 0, 0, 0.05);
}

.progress-bar {
    border-radius: 10px;
    position: relative;
    overflow: hidden;
}

.progress-bar::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    background: linear-gradient(45deg, transparent 25%, rgba(255, 255, 255, 0.2) 25%, rgba(255, 255, 255, 0.2) 50%, transparent 50%, transparent 75%, rgba(255, 255, 255, 0.2) 75%);
    background-size: 20px 20px;
    animation: progress-animation 1s linear infinite;
}

@keyframes progress-animation {
    0% {
        background-position: 0 0;
    }

    100% {
        background-position: 20px 0;
    }
}

/* Modal improvements */
.modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    padding: 1.5rem;
}

.modal-body {
    padding: 1.5rem;
}

.form-control,
.form-select {
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
}

.form-control:focus,
.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
}

/* Button improvements */
.btn {
    border-radius: 8px;
    font-weight: 500;
    padding: 0.5rem 1.2rem;
    transition: all 0.2s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8, #6a4190);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dashboard-actions {
        text-align: center;
        margin-top: 1rem;
    }

    .stat-number {
        font-size: 1.8rem;
    }

    .icon-wrapper {
        width: 55px;
        height: 55px;
    }

    .dashboard-header h1 {
        font-size: 1.5rem;
    }

    .card-body {
        padding: 1rem;
    }
}

@media (max-width: 576px) {
    .stat-number {
        font-size: 1.5rem;
    }

    .icon-wrapper {
        width: 45px;
        height: 45px;
    }

    .dashboard-header {
        padding: 2rem 0;
    }
}
</style>
@endpush

@push('scripts')
<!-- FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Activity Chart
    const ctx = document.getElementById('activityChart').getContext('2d');
    const chartData = @json($resumeChartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(item => new Date(item.date).toLocaleDateString()),
            datasets: [{
                label: 'Resumes Created',
                data: chartData.map(item => item.count),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Mini Calendar
    const calendarEl = document.getElementById('miniCalendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 300,
        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: ''
        },
        events: '/customer/calendar/events',
        eventClick: function(info) {
            alert('Event: ' + info.event.title);
        }
    });
    calendar.render();

    // Todo Form Submission
    document.getElementById('todoForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('/customer/todos', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
    });

    // Event Form Submission
    document.getElementById('eventForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('/customer/events', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
    });

    // Todo Checkbox Toggle
    document.querySelectorAll('.todo-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const todoId = this.closest('.todo-item').dataset.todoId;

            fetch(`/customer/todos/${todoId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        });
    });
});

// Delete Resume Function
function deleteResume(resumeId) {
    if (confirm('Are you sure you want to delete this resume? This action cannot be undone.')) {
        fetch(`/customer/resume/${resumeId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error deleting resume. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting resume. Please try again.');
            });
    }
}
</script>
@endpush
