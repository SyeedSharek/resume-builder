<header class="topbar">
    <div class="topbar-content">
        <!-- Left Section -->
        <div class="topbar-left">
            <button class="sidebar-toggle-btn d-md-none" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="breadcrumb-wrapper d-none d-md-flex">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @if(isset($breadcrumbs))
                            @foreach($breadcrumbs as $breadcrumb)
                                @if($loop->last)
                                    <li class="breadcrumb-item active">{{ $breadcrumb['title'] }}</li>
                                @else
                                    <li class="breadcrumb-item">
                                        <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <li class="breadcrumb-item active">@yield('page-title', 'Dashboard')</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Center Section -->
        <div class="topbar-center">
            <div class="search-wrapper">
                <form class="search-form" method="GET" action="{{ route('admin.search') }}">
                    <div class="search-input-group">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}" 
                               class="search-input" 
                               placeholder="Search users, resumes, jobs, courses..."
                               autocomplete="off">
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Section -->
        <div class="topbar-right">
       

            <!-- Notifications -->
            <div class="notification-dropdown dropdown">
                <button class="notification-btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell"></i>
                    @php
                        $notificationCount = 3; // Placeholder
                    @endphp
                    @if($notificationCount > 0)
                        <span class="notification-badge">{{ $notificationCount > 99 ? '99+' : $notificationCount }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-menu">
                    <div class="notification-header">
                        <h6>Notifications</h6>
                        <button class="btn btn-sm btn-link">Mark all as read</button>
                    </div>
                    <div class="notification-list">
                        <div class="notification-item unread">
                            <div class="notification-icon">
                                <i class="bi bi-person-plus"></i>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title">New user registered</div>
                                <div class="notification-text">John Doe has created a new account</div>
                                <div class="notification-time">2 minutes ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="message-dropdown dropdown">
                <button class="message-btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-chat-dots"></i>
                    @php
                        $unreadMessages = 2; // Placeholder
                    @endphp
                    @if($unreadMessages > 0)
                        <span class="message-badge">{{ $unreadMessages > 99 ? '99+' : $unreadMessages }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end message-menu">
                    <div class="message-header">
                        <h6>Messages</h6>
                        <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-link">View all</a>
                    </div>
                    <div class="message-list">
                        <div class="message-item unread">
                            <div class="message-avatar">
                                <img src="{{ asset('assets/images/avatar/default-avatar.webp') }}" alt="User">
                            </div>
                            <div class="message-content">
                                <div class="message-sender">Jane Smith</div>
                                <div class="message-text">Need help with resume template...</div>
                                <div class="message-time">5 minutes ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Profile -->
            <div class="user-dropdown dropdown">
                <button class="user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar">
                        <img src="{{ auth()->user()->profile_photo_url ?? asset('assets/images/avatar/default-avatar.webp') }}" alt="{{ auth()->user()->name }}">
                    </div>
                    <div class="user-info d-none d-md-block">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <i class="bi bi-chevron-down user-chevron"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end user-menu">
                    <div class="user-menu-header">
                        <div class="user-menu-avatar">
                            <img src="{{ auth()->user()->profile_photo_url ?? asset('assets/images/avatar/default-avatar.webp') }}" alt="{{ auth()->user()->name }}">
                        </div>
                        <div class="user-menu-info">
                            <div class="user-menu-name">{{ auth()->user()->name }}</div>
                            <div class="user-menu-email">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="user-menu-divider"></div>
                    <a class="dropdown-item" href="{{ route('admin.profile.show') }}">
                        <i class="bi bi-person"></i>
                        My Profile
                    </a>
                  
                    <div class="user-menu-divider"></div>
                    <a class="dropdown-item" href="{{ url('/') }}" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i>
                        Visit Site
                    </a>
                    <div class="user-menu-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
.topbar {
    position: fixed;
    top: 0;
    left: var(--sidebar-width);
    right: 0;
    height: var(--topbar-height);
    background: white;
    border-bottom: 1px solid var(--border-color);
    z-index: 999;
    transition: left 0.3s ease;
}

.topbar-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 100%;
    padding: 0 2rem;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.sidebar-toggle-btn {
    background: none;
    border: none;
    font-size: 1.25rem;
    color: #64748b;
    padding: 0.5rem;
    border-radius: 6px;
    transition: all 0.2s;
}

.sidebar-toggle-btn:hover {
    background: #f1f5f9;
    color: #334155;
}

.breadcrumb {
    margin: 0;
    background: none;
    padding: 0;
    font-size: 0.875rem;
}

.breadcrumb-item {
    color: #64748b;
}

.breadcrumb-item.active {
    color: #334155;
    font-weight: 500;
}

.breadcrumb-item a {
    color: #64748b;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: var(--primary-color);
}

.topbar-center {
    flex: 1;
    max-width: 500px;
    margin: 0 2rem;
}

.search-input-group {
    position: relative;
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 1px solid var(--border-color);
    border-radius: 25px;
    background: #f8fafc;
    font-size: 0.875rem;
    transition: all 0.2s;
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-color);
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-size: 1rem;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.quick-actions {
    display: flex;
    gap: 0.5rem;
}

.quick-action-btn {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    text-decoration: none;
    transition: all 0.2s;
}

.quick-action-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: translateY(-1px);
}

.notification-btn, .message-btn, .user-btn {
    background: none;
    border: none;
    padding: 0.5rem;
    border-radius: 10px;
    transition: all 0.2s;
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.notification-btn:hover, .message-btn:hover {
    background: #f1f5f9;
}

.notification-btn i, .message-btn i {
    font-size: 1.25rem;
    color: #64748b;
}

.notification-badge, .message-badge {
    position: absolute;
    top: 0.25rem;
    right: 0.25rem;
    background: #dc3545;
    color: white;
    font-size: 0.75rem;
    padding: 0.125rem 0.375rem;
    border-radius: 10px;
    font-weight: 600;
    min-width: 18px;
    text-align: center;
}

.user-btn {
    padding: 0.5rem 1rem;
    background: #f8fafc;
    border: 1px solid var(--border-color);
    border-radius: 12px;
}

.user-btn:hover {
    background: white;
    border-color: var(--primary-color);
}

.user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    overflow: hidden;
}

.user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-info {
    text-align: left;
}

.user-name {
    font-size: 0.875rem;
    font-weight: 600;
    color: #334155;
    line-height: 1.2;
}

.user-role {
    font-size: 0.75rem;
    color: #64748b;
    line-height: 1.2;
}

.user-chevron {
    font-size: 0.875rem;
    color: #64748b;
}

/* Dropdown Menus */
.notification-menu, .message-menu, .user-menu {
    width: 320px;
    border: none;
    border-radius: 12px;
    box-shadow: var(--shadow-lg);
    padding: 0;
    margin-top: 0.5rem;
}

.notification-header, .message-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border-color);
}

