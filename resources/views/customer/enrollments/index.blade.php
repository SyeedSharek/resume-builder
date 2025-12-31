@extends('frontend.customer.dashboard.layouts.app')

@section('content')
<div class="col-12">
    <div class="dashboard-content-wrap">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Enrolled Courses</h2>
            <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse More Courses</a>
        </div>

            @if($enrollments->count() > 0)
                <div class="row">
                    @foreach($enrollments as $enrollment)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="{{ $enrollment->course->thumbnail ? asset('storage/' . $enrollment->course->thumbnail) : 'https://placehold.co/350x200/667eea/ffffff?text=' . urlencode($enrollment->course->title) }}" 
                                 class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $enrollment->course->title }}">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $enrollment->course->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($enrollment->course->short_description, 100) }}</p>
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">Enrolled: {{ $enrollment->enrollment_date->format('M d, Y') }}</small>
                                        <span class="badge bg-{{ $enrollment->status === 'completed' ? 'success' : 'primary' }}">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('customer.enrollments.show', $enrollment) }}" class="btn btn-primary btn-sm flex-fill">Continue Learning</a>
                                        <form action="{{ route('customer.enrollments.unenroll', $enrollment) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Are you sure you want to unenroll?')">
                                                Unenroll
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{ $enrollments->links() }}
            @else
                <div class="text-center py-5">
                    <img src="https://placehold.co/300x200/f8f9fa/6c757d?text=No+Enrollments" alt="No Enrollments" class="img-fluid mb-3">
                    <h4 class="text-muted">No Enrolled Courses</h4>
                    <p class="text-muted">Start your learning journey by enrolling in courses.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse Courses</a>
                </div>
            @endif
    </div>
</div>
@endsection