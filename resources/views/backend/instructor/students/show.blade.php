@extends('backend.instructor.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1 text-primary">Student Details </h2>
                        <p class="text-muted mb-0">View student progress and information</p>
                    </div>
                    <a href="{{ route('instructor.students.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Students
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Student Info -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">

                        @php
                            $avatar =
                                $student->user->profile && $student->user->profile->profile_photo
                                    ? asset($student->user->profile->profile_photo)
                                    : asset('assets/images/avatar/default-avatar.webp');
                        @endphp

                        <img src="{{ $avatar }}" class="rounded-circle mb-3"
                            style="width: 100px; height: 100px; object-fit: cover;">
                        <h5 class="fw-bold">{{ $student->user->name }}</h5>
                        <p class="text-muted">{{ $student->user->email }}</p>
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h6 class="fw-bold text-primary">{{ $student->created_at->format('M d, Y') }}</h6>
                                    <small class="text-muted">Enrolled Date</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h6 class="fw-bold text-success">{{ ucfirst($student->status) }}</h6>
                                <small class="text-muted">Status</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course & Progress -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold">Course Progress</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ $student->course->title }}</h6>
                                <p class="text-muted mb-0">{{ $student->course->short_description }}</p>
                            </div>
                        </div>

                        @php
                            $totalLessons = $student->course->lessons()->count();
                            $completedLessons = $progress->where('completed', true)->count();
                            $percentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
                        @endphp

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-semibold">Overall Progress</span>
                                <span class="fw-bold text-primary">{{ $percentage }}%</span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%">
                                    {{ $completedLessons }}/{{ $totalLessons }} Lessons
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="fw-bold text-primary mb-1">{{ $totalLessons }}</h4>
                                    <small class="text-muted">Total Lessons</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="fw-bold text-success mb-1">{{ $completedLessons }}</h4>
                                    <small class="text-muted">Completed</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="fw-bold text-warning mb-1">{{ $totalLessons - $completedLessons }}</h4>
                                    <small class="text-muted">Remaining</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lesson Progress Details -->
        @if ($progress->isNotEmpty())
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">Lesson Progress Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Lesson</th>
                                    <th>Status</th>
                                    <th>Completed Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($progress as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item->lesson->title ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            @if ($item->completed)
                                                <span class="badge bg-success">Completed</span>
                                            @else
                                                <span class="badge bg-warning">In Progress</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item->completed ? $item->updated_at->format('M d, Y H:i') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body text-center py-5">
                    <i class="bi bi-book fs-1 text-muted d-block mb-3"></i>
                    <h5>No Progress Data</h5>
                    <p class="text-muted mb-0">This student hasn't started any lessons yet.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
