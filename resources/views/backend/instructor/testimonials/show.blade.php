@extends('backend.instructor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1 text-primary">Testimonial Details</h2>
                    <p class="text-muted mb-0">View testimonial information</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('instructor.testimonials.edit', $testimonial->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('instructor.testimonials.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">Testimonial Content</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-4">
                        <img src="{{ $testimonial->student_avatar ? asset('storage/' . $testimonial->student_avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->student_name) }}" 
                             class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $testimonial->student_name }}</h6>
                            <p class="text-muted mb-1">{{ $testimonial->student_position ?? 'Student' }}</p>
                            @if($testimonial->student_company)
                                <p class="text-muted mb-0"><i class="bi bi-building"></i> {{ $testimonial->student_company }}</p>
                            @endif
                        </div>
                        <div class="text-end">
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $testimonial->rating)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @else
                                        <i class="bi bi-star text-muted"></i>
                                    @endif
                                @endfor
                            </div>
                            <small class="text-muted">{{ $testimonial->created_at->format('M d, Y') }}</small>
                        </div>
                    </div>
                    
                    <blockquote class="blockquote">
                        <p class="mb-0">"{{ $testimonial->content }}"</p>
                    </blockquote>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">Testimonial Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Course</label>
                        <p class="mb-0">{{ $testimonial->course ? $testimonial->course->title : 'General Testimonial' }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Type</label>
                        <p class="mb-0">
                            <span class="badge bg-info">{{ $testimonial->type_label }}</span>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Status</label>
                        <div class="d-flex align-items-center gap-2">
                            @if($testimonial->is_approved)
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                            <form action="{{ route('instructor.testimonials.toggle-status', $testimonial->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $testimonial->is_approved ? 'btn-outline-warning' : 'btn-outline-success' }}" 
                                        title="{{ $testimonial->is_approved ? 'Mark as Pending' : 'Mark as Approved' }}">
                                    <i class="bi {{ $testimonial->is_approved ? 'bi-x-circle' : 'bi-check-circle' }}"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Featured</label>
                        <p class="mb-0">
                            @if($testimonial->is_featured)
                                <span class="badge bg-primary">Featured</span>
                            @else
                                <span class="badge bg-light text-dark">Regular</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">Student Email</label>
                        <p class="mb-0">{{ $testimonial->student_email }}</p>
                    </div>
                </div>
            </div>
            
            @if($testimonial->is_approved && $testimonial->approved_at)
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-semibold">Approval Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-muted">Approved At</label>
                        <p class="mb-0">{{ $testimonial->approved_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection