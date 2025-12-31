<nav id="sidebarMenu" class="sidebar bg-white border-end collapse d-md-block shadow-sm" aria-label="Main navigation">
    <div class="p-3">
        <!-- Brand -->
        <a class="d-flex align-items-center mb-4 text-decoration-none" href="{{ url('instructor') }}" aria-label="Brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="logo" width="32" height="32" class="me-2">
            <span class="fs-6 fw-bold text-primary">Instructor Panel</span>
        </a>

        <!-- Sidebar navigation -->
        <ul class="nav nav-pills flex-column" role="menu">
            <!-- Dashboard -->
            <li class="nav-item mb-2">
                <a href="{{ url('instructor') }}" class="nav-link {{ request()->is('instructor') ? 'active' : '' }}"
                    role="menuitem">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <hr class="my-3">

            <!-- Profile & Brand Management -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-person-badge me-1"></i> Profile & Brand
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.profile.index') }}"
                    class="nav-link {{ request()->is('instructor/profile*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle me-2"></i> My Profile
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ route('instructor.testimonials.index') }}"
                    class="nav-link {{ request()->is('instructor/testimonials*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-quote me-2"></i> Testimonials
                </a>
            </li>

            <!-- Course Management -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-book me-1"></i> Course Management
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.courses.index') }}"
                    class="nav-link {{ request()->is('instructor/courses*') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark me-2"></i> My Courses
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.chapters.index') }}"
                    class="nav-link {{ request()->is('instructor/chapters*') ? 'active' : '' }}">
                    <i class="bi bi-collection me-2"></i> Chapters
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ route('instructor.lessons.index') }}"
                    class="nav-link {{ request()->is('instructor/lessons*') ? 'active' : '' }}">
                    <i class="bi bi-play-circle me-2"></i> Lessons
                </a>
            </li>

            <!-- Assessment & Content -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-clipboard-check me-1"></i> Assessment
                </h6>
            </li>


            <li class="nav-item">
                <a href="{{ route('instructor.assignments.index') }}" class="nav-link {{ request()->is('instructor/assignments*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text me-2"></i> Assignments
                </a>
            </li>




            <li class="nav-item mb-3">
                <a href="{{ route('instructor.certificates.index') }}"
                    class="nav-link {{ request()->routeIs('instructor.certificates.*') && !request()->routeIs('instructor.certificates_assign.*') ? 'active' : '' }}">
                    <i
                        class="bi {{ request()->routeIs('instructor.certificates.*') && !request()->routeIs('instructor.certificates_assign.*') ? 'bi-award-fill' : 'bi-award' }} me-2"></i>
                    Certificates
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="{{ route('instructor.certificates_assign.index') }}"
                    class="nav-link {{ request()->routeIs('instructor.certificates_assign.*') ? 'active' : '' }}">
                    <i
                        class="bi {{ request()->routeIs('instructor.certificates_assign.*') ? 'bi-award-fill' : 'bi-award' }} me-2"></i>
                    Assign Certificates
                </a>
            </li>



            <!-- Student Management -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-people me-1"></i> Students
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.students.index') }}"
                    class="nav-link {{ request()->is('instructor/students*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard me-2"></i> Enrolled Students
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.progress.index') }}"
                    class="nav-link {{ request()->is('instructor/progress*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up me-2"></i> Progress Tracking
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="{{ route('instructor.qna.index') }}"
                    class="nav-link {{ request()->is('instructor/qna*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots me-2"></i> Q&A Forum
                </a>
            </li>

            <!-- Analytics & Finance -->
            <li class="nav-item mb-1">
                <h6 class="sidebar-heading text-muted text-uppercase fw-bold px-3 mb-2">
                    <i class="bi bi-graph-up-arrow me-1"></i> Analytics & Finance
                </h6>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.analytics.index') }}"
                    class="nav-link {{ request()->is('instructor/analytics*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart me-2"></i> Analytics
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.earnings.index') }}"
                    class="nav-link {{ request()->is('instructor/earnings*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin me-2"></i> Earnings
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('instructor.payouts.index') }}"
                    class="nav-link {{ request()->is('instructor/payouts*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card me-2"></i> Payouts
                </a>
            </li>
        </ul>
    </div>
</nav>
