@extends('frontend.layout.app')

@section('title', $course->title)

@push('styles')
    <style>
        .course-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
        }

        .course-thumbnail {
            width: 100%;
            max-width: 400px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
        }

        .course-price {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .course-price .original-price {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 1.2rem;
            margin-left: 0.5rem;
        }

        .course-meta {
            display: flex;
            gap: 2rem;
            margin: 1rem 0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .course-content {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-top: -3rem;
            position: relative;
            z-index: 10;
        }

        .course-sidebar {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            padding: 2rem;
            position: sticky;
            top: 2rem;
        }

        .chapter-item {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .chapter-header {
            background: var(--light-bg);
            padding: 1rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.2s ease;
        }

        .chapter-content {
            padding: 0;
            display: none;
        }

        .chapter-content.show {
            display: block;
        }

        .lesson-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .lesson-item:last-child {
            border-bottom: none;
        }

        .lesson-icon {
            color: var(--text-muted);
        }

        .btn-purchase {
            width: 100%;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .btn-study {
            width: 100%;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .progress-info {
            background: var(--light-bg);
            padding: 1rem;
            border-radius: var(--border-radius-sm);
            margin-bottom: 1rem;
        }

        .instructor-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
            margin-top: 2rem;
        }

        .instructor-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .course-stats {
            display: flex;
            gap: 2rem;
            margin: 2rem 0;
            padding: 1.5rem;
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .chapter-header:hover {
            background: #e2e8f0;
        }

        .lesson-item:hover {
            background: var(--light-bg);
        }

        .related-course-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .related-course-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .share-buttons .btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        @media (max-width: 768px) {
            .course-meta {
                flex-direction: column;
                gap: 1rem;
            }

            .course-stats {
                flex-direction: column;
                gap: 1rem;
            }

            .course-sidebar {
                margin-top: 2rem;
            }
        }
    </style>
@endpush

@section('content')
    <section class="course-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">{{ $course->title }}</h1>
                    <p class="lead mb-4">{{ $course->short_description }}</p>

                    <div class="course-meta">
                        <div class="meta-item">
                            <i class="bi bi-person"></i>
                            <span>{{ $course->instructor->name ?? 'Unknown Instructor' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="bi bi-tag"></i>
                            <span>{{ $course->courseCategory->name ?? 'Uncategorized' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="bi bi-clock"></i>
                            <span>{{ $course->duration ?? 'Self-paced' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="bi bi-bar-chart"></i>
                            <span>{{ ucfirst($course->level) }}</span>
                        </div>
                    </div>

                    @if ($course->rating)
                        <div class="meta-item">
                            <div class="d-flex align-items-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $course->rating ? '-fill' : '' }} text-warning"></i>
                                @endfor
                                <span class="ms-2">{{ $course->rating }} ({{ $course->enrollments }} students)</span>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-lg-4 text-center">
                    @if ($course->thumbnail)
                        <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}" class="img-fluid rounded">
                    @else
                        <div class="course-thumbnail bg-light d-flex align-items-center justify-content-center">
                            <i class="bi bi-play-circle display-1 text-primary"></i>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="course-content p-4">
                        <h3 class="mb-4">About This Course</h3>
                        <div class="course-description">
                            {!! nl2br(e($course->description)) !!}
                        </div>

                        <!-- Course Statistics -->
                        <div class="course-stats">
                            <div class="stat-item">
                                <span class="stat-number">{{ $course->enrollments }}</span>
                                <span class="stat-label">Students</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">{{ $course->lessons->count() }}</span>
                                <span class="stat-label">Lessons</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">{{ $course->chapters->count() }}</span>
                                <span class="stat-label">Chapters</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">{{ number_format($course->rating ?? 0, 1) }}</span>
                                <span class="stat-label">Rating</span>
                            </div>
                        </div>

                        @if ($course->chapters->count() > 0)
                            <h3 class="mt-5 mb-4">Course Content</h3>
                            <div class="course-curriculum">
                                @foreach ($course->chapters as $chapter)
                                    <div class="chapter-item">
                                        <div class="chapter-header" onclick="toggleChapter({{ $chapter->id }})">
                                            <div>
                                                <h6 class="mb-0">{{ $chapter->title }}</h6>
                                                <small class="text-muted">{{ $chapter->lessons->count() }} lessons</small>
                                            </div>
                                            <i class="bi bi-chevron-down" id="chevron-{{ $chapter->id }}"></i>
                                        </div>
                                        <div class="chapter-content" id="chapter-{{ $chapter->id }}">
                                            @foreach ($chapter->lessons as $lesson)
                                                <div class="lesson-item">
                                                    <i class="bi bi-play-circle lesson-icon"></i>
                                                    <span>{{ $lesson->title }}</span>
                                                    @if ($lesson->duration)
                                                        <small class="text-muted ms-auto">{{ $lesson->duration }}</small>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($course->instructor)
                            <div class="instructor-card">
                                <div class="instructor-avatar">
                                    {{ substr($course->instructor->name, 0, 2) }}
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $course->instructor->name }}</h6>
                                    <p class="text-muted mb-0">Course Instructor</p>
                                    @if ($course->instructor->bio)
                                        <small class="text-muted">{{ Str::limit($course->instructor->bio, 100) }}</small>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Course Requirements -->
                        <h3 class="mt-5 mb-4">Requirements</h3>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Basic computer skills
                            </li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Internet connection</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Willingness to learn</li>
                        </ul>

                        <!-- What You'll Learn -->
                        <h3 class="mt-5 mb-4">What You'll Learn</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Core concepts and
                                        fundamentals</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Practical
                                        hands-on experience</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Real-world
                                        applications</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Best practices
                                        and techniques</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Industry
                                        standards</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Professional
                                        skills</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="course-sidebar">
                        @if ($isEnrolled)
                            <div class="progress-info">
                                <h6>Your Progress</h6>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ $enrollment->progress_percentage }}%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($enrollment->progress_percentage, 1) }}%
                                    Complete</small>
                            </div>

                            <a href="{{ route('customer.learning.study', $course->id) }}"
                                class="btn btn-primary btn-study">
                                <i class="bi bi-play-circle me-2"></i>
                                {{ $enrollment->progress_percentage > 0 ? 'Continue Learning' : 'Start Learning' }}
                            </a>

                            <a href="{{ route('customer.enrollments.show', $enrollment->id) }}"
                                class="btn btn-outline-primary w-100 mb-3">
                                <i class="bi bi-info-circle me-2"></i>
                                View Enrollment Details
                            </a>

                            <div class="text-center">
                                <small class="text-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Enrolled on
                                    {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y') : $enrollment->created_at->format('M d, Y') }}
                                </small>
                            </div>
                        @else
                            <div class="course-price text-center">
                                @if ($course->discount_price)
                                    ${{ number_format($course->discount_price, 2) }}
                                    <span class="original-price">${{ number_format($course->price, 2) }}</span>
                                @else
                                    ${{ number_format($course->price, 2) }}
                                @endif
                            </div>

                            @auth
                                @if (auth()->user()->role_id == 2)
                                    <button type="button" class="btn btn-primary btn-purchase"
                                        onclick="purchaseCourse({{ $course->id }})">
                                        <i class="bi bi-cart-plus me-2"></i>
                                        Purchase Course
                                    </button>

                                    <div class="mt-3 text-center">
                                        <small class="text-muted">
                                            <i class="bi bi-shield-check me-1"></i>
                                            30-day money-back guarantee
                                        </small>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <small>Please login as a customer to purchase this course.</small>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-purchase">
                                    <i class="bi bi-person me-2"></i>
                                    Login to Purchase
                                </a>
                            @endauth
                        @endif

                        <div class="course-features mt-4">
                            <h6>This course includes:</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-play-circle text-primary me-2"></i>
                                    {{ $course->lessons->count() }} lessons
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-clock text-primary me-2"></i>
                                    {{ $course->duration ?? 'Self-paced' }}
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-infinity text-primary me-2"></i>
                                    Lifetime access
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-award text-primary me-2"></i>
                                    Certificate of completion
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-phone text-primary me-2"></i>
                                    Mobile and desktop access
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-arrow-clockwise text-primary me-2"></i>
                                    30-day money-back guarantee
                                </li>
                            </ul>

                            <div class="mt-4 pt-3 border-top">
                                <h6 class="mb-3">Share this course</h6>
                                <div class="d-flex gap-2 share-buttons">
                                    <button class="btn btn-outline-primary btn-sm" onclick="shareOnFacebook()"
                                        title="Share on Facebook">
                                        <i class="bi bi-facebook"></i>
                                    </button>
                                    <button class="btn btn-outline-info btn-sm" onclick="shareOnTwitter()"
                                        title="Share on Twitter">
                                        <i class="bi bi-twitter"></i>
                                    </button>
                                    <button class="btn btn-outline-success btn-sm" onclick="shareOnWhatsApp()"
                                        title="Share on WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="copyLink()"
                                        title="Copy Link">
                                        <i class="bi bi-link-45deg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($relatedCourses->count() > 0)
                <div class="row mt-5">
                    <div class="col-12">
                        <h3 class="mb-4">Related Courses</h3>
                        <div class="row">
                            @foreach ($relatedCourses as $relatedCourse)
                                <div class="col-md-6 col-lg-3 mb-4">
                                    <div class="card h-100 related-course-card">
                                        @if ($relatedCourse->thumbnail)
                                            <img src="{{ asset('storage/' . $relatedCourse->thumbnail) }}"
                                                class="card-img-top" alt="{{ $relatedCourse->title }}"
                                                style="height: 200px; object-fit: cover;">
                                        @else
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                                style="height: 200px;">
                                                <i class="bi bi-play-circle display-4 text-primary"></i>
                                            </div>
                                        @endif
                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title">{{ Str::limit($relatedCourse->title, 50) }}</h6>
                                            <p class="card-text text-muted small flex-grow-1">
                                                {{ Str::limit($relatedCourse->short_description, 80) }}</p>
                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i
                                                        class="bi bi-person me-1"></i>{{ $relatedCourse->instructor->name ?? 'Unknown' }}
                                                </small>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-primary fw-bold">
                                                    @if ($relatedCourse->discount_price)
                                                        ${{ number_format($relatedCourse->discount_price, 2) }}
                                                        <small
                                                            class="text-muted text-decoration-line-through ms-1">${{ number_format($relatedCourse->price, 2) }}</small>
                                                    @else
                                                        ${{ number_format($relatedCourse->price, 2) }}
                                                    @endif
                                                </div>
                                                <a href="{{ route('customer.courses.show', $relatedCourse->id) }}"
                                                    class="btn btn-sm btn-outline-primary">View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function toggleChapter(chapterId) {
            const content = document.getElementById('chapter-' + chapterId);
            const chevron = document.getElementById('chevron-' + chapterId);

            if (content.classList.contains('show')) {
                content.classList.remove('show');
                chevron.classList.remove('bi-chevron-up');
                chevron.classList.add('bi-chevron-down');
            } else {
                content.classList.add('show');
                chevron.classList.remove('bi-chevron-down');
                chevron.classList.add('bi-chevron-up');
            }
        }

        function purchaseCourse(courseId) {
            window.location.href = `/customer/purchase/course/${courseId}`;
        }

        // Social sharing functions
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent('{{ $course->title }}');
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        }

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent('Check out this course: {{ $course->title }}');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${title}`, '_blank', 'width=600,height=400');
        }

        function shareOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent('Check out this course: {{ $course->title }}');
            window.open(`https://wa.me/?text=${title} ${url}`, '_blank');
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(function() {
                showToast('Link copied to clipboard!', 'success');
            }).catch(function() {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = window.location.href;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                showToast('Link copied to clipboard!', 'success');
            });
        }

        // Toast notification function
        function showToast(message, type = 'info') {
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        `;
                document.body.appendChild(toastContainer);
            }

            const toast = document.createElement('div');
            const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' :
                '#3b82f6';
            toast.style.cssText = `
        background: ${bgColor};
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 300px;
        word-wrap: break-word;
    `;
            toast.textContent = message;

            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
            }, 100);

            setTimeout(() => {
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }

        // Auto-expand first chapter
        document.addEventListener('DOMContentLoaded', function() {
            const firstChapter = document.querySelector('.chapter-item');
            if (firstChapter) {
                const firstChapterId = firstChapter.querySelector('.chapter-header').getAttribute('onclick').match(
                    /\d+/)[0];
                toggleChapter(firstChapterId);
            }
        });
    </script>
@endpush
