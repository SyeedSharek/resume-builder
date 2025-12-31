# TalentHub Customer Module Development Pattern

## Overview
This document defines the standardized pattern for developing production-ready customer modules in the TalentHub Laravel application. Follow this pattern for consistency, maintainability, and professional quality.

## Module Structure Pattern

### 1. Controller Pattern (`App\Http\Controllers\Customer\{Module}Controller`)

#### Required Methods:
```php
// Core CRUD Operations
public function index(Request $request)     // List with filters, search, pagination
public function show($id)                   // Single item view
public function store(Request $request)     // Create new item
public function update(Request $request, $id) // Update existing item
public function destroy($id)                // Delete item

// Additional Standard Methods
public function search(Request $request)    // AJAX search functionality
public function export(Request $request)    // Data export (CSV/PDF)
public function filter(Request $request)    // Advanced filtering
```

#### Controller Features:
- **Filtering & Search**: Query parameters for status, type, date ranges, search terms
- **Sorting**: Multiple sort options (latest, oldest, custom fields)
- **Pagination**: 12 items per page with query preservation
- **Statistics**: Key metrics for dashboard display
- **Error Handling**: JSON responses for AJAX, proper HTTP status codes
- **Validation**: Request validation with custom rules
- **Authorization**: User ownership verification
- **Relationships**: Eager loading for performance

#### Controller Template:
```php
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\{Module};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class {Module}Controller extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get filter parameters
        $status = $request->get('status');
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');
        
        // Build query with relationships
        $query = {Module}::with(['related_model'])
            ->where('user_id', $user->id);
            
        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
        
        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $items = $query->paginate(12);
        
        // Get statistics
        $totalItems = {Module}::where('user_id', $user->id)->count();
        $activeItems = {Module}::where('user_id', $user->id)->where('status', 'active')->count();
        
        return view('frontend.customer.{module}.index', compact(
            'items',
            'totalItems',
            'activeItems'
        ));
    }
    
    // Additional methods following same pattern...
}
```

### 2. View Pattern (`resources/views/frontend/customer/{module}/`)

#### Required Views:
- `index.blade.php` - Main listing page
- `show.blade.php` - Single item detail page
- `create.blade.php` - Create new item form
- `edit.blade.php` - Edit existing item form

#### View Structure Template:
```blade
@extends('frontend.layout.app')

@section('title', '{Module} Management')

@push('styles')
<style>
/* CSS Variables for consistency */
:root {
    --primary-color: #3b82f6;
    --primary-dark: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --light-bg: #f8fafc;
    --border-color: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
    --border-radius: 8px;
}

/* Module-specific styles */
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="{module}-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">{Module} Management</h1>
            <p class="lead mb-0">Manage your {module} efficiently</p>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <!-- Statistics cards -->
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="filters-section">
    <div class="container">
        <!-- Search and filter forms -->
    </div>
</section>

<!-- Content Section -->
<section class="{module}-container">
    <div class="container">
        <!-- Main content grid/list -->
    </div>
</section>
@endsection

@push('scripts')
<script>
class {Module}Manager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.animateElements();
    }

    // Manager methods...
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.{module}Manager = new {Module}Manager();
});
</script>
@endpush
```

### 3. Route Pattern (`routes/customer.php`)

#### Route Structure:
```php
// {Module} Routes
Route::prefix('{module}')->name('{module}.')->group(function () {
    Route::get('/', [{Module}Controller::class, 'index'])->name('index');
    Route::get('/search', [{Module}Controller::class, 'search'])->name('search');
    Route::get('/export', [{Module}Controller::class, 'export'])->name('export');
    Route::get('/create', [{Module}Controller::class, 'create'])->name('create');
    Route::post('/', [{Module}Controller::class, 'store'])->name('store');
    Route::get('/{id}', [{Module}Controller::class, 'show'])->name('show');
    Route::get('/{id}/edit', [{Module}Controller::class, 'edit'])->name('edit');
    Route::put('/{id}', [{Module}Controller::class, 'update'])->name('update');
    Route::delete('/{id}', [{Module}Controller::class, 'destroy'])->name('destroy');
    
    // Additional action routes
    Route::post('/{id}/action', [{Module}Controller::class, 'performAction'])->name('action');
});
```

### 4. Model Pattern (`App\Models\{Module}`)

#### Required Features:
- Fillable attributes
- Relationships
- Scopes for common queries
- Accessors/Mutators for data formatting
- Validation rules
- Soft deletes (if applicable)

### 5. CSS Design System

#### Color Palette:
- Primary: `#3b82f6` (Blue)
- Primary Dark: `#2563eb`
- Secondary: `#64748b` (Gray)
- Success: `#10b981` (Green)
- Warning: `#f59e0b` (Amber)
- Danger: `#ef4444` (Red)
- Light Background: `#f8fafc`
- Border: `#e2e8f0`

#### Component Classes:
- `.hero-section` - Gradient hero with title
- `.stats-section` - Statistics cards
- `.filters-section` - Search and filter controls
- `.content-grid` - Responsive grid layout
- `.card-item` - Individual content cards
- `.action-btn` - Consistent button styling
- `.status-badge` - Status indicators
- `.empty-state` - No content placeholder

