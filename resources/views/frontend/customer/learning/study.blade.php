@extends('frontend.layout.app')

@section('title', 'Study: ' . $course->title)

@push('styles')
<style>
.learning-header {
    background: var(--white);
    border-bottom: 1px solid var(--border-color);
    padding: 1rem 0;
    position: sticky;
    top: 0;
    z-index: 100;
}

.course-progress {
    background: var(--light-bg);
    padding: 1rem;
    border-radius: var(--border-radius-sm);
    margin-bottom: 1rem;
}

.progress-bar-custom {
    height: 8px;
    background: var(--border-color);
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--success-color);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.learning-sidebar {
    background: var(--white);
    border-right: 1px solid var(--border-color);
    height: calc(100vh - 120px);
    overflow-y: auto;
    position: sticky;
    top: 120px;
}

.learning-content {
    background: var(--white);
    min-height: calc(100vh - 120px);
    padding: 2rem;
}

.chapter-section {
    margin-bottom: 1.5rem;
}

.chapter-title {
    background: var(--light-bg);
    padding: 1rem;
    font-weight: 600;
    color: var(--text-primary);
    border-radius: var(--border-radius-sm);
    margin-bottom: 0.5rem;
}

.lesson-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius-sm);
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    color: var(--text-primary);
}

.lesson-item:hover {
    background: var(--light-bg);
    color: var(--text-primary);
    text-decoration: none;
}

.lesson-item.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.lesson-item.completed {
    background: var(--success-color);
    color: white;
    border-color: var(--success-color);
}

.lesson-icon {
    margin-right: 0.75rem;
    flex-shrink: 0;
}

.lesson-info {
    flex-grow: 1;
}

.lesson-title {
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.lesson-duration {
    font-size: 0.75rem;
    opacity: 0.8;
}

.video-container {
    background: #000;
    border-radius: var(--border-radius-sm);
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 56.25%;
    height: 0;
    overflow: hidden;
}

.video-placeholder {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 4rem;
}

.lesson-content {
    background: var(--light-bg);
    padding: 2rem;
    border-radius: var(--border-radius-sm);
    margin-bottom: 2rem;
}

.lesson-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background: var(--light-bg);
    border-radius: var(--border-radius-sm);
}

.instructor-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: var(--light-bg);
    border-radius: var(--border-radius-sm);
    margin-bottom: 2rem;
}

.instructor-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
}
</style>
@endpush

