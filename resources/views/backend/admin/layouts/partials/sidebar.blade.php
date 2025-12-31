<nav class="sidebar bg-dark text-white" id="sidebar">
    <div class="sidebar-header p-3 border-bottom border-secondary">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <div class="bg-primary rounded-circle p-2 me-3">
                    <i class="bi bi-person-workspace text-white"></i>
                </div>
                <div>
                    <h5 class="mb-0 text-white">ResumeAI</h5>
                    <small class="text-white">SaaS Admin</small>
                </div>
            </div>
            <button class="btn btn-sm btn-outline-light d-md-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="sidebar-content p-3" style="height: calc(100vh - 140px); overflow-y: auto;">
        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">Dashboard</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.dashboard') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-speedometer2 me-3"></i>
                        <span>Overview</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.analytics') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.analytics*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-graph-up me-3"></i>
                        <span>Analytics & Reports</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">User Management</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.users.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.users*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-people me-3"></i>
                        <span>All Users</span>
                        <span class="badge bg-secondary float-end">{{ \App\Models\User::count() }}</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.roles.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.roles*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-shield-check me-3"></i>
                        <span>Roles & Permissions</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">Subscription Management</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.plans.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.plans*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-box me-3"></i>
                        <span>Plans & Packages</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.subscriptions.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.subscriptions*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-arrow-repeat me-3"></i>
                        <span>Active Subscriptions</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.pricing.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.pricing*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-currency-dollar me-3"></i>
                        <span>Pricing Management</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">Resume Management</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.resumes.template.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.resumes.template*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-box me-3"></i>
                        <span>Templates</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">Website</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.landing-page-content.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.landing-page-content*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-house me-3"></i>
                        <span>Landing Page Content</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.about-content.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.about-content*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-file-text me-3"></i>
                        <span>About Page Content</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.templates-page-content.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.templates-page-content*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-grid me-3"></i>
                        <span>Templates Page Content</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.testimonials.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.testimonials*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-chat-quote me-3"></i>
                        <span>Testimonials</span>
                    </a>
                </li>
            </ul>
        </div>


        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">AI Tools & Configuration</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.ai-tools.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.ai-tools*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-robot me-3"></i>
                        <span>AI Tools Management</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.api-keys.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.api-keys*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-key me-3"></i>
                        <span>API Keys & Integrations</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.ai-quotas.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.ai-quotas*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-speedometer me-3"></i>
                        <span>AI Usage Quotas</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">Financial Management</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.revenue.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.revenue*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-graph-up-arrow me-3"></i>
                        <span>Revenue & Commissions</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.payouts.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.payouts*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-cash-stack me-3"></i>
                        <span>Payout Requests</span>
                        @php
                            $pendingPayouts = \App\Models\Payout::where('status', 'pending')->count();
                        @endphp
                        @if ($pendingPayouts > 0)
                            <span class="badge bg-warning float-end">{{ $pendingPayouts }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.invoices.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.invoices*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-receipt me-3"></i>
                        <span>Invoices & Billing</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.refunds.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.refunds*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-arrow-counterclockwise me-3"></i>
                        <span>Refund Requests</span>
                    </a>
                </li>
            </ul>
        </div>




        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">Settings</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.general-information.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.general-information*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-info-circle me-3"></i>
                        <span>General</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.branding-media.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.branding-media*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-palette me-3"></i>
                        <span>Branding</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.contact-information.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.contact-information*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-telephone me-3"></i>
                        <span>Contact</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.seo-analytics.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.seo-analytics*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-bar-chart-line me-3"></i>
                        <span>SEO</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.email-smtp-notifications.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.email-smtp-notifications*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-envelope me-3"></i>
                        <span>Email</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.payment-gateway-settings.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.payment-gateway-settings*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-credit-card me-3"></i>
                        <span>Payments</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.user-authentication-settings.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.user-authentication-settings*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-person-gear me-3"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.security-privacy.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.security-privacy*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-shield-lock me-3"></i>
                        <span>Security</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.localization-regional-settings.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.localization-regional-settings*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-globe me-3"></i>
                        <span>Localization</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.settings.performance-caching.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.settings.performance-caching*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-speedometer me-3"></i>
                        <span>Performance</span>
                    </a>
                </li>
            </ul>
        </div>


        <div class="mb-4">
            <h6 class="text-uppercase text-white small fw-bold mb-3">System Health</h6>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.system-health.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.system-health*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-heart-pulse me-3"></i>
                        <span>System Health</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.activity-logs.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.activity-logs*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-list-ul me-3"></i>
                        <span>Activity Logs</span>
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.support.index') }}"
                        class="nav-link text-white rounded {{ request()->routeIs('admin.support*') ? 'bg-primary' : 'hover-bg-dark' }}">
                        <i class="bi bi-headset me-3"></i>
                        <span>Support Center</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="sidebar-footer p-3 border-top border-secondary">
        <div class="d-flex align-items-center">
            <div class="me-3">
                <img src="{{ auth()->user()->profile_photo_url ?? asset('assets/images/avatar/default-avatar.webp') }}"
                    alt="Admin" class="rounded-circle" width="40" height="40">
            </div>
            <div>
                <div class="text-white">{{ auth()->user()->name }}</div>
                <small class="text-white">SaaS Administrator</small>
            </div>
        </div>
    </div>
</nav>

<style>
    .hover-bg-dark:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    .nav-link {
        padding: 0.5rem 1rem;
        transition: all 0.15s ease;
    }

    .sidebar {
    width: 280px;
    min-width: 280px;
    max-width: 280px;
    min-height: 100vh;
        transition: all 0.3s ease;
    }

    @media (max-width: 767.98px) {
        .sidebar {
            position: fixed;
            left: -280px;
            z-index: 1030;
        }

        .sidebar.show {
            left: 0;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.2);
        }
    }
    @media (max-width: 576px){
    .btn{
    width: auto;
    }
</style>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('show');
    }
</script>
