<nav id="sidebarMenu" class="sidebar bg-white border-end collapse d-md-block shadow-sm" aria-label="Main navigation">
    <div class="p-3">
        <!-- Brand -->
        <a class="d-flex align-items-center mb-4 text-decoration-none" href="{{ url('recruiter') }}" aria-label="Brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="logo" width="32" height="32" class="me-2">
            <span class="fs-6 fw-bold text-primary">Recruiter Panel</span>
        </a>

        <!-- Sidebar navigation -->
        <ul class="nav nav-pills flex-column" role="menu">
            <!-- Dashboard -->
            <li class="nav-item mb-2">
                <a href="{{ url('recruiter') }}" class="nav-link {{ request()->is('recruiter') ? 'active' : '' }}" role="menuitem">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <hr class="my-3">

            <!-- Job Management -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-briefcase me-1"></i> Job Management
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/jobs') }}" class="nav-link {{ request()->is('recruiter/jobs*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase me-2"></i> Job Listings
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/applications') }}" class="nav-link {{ request()->is('recruiter/applications*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-person me-2"></i> Applications
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ url('recruiter/interviews') }}" class="nav-link {{ request()->is('recruiter/interviews*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event me-2"></i> Interviews
                </a>
            </li>

            <!-- Candidate Management -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-people me-1"></i> Candidates
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/candidates') }}" class="nav-link {{ request()->is('recruiter/candidates*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill me-2"></i> All Candidates
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/shortlist') }}" class="nav-link {{ request()->is('recruiter/shortlist*') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i> Shortlisted
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ url('recruiter/offers') }}" class="nav-link {{ request()->is('recruiter/offers*') ? 'active' : '' }}">
                    <i class="bi bi-hand-thumbs-up me-2"></i> Job Offers
                </a>
            </li>

            <!-- Company Management -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-building me-1"></i> Company
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/company') }}" class="nav-link {{ request()->is('recruiter/company*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> Company Profile
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/reviews') }}" class="nav-link {{ request()->is('recruiter/reviews*') ? 'active' : '' }}">
                    <i class="bi bi-star me-2"></i> Reviews
                </a>
            </li>


            <!-- Analytics & Reports -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-graph-up-arrow me-1"></i> Analytics
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/analytics') }}" class="nav-link {{ request()->is('recruiter/analytics*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart me-2"></i> Recruitment Analytics
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('recruiter/reports') }}" class="nav-link {{ request()->is('recruiter/reports*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
                </a>
            </li>
        </ul>
    </div>
</nav>