@section('content')
<div class="learning-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">{{ $course->title }}</h5>
                <small class="text-muted">{{ $course->instructor->name ?? 'Unknown Instructor' }}</small>
            </div>
            <div class="col-md-4">
                <div class="course-progress">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Progress</small>
                        <small>{{ number_format($enrollment->progress_percentage, 1) }}%</small>
                    </div>
                    <div class="progress-bar-custom">
                        <div class="progress-fill" style="width: {{ $enrollment->progress_percentage }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3">
            <div class="learning-sidebar p-3">
                <h6 class="mb-3">Course Content</h6>

                @foreach($course->chapters as $chapter)
                <div class="chapter-section">
                    <div class="chapter-title">
                        {{ $chapter->title }}
                        <small class="float-end">{{ $chapter->lessons->count() }} lessons</small>
                    </div>

                    @foreach($chapter->lessons as $lesson)
                    <a href="{{ route('customer.learning.lesson', [$course->id, $lesson->id]) }}"
                       class="lesson-item {{ $currentLesson && $currentLesson->id === $lesson->id ? 'active' : '' }} {{ in_array($lesson->id, $completedLessons) ? 'completed' : '' }}">
                        <div class="lesson-icon">
                            @if(in_array($lesson->id, $completedLessons))
                                <i class="bi bi-check-circle-fill"></i>
                            @elseif($currentLesson && $currentLesson->id === $lesson->id)
                                <i class="bi bi-play-circle-fill"></i>
                            @else
                                <i class="bi bi-play-circle"></i>
                            @endif
                        </div>
                        <div class="lesson-info">
                            <div class="lesson-title">{{ $lesson->title }}</div>
                            @if($lesson->video_duration)
                                <div class="lesson-duration">{{ $lesson->video_duration }}</div>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
                @endforeach

                @if($course->chapters->count() === 0)
                <div class="text-center text-muted py-4">
                    <i class="bi bi-book display-4 mb-3"></i>
                    <p>Course content is being prepared.</p>
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-9">
            <div class="learning-content">
                @if($currentLesson)
                <h2 class="mb-3">{{ $currentLesson->title }}</h2>

                <div class="video-container">
                    @if($currentLesson->video_url)
                        @php
                            $videoId = null;
                            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $currentLesson->video_url, $matches)) {
                                $videoId = $matches[1];
                            }
                        @endphp
                        @if($videoId)
                            <iframe 
                                src="https://www.youtube.com/embed/{{ $videoId }}?rel=0&modestbranding=1" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                            </iframe>
                        @else
                            <div class="video-placeholder">
                                <i class="bi bi-exclamation-triangle"></i>
                                <p class="mt-2">Invalid video URL</p>
                            </div>
                        @endif
                    @else
                        <div class="video-placeholder">
                            <i class="bi bi-play-circle"></i>
                            <p class="mt-2">No video available</p>
                        </div>
                    @endif
                </div>

                @if($currentLesson->content)
                <div class="lesson-content">
                    <h5>Lesson Content</h5>
                    {!! nl2br(e($currentLesson->content)) !!}
                </div>
                @endif

                <div class="lesson-navigation">
                    <div>
                        @if(!in_array($currentLesson->id, $completedLessons))
                        <button type="button" class="btn btn-success" onclick="markAsCompleted({{ $currentLesson->id }})">
                            <i class="bi bi-check-circle me-1"></i>
                            Mark as Complete
                        </button>
                        @else
                        <span class="text-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Completed
                        </span>
                        @endif
                    </div>

                    <div>
                        <!-- Navigation buttons would go here -->
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-book display-1 text-muted mb-4"></i>
                    <h3>Welcome to {{ $course->title }}</h3>
                    <p class="text-muted mb-4">Select a lesson from the sidebar to start learning.</p>

                    @if($course->chapters->count() > 0 && $course->chapters->first()->lessons->count() > 0)
                    <a href="{{ route('customer.learning.lesson', [$course->id, $course->chapters->first()->lessons->first()->id]) }}" class="btn btn-primary">
                        <i class="bi bi-play-circle me-1"></i>
                        Start First Lesson
                    </a>
                    @endif
                </div>
                @endif

                <div class="instructor-info">
                    <div class="instructor-avatar">
                        {{ substr($course->instructor->name ?? 'I', 0, 2) }}
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $course->instructor->name ?? 'Unknown Instructor' }}</h6>
                        <small class="text-muted">Course Instructor</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markAsCompleted(lessonId) {
    fetch(`{{ route('customer.learning.lesson.complete', [$course->id, '__LESSON_ID__']) }}`.replace('__LESSON_ID__', lessonId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (window.customerDashboard) {
                window.customerDashboard.showToast(data.message, 'success');
            }

            // Update UI
            const lessonItem = document.querySelector(`a[href*="lesson/${lessonId}"]`);
            if (lessonItem) {
                lessonItem.classList.add('completed');
                lessonItem.querySelector('.lesson-icon i').className = 'bi bi-check-circle-fill';
            }

            // Update progress bar
            const progressFill = document.querySelector('.progress-fill');
            const progressText = document.querySelector('.course-progress small:last-child');
            if (progressFill && progressText && data.progress !== undefined) {
                progressFill.style.width = data.progress + '%';
                progressText.textContent = data.progress.toFixed(1) + '%';
            }

            // Handle quiz redirect
            if (data.has_quiz && data.quiz_id) {
                setTimeout(() => {
                    window.location.href = `{{ route('customer.learning.quiz', [$course->id, '__LESSON_ID__']) }}`.replace('__LESSON_ID__', lessonId);
                }, 1000);
                return;
            }

            // Update button
            const button = document.querySelector(`button[onclick="markAsCompleted(${lessonId})"]`);
            if (button) {
                button.outerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Completed</span>';
            }

            // Reload page after a short delay to update sidebar
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            if (window.customerDashboard) {
                window.customerDashboard.showToast('Failed to mark lesson as complete', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (window.customerDashboard) {
            window.customerDashboard.showToast('An error occurred', 'error');
        }
    });
}
</script>
@endpush
