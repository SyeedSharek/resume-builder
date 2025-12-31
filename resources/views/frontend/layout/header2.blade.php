@php
    $current_page = basename(request()->path());
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ## CHARACTER ENCODING & VIEWPORT ## -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ## SEO META TAGS ## -->
    <meta name="description"
        content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI - Create professional resumes in minutes with AI assistance. Explore job opportunities and enhance your skills with our integrated learning management system.">
    <meta name="keywords"
        content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI">
    <meta name="author" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI Team">
    <meta name="robots" content="index, follow">

    <!-- ## THEME & MOBILE OPTIMIZATION ## -->
    <meta name="theme-color" content="#4285f4">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- ## CANONICAL URL ## -->
    <link rel="canonical" href="https://example.com" />

    <!-- ## OPEN GRAPH META TAGS ## -->
    <meta property="og:title" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI" />
    <meta property="og:description"
        content="Create stunning CVs in minutes with AI assistance and streamline your hiring process with intelligent automation." />
    <meta property="og:image" content="assets/images/og-image.png" />
    <meta property="og:image:alt" content="Talent-Hub Platform Preview" />
    <meta property="og:url" content="https://example.com" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Talent-Hub" />
    <meta property="og:locale" content="en_US" />

    <!-- ## TWITTER CARD META TAGS ## -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI">
    <meta name="twitter:description"
        content="Create stunning CVs in minutes with AI assistance and streamline your hiring process.">
    <meta name="twitter:image" content="assets/images/twitter-card.png">
    <meta name="twitter:creator" content="@wrapppernetwork">

    <!-- ## STRUCTURED DATA (JSON-LD) ## -->


    <!-- ## PAGE TITLE ## -->
    <title>@yield('title', 'talent-Hub - AI Resume Builder, Job Marketplace & LMS')</title>

    <!-- ## FAVICON & APPLE TOUCH ICONS ## -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/images/android-chrome-512x512.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo.svg') }}">
    <link rel="manifest" href="assets/site.webmanifest">

    <!-- ## PRECONNECT FOR PERFORMANCE ## -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- ## GOOGLE FONTS ## -->


    <!-- ## FONT AWESOME 6 ICONS ## -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- ## BOOTSTRAP 5.3+ CSS ## -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- ## CUSTOM STYLES ## -->
    <link rel="stylesheet" href="{{asset('css/animation.css')}}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@yield('styles')
@stack('styles')
</head>

<body>
    <!-- =========================
    NAVIGATION HEADER SECTION
    ========================== -->

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
            <div class="container-fluid px-4">
                <!-- Logo -->
                <a class="navbar-brand d-flex align-items-center" href="{{url('/')}}">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Talent Hub" style="max-height: 40px;" class="me-2">
                    <span class="fw-bold text-primary d-none d-md-inline">Talent Hub</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="d-none d-lg-flex flex-grow-1 justify-content-center">
                    @include('frontend.layout.sidebar')
                </div>

                <!-- Right Side Actions -->
                <div class="d-flex align-items-center gap-3">

                    <div class="common-btn mr-3 d-none d-sm-flex">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#upgradeModal">
                            <i class="fa-regular fa-circle-up"></i>
                            Upgrade</a>
                    </div>
                    <div class="shopping-card position-relative">
                        <button class="action-btn shopping-bag position-relative" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                            <i class="fa-regular fa-bell"></i>
                            <span class="cart-badge">8</span>
                        </button>
                    </div>
                    @auth
                    <div class="dropdown login-profile">
                        <a class="btn btn-link dropdown-toggle d-flex align-items-center p-0" href="#" role="button"
                           id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ asset('img/proflie/p-01.png') }}" alt="{{ auth()->user()->name }}" class="profile-img me-2">
                            <span><i class="fa-solid fa-angle-down"></i></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('customer.dashboard') }}">
                                    <i class="fa fa-tachometer-alt me-2"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ url('/settings') }}">
                                    <i class="fa fa-cog me-2"></i> Settings
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fa fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @else
                    <div class="login-profile">
                        <a href="{{ route('login') }}" class="btn btn-link p-0">
                            <img src="{{ asset('img/proflie/p-01.png') }}" alt="Login" class="profile-img">
                        </a>
                    </div>
                    @endauth
                    <!-- Mobile Menu Toggle -->
                    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#mobileNavOffcanvas" aria-controls="mobileNavOffcanvas">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Mobile Navigation Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNavOffcanvas" aria-labelledby="mobileNavOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="mobileNavOffcanvasLabel">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Talent Hub" style="max-height: 30px;" class="me-2">
                <span class="fw-bold text-primary">Talent Hub</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            @include('frontend.layout.sidebar')

            <div class="p-3 border-top mt-3">
                <a href="#" class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#upgradeModal">
                    <i class="fa-regular fa-circle-up me-2"></i>Upgrade to Pro
                </a>
            </div>
        </div>
    </div>

    <!-- ============================================= -->
    <!--                MODAL Notification                -->
    <!-- ============================================= -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <!-- Offcanvas Header -->
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">
                <i class="fas fa-bell me-2 text-primary"></i> Notifications
            </h5>
            <button type="button" class="modal-top-close-btn btn-close" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>

        <!-- Offcanvas Body -->
        <div class="offcanvas-body p-0">
            <!-- Notification List -->
            <div class="list-group list-group-flush">

                <!-- Section Header: New -->
                <div class="list-group-item bg-light py-2 px-3">
                    <h6 class="mb-0 text-muted small text-uppercase">New For You</h6>
                </div>

                <!-- Notification Item 1 (AI Suggestion - Unread) -->
                <a href="#" class="list-group-item list-group-item-action notification-item unread">
                    <div class="d-flex w-100 align-items-center">
                        <div class="icon-circle bg-primary">
                            <i class="fas fa-wand-magic-sparkles text-white"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <p class="mb-0"><strong>AI Suggestions Ready!</strong> We've found 3 ways to improve your CV
                                summary.</p>
                            <small class="text-muted">Just now</small>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                </a>

                <!-- Notification Item 2 (CV Generated - Unread) -->
                <a href="#" class="list-group-item list-group-item-action notification-item unread">
                    <div class="d-flex w-100 align-items-center">
                        <div class="icon-circle bg-success">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <p class="mb-0"><strong>Your CV is ready!</strong> The 'Lead UX Designer' CV has been
                                successfully generated.</p>
                            <small class="text-muted">2 minutes ago</small>
                        </div>
                        <div class="unread-dot"></div>
                    </div>
                </a>

                <!-- Section Header: Earlier -->
                <div class="list-group-item bg-light py-2 px-3">
                    <h6 class="mb-0 text-muted small text-uppercase">Earlier</h6>
                </div>

                <!-- Notification Item 3 (Section Completed - Read) -->
                <a href="#" class="list-group-item list-group-item-action notification-item">
                    <div class="d-flex w-100 align-items-center">
                        <div class="icon-circle bg-info">
                            <i class="fas fa-clipboard-check text-white"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <p class="mb-0">You have successfully added your <strong>Education</strong> section.</p>
                            <small class="text-muted">3 hours ago</small>
                        </div>
                    </div>
                </a>

                <!-- Notification Item 4 (Pro Tip - Read) -->
                <a href="#" class="list-group-item list-group-item-action notification-item">
                    <div class="d-flex w-100 align-items-center">
                        <div class="icon-circle bg-warning">
                            <i class="fas fa-star text-white"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <p class="mb-0"><strong>Pro Tip:</strong> Use action verbs to make your experience stand
                                out.</p>
                            <small class="text-muted">Yesterday</small>
                        </div>
                    </div>
                </a>

                <!-- Notification Item 5 (New Template - Read) -->
                <a href="#" class="list-group-item list-group-item-action notification-item">
                    <div class="d-flex w-100 align-items-center">
                        <div class="icon-circle" style="background-color: #6f42c1;">
                            <!-- Custom Purple Color -->
                            <i class="fas fa-palette text-white"></i>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <p class="mb-0">New CV template <strong>'Modernist'</strong> has been added to the
                                collection.</p>
                            <small class="text-muted">2 days ago</small>
                        </div>
                    </div>
                </a>

            </div>

            <!-- Empty State (যখন কোনো নোটিফিকেশন থাকবে না) -->
            <!-- <div class="text-center p-5">
            <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">All Caught Up!</h5>
            <p class="text-muted small">You have no new notifications.</p>
        </div> -->

        </div>

        <!-- Offcanvas Footer -->
        <div class="offcanvas-footer text-center p-3 border-top">
            <a href="#" class="text-decoration-none">View All Notifications</a>
        </div>
    </div>

    <!-- ============================================= -->
    <!--                MODAL Update                -->
    <!-- ============================================= -->
    <!-- Upgrade to Pro Modal -->
    <div class="modal fade" id="upgradeModal" tabindex="-1" aria-labelledby="upgradeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content overflow-hidden">
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <!-- Image Column -->
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="modal-showcase-image">
                                <img src="{{ asset('img/why-choose/uu.png') }}" alt="AI Robot enhancing a resume">
                            </div>
                        </div>

                        <!-- Content Column -->
                        <div class="col-lg-6">
                            <div class="modal-content-panel">
                                <button type="button" class="modal-top-close-btn btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>

                                <!-- Header -->
                                <div class="d-flex gap-2 align-items-center mb-3">
                                    <h2 class="fw-bold mb-0" id="upgradeModalLabel">Upgrade to Pro</h2>
                                    <span class="text-muted small">$ (US)</span>
                                </div>
                                <p class="text-muted mb-4">To create more Resumes, please upgrade to a Pro plan.</p>

                                <!-- Features List -->
                                <ul class="list-unstyled package-benefits-list mb-4">
                                    <li><i class="fas fa-check-circle me-2"></i> Unlimited AI Writer Use</li>
                                    <li><i class="fas fa-check-circle me-2"></i> Unlimited Resumes & Cover Letters</li>
                                    <li><i class="fas fa-check-circle me-2"></i> Unlimited Keyword Targeting</li>
                                    <li><i class="fas fa-check-circle me-2"></i> 1 Free Monthly Resume Review</li>
                                    <li><i class="fas fa-check-circle me-2"></i> All other features</li>
                                </ul>

                                <!-- Plan Selection -->
                                <div class="subscription-choices">
                                    <div class="form-check plan-select-option">
                                        <input class="form-check-input" type="radio" name="modal_plan_new"
                                            id="modal_monthly_new" checked>
                                        <label class="form-check-label" for="modal_monthly_new">
                                            <span class="option-title">Monthly</span>
                                            <span class="option-price">$29.00/mo</span>
                                        </label>
                                    </div>
                                    <div class="form-check plan-select-option">
                                        <input class="form-check-input" type="radio" name="modal_plan_new"
                                            id="modal_quarterly_new">
                                        <label class="form-check-label" for="modal_quarterly_new">
                                            <span class="option-title">Quarterly</span>
                                            <span class="option-price">$29.00/mo</span>
                                        </label>
                                    </div>
                                    <div class="form-check plan-select-option">
                                        <input class="form-check-input" type="radio" name="modal_plan_new"
                                            id="modal_lifetime_new">
                                        <label class="form-check-label" for="modal_lifetime_new">
                                            <span class="option-title">Lifetime</span>
                                            <span class="option-price">$29.00/one</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <div class="d-grid mt-4">
                                    <button class="btn btn-primary btn-lg confirm-upgrade-btn">Continue to
                                        Payment</button>
                                </div>

                                <!-- Footer Text -->
                                <p class="text-center text-muted small mt-3">
                                    Recruiter or career coach? <a href="#">Check out Enterprise</a>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================
    END NAVIGATION HEADER
    ========================== -->
    <script>
    const hangarBtn = document.querySelector('.hangar-menu');
    const offcanvasEl = document.getElementById('offcanvasOne');

    // Offcanvas খোলা হলে Active হবে
    offcanvasEl.addEventListener('show.bs.offcanvas', () => {
        hangarBtn.classList.add('active');
    });

    // Offcanvas বন্ধ হলে Active মুছে যাবে
    offcanvasEl.addEventListener('hide.bs.offcanvas', () => {
        hangarBtn.classList.remove('active');
    });
    </script>
    <!-- ## MAIN CONTENT AREA ## -->
