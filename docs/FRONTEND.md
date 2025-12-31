# Frontend Documentation - AI CV Maker

## Frontend Architecture Overview

The AI CV Maker frontend is built using **Laravel Blade templates** with **Bootstrap 5** framework, providing a responsive and modern user interface across all device types.

### Technology Stack
- **Template Engine**: Laravel Blade
- **CSS Framework**: Bootstrap 5.3.8
- **JavaScript**: jQuery 3.6+ with custom modules
- **Icons**: Bootstrap Icons
- **Build Tool**: Laravel Vite
- **Responsive Design**: Mobile-first approach

## Directory Structure

### Frontend Assets Organization
```
public/
├── assets/
│   ├── bootstrap-5.3.8-dist/     # Bootstrap framework
│   ├── css/                      # Custom stylesheets
│   ├── js/                       # JavaScript libraries
│   ├── images/                   # Static images
│   └── data/                     # JSON data files
├── css/
│   ├── style.css                 # Main stylesheet
│   ├── backend-admin.css         # Admin panel styles
│   ├── datatable.css            # DataTables styling
│   ├── responsive.css           # Responsive utilities
│   └── animation.css            # CSS animations
├── js/
│   ├── script.js                # Main JavaScript
│   └── backend-admin.js         # Admin panel scripts
└── img/
    ├── logo/                    # Brand logos
    ├── hero/                    # Hero section images
    ├── testimonial/             # User testimonials
    ├── cv/                      # Resume templates
    └── career/                  # Career-related images
```

### Blade Templates Structure
```
resources/views/
├── layouts/
│   ├── app.blade.php            # Main application layout
│   ├── frontend.blade.php       # Public frontend layout
│   ├── backend.blade.php        # Admin backend layout
│   └── auth.blade.php           # Authentication layout
├── frontend/
│   ├── index.blade.php          # Homepage
│   ├── about.blade.php          # About page
│   ├── pricing.blade.php        # Pricing page
│   ├── contact.blade.php        # Contact page
│   └── templates.blade.php      # Resume templates
├── backend/
│   ├── admin/                   # Admin panel views
│   ├── instructor/              # Instructor dashboard
│   └── vendor/                  # Vendor/recruiter views
├── customer/
│   ├── dashboard.blade.php      # Customer dashboard
│   ├── onboarding/              # Onboarding process
│   ├── resume/                  # Resume builder
│   └── profile/                 # Profile management
├── components/
│   ├── header.blade.php         # Site header
│   ├── footer.blade.php         # Site footer
│   ├── navigation.blade.php     # Navigation menus
│   └── sidebar.blade.php        # Dashboard sidebar
├── partials/
│   ├── alerts.blade.php         # Alert messages
│   ├── breadcrumbs.blade.php    # Breadcrumb navigation
│   └── pagination.blade.php     # Pagination controls
└── resume/
    ├── templates/               # Resume template views
    ├── preview.blade.php        # Resume preview
    └── builder/                 # Resume builder components
```

## Layout System

### Main Application Layout (app.blade.php)
```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'AI CV Maker')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body class="@yield('body-class')">
    @include('components.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('components.footer')
    
    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
```

### Frontend Layout (frontend.blade.php)
```blade
@extends('frontend.layout.app')

@section('body-class', 'frontend-layout')

@section('content')
<div class="frontend-wrapper">
    @include('partials.alerts')
    
    @yield('hero-section')
    
    <div class="main-content">
        @yield('main-content')
    </div>
    
    @yield('additional-sections')
</div>
@endsection
```

### Backend Layout (backend.blade.php)
```blade
@extends('frontend.layout.app')

@section('body-class', 'backend-layout')

@push('styles')
<link href="{{ asset('css/backend-admin.css') }}" rel="stylesheet">
<link href="{{ asset('css/datatable.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="backend-wrapper">
    @include('components.sidebar')
    
    <div class="main-panel">
        @include('components.navigation')
        
        <div class="content-wrapper">
            @include('partials.breadcrumbs')
            @include('partials.alerts')
            
            @yield('main-content')
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/backend-admin.js') }}"></script>
@endpush
```

## Component System

### Header Component (components/header.blade.php)
```blade
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand" href="{{ route('frontend.index') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="AI CV Maker" height="40">
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('frontend.index') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('all_templates') }}">Templates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('subcription_price') }}">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about_us') }}">About</a>
                    </li>
                </ul>
                
                <!-- User Authentication -->
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary ms-2" href="{{ route('register') }}">Sign Up</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if(Auth::user()->role->name === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                                @elseif(Auth::user()->role->name === 'customer')
                                    <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                                @elseif(Auth::user()->role->name === 'instructor')
                                    <li><a class="dropdown-item" href="{{ route('instructor.dashboard') }}">Instructor Panel</a></li>
                                @elseif(Auth::user()->role->name === 'vendor')
                                    <li><a class="dropdown-item" href="{{ route('vendor.dashboard') }}">Employer Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
</header>
```

### Sidebar Component (components/sidebar.blade.php)
```blade
<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('assets/images/logo.png') }}" alt="AI CV Maker" class="sidebar-logo">
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            @if(Auth::user()->role->name === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                       href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
                       href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people"></i> Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.revenue.*') ? 'active' : '' }}" 
                       href="{{ route('admin.revenue.index') }}">
                        <i class="bi bi-graph-up"></i> Revenue
                    </a>
                </li>
            @elseif(Auth::user()->role->name === 'customer')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" 
                       href="{{ route('customer.dashboard') }}">
                        <i class="bi bi-house"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('experiences.*') ? 'active' : '' }}" 
                       href="{{ route('experiences.index') }}">
                        <i class="bi bi-briefcase"></i> Experience
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('educations.*') ? 'active' : '' }}" 
                       href="{{ route('educations.index') }}">
                        <i class="bi bi-mortarboard"></i> Education
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('skills.*') ? 'active' : '' }}" 
                       href="{{ route('skills.index') }}">
                        <i class="bi bi-gear"></i> Skills
                    </a>
                </li>
            @endif
        </ul>
    </nav>
</aside>
```

## CSS Framework & Styling

### Bootstrap 5 Customization
```css
/* Custom CSS Variables */
:root {
    --bs-primary: #007bff;
    --bs-secondary: #6c757d;
    --bs-success: #28a745;
    --bs-info: #17a2b8;
    --bs-warning: #ffc107;
    --bs-danger: #dc3545;
    --bs-light: #f8f9fa;
    --bs-dark: #343a40;
    
    /* Custom Brand Colors */
    --brand-primary: #2563eb;
    --brand-secondary: #64748b;
    --brand-accent: #f59e0b;
    
    /* Layout Variables */
    --sidebar-width: 250px;
    --header-height: 70px;
    --border-radius: 8px;
    --box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Global Styles */
body {
    font-family: 'Inter', sans-serif;
    line-height: 1.6;
    color: var(--bs-dark);
}

.btn {
    border-radius: var(--border-radius);
    font-weight: 500;
    transition: all 0.3s ease;
}

.card {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
}

/* Layout Styles */
.frontend-layout {
    padding-top: var(--header-height);
}

.backend-layout {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: var(--sidebar-width);
    background: var(--bs-dark);
    color: white;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
}

.main-panel {
    flex: 1;
  
    min-height: 100vh;
}

.content-wrapper {
    padding: 2rem;
}
```

### Responsive Design
```css
/* Mobile First Approach */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    .main-panel {
        margin-left: 0;
    }
    
    .content-wrapper {
        padding: 1rem;
    }
}

@media (max-width: 576px) {
    .navbar-brand img {
        height: 30px;
    }
    
    .btn {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }
}

/* Tablet Styles */
@media (min-width: 769px) and (max-width: 1024px) {
    .sidebar {
        width: 200px;
    }
    
    .main-panel {
        margin-left: 200px;
    }
}
```

## JavaScript Architecture

### Main JavaScript (script.js)
```javascript
// Global Application Object
window.AICVMaker = {
    config: {
        baseUrl: window.location.origin,
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        apiUrl: '/api/v1'
    },
    
    // Utility Functions
    utils: {
        showAlert: function(message, type = 'info') {
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            document.querySelector('.alert-container')?.insertAdjacentHTML('afterbegin', alertHtml);
        },
        
        formatCurrency: function(amount, currency = 'USD') {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: currency
            }).format(amount);
        },
        
        debounce: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    },
    
    // AJAX Helper
    ajax: {
        request: function(url, options = {}) {
            const defaults = {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': AICVMaker.config.csrfToken
                }
            };
            
            return fetch(url, { ...defaults, ...options })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .catch(error => {
                    console.error('AJAX Error:', error);
                    AICVMaker.utils.showAlert('An error occurred. Please try again.', 'danger');
                    throw error;
                });
        }
    }
};

// DOM Ready Functions
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Mobile sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    }
    
    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
```

### Resume Builder JavaScript
```javascript
// Resume Builder Module
AICVMaker.ResumeBuilder = {
    currentStep: 1,
    totalSteps: 6,
    
    init: function() {
        this.bindEvents();
        this.loadProgress();
    },
    
    bindEvents: function() {
        // Step navigation
        document.querySelectorAll('.step-nav').forEach(nav => {
            nav.addEventListener('click', this.navigateToStep.bind(this));
        });
        
        // Form auto-save
        document.querySelectorAll('.resume-form').forEach(form => {
            form.addEventListener('input', AICVMaker.utils.debounce(this.autoSave.bind(this), 1000));
        });
        
        // Add/Remove sections
        document.querySelectorAll('.add-section').forEach(btn => {
            btn.addEventListener('click', this.addSection.bind(this));
        });
        
        document.querySelectorAll('.remove-section').forEach(btn => {
            btn.addEventListener('click', this.removeSection.bind(this));
        });
    },
    
    navigateToStep: function(event) {
        const step = parseInt(event.target.dataset.step);
        if (step >= 1 && step <= this.totalSteps) {
            this.currentStep = step;
            this.updateStepDisplay();
            this.saveProgress();
        }
    },
    
    updateStepDisplay: function() {
        // Hide all steps
        document.querySelectorAll('.resume-step').forEach(step => {
            step.classList.add('d-none');
        });
        
        // Show current step
        const currentStepEl = document.querySelector(`[data-step="${this.currentStep}"]`);
        if (currentStepEl) {
            currentStepEl.classList.remove('d-none');
        }
        
        // Update progress bar
        const progress = (this.currentStep / this.totalSteps) * 100;
        const progressBar = document.querySelector('.progress-bar');
        if (progressBar) {
            progressBar.style.width = `${progress}%`;
            progressBar.setAttribute('aria-valuenow', progress);
        }
    },
    
    autoSave: function(event) {
        const form = event.target.closest('form');
        if (form) {
            const formData = new FormData(form);
            
            AICVMaker.ajax.request(form.action, {
                method: 'POST',
                body: formData
            }).then(response => {
                if (response.success) {
                    AICVMaker.utils.showAlert('Changes saved automatically', 'success');
                }
            });
        }
    },
    
    addSection: function(event) {
        const template = event.target.dataset.template;
        const container = event.target.dataset.container;
        
        if (template && container) {
            const templateEl = document.querySelector(`#${template}`);
            const containerEl = document.querySelector(`#${container}`);
            
            if (templateEl && containerEl) {
                const clone = templateEl.content.cloneNode(true);
                containerEl.appendChild(clone);
            }
        }
    },
    
    removeSection: function(event) {
        const section = event.target.closest('.resume-section');
        if (section && confirm('Are you sure you want to remove this section?')) {
            section.remove();
        }
    },
    
    saveProgress: function() {
        localStorage.setItem('resumeBuilderStep', this.currentStep);
    },
    
    loadProgress: function() {
        const savedStep = localStorage.getItem('resumeBuilderStep');
        if (savedStep) {
            this.currentStep = parseInt(savedStep);
            this.updateStepDisplay();
        }
    }
};
```

## UI Components

### Alert System
```blade
{{-- Alert Component --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
```



### DataTable Component
```blade
{{-- DataTable Component --}}
<div class="table-responsive">
    <table class="table table-striped table-hover" id="dataTable">
        <thead class="table-dark">
            <tr>
                <th>
                    <input type="checkbox" class="form-check-input" id="selectAll">
                </th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input row-select" value="{{ $user->id }}">
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge bg-primary">{{ $user->role->name }}</span>
                </td>
                <td>
                    <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </td>
                <td>{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-user" 
                                data-user-id="{{ $user->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $users->links() }}
```

## Form Components

### Form Builder Macros
```php
// In AppServiceProvider boot method
Blade::component('form-group', \App\View\Components\FormGroup::class);
Blade::component('form-input', \App\View\Components\FormInput::class);
Blade::component('form-select', \App\View\Components\FormSelect::class);
```

### Form Input Component
```blade
{{-- Form Input Component --}}
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($required ?? false)
            <span class="text-danger">*</span>
        @endif
    </label>
    
    <input type="{{ $type ?? 'text' }}" 
           class="form-control @error($name) is-invalid @enderror" 
           id="{{ $name }}" 
           name="{{ $name }}" 
           value="{{ old($name, $value ?? '') }}"
           placeholder="{{ $placeholder ?? '' }}"
           @if($required ?? false) required @endif>
    
    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
    
    @if($help ?? false)
        <div class="form-text">{{ $help }}</div>
    @endif
</div>
```

## Asset Management

### Vite Configuration
```javascript
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/custom/admin.css',
                'resources/js/custom/resume-builder.js'
            ],
            refresh: true,
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['bootstrap', 'jquery'],
                    admin: ['datatables.net', 'chart.js']
                }
            }
        }
    }
});
```

### Asset Compilation
```bash
# Development
npm run dev

