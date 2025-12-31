@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="bg-info bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-question-circle text-white fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1 text-info">{{ $quiz->title }}</h2>
                        <p class="text-muted mb-0">Quiz Details and Statistics</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('instructor.quizzes.edit', $quiz->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Quiz
                    </a>
                    <a href="{{ route('instructor.quizzes.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quiz Information -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>Quiz Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Course</label>
                            <p class="mb-0">{{ $quiz->lesson->course->title ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Lesson</label>
                            <p class="mb-0">{{ $quiz->lesson->title ?? 'N/A' }}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted">Description</label>
                            <p class="mb-0">{{ $quiz->description ?: 'No description provided.' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Created</label>
                            <p class="mb-0">{{ $quiz->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted">Last Updated</label>
                            <p class="mb-0">{{ $quiz->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Questions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-list-ul me-2"></i>Questions</h5>
                        <span class="badge bg-primary">{{ $quiz->questions->count() }} Questions</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($quiz->questions->count() > 0)
                        @foreach($quiz->questions as $index => $question)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-semibold mb-0">Question {{ $index + 1 }}</h6>
                                    <span class="badge bg-secondary">{{ ucfirst($question->type ?? 'multiple_choice') }}</span>
                                </div>
                                <p class="mb-2">{{ $question->question ?? 'Question text not available' }}</p>
                                @if($question->answers && $question->answers->count() > 0)
                                    <div class="ms-3">
                                        <small class="text-muted fw-semibold">Answers:</small>
                                        <ul class="list-unstyled ms-2 mt-1">
                                            @foreach($question->answers as $answer)
                                                <li class="mb-1">
                                                    <i class="bi bi-{{ $answer->is_correct ? 'check-circle text-success' : 'circle text-muted' }}"></i>
                                                    {{ $answer->answer_text ?? 'Answer text not available' }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-question-circle fs-1 text-muted d-block mb-2"></i>
                            <h6>No Questions Added</h6>
                            <p class="text-muted mb-0">Add questions to make this quiz interactive.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-bar-chart me-2"></i>Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="bg-primary bg-gradient rounded p-3 text-white">
                                <i class="bi bi-list-ul fs-4 d-block mb-1"></i>
                                <h4 class="mb-0">{{ $quiz->questions->count() }}</h4>
                                <small>Questions</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-success bg-gradient rounded p-3 text-white">
                                <i class="bi bi-people fs-4 d-block mb-1"></i>
                                <h4 class="mb-0">{{ $quiz->attempts->count() }}</h4>
                                <small>Attempts</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attempts -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Recent Attempts</h5>
                </div>
                <div class="card-body">
                    @if($quiz->attempts->count() > 0)
                        @foreach($quiz->attempts->take(5) as $attempt)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <div class="fw-semibold">{{ $attempt->student->name ?? 'Unknown Student' }}</div>
                                    <small class="text-muted">{{ $attempt->created_at->diffForHumans() }}</small>
                                </div>
                                <span class="badge bg-{{ $attempt->score >= 70 ? 'success' : 'warning' }}">
                                    {{ $attempt->score ?? 0 }}%
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-clock-history fs-4 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-0">No attempts yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection