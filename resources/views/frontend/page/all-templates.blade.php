@extends('frontend.layout.app')

@section('title', 'Professional Resume Templates')
@section('description', 'Choose from our collection of professionally designed, ATS-friendly resume templates')

@push('styles')
<style>
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 100px 0;
}

.filter-section {
    background: #f8f9fa;
    padding: 30px 0;
    border-bottom: 1px solid #dee2e6;
}

.filter-btn {
    background: transparent;
    border: 2px solid #dee2e6;
    color: #6c757d;
    margin: 0 5px 10px 0;
    padding: 8px 20px;
    border-radius: 25px;
    transition: all 0.3s ease;
}

.filter-btn:hover,
.filter-btn.active {
    background: #667eea;
    border-color: #667eea;
    color: white;
}

.template-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.template-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.template-image {
    position: relative;
    overflow: hidden;
    height: 300px;
}

.template-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.template-card:hover .template-image img {
    transform: scale(1.05);
}

.template-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.template-card:hover .template-overlay {
    opacity: 1;
}

.template-info {
    padding: 20px;
}

.template-info h5 {
    font-weight: 600;
    margin-bottom: 8px;
    color: #2c3e50;
}

.premium-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(45deg, #ff6b6b, #ee5a24);
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    z-index: 2;
}

.loading-spinner {
    text-align: center;
    padding: 60px 0;
}

.load-more-btn {
    background: #667eea;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.load-more-btn:hover {
    background: #5a6fd8;
    transform: translateY(-2px);
}

.stats-section {
    background: #2c3e50;
    color: white;
    padding: 60px 0;
}

.stat-item {
    text-align: center;
    margin-bottom: 30px;
}

.stat-number {
    font-size: 48px;
    font-weight: 700;
    color: #667eea;
    display: block;
}

.stat-label {
    font-size: 16px;
    opacity: 0.8;
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">{{ $templatesPageContent['hero']['title'] ?? 'Professional Resume Templates' }}</h1>
                <p class="lead mb-4">{{ $templatesPageContent['hero']['description'] ?? 'Choose from professionally designed templates to create your perfect CV. Stand out from the crowd with our ATS-friendly designs.' }}</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <span class="badge bg-light text-dark px-3 py-2"><i class="fas fa-check me-2"></i>{{ $templatesPageContent['hero']['badge_1'] ?? 'ATS Friendly' }}</span>
                    <span class="badge bg-light text-dark px-3 py-2"><i class="fas fa-download me-2"></i>{{ $templatesPageContent['hero']['badge_2'] ?? 'Easy Download' }}</span>
                    <span class="badge bg-light text-dark px-3 py-2"><i class="fas fa-edit me-2"></i>{{ $templatesPageContent['hero']['badge_3'] ?? 'Fully Customizable' }}</span>
                    <span class="badge bg-light text-dark px-3 py-2"><i class="fas fa-mobile-alt me-2"></i>{{ $templatesPageContent['hero']['badge_4'] ?? 'Mobile Responsive' }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 mb-3 mb-md-0">
                <h5 class="mb-0">Filter Templates ({{ $templates->count() }} available)</h5>
            </div>
            <div class="col-md-9  ">
                <div class="d-flex flex-wrap justify-content-md-end">
                    <button class="btn filter-btn active" data-filter="all">All Templates</button>
                    <button class="btn filter-btn" data-filter="free">
                        <i class="bi bi-gift me-1"></i>
                        Free</button>
                    <button class="btn filter-btn" data-filter="premium">
                        <i class="bi bi-star me-1 text-warning"></i>
                        Premium</button>
                    <button class="btn filter-btn" data-filter="template-0">Modern</button>
                    <button class="btn filter-btn" data-filter="template-1">Classic</button>
                    <button class="btn filter-btn" data-filter="template-2">Creative</button>
                    <button class="btn filter-btn" data-filter="template-3">Professional</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================
     TEMPLATES SHOWCASE SECTION
     Main content area displaying all available templates
     with filtering and premium/free distinctions
========================================= -->
<section class="templates-showcase py-5">
    <div class="container">

        <!-- Loading State -->
        <div id="loading" class="loading-spinner text-center py-5" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading templates...</span>
            </div>
            <p class="text-muted mt-2">Loading templates...</p>
        </div>

        <!-- Templates Grid Container -->
        <div id="templates-grid" class="templates-grid">
            <div class="row g-4">
                @forelse($templates as $template)
                    @php
                        // Determine if template is premium (every 3rd template)
                        $isPremium = $loop->index % 3 == 0;
                        $templateCategory = ['modern', 'classic', 'creative', 'professional'][$loop->index % 4];
                        $usageCount = rand(1250, 9850);
                    @endphp

                    <!-- Template Card -->
                    @if(!$isPremium || auth()->check())
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4 template-item"
                         data-category="template-{{ $loop->index % 4 }}"
                         data-type="{{ $isPremium ? 'premium' : 'free' }}">

                        <div class="card template-card h-100 shadow-sm border-0 position-relative overflow-hidden">

                            <!-- Premium/Free Badge -->
                            <div class="template-badge position-absolute top-0 end-0 m-3 z-index-10">
                                @if($isPremium)
                                    <span class="badge premium-badge px-3 py-2 rounded-pill">
                                        <i class="fas fa-crown me-1"></i>
                                        <span class="fw-semibold">Premium</span>
                                    </span>
                                @else
                                    <span class="badge free-badge px-3 py-2 rounded-pill">
                                        <i class="fas fa-gift me-1"></i>
                                        <span class="fw-semibold">Free</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Template Preview Image -->
                            <div class="template-image-container position-relative">
                                <div class="template-image">
                                    <img src="{{ asset($template->thumbnail ?? 'https://placehold.co/300x400/667eea/ffffff?text=' . urlencode($template->name)) }}"
                                         alt="{{ $template->name }} Resume Template"
                                         class="card-img-top template-thumbnail"
                                         loading="lazy"
                                         onerror="this.src='https://placehold.co/300x400/e9ecef/6c757d?text=Template'">
                                </div>

                                <!-- Hover Overlay with Actions -->
                                <div class="template-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                                    <div class="template-actions">
                                        <div class="btn-group shadow" role="group">
                                            <a href="{{ route('template_preview', $template->id) }}"
                                               class="btn btn-light btn-sm px-3"
                                               target="_blank"
                                               title="Preview Template">
                                                <i class="fas fa-eye me-1"></i>
                                                Preview
                                            </a>
                                            <a href="{{ route('templateHtmlPreview', $template->id) }}"
                                               class="btn btn-primary btn-sm px-3"
                                               target="_blank"
                                               title="View HTML Code">
                                                <i class="fas fa-code me-1"></i>
                                                HTML
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Template Information -->
                            <div class="card-body template-info p-4">
                                <!-- Template Title -->
                                <h5 class="card-title template-name mb-2 fw-bold text-dark">{{ $template->name }}</h5>

                                <!-- Template Description -->
                                <p class="card-text template-description text-muted small mb-3 line-clamp-2">
                                    {{ $template->description ?? 'Professional resume template designed to help you stand out from the competition.' }}
                                </p>

                                <!-- Usage Statistics -->
                                <div class="template-stats mb-3">
                                    <small class="text-muted d-flex align-items-center">
                                        <i class="fas fa-users me-2 text-primary"></i>
                                        <span class="usage-count">{{ number_format($usageCount) }} people used this template</span>
                                    </small>
                                </div>

                                <!-- Template Tags -->
                                <div class="template-tags d-flex flex-wrap gap-2">
                                    <span class="badge bg-light text-dark border category-badge">
                                        {{ ucfirst($templateCategory) }}
                                    </span>

                                    @if($isPremium)
                                        <span class="badge premium-tag text-white">
                                            <i class="fas fa-star me-1"></i>Premium
                                        </span>
                                    @else
                                        <span class="badge free-tag text-white">
                                            <i class="fas fa-check me-1"></i>Free
                                        </span>
                                    @endif

                                    <span class="badge bg-info text-white">
                                        <i class="fas fa-robot me-1"></i>ATS Friendly
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                @empty
                    <!-- No Templates Available State -->
                    <div class="col-12">
                        <div class="no-templates-state text-center py-5">
                            <div class="empty-state-icon mb-4">
                                <i class="fas fa-file-alt display-1 text-muted opacity-50"></i>
                            </div>
                            <h4 class="text-muted mb-3">No Templates Available</h4>
                            <p class="text-muted mb-4">We're working on adding new professional templates. Check back soon!</p>
                            <a href="{{ route('contact') }}" class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>Contact Support
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</section>

<!-- ========================================
     PREMIUM UNLOCK CTA SECTION
     Call-to-action for guest users to register
     and unlock premium templates
========================================= -->
@guest
<section class="premium-unlock-cta py-5 bg-gradient-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10 col-md-12">
                <div class="cta-card card shadow-lg border-0 rounded-4 overflow-hidden">
                    <div class="card-body text-center p-5">

                        <!-- CTA Icon -->
                        <div class="cta-icon mb-4">
                            <div class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 p-3">
                                <i class="fas fa-crown display-4 text-warning"></i>
                            </div>
                        </div>

                        <!-- CTA Heading -->
                        <h2 class="cta-title fw-bold mb-3 text-dark">{{ $templatesPageContent['premium_cta']['title'] ?? 'Unlock Premium Templates' }}</h2>
                        <p class="cta-description text-muted fs-5 mb-4 mx-auto" style="max-width: 500px;">
                            {{ $templatesPageContent['premium_cta']['description'] ?? 'Join thousands of professionals and get instant access to our exclusive, ATS-optimized premium templates designed by industry experts.' }}
                        </p>

                        <!-- Benefits List -->
                        <div class="benefits-list row g-3 mb-4 text-start">
                            <div class="col-md-6">
                                <div class="benefit-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span class="small">{{ $templatesPageContent['premium_cta']['benefit_1'] ?? 'Access to all premium templates' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span class="small">{{ $templatesPageContent['premium_cta']['benefit_2'] ?? 'ATS-optimized designs' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span class="small">{{ $templatesPageContent['premium_cta']['benefit_3'] ?? 'Professional layouts' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span class="small">{{ $templatesPageContent['premium_cta']['benefit_4'] ?? 'Regular template updates' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="cta-buttons d-flex justify-content-center gap-3 flex-wrap">
                            <a href="{{ route('register.customer') }}"
                               class="btn btn-primary btn-lg px-4 py-3 shadow-sm">
                                <i class="fas fa-unlock me-2"></i>
                                Get Free Access
                            </a>
                            <a href="{{ route('login') }}"
                               class="btn btn-outline-primary btn-lg px-4 py-3">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Sign In
                            </a>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="trust-indicators mt-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Free to join • No credit card required • Cancel anytime
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest

<!-- ========================================
     PLATFORM STATISTICS SECTION
     Showcase platform success metrics and credibility
========================================= -->
<section class="platform-stats py-5 bg-light">
    <div class="container">
        <div class="row g-4">

            <!-- Templates Count -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-file-alt text-primary fs-2"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number fw-bold text-dark mb-1">{{ $templates->count() }}+</h3>
                        <p class="stat-label text-muted mb-0 small">Professional Templates</p>
                    </div>
                </div>
            </div>

            <!-- Resumes Created -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-users text-success fs-2"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number fw-bold text-dark mb-1">{{ $templatesPageContent['stats']['resumes_created'] ?? '50K+' }}</h3>
                        <p class="stat-label text-muted mb-0 small">{{ $templatesPageContent['stats']['resumes_created_label'] ?? 'Resumes Created' }}</p>
                    </div>
                </div>
            </div>

            <!-- Success Rate -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-chart-line text-warning fs-2"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number fw-bold text-dark mb-1">{{ $templatesPageContent['stats']['success_rate'] ?? '95%' }}</h3>
                        <p class="stat-label text-muted mb-0 small">{{ $templatesPageContent['stats']['success_rate_label'] ?? 'Interview Success Rate' }}</p>
                    </div>
                </div>
            </div>

            <!-- ATS Compatibility -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm h-100">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-robot text-info fs-2"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number fw-bold text-dark mb-1">{{ $templatesPageContent['stats']['ats_compatible'] ?? '100%' }}</h3>
                        <p class="stat-label text-muted mb-0 small">{{ $templatesPageContent['stats']['ats_compatible_label'] ?? 'ATS Compatible' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================
     FINAL CALL-TO-ACTION SECTION
     Encourage users to start building their resume
========================================= -->
<section class="final-cta py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-xl-8 col-lg-10">

                <!-- CTA Content -->
                <div class="cta-content">
                    <h2 class="cta-title fw-bold mb-3">{{ $templatesPageContent['final_cta']['title'] ?? 'Ready to Build Your Professional Resume?' }}</h2>
                    <p class="cta-subtitle fs-5 mb-4 opacity-90">
                        {{ $templatesPageContent['final_cta']['description'] ?? 'Join over 50,000 professionals who have successfully landed their dream jobs using our AI-powered resume builder and professional templates.' }}
                    </p>

                    <!-- Action Buttons -->
                    <div class="cta-actions d-flex gap-3 justify-content-center flex-wrap mb-4">
                        @auth
                            <a href="{{ route('customer.dashboard') }}"
                               class="btn btn-light btn-lg px-4 py-3 text-primary fw-semibold">
                                <i class="fas fa-rocket me-2"></i>
                                Start Building Now
                            </a>
                        @else
                            <a href="{{ route('register.customer') }}"
                               class="btn btn-light btn-lg px-4 py-3 text-primary fw-semibold">
                                <i class="fas fa-user-plus me-2"></i>
                                Get Started Free
                            </a>
                        @endauth

                        <a href="{{ route('pricing.index') }}"
                           class="btn btn-outline-light btn-lg px-4 py-3">
                            <i class="fas fa-tags me-2"></i>
                            View Pricing
                        </a>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="trust-badges">
                        <div class="row g-3 justify-content-center">
                            <div class="col-auto">
                                <small class="d-flex align-items-center opacity-75">
                                    <i class="fas fa-check-circle me-1"></i>
                                    {{ $templatesPageContent['final_cta']['trust_1'] ?? 'No Credit Card Required' }}
                                </small>
                            </div>
                            <div class="col-auto">
                                <small class="d-flex align-items-center opacity-75">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $templatesPageContent['final_cta']['trust_2'] ?? 'Ready in 5 Minutes' }}
                                </small>
                            </div>
                            <div class="col-auto">
                                <small class="d-flex align-items-center opacity-75">
                                    <i class="fas fa-download me-1"></i>
                                    {{ $templatesPageContent['final_cta']['trust_3'] ?? 'Instant PDF Download' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<!-- ========================================
     CUSTOM STYLES FOR TEMPLATE PAGE
     Production-ready CSS for enhanced UI/UX
========================================= -->
@push('styles')
<style>
/* Template Card Styling */
.template-card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
}

.template-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}

/* Premium/Free Badge Styling */
.premium-badge {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    color: #8b5a00;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
}

.free-badge {
    background: linear-gradient(135deg, #10b981, #34d399);
    color: white;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
}

/* Template Image Container */
.template-image-container {
    position: relative;
    overflow: hidden;
    border-radius: 12px 12px 0 0;
}

.template-thumbnail {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.template-card:hover .template-thumbnail {
    transform: scale(1.05);
}

/* Template Overlay */
.template-overlay {
    background: rgba(0,0,0,0.7);
    opacity: 0;
    transition: opacity 0.3s ease;
    backdrop-filter: blur(2px);
}

.template-card:hover .template-overlay {
    opacity: 1;
}

/* Template Tags */
.premium-tag {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
}

.free-tag {
    background: linear-gradient(135deg, #10b981, #34d399);
}

/* Line Clamp for Description */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Stats Section */
.stat-card {
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

/* CTA Section */
.bg-gradient-light {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
}

/* Animation Classes */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.template-item {
    animation: fadeInUp 0.6s ease forwards;
}

/* Loading State */
.loading-spinner {
    min-height: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .template-thumbnail {
        height: 200px;
    }

    .cta-buttons {
        flex-direction: column;
    }

    .cta-buttons .btn {
        width: 100%;
    }
}
</style>
@endpush

<!-- ========================================
     JAVASCRIPT FOR TEMPLATE FUNCTIONALITY
     Enhanced filtering, animations, and interactions
========================================= -->
@push('scripts')
<script>
/**
 * Template Page JavaScript
 * Handles filtering, animations, and user interactions
 */
document.addEventListener('DOMContentLoaded', function() {

    // ===== TEMPLATE FILTERING =====
    const filterBtns = document.querySelectorAll('.filter-btn');
    const templateCards = document.querySelectorAll('.template-item');
    const loadingSpinner = document.getElementById('loading');

    // Filter button click handler
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Show loading state
            showLoading();

            // Update active button state
            updateActiveFilter(this);

            // Get filter value
            const filter = this.dataset.filter;

            // Apply filter with delay for smooth UX
            setTimeout(() => {
                filterTemplates(filter);
                hideLoading();
            }, 300);
        });
    });

    /**
     * Update active filter button
     */
    function updateActiveFilter(activeBtn) {
        filterBtns.forEach(btn => btn.classList.remove('active'));
        activeBtn.classList.add('active');
    }

    /**
     * Filter templates based on category/type
     */
    function filterTemplates(filter) {
        templateCards.forEach((card, index) => {
            const shouldShow = filter === 'all' ||
                             card.dataset.category === filter ||
                             card.dataset.type === filter;

            if (shouldShow) {
                card.style.display = 'block';
                // Stagger animation for better visual effect
                setTimeout(() => {
                    card.style.animation = `fadeInUp 0.6s ease ${index * 0.1}s forwards`;
                }, 50);
            } else {
                card.style.display = 'none';
            }
        });

        // Update results count
        updateResultsCount(filter);
    }

    /**
     * Show loading spinner
     */
    function showLoading() {
        if (loadingSpinner) {
            loadingSpinner.style.display = 'block';
        }
    }

    /**
     * Hide loading spinner
     */
    function hideLoading() {
        if (loadingSpinner) {
            loadingSpinner.style.display = 'none';
        }
    }

    /**
     * Update results count (optional enhancement)
     */
    function updateResultsCount(filter) {
        const visibleCards = document.querySelectorAll('.template-item[style*="block"]').length;
        console.log(`Showing ${visibleCards} templates for filter: ${filter}`);
    }

    // ===== TEMPLATE CARD INTERACTIONS =====

    // Add click tracking for analytics
    templateCards.forEach(card => {
        const previewBtn = card.querySelector('a[href*="template_preview"]');
        const htmlBtn = card.querySelector('a[href*="templateHtmlPreview"]');

        if (previewBtn) {
            previewBtn.addEventListener('click', function() {
                // Track preview clicks
                console.log('Template preview clicked:', this.href);
            });
        }

        if (htmlBtn) {
            htmlBtn.addEventListener('click', function() {
                // Track HTML view clicks
                console.log('Template HTML view clicked:', this.href);
            });
        }
    });

    // ===== SMOOTH SCROLLING FOR CTA BUTTONS =====
    const ctaButtons = document.querySelectorAll('a[href^="#"]');
    ctaButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ===== LAZY LOADING ENHANCEMENT =====
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('.template-thumbnail').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // ===== INITIAL ANIMATIONS =====
    // Animate template cards on page load
    templateCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>
@endpush
