@extends('frontend.layout.app')

@section('title', __('about.page_title'))
@section('description', __('about.page_description'))

@section('content')
<main>
    <!-- Hero Section: Main banner introducing company mission and key achievements -->
    <section class="hero-section text-white py-5" style="background-color: #0D6EFD;">
        <div class="container">
            <div class="row align-items-center about-hero-section">
                <!-- Hero Content: Company introduction and value propositions -->
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">{{ $aboutContent['hero']['title'] ?? 'AI-Powered Career Development Platform' }}</h1>
                    <p class="lead mb-4 text-white">{{ $aboutContent['hero']['description'] ?? 'Transform your career with our comprehensive AI-driven platform.' }}</p>

                    <!-- Achievement Badges: Key company metrics and credentials -->
                    <div class="d-flex flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-trophy-fill text-warning me-2"></i>
                            <span class=" text-white">{{ $aboutContent['hero']['badge_1'] ?? 'Industry Leader' }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-people-fill text-success me-2"></i>
                            <span class=" text-white">{{ $aboutContent['hero']['badge_2'] ?? '50,000+ Active Users' }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-globe-americas text-info me-2"></i>
                            <span class=" text-white">{{ $aboutContent['hero']['badge_3'] ?? 'Global Platform' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Hero Visual: AI/Technology representation -->
                <div class="col-lg-6 text-center">
                    <i class="bi bi-robot display-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Overview Section: Detailed information about company background and achievements -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Company Image: Visual representation of technology and innovation -->
                <div class="col-lg-6 mb-4">
                    <img src="{{ $aboutContent['company']['image'] ?? 'https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=2070&auto=format&fit=crop' }}"
                        alt="Company workspace" class="img-fluid rounded shadow">
                </div>

                <!-- Company Information: Background story and key metrics -->
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">{{ $aboutContent['company']['title'] ?? 'About Our Company' }}</h2>
                    <p class="text-muted mb-4">{{ $aboutContent['company']['description'] ?? 'We are revolutionizing career development through artificial intelligence.' }}</p>

                    <!-- Statistics Grid: Key performance indicators and achievements -->
                    <div class="row mb-4">
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-light rounded about-stat-card">
                                <h3 class="fw-bold text-primary mb-1">{{ $aboutContent['stats']['resumes'] ?? '100K+' }}</h3>
                                <p class="mb-0 small">{{ $aboutContent['stats']['resumes_label'] ?? 'Resumes Created' }}</p>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-light rounded about-stat-card">
                                <h3 class="fw-bold text-success mb-1">{{ $aboutContent['stats']['jobs'] ?? '25K+' }}</h3>
                                <p class="mb-0 small">{{ $aboutContent['stats']['jobs_label'] ?? 'Jobs Posted' }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded about-stat-card">
                                <h3 class="fw-bold text-info mb-1">{{ $aboutContent['stats']['courses'] ?? '500+' }}</h3>
                                <p class="mb-0 small">{{ $aboutContent['stats']['courses_label'] ?? 'Courses Available' }}</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-light rounded about-stat-card">
                                <h3 class="fw-bold text-warning mb-1">{{ $aboutContent['stats']['satisfaction'] ?? '98%' }}</h3>
                                <p class="mb-0 small">{{ $aboutContent['stats']['satisfaction_label'] ?? 'User Satisfaction' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons: Primary call-to-action links -->
                    <div class="d-flex gap-3">
                        <a href="{{ route('contact_us') }}" class="btn btn-primary">
                            <i class="bi bi-chat-dots me-2"></i> {{ auto_lang('about.contact_us') }}
                        </a>
                        <a href="{{ url('/pricing') }}" class="btn btn-outline-primary">
                            <i class="bi bi-eye me-2"></i> {{ auto_lang('about.view_plans') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Our Foundation & Future</h2>
                    <p class="text-muted">Built on innovation, driven by results, focused on transforming careers
                        worldwide.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-bullseye fs-2"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-3">{{ $aboutContent['mission']['title'] ?? 'Our Mission' }}</h3>
                            <p class="text-muted">{{ $aboutContent['mission']['description'] ?? 'To democratize career success by providing AI-powered tools that help professionals create compelling resumes, discover perfect job matches, and continuously develop their skills through personalized learning paths.' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-4">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-binoculars fs-2"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-3">{{ $aboutContent['vision']['title'] ?? 'Our Vision' }}</h3>
                            <p class="text-muted">{{ $aboutContent['vision']['description'] ?? 'To become the global standard for AI-driven career development, where every professional has access to intelligent tools that accelerate their career growth and every employer finds the perfect talent match.' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center">
                        <div class="card-body p-4">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-gem fs-2"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-3">{{ $aboutContent['values']['title'] ?? 'Our Values' }}</h3>
                            <p class="text-muted">{{ $aboutContent['values']['description'] ?? 'Excellence in AI innovation, transparency in our processes, inclusivity in our platform design, and unwavering commitment to user privacy and data security.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Platform Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Comprehensive Career Ecosystem</h2>
                    <p class="text-muted">Three integrated platforms working together to accelerate your professional
                        growth.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="text-center p-4 career-card">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-file-earmark-text text-primary fs-2"></i>
                        </div>
                        <h4 class="h5 fw-semibold mb-3">AI Resume Builder</h4>
                        <p class="text-muted mb-3">Create ATS-optimized resumes with AI-powered content suggestions,
                            professional templates, and real-time optimization feedback.</p>
                        <ul class="list-unstyled small text-muted text-start">
                            <li><i class="bi bi-check-circle text-success me-2"></i>50+ Professional Templates</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>ATS Compatibility Score</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>AI Content Optimization</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="text-center p-4 career-card">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-briefcase text-success fs-2"></i>
                        </div>
                        <h4 class="h5 fw-semibold mb-3">Job Marketplace</h4>
                        <p class="text-muted mb-3">Connect with top employers through intelligent job matching,
                            application tracking, and direct communication channels.</p>
                        <ul class="list-unstyled text-start small text-muted">
                            <li><i class="bi bi-check-circle text-success me-2"></i>Smart Job Matching</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Application Tracking</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Direct Employer Contact</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="text-center p-4 career-card">
                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-mortarboard text-info fs-2"></i>
                        </div>
                        <h4 class="h5 fw-semibold mb-3">Learning Management</h4>
                        <p class="text-muted mb-3">Enhance your skills with industry-relevant courses, certifications,
                            and personalized learning paths from expert instructors.</p>
                        <ul class="list-unstyled text-start small text-muted">
                            <li><i class="bi bi-check-circle text-success me-2"></i>Expert-Led Courses</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Industry Certifications</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Progress Tracking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Why Industry Leaders Choose Us</h2>
                    <p class="text-muted">Trusted by professionals and organizations worldwide for our innovation and
                        results.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-lightning text-primary fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Lightning Fast</h5>
                        <p class="text-muted small">Create professional resumes in under 10 minutes with our AI
                            assistance.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-shield-check text-success fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Enterprise Security</h5>
                        <p class="text-muted small">Bank-level encryption and GDPR compliance protect your sensitive
                            data.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-headset text-info fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">24/7 Support</h5>
                        <p class="text-muted small">Expert support team available around the clock to assist your
                            success.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-graph-up text-warning fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Proven Results</h5>
                        <p class="text-muted small">85% of users report landing interviews within 30 days of using our
                            platform.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
 

    <!-- Testimonials Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">What Our Community Says</h2>
                    <p class="text-muted">Hear from professionals who have transformed their careers with our platform.</p>
                </div>
            </div>

            @php
                $testimonialsByType = [
                    'instructor' => App\Models\Testimonial::ofType('instructor')->where('is_approved', true)->get(),
                    'student' => App\Models\Testimonial::ofType('student')->where('is_approved', true)->get(),
                    'course' => App\Models\Testimonial::ofType('course')->where('is_approved', true)->get(),
                ];
                $typeLabels = [
                    'instructor' => 'Instructors',
                    'student' => 'Students',
                    'course' => 'Course Reviews'
                ];
            @endphp

            @foreach($testimonialsByType as $type => $testimonials)
                @if($testimonials->count() > 0)
                    <div class="mb-5">
                        <h4 class="fw-semibold mb-4 text-center">{{ $typeLabels[$type] }}</h4>
                        <div class="swiper testimonials-swiper-{{ $type }}">
                            <div class="swiper-wrapper">
                                @foreach($testimonials as $testimonial)
                                    <div class="swiper-slide">
                                        <x-testimonial-card :testimonial="$testimonial" />
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    </div>
                @endif
            @endforeach

            @if(collect($testimonialsByType)->flatten()->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-chat-quote display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No testimonials available yet</h4>
                    <p class="text-muted">Be the first to share your experience with our platform!</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 hero-section text-white" style="background-color: #0D6EFD;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <h2 class="fw-bold mb-3">{{ $aboutContent['cta']['title'] ?? 'Join 50,000+ Professionals Advancing Their Careers' }}</h2>
                    <p class="lead mb-4 text-light">{{ $aboutContent['cta']['description'] ?? 'Start your journey today with our comprehensive AI-powered career development platform. No credit card required for your free trial.' }}</p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center mb-4">
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-rocket-takeoff me-2"></i> Start Free Trial
                        </a>
                        <a href="{{ route('contact_us') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-telephone me-2"></i> Schedule Demo
                        </a>
                    </div>
                    <p class="small mb-0 opacity-75 text-light">
                        <i class="bi bi-shield-check me-1 text-light"></i> Free 14-day trial • No setup fees • Cancel
                        anytime
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
    .career-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border: 2px solid #ddd;
        height: 100%;
        border-radius: 10px;
    }
    .swiper-button-next,
    .swiper-button-prev {
        color: #0D6EFD;
    }
    .swiper-pagination-bullet-active {
        background: #0D6EFD;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all testimonial swipers
    const testimonialTypes = ['instructor', 'student', 'course'];
    
    testimonialTypes.forEach(type => {
        const swiperElement = document.querySelector(`.testimonials-swiper-${type}`);
        if (swiperElement) {
            new Swiper(`.testimonials-swiper-${type}`, {
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                pagination: {
                    el: `.testimonials-swiper-${type} .swiper-pagination`,
                    clickable: true,
                },
                navigation: {
                    nextEl: `.testimonials-swiper-${type} .swiper-button-next`,
                    prevEl: `.testimonials-swiper-${type} .swiper-button-prev`,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                    },
                    992: {
                        slidesPerView: 3,
                    }
                }
            });
        }
    });
});
</script>
@endpush