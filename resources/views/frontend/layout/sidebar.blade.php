<ul class="nav nav-pills d-none d-sm-flex flex-nowrap">
    
    {{-- Dashboard (standalone) --}}
    <li class="nav-item me-2">
        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" 
           href="{{ route('customer.dashboard') }}">
            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
        </a>
    </li>
    {{-- Group 1: Documents --}}
    <li class="nav-item dropdown me-2">
        <a class="nav-link dropdown-toggle {{ request()->routeIs('customer.resumes.*') || request()->routeIs('customer.resume.*') || request()->routeIs('customer.cover-letters.*') || request()->routeIs('customer.resignation-letters.*') ? 'active' : '' }}" 
           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-file-alt me-1"></i> Documents
        </a>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.resumes.*') || request()->routeIs('customer.resume.*') ? 'active' : '' }}" 
                   href="{{ route('customer.resumes.index') }}">Resumes</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.cover-letters.*') ? 'active' : '' }}" 
                   href="{{ route('customer.cover-letters.index') }}">Cover Letters</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.resignation-letters.*') ? 'active' : '' }}" 
                   href="{{ route('customer.resignation-letters.index') }}">Resignation Letters</a>
            </li>
        </ul>
    </li>

    {{-- Group 2: Job Search --}}
    <li class="nav-item dropdown me-2">
        <a class="nav-link dropdown-toggle {{ request()->routeIs('customer.jobs.*') || request()->routeIs('customer.applications.*') ? 'active' : '' }}" 
           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-briefcase me-1"></i> Job Search
        </a>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.jobs.*') ? 'active' : '' }}" 
                   href="{{ route('customer.jobs.index') }}">Job Search</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.applications.*') ? 'active' : '' }}" 
                   href="{{ route('customer.applications.index') }}">My Applications</a>
            </li>
        </ul>
    </li>

    {{-- Group 3: Learning --}}
    <li class="nav-item dropdown me-2">
        <a class="nav-link dropdown-toggle {{ request()->routeIs('customer.courses.*') || request()->routeIs('customer.enrollments.*') || request()->routeIs('customer.certificates.*') ? 'active' : '' }}" 
           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-graduation-cap me-1"></i> Learning
        </a>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.courses.*') ? 'active' : '' }}" 
                   href="{{ route('customer.courses.index') }}">Explore Courses</a>
            </li>
            {{-- my courses  --}}
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.my-courses.*') ? 'active' : '' }}" 
                   href="{{ route('customer.learning.my.courses') }}">My Courses</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.enrollments.*') ? 'active' : '' }}" 
                   href="{{ route('customer.enrollments.index') }}">My Enrollments</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.certificates.*') ? 'active' : '' }}" 
                   href="{{ route('customer.certificates.index') }}">Certificates</a>
            </li>
        </ul>
    </li>

    {{-- Group 4: Account --}}
    <li class="nav-item dropdown me-2">
        <a class="nav-link dropdown-toggle {{ request()->routeIs('customer.orders.*') || request()->routeIs('customer.subscriptions.*') || request()->routeIs('customer.analytics.*') || request()->routeIs('customer.profile.*') || request()->routeIs('customer.settings') ? 'active' : '' }}" 
           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user-circle me-1"></i> Account
        </a>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}" 
                   href="{{ route('customer.orders.index') }}">Orders</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.subscriptions.*') ? 'active' : '' }}" 
                   href="{{ route('customer.subscriptions.index') }}">Subscriptions</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.analytics.*') ? 'active' : '' }}" 
                   href="{{ route('customer.analytics.index') }}">Analytics</a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}" 
                   href="{{ route('customer.profile.index') }}">Profile</a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('customer.settings') ? 'active' : '' }}" 
                   href="{{ route('customer.settings.index') }}">Settings</a>
            </li>
        </ul>
    </li>

</ul>

{{-- Mobile-friendly version --}}
<div class="dropdown d-sm-none mb-3">
    <button class="btn btn-primary dropdown-toggle w-100" type="button" id="mobileMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-bars me-2"></i> Menu
    </button>
    <ul class="dropdown-menu w-100" aria-labelledby="mobileMenuDropdown">
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" 
               href="{{ route('customer.dashboard') }}">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>
        <li><h6 class="dropdown-header">Documents</h6></li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.resumes.*') || request()->routeIs('customer.resume.*') ? 'active' : '' }}" 
               href="{{ route('customer.resumes.index') }}">
                <i class="fas fa-file-alt me-2"></i> Resumes
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.cover-letters.*') ? 'active' : '' }}" 
               href="{{ route('customer.cover-letters.index') }}">
                <i class="fas fa-file-signature me-2"></i> Cover Letters
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.resignation-letters.*') ? 'active' : '' }}" 
               href="{{ route('customer.resignation-letters.index') }}">
                <i class="fas fa-envelope-open-text me-2"></i> Resignation Letters
            </a>
        </li>
        
        <li><h6 class="dropdown-header">Job Search</h6></li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.jobs.*') ? 'active' : '' }}" 
               href="{{ route('customer.jobs.index') }}">
                <i class="fas fa-search me-2"></i> Job Search
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.applications.*') ? 'active' : '' }}" 
               href="{{ route('customer.applications.index') }}">
                <i class="fas fa-clipboard-list me-2"></i> My Applications
            </a>
        </li>
        
        <li><h6 class="dropdown-header">Learning</h6></li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.courses.*') ? 'active' : '' }}" 
               href="{{ route('customer.courses.index') }}">
                <i class="fas fa-book me-2"></i> Courses
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.enrollments.*') ? 'active' : '' }}" 
               href="{{ route('customer.enrollments.index') }}">
                <i class="fas fa-tasks me-2"></i> My Enrollments
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.certificates.*') ? 'active' : '' }}" 
               href="{{ route('customer.certificates.index') }}">
                <i class="fas fa-certificate me-2"></i> Certificates
            </a>
        </li>
        
        <li><h6 class="dropdown-header">Account</h6></li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}" 
               href="{{ route('customer.orders.index') }}">
                <i class="fas fa-shopping-cart me-2"></i> Orders
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.subscriptions.*') ? 'active' : '' }}" 
               href="{{ route('customer.subscriptions.index') }}">
                <i class="fas fa-credit-card me-2"></i> Subscriptions
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.analytics.*') ? 'active' : '' }}" 
               href="{{ route('customer.analytics.index') }}">
                <i class="fas fa-chart-line me-2"></i> Analytics
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}" 
               href="{{ route('customer.profile.index') }}">
                <i class="fas fa-user me-2"></i> Profile
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ request()->routeIs('customer.settings') ? 'active' : '' }}" 
               href="{{ route('customer.settings.index') }}">
                <i class="fas fa-cog me-2"></i> Settings
            </a>
        </li>
    </ul>
</div>