@php
    $current_page = basename(request()->path());
@endphp

<!-- Main Navigation Header: Sticky navigation bar with responsive design -->
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" style="position: sticky; top: 0; z-index: 1020;">
        <div class="container">
            <!-- Brand Logo: Links to homepage -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Site Logo" class="img-fluid"
                    style="max-height: 40px;">
            </a>

            <!-- Mobile Menu Toggle: Hamburger button for mobile navigation -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Collapsible Navigation Content -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Main Navigation Menu: Primary site navigation links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ $current_page == '' ? 'active fw-bold' : '' }}"
                            href="{{ route('frontend.index') }}">{{ auto_lang('navigation.home') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $current_page == 'all-templates' ? 'active fw-bold' : '' }}"
                            href="{{ route('all_templates') }}">{{ auto_lang('navigation.templates') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $current_page == 'about-us' ? 'active fw-bold' : '' }}"
                            href="{{ route('about_us') }}">{{ auto_lang('navigation.about') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $current_page == 'pricing' ? 'active fw-bold' : '' }}"
                            href="{{ url('/pricing') }}">{{ auto_lang('navigation.pricing') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $current_page == 'contact-us' ? 'active fw-bold' : '' }}"
                            href="{{ route('contact_us') }}">{{ auto_lang('navigation.contact') }}</a>
                    </li>
                </ul>


                <!-- User Profile / Auth Dropdown -->
                <div class="dropdown">
                    @auth
                        <!-- Profile avatar as dropdown toggle -->
                        <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#"
                            id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ Auth::user()->avatar_url ?? asset('img/proflie/p-01.png') }}" alt="Profile"
                                class="rounded-circle" width="40" height="40">
                        </a>

                        <!-- Dropdown menu -->
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}"
                                    href="{{ route('customer.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('customer.resumes.*') ? 'active' : '' }}"
                                    href="{{ route('customer.resumes.index') }}">
                                    Resumes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('customer.cover-letters.*') ? 'active' : '' }}"
                                    href="{{ route('customer.cover-letters.index') }}">
                                    Cover Letters
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('customer.resignation-letters.*') ? 'active' : '' }}"
                                    href="{{ route('customer.resignation-letters.index') }}">
                                    Resignation Letters
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('customer.jobs.*') ? 'active' : '' }}"
                                    href="{{ route('customer.jobs.index') }}">
                                    Job Search
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a href="#" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>


                        </ul>
                    @else
                        <!-- If not authenticated, show login button -->
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endauth
                </div>


            </div>
        </div>
    </nav>
</header>