### 6. JavaScript Pattern

#### Required Features:
- Manager class for module functionality
- Event listeners for interactions
- AJAX handling for dynamic content
- Form validation
- Toast notifications
- Animation observers
- Filter and search functionality

### 7. Features Checklist

#### Core Features:
- [ ] CRUD operations (Create, Read, Update, Delete)
- [ ] Search and filtering
- [ ] Sorting options
- [ ] Pagination
- [ ] Statistics dashboard
- [ ] Export functionality
- [ ] Responsive design
- [ ] Loading states
- [ ] Error handling
- [ ] Success notifications

#### Advanced Features:
- [ ] Bulk operations
- [ ] Advanced filtering
- [ ] Real-time updates
- [ ] Data visualization
- [ ] Print functionality
- [ ] Mobile optimization
- [ ] Accessibility compliance
- [ ] SEO optimization

#### Security Features:
- [ ] User authorization
- [ ] Input validation
- [ ] CSRF protection
- [ ] XSS prevention
- [ ] SQL injection protection

### 8. Testing Pattern

#### Required Tests:
- Unit tests for models
- Feature tests for controllers
- Browser tests for critical user flows
- API tests for AJAX endpoints

### 9. Performance Optimization

#### Required Optimizations:
- Database query optimization
- Eager loading relationships
- Caching strategies
- Image optimization
- CSS/JS minification
- Lazy loading

### 10. Documentation Requirements

#### Required Documentation:
- API endpoint documentation
- User guide for features
- Developer setup instructions
- Deployment procedures

## Implementation Checklist

When implementing a new customer module:

1. **Planning Phase**
   - [ ] Define module requirements
   - [ ] Design database schema
   - [ ] Plan user interface
   - [ ] Identify relationships

2. **Development Phase**
   - [ ] Create model with relationships
   - [ ] Implement controller with all methods
   - [ ] Create all required views
   - [ ] Add routes with proper naming
   - [ ] Implement JavaScript functionality
   - [ ] Add CSS styling

3. **Testing Phase**
   - [ ] Unit test model methods
   - [ ] Feature test controller actions
   - [ ] Browser test user workflows
   - [ ] Performance testing

4. **Quality Assurance**
   - [ ] Code review
   - [ ] Security audit
   - [ ] Accessibility testing
   - [ ] Cross-browser testing
   - [ ] Mobile responsiveness

5. **Deployment Phase**
   - [ ] Database migrations
   - [ ] Asset compilation
   - [ ] Environment configuration
   - [ ] Production testing

## Module Examples

### Implemented Modules:

#### 1. **Jobs Module** ✅ COMPLETE
- **Features**: Job search, filtering, application management, saved jobs
- **Controller**: `JobController` with comprehensive CRUD operations
- **Views**: Modern card-based listing, detailed job view, application forms
- **JavaScript**: Interactive filtering, AJAX operations, real-time updates
- **Routes**: RESTful routes with additional actions (save, apply, search)

#### 2. **Orders Module** ✅ COMPLETE
- **Features**: Order tracking, invoice generation, order management
- **Controller**: `OrderController` with filtering, search, export functionality
- **Views**: Professional order listing, detailed order view, printable invoices
- **Models**: Order, OrderItem, Payment with proper relationships
- **JavaScript**: Order management, cancellation, reordering functionality
- **Routes**: Complete CRUD with additional actions (invoice, cancel, reorder)

#### 3. **Analytics Module** ✅ COMPLETE
- **Features**: Comprehensive dashboard, data visualization, export functionality
- **Controller**: `AnalyticsController` with statistics and trend analysis
- **Views**: Interactive dashboard with charts, statistics cards, recent activity
- **Charts**: Chart.js integration for data visualization
- **Export**: JSON data export for external analysis
- **Models**: Integration with Order, JobApplication, Enrollment, Certificate models

### Planned Modules:
- Applications Module (partially implemented)
- Courses Module (basic structure exists)
- Certificates Module (basic structure exists)
- Messages Module
- Notifications Module
- Settings Module (basic structure exists)

## Best Practices

1. **Code Quality**
   - Follow PSR-12 coding standards
   - Use meaningful variable names
   - Write self-documenting code
   - Implement proper error handling

2. **Security**
   - Validate all user inputs
   - Use parameterized queries
   - Implement proper authentication
   - Follow OWASP guidelines

3. **Performance**
   - Optimize database queries
   - Use caching where appropriate
   - Minimize HTTP requests
   - Optimize images and assets

4. **User Experience**
   - Provide clear feedback
   - Implement loading states
   - Ensure responsive design
   - Follow accessibility guidelines

5. **Maintainability**
   - Write clean, readable code
   - Document complex logic
   - Use consistent naming conventions
   - Implement proper version control

This pattern ensures consistency, quality, and maintainability across all customer modules in the TalentHub application.
 
use bootstrap icons which is already added
if need add add css into : public\assets\css\custom\customer.css
if need add js add into  : public\assets\js\custom\customer.js
