@extends('frontend.layout.app')

@section('title', $lesson->title . ' - ' . $course->title)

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
</style>
@endpush

@section('content')
<div class="learning-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="mb-0">{{ $lesson->title }}</h5>
                <small class="text-muted">{{ $course->title }} • {{ $course->instructor->name ?? 'Unknown Instructor' }}</small>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('customer.learning.study', $course->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Next
                </a>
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

                    @foreach($chapter->lessons as $chapterLesson)
                    <a href="{{ route('customer.learning.lesson', [$course->id, $chapterLesson->id]) }}"
                       class="lesson-item {{ $lesson->id === $chapterLesson->id ? 'active' : '' }} {{ in_array($chapterLesson->id, $completedLessons) ? 'completed' : '' }}">
                        <div class="lesson-icon">
                            @if(in_array($chapterLesson->id, $completedLessons))
                                <i class="bi bi-check-circle-fill"></i>
                            @elseif($lesson->id === $chapterLesson->id)
                                <i class="bi bi-play-circle-fill"></i>
                            @else
                                <i class="bi bi-play-circle"></i>
                            @endif
                        </div>
                        <div class="lesson-info">
                            <div class="lesson-title">{{ $chapterLesson->title }}</div>
                            @if($chapterLesson->video_duration)
                                <div class="lesson-duration">{{ $chapterLesson->video_duration }}</div>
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
                <h2 class="mb-3">{{ $lesson->title }}</h2>

                @if($lesson->chapter)
                <p class="text-muted mb-4">
                    <i class="bi bi-folder me-1"></i>
                    {{ $lesson->chapter->title }}
                </p>
                @endif

                <div class="video-container">
                    @if($lesson->video_url)
                        @php
                            $videoId = null;
                            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $lesson->video_url, $matches)) {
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

                @if($lesson->content)
                <div class="lesson-content">
                    <h5>Lesson Content</h5>
                    {!! nl2br(e($lesson->content)) !!}
                </div>
                @endif

                <div class="lesson-navigation">
                    <div>
                        @if(!$progress || !$progress->is_completed)
                        <button type="button" class="btn btn-success" onclick="markAsCompleted({{ $lesson->id }})">
                            <i class="bi bi-check-circle me-1"></i>
                            Mark as Complete
                        </button>
                        @else
                        <span class="text-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Completed on {{ $progress->completed_at->format('M d, Y') }}
                        </span>
                        @endif
                    </div>

                    <div>
                        @php
                            $allLessons = collect();
                            foreach($course->chapters as $chapter) {
                                $allLessons = $allLessons->merge($chapter->lessons);
                            }
                            $currentIndex = $allLessons->search(function($item) use ($lesson) {
                                return $item->id === $lesson->id;
                            });
                            $prevLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
                            $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;
                        @endphp

                        @if($prevLesson)
                        <a href="{{ route('customer.learning.lesson', [$course->id, $prevLesson->id]) }}" class="btn btn-outline-primary me-2">
                            <i class="bi bi-chevron-left me-1"></i>
                            Previous
                        </a>
                        @endif

                        @if($nextLesson)
                        <a href="{{ route('customer.learning.lesson', [$course->id, $nextLesson->id]) }}" class="btn btn-primary">
                            Next
                            <i class="bi bi-chevron-right ms-1"></i>
                        </a>
                        @endif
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
            showToast(data.message, 'success');

            // Update UI
            const lessonItem = document.querySelector(`a[href*="lesson/${lessonId}"]`);
            if (lessonItem) {
                lessonItem.classList.add('completed');
                lessonItem.querySelector('.lesson-icon i').className = 'bi bi-check-circle-fill';
            }

            // Update button
            const button = document.querySelector(`button[onclick="markAsCompleted(${lessonId})"]`);
            if (button) {
                button.outerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Completed on ' + new Date().toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'}) + '</span>';
            }
        } else {
            showToast('Failed to mark lesson as complete', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred', 'error');
    });
}

// Simple toast notification function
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
    const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' : '#3b82f6';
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
    }, 4000);
}
</script>
@endpush
