@extends('frontend.customer.dashboard.layouts.app')

@section('content')
<div class="col-12">
    <div class="dashboard-content-wrap">
        <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <img src="{{ $enrollment->course->thumbnail ? asset('storage/' . $enrollment->course->thumbnail) : 'https://placehold.co/800x400/667eea/ffffff?text=' . urlencode($enrollment->course->title) }}" 
                     class="card-img-top" style="height: 300px; object-fit: cover;" alt="{{ $enrollment->course->title }}">
                <div class="card-body">
                    <h2 class="card-title">{{ $enrollment->course->title }}</h2>
                    <p class="text-muted mb-3">{{ $enrollment->course->short_description }}</p>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-tie me-2 text-primary"></i>
                                <span>Instructor: {{ $enrollment->course->instructor->name ?? 'Unknown' }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock me-2 text-primary"></i>
                                <span>Duration: {{ $enrollment->course->duration ?? 'Self-paced' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar me-2 text-primary"></i>
                                <span>Enrolled: {{ $enrollment->enrollment_date->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-chart-line me-2 text-primary"></i>
                                <span>Status: 
                                    <span class="badge bg-{{ $enrollment->status === 'completed' ? 'success' : 'primary' }}">
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="course-description">
                        <h5>Course Description</h5>
                        <div>{!! $enrollment->course->description !!}</div>
                    </div>
                </div>
            </div>

            @if($enrollment->course->chapters->count() > 0)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Course Content</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="courseContent">
                        @foreach($enrollment->course->chapters as $index => $chapter)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" 
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" 
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                                    Chapter {{ $index + 1 }}: {{ $chapter->title }}
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                 aria-labelledby="heading{{ $index }}" data-bs-parent="#courseContent">
                                <div class="accordion-body">
                                    @if($chapter->lessons->count() > 0)
                                        <ul class="list-unstyled">
                                            @foreach($chapter->lessons as $lesson)
                                            <li class="d-flex align-items-center mb-2">
                                                <i class="fas fa-play-circle me-2 text-primary"></i>
                                                <span>{{ $lesson->title }}</span>
                                                <span class="ms-auto text-muted">{{ $lesson->duration ?? '5 min' }}</span>
                                            </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted">No lessons available for this chapter.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Course Progress</h5>
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="text-muted mb-4">25% Complete</p>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">Continue Learning</button>
                        <a href="{{ route('customer.enrollments.index') }}" class="btn btn-outline-secondary">Back to My Courses</a>
                        <form action="{{ route('customer.enrollments.unenroll', $enrollment) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100" 
                                    onclick="return confirm('Are you sure you want to unenroll from this course?')">
                                Unenroll from Course
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6>Course Stats</h6>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary mb-0">{{ $enrollment->course->enrollments }}</h4>
                                <small class="text-muted">Students</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning mb-0">{{ $enrollment->course->rating }}</h4>
                            <small class="text-muted">Rating</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection