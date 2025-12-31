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
    justify-content: between;
    align-items: center;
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

                @if($course->rating)
                <div class="meta-item">
                    <div class="d-flex align-items-center">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $course->rating ? '-fill' : '' }} text-warning"></i>
                        @endfor
                        <span class="ms-2">{{ $course->rating }} ({{ $course->enrollments }} students)</span>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-lg-4 text-center">
                @if($course->thumbnail)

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

                    @if($course->chapters->count() > 0)
                    <h3 class="mt-5 mb-4">Course Content</h3>
                    <div class="course-curriculum">
                        @foreach($course->chapters as $chapter)
                        <div class="chapter-item">
                            <div class="chapter-header" onclick="toggleChapter({{ $chapter->id }})">
                                <div>
                                    <h6 class="mb-0">{{ $chapter->title }}</h6>
                                    <small class="text-muted">{{ $chapter->lessons->count() }} lessons</small>
                                </div>
                                <i class="bi bi-chevron-down" id="chevron-{{ $chapter->id }}"></i>
                            </div>
                            <div class="chapter-content" id="chapter-{{ $chapter->id }}">
                                @foreach($chapter->lessons as $lesson)
                                <div class="lesson-item">
                                    <i class="bi bi-play-circle lesson-icon"></i>
                                    <span>{{ $lesson->title }}</span>
                                    @if($lesson->duration)
                                        <small class="text-muted ms-auto">{{ $lesson->duration }}</small>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if($course->instructor)
                    <div class="instructor-card">
                        <div class="instructor-avatar">
                            {{ substr($course->instructor->name, 0, 2) }}
                        </div>
                        <div>
                            <h6 class="mb-1">{{ $course->instructor->name }}</h6>
                            <p class="text-muted mb-0">Course Instructor</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="course-sidebar">
                    @if($isEnrolled)
                        <div class="progress-info">
                            <h6>Your Progress</h6>
                            <div class="progress mb-2">
                                <div class="progress-bar" style="width: {{ $enrollment->progress_percentage }}%"></div>
                            </div>
                            <small class="text-muted">{{ number_format($enrollment->progress_percentage, 1) }}% Complete</small>
                        </div>

                        <a href="{{ route('customer.learning.study', $course->id) }}" class="btn btn-primary btn-study">
                            <i class="bi bi-play-circle me-2"></i>
                            {{ $enrollment->progress_percentage > 0 ? 'Continue Learning' : 'Start Learning' }}
                        </a>

                        <div class="text-center">
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Enrolled on {{ $enrollment->enrolled_at->format('M d, Y') }}
                            </small>
                        </div>
                    @else
                        <div class="course-price text-center">
                            @if($course->discount_price)
                                ${{ number_format($course->discount_price, 2) }}
                                <span class="original-price">${{ number_format($course->price, 2) }}</span>
                            @else
                                ${{ number_format($course->price, 2) }}
                            @endif
                        </div>

                        @auth
                            @if(auth()->user()->role_id == 2)
                                <button type="button" class="btn btn-primary btn-purchase" onclick="purchaseCourse({{ $course->id }})">
                                    <i class="bi bi-cart-plus me-2"></i>
                                    Purchase Course
                                </button>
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
                                <i class="bi bi-check-circle text-success me-2"></i>
                                {{ $course->lessons->count() }} lessons
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Lifetime access
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Certificate of completion
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Mobile and desktop access
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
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
</script>
@endpush