.notification-header h6, .message-header h6 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #334155;
}

.notification-list, .message-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item, .message-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.2s;
}

.notification-item:hover, .message-item:hover {
    background: #f8fafc;
}

.notification-item.unread, .message-item.unread {
    background: #f0f9ff;
    border-left: 3px solid var(--primary-color);
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
}

.message-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
}

.message-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.notification-content, .message-content {
    flex: 1;
}

.notification-title, .message-sender {
    font-size: 0.875rem;
    font-weight: 600;
    color: #334155;
    margin-bottom: 0.25rem;
}

.notification-text, .message-text {
    font-size: 0.8125rem;
    color: #64748b;
    margin-bottom: 0.25rem;
    line-height: 1.4;
}

.notification-time, .message-time {
    font-size: 0.75rem;
    color: #94a3b8;
}

.user-menu-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1.25rem;
}

.user-menu-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    overflow: hidden;
}

.user-menu-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.user-menu-name {
    font-size: 1rem;
    font-weight: 600;
    color: #334155;
}

.user-menu-email {
    font-size: 0.875rem;
    color: #64748b;
}

.user-menu-divider {
    height: 1px;
    background: var(--border-color);
    margin: 0.5rem 0;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.25rem;
    font-size: 0.875rem;
    color: #334155;
    text-decoration: none;
    transition: all 0.2s;
}

.dropdown-item:hover {
    background: #f8fafc;
    color: #334155;
}

.dropdown-item.text-danger {
    color: #dc3545 !important;
}

.dropdown-item.text-danger:hover {
    background: #fef2f2;
    color: #dc3545 !important;
}

@media (max-width: 768px) {
    .topbar {
        left: 0;
    }
    
    .topbar-content {
        padding: 0 1rem;
    }
    
    .topbar-center {
        margin: 0 1rem;
    }
    
    .search-input {
        font-size: 0.8125rem;
        padding: 0.625rem 1rem 0.625rem 2.25rem;
    }
}
</style>