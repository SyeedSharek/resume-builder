@props(['testimonial'])

<div class="card border-0 shadow-sm h-100">
    <div class="card-body p-4">
        <div class="d-flex mb-3">
            @for($i = 1; $i <= 5; $i++)
                <i class="bi bi-star{{ $i <= $testimonial->rating ? '-fill' : '' }} text-warning"></i>
            @endfor
        </div>
        
        <blockquote class="mb-4">
            <p class="text-muted fst-italic">"{{ $testimonial->content }}"</p>
        </blockquote>
        
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                 style="width: 50px; height: 50px;">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <h6 class="mb-1 fw-bold">{{ $testimonial->student_name }}</h6>
                @if($testimonial->student_position && $testimonial->student_company)
                    <small class="text-muted">{{ $testimonial->student_position }} at {{ $testimonial->student_company }}</small>
                @endif
            </div>
        </div>
    </div>
</div>