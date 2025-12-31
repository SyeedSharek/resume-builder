<nav class="navbar navbar-expand-lg navbar-light bg-white" style="position: sticky; top: 0; z-index: 1020;">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="{{ __('navbar.Site Logo') }}" style="max-height: 40px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="{{ __('navbar.Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse nav-menu-bar" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        {{ __('navbar.Home') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('all_templates') }}">
                        {{ __('navbar.All Templates') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about_us') }}">
                        {{ __('navbar.About Us') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/pricing') }}">
                        {{ __('navbar.Pricing') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact_us') }}">
                        {{ __('navbar.Contact Us') }}
                    </a>
                </li>
            </ul>
            <div class="d-flex justify-content-center gap-3">
                <div class="shopping-card position-relative">
                    <button class="action-btn shopping-bag position-relative" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions"
                        aria-controls="offcanvasWithBothOptions">
                        <i class="fa-regular fa-bell"></i>
                        <span class="cart-badge">0</span>
                    </button>
                </div>
                <div class="theme-btn-2">
                    <a href="{{ route('login') }}">
                        {{ __('navbar.Log In') }}
                    </a>
                </div>
                <div class="theme-btn">
                    <a href="{{ route('register') }}">
                        {{ __('navbar.Register') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
