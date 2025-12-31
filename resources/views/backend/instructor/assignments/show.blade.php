@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Assignment Details</h2>
                    <p class="text-muted mb-0">View assignment information and submissions</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('instructor.assignments.edit', $assignment->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('instructor.assignments.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">{{ $assignment->title }}</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-semibold text-muted mb-2">Description</h6>
                        <p class="mb-0">{{ $assignment->description }}</p>
                    </div>
                    
                    @if($assignment->instructions)
                    <div class="mb-4">
                        <h6 class="fw-semibold text-muted mb-2">Instructions</h6>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0">{{ $assignment->instructions }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($assignment->attachments && count($assignment->attachments) > 0)
                    <div class="mb-4">
                        <h6 class="fw-semibold text-muted mb-2">Attachments</h6>
                        <div class="list-group">
                            @foreach($assignment->attachments as $attachment)
                                <div class="list-group-item d-flex align-items-center">
                                    <i class="bi bi-paperclip me-2"></i>
                                    <span>{{ $attachment['name'] ?? 'Attachment' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Submissions Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">Student Submissions</h5>
                        <span class="badge bg-primary">{{ $assignment->submissions->count() }} Submissions</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($assignment->submissions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student</th>
                                        <th>Submitted At</th>
                                        <th>Score</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignment->submissions as $submission)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($submission->student->name ?? 'Student') }}" 
                                                     class="rounded-circle me-2" style="width: 32px; height: 32px;">
                                                <span>{{ $submission->student->name ?? 'Unknown Student' }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $submission->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            @if($submission->score !== null)
                                                <span class="badge bg-success">{{ $submission->score }}/{{ $assignment->max_score }}</span>
                                            @else
                                                <span class="badge bg-warning">Not Graded</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->is_graded)
                                                <span class="badge bg-success">Graded</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-primary" title="View Submission">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <h6>No Submissions Yet</h6>
                            <p class="text-muted mb-0">Students haven't submitted any assignments yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">Assignment Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Course</label>
                        <p class="mb-0">{{ $assignment->course->title }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Lesson</label>
                        <p class="mb-0">{{ $assignment->lesson ? $assignment->lesson->title : 'Course Level Assignment' }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Max Score</label>
                        <p class="mb-0">{{ $assignment->max_score }} points</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Due Date</label>
                        <p class="mb-0">
                            @if($assignment->due_date)
                                {{ $assignment->due_date->format('M d, Y H:i') }}
                                @if($assignment->due_date->isPast())
                                    <span class="badge bg-danger ms-1">Overdue</span>
                                @else
                                    <span class="badge bg-success ms-1">Active</span>
                                @endif
                            @else
                                <span class="text-muted">No due date set</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Status</label>
                        <p class="mb-0">
                            @if($assignment->is_published)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Created By</label>
                        <p class="mb-0">{{ $assignment->creator->name ?? 'Unknown' }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Created At</label>
                        <p class="mb-0">{{ $assignment->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $assignment->submissions->count() }}</h4>
                                <small class="text-muted">Total Submissions</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success mb-1">{{ $assignment->submissions->where('is_graded', true)->count() }}</h4>
                            <small class="text-muted">Graded</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection