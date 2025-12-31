@extends('frontend.layout.app')

@section('title', isset($quiz) ? 'Quiz: ' . $quiz->title : 'My Courses')

@push('styles')
<link href="{{ asset('assets/css/custom/customer.css') }}" rel="stylesheet">
<style>
.courses-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
}

.course-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    transition: var(--transition);
    overflow: hidden;
    height: 100%;
}

.course-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.quiz-container {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    overflow: hidden;
}

.quiz-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    text-align: center;
}

.quiz-progress {
    background: rgba(255,255,255,0.2);
    height: 8px;
    border-radius: 4px;
    margin-top: 1rem;
    overflow: hidden;
}

.quiz-progress-bar {
    background: white;
    height: 100%;
    transition: width 0.3s ease;
}

.quiz-content {
    padding: 2rem;
}

.question-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border-left: 4px solid #667eea;
}

.question-number {
    background: #667eea;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 1rem;
}

.answer-option {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.answer-option:hover {
    border-color: #667eea;
    background: #f8f9ff;
}

.answer-option.selected {
    border-color: #667eea;
    background: #667eea;
    color: white;
}

.answer-option input[type="radio"] {
    margin-right: 1rem;
    transform: scale(1.2);
}

.quiz-timer {
    position: fixed;
    top: 20px;
    right: 20px;
    background: white;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 1000;
}

.quiz-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2rem;
    border-top: 1px solid #e9ecef;
}

.quiz-results {
    text-align: center;
    padding: 3rem 2rem;
}

.score-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    margin: 0 auto 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: white;
}

.score-passed {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.score-failed {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-secondary);
}

.filter-tabs {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 0.5rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow);
}

.filter-tab {
    padding: 0.75rem 1.5rem;
    border: none;
    background: transparent;
    border-radius: var(--border-radius-sm);
    transition: var(--transition);
    color: var(--text-secondary);
    font-weight: 500;
}

.filter-tab.active {
    background: var(--primary-color);
    color: white;
}

.course-thumbnail {
    height: 200px;
    background: var(--light-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.course-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.course-progress-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 0.5rem;
    font-size: 0.875rem;
}

.progress-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: conic-gradient(var(--success-color) 0deg, var(--success-color) calc(var(--progress) * 3.6deg), var(--border-color) calc(var(--progress) * 3.6deg));
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin: 0 auto 1rem;
}

.progress-circle::before {
    content: '';
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: white;
    position: absolute;
}

.progress-text {
    position: relative;
    z-index: 1;
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--text-primary);
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 500;
}

.status-active { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
.status-completed { background: rgba(59, 130, 246, 0.1); color: var(--primary-color); }
.status-pending { background: rgba(245, 158, 11, 0.1); color: var(--warning-color); }
</style>
@endpush

@section('content')
@if(isset($quiz))
<!-- Quiz Section -->
<section class="quiz-section py-5">
    <div class="container">
        <div class="quiz-container">
            <div class="quiz-header">
                <h2>{{ $quiz->title }}</h2>
                <p class="mb-0">{{ $quiz->description ?? 'Complete this quiz to finish the lesson' }}</p>
                <div class="quiz-progress">
                    <div class="quiz-progress-bar" style="width: 0%" id="quizProgress"></div>
                </div>
            </div>

            <div class="quiz-timer" id="quizTimer">
                <i class="bi bi-clock me-2"></i>
                <span id="timeDisplay">00:00</span>
            </div>

            @if($attempt && $attempt->completed_at)
            <!-- Quiz Results -->
            <div class="quiz-results">
                <div class="score-circle {{ $attempt->is_passed ? 'score-passed' : 'score-failed' }}">
                    {{ number_format($attempt->score, 0) }}%
                </div>
                <h3>{{ $attempt->is_passed ? 'Congratulations!' : 'Try Again' }}</h3>
                <p class="lead">
                    You scored {{ $attempt->correct_answers }} out of {{ $attempt->total_questions }} questions correctly.
                </p>
                @if($attempt->is_passed)
                    <p class="text-success">You have successfully completed this lesson!</p>
                @else
                    <p class="text-warning">You need 70% to pass. Please review the lesson and try again.</p>
                @endif
                <div class="mt-4">
                    <a href="{{ route('customer.learning.lesson', [$course->id, $lesson->id]) }}" class="btn btn-outline-primary me-2">
                        <i class="bi bi-arrow-left me-2"></i>Back to Lesson
                    </a>
                    @if(!$attempt->is_passed)
                    <button class="btn btn-primary" onclick="retakeQuiz()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Retake Quiz
                    </button>
                    @endif
                </div>
            </div>
            @else
            <!-- Quiz Form -->
            <form id="quizForm" action="{{ route('customer.learning.quiz.submit', [$course->id, $lesson->id]) }}" method="POST">
                @csrf
                <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                <input type="hidden" name="started_at" value="{{ now() }}" id="startedAt">
                <input type="hidden" name="time_taken" value="0" id="timeTaken">

                <div class="quiz-content">
                    @foreach($quiz->questions as $index => $question)
                    <div class="question-card" data-question="{{ $index + 1 }}">
                        <div class="d-flex align-items-start mb-3">
                            <span class="question-number">{{ $index + 1 }}</span>
                            <h5 class="mb-0">{{ $question->question }}</h5>
                        </div>

                        <div class="answers">
                            @foreach($question->answers as $answer)
                            <label class="answer-option" for="answer_{{ $question->id }}_{{ $answer->id }}">
                                <input type="radio"
                                       name="answers[{{ $question->id }}]"
                                       value="{{ $answer->id }}"
                                       id="answer_{{ $question->id }}_{{ $answer->id }}"
                                       required>
                                <span>{{ $answer->answer }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="quiz-navigation">
                    <a href="{{ route('customer.learning.lesson', [$course->id, $lesson->id]) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Lesson
                    </a>
                    <button type="submit" class="btn btn-primary" id="submitQuiz">
                        <i class="bi bi-check-circle me-2"></i>Submit Quiz
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
</section>
@else
<!-- My Courses Section -->
<section class="courses-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-5 fw-bold mb-3">My Courses</h1>
            <p class="lead mb-0">Continue your learning journey and track your progress</p>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $totalEnrollments }}</div>
                        <div class="stat-label">Total Courses</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-play-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $activeEnrollments }}</div>
                        <div class="stat-label">In Progress</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $completedEnrollments }}</div>
                        <div class="stat-label">Completed</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ number_format($avgProgress, 1) }}%</div>
                        <div class="stat-label">Avg Progress</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filters Section -->
<section class="filters-section">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="filter-tabs d-flex">
                    <button class="filter-tab active" data-status="all">All Courses</button>
                    <button class="filter-tab" data-status="active">In Progress</button>
                    <button class="filter-tab" data-status="completed">Completed</button>
                    <button class="filter-tab" data-status="pending">Pending</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="search-box">
                    <input type="text" class="form-control" id="searchInput" placeholder="Search courses...">
                    <i class="bi bi-search search-icon"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="courses-container">
    <div class="container">
        <div class="row" id="coursesGrid">
            @forelse($enrollments as $enrollment)
            <div class="col-lg-4 col-md-6 mb-4 course-item" data-status="{{ $enrollment->status }}" data-title="{{ strtolower($enrollment->course->title) }}">
                <div class="course-card">
                    <div class="course-thumbnail">
                        @if($enrollment->course->thumbnail)
                            <img src="{{ asset('storage/' . $enrollment->course->thumbnail) }}" alt="{{ $enrollment->course->title }}">
                        @else
                            <i class="bi bi-play-circle display-4 text-primary"></i>
                        @endif
                        <div class="course-progress-overlay">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>{{ number_format($enrollment->progress_percentage, 1) }}% Complete</span>
                                <span class="status-badge status-{{ $enrollment->status }}">{{ ucfirst($enrollment->status) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="card-title mb-2">{{ $enrollment->course->title }}</h5>
                        <p class="text-muted small mb-3">{{ $enrollment->course->instructor->name ?? 'Unknown Instructor' }}</p>

                        <div class="progress-circle mb-3" style="--progress: {{ $enrollment->progress_percentage }}">
                            <div class="progress-text">{{ number_format($enrollment->progress_percentage, 0) }}%</div>
                        </div>

                        <div class="course-meta mb-3">
                            <div class="d-flex justify-content-between text-muted small">
                                <span><i class="bi bi-book me-1"></i>{{ $enrollment->course->lessons->count() }} lessons</span>
                                <span><i class="bi bi-calendar me-1"></i>{{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y') : $enrollment->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            @if($enrollment->status === 'active')
                                <a href="{{ route('customer.learning.study', $enrollment->course->id) }}" class="btn btn-primary">
                                    <i class="bi bi-play-circle me-2"></i>
                                    {{ $enrollment->progress_percentage > 0 ? 'Continue Learning' : 'Start Learning' }}
                                </a>
                            @elseif($enrollment->status === 'completed')
                                <a href="{{ route('customer.learning.study', $enrollment->course->id) }}" class="btn btn-success">
                                    <i class="bi bi-check-circle me-2"></i>Review Course
                                </a>
                            @endif

                            <div class="btn-group">
                                <a href="{{ route('customer.courses.show', $enrollment->course->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-info-circle me-1"></i>Details
                                </a>
                                <a href="{{ route('customer.enrollments.show', $enrollment->id) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-graph-up me-1"></i>Progress
                                </a>
                                @if($enrollment->progress_percentage >= 100)
                                <button class="btn btn-outline-success btn-sm" onclick="downloadCertificate({{ $enrollment->id }})">
                                    <i class="bi bi-award me-1"></i>Certificate
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-book display-1 mb-4"></i>
                    <h3>No Courses Yet</h3>
                    <p class="mb-4">You haven't enrolled in any courses yet. Start your learning journey today!</p>
                    <a href="{{ route('customer.courses.index') }}" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Browse Courses
                    </a>
                </div>
            </div>
            @endforelse
        </div>

        @if(isset($enrollments) && $enrollments->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="pagination-wrapper">
                    {{ $enrollments->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endif
@endsection

@push('scripts')
<script src="{{ asset('assets/js/custom/customer.js') }}"></script>
<script>
// Global quiz functions
function retakeQuiz() {
    if(confirm('Are you sure you want to retake this quiz? Your previous attempt will be overwritten.')) {
        window.location.href = window.location.href + '?retake=1';
    }
}

@if(isset($quiz) && !($attempt && $attempt->completed_at))
// Quiz functionality
let startTime = new Date();
let timerInterval;

function startTimer() {
    timerInterval = setInterval(function() {
        const now = new Date();
        const elapsed = Math.floor((now - startTime) / 1000);
        const minutes = Math.floor(elapsed / 60);
        const seconds = elapsed % 60;

        document.getElementById('timeDisplay').textContent =
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        document.getElementById('timeTaken').value = elapsed;
    }, 1000);
}

function updateProgress() {
    const totalQuestions = {{ $quiz->questions->count() }};
    const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
    const progress = (answeredQuestions / totalQuestions) * 100;
    document.getElementById('quizProgress').style.width = progress + '%';
}

document.addEventListener('DOMContentLoaded', function() {
    startTimer();

    // Handle answer selection
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Update visual selection
            const label = this.closest('label');
            const questionCard = this.closest('.question-card');

            // Remove selected class from all options in this question
            questionCard.querySelectorAll('.answer-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Add selected class to chosen option
            label.classList.add('selected');

            updateProgress();
        });
    });

    // Handle form submission
    document.getElementById('quizForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const totalQuestions = {{ $quiz->questions->count() }};
        const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;

        if(answeredQuestions < totalQuestions) {
            alert('Please answer all questions before submitting.');
            return;
        }

        if(confirm('Are you sure you want to submit your quiz? You cannot change your answers after submission.')) {
            clearInterval(timerInterval);

            // Show loading state
            const submitBtn = document.getElementById('submitQuiz');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Submitting...';
            submitBtn.disabled = true;

            // Submit form via AJAX
            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Show results
                    const quizContent = document.querySelector('.quiz-content');
                    const quizNavigation = document.querySelector('.quiz-navigation');

                    quizContent.innerHTML = `
                        <div class="quiz-results">
                            <div class="score-circle ${data.is_passed ? 'score-passed' : 'score-failed'}">
                                ${Math.round(data.score)}%
                            </div>
                            <h3>${data.is_passed ? 'Congratulations!' : 'Try Again'}</h3>
                            <p class="lead">
                                You scored ${data.correct_answers} out of ${data.total_questions} questions correctly.
                            </p>
                            <p class="${data.is_passed ? 'text-success' : 'text-warning'}">
                                ${data.message}
                            </p>
                        </div>
                    `;

                    quizNavigation.innerHTML = `
                        <a href="{{ route('customer.learning.lesson', [$course->id, $lesson->id]) }}" class="btn btn-outline-primary me-2">
                            <i class="bi bi-arrow-left me-2"></i>Back to Lesson
                        </a>
                        ${!data.is_passed ? '<button class="btn btn-primary" onclick="location.reload()"><i class="bi bi-arrow-clockwise me-2"></i>Retake Quiz</button>' : ''}
                    `;
                } else {
                    alert('Error submitting quiz: ' + data.message);
                    submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Submit Quiz';
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting the quiz.');
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Submit Quiz';
                submitBtn.disabled = false;
            });
        }
    });
});
@else
// My Courses functionality
class MyCoursesManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.animateElements();
    }

    setupEventListeners() {
        // Filter tabs
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', (e) => this.handleFilterTab(e));
        });

        // Search input
        const searchInput = document.getElementById('searchInput');
        if(searchInput) {
            searchInput.addEventListener('input', (e) => this.handleSearch(e));
        }
    }

    handleFilterTab(e) {
        const tab = e.target;
        const status = tab.dataset.status;

        // Update active tab
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        // Filter courses
        this.filterCourses(status);
    }

    handleSearch(e) {
        const searchTerm = e.target.value.toLowerCase();
        this.searchCourses(searchTerm);
    }

    filterCourses(status) {
        const courseItems = document.querySelectorAll('.course-item');

        courseItems.forEach(item => {
            if (status === 'all' || item.dataset.status === status) {
                item.style.display = 'block';
                item.classList.add('animate-in');
            } else {
                item.style.display = 'none';
                item.classList.remove('animate-in');
            }
        });
    }

    searchCourses(searchTerm) {
        const courseItems = document.querySelectorAll('.course-item');

        courseItems.forEach(item => {
            const title = item.dataset.title;
            if (title.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    animateElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        });

        document.querySelectorAll('.course-item').forEach(item => {
            observer.observe(item);
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.myCoursesManager = new MyCoursesManager();
});

// Certificate download function
function downloadCertificate(enrollmentId) {
    window.open(`/customer/certificates/${enrollmentId}/download`, '_blank');
}
@endif
</script>
@endpush