# Production build
npm run build

# Watch for changes
npm run dev -- --watch
```

## Performance Optimization

### CSS Optimization
```css
/* Critical CSS inlining */
.above-fold {
    /* Critical styles for above-the-fold content */
}

/* Lazy loading for non-critical CSS */
@media print {
    /* Print-specific styles */
}

/* Preload important fonts */
@font-face {
    font-family: 'Inter';
    font-display: swap;
    src: url('/fonts/inter.woff2') format('woff2');
}
```

### JavaScript Optimization
```javascript
// Code splitting and lazy loading
const ResumeBuilder = () => import('./modules/resume-builder.js');
const AdminDashboard = () => import('./modules/admin-dashboard.js');

// Conditional loading based on page
if (document.querySelector('.resume-builder')) {
    ResumeBuilder().then(module => {
        module.default.init();
    });
}

// Service Worker for caching
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js');
}
```

## Accessibility Features

### ARIA Labels and Roles
```blade
{{-- Accessible Navigation --}}
<nav aria-label="Main navigation" role="navigation">
    <ul class="navbar-nav" role="menubar">
        <li class="nav-item" role="none">
            <a class="nav-link" href="#" role="menuitem" aria-current="page">Home</a>
        </li>
    </ul>
</nav>

{{-- Screen Reader Support --}}
<button class="btn btn-primary" aria-describedby="button-help">
    Submit Resume
</button>
<div id="button-help" class="sr-only">
    This will submit your resume for AI analysis
</div>

{{-- Focus Management --}}
<div class="modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle">
    <div class="modal-dialog" role="document">
        <h4 id="modalTitle">Modal Title</h4>
    </div>
</div>
```

### Keyboard Navigation
```css
/* Focus indicators */
.btn:focus,
.form-control:focus,
.nav-link:focus {
    outline: 2px solid var(--bs-primary);
    outline-offset: 2px;
}

/* Skip links */
.skip-link {
    position: absolute;
    top: -40px;
    left: 6px;
    background: var(--bs-primary);
    color: white;
    padding: 8px;
    text-decoration: none;
    z-index: 1000;
}

.skip-link:focus {
    top: 6px;
}
```

## Browser Support

### Supported Browsers
- **Chrome**: 90+
- **Firefox**: 88+
- **Safari**: 14+
- **Edge**: 90+
- **Mobile Safari**: iOS 14+
- **Chrome Mobile**: Android 90+

### Progressive Enhancement
```javascript
// Feature detection
if (CSS.supports('display', 'grid')) {
    document.body.classList.add('grid-support');
}

if ('IntersectionObserver' in window) {
    // Use Intersection Observer for lazy loading
} else {
    // Fallback for older browsers
}
```

For additional frontend information, see the [Configuration Guide](CONFIGURATION.md) and [Testing Documentation](TESTING.md).
