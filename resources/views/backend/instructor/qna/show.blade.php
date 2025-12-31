@extends('backend.instructor.layouts.app')

@section('title', 'Discussion Details')

@section('content')
    <div class="container-fluid mt-5 p-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="bi bi-chat-dots text-primary me-2"></i>Discussion Details
                        </h1>
                        <p class="text-muted mb-0">View and respond to student discussion</p>
                    </div>
                    <div>
                        @if (!$qna->is_resolved)
                            <button type="button" class="btn btn-success me-2" onclick="markResolved({{ $qna->id }})">
                                <i class="bi bi-check me-1"></i>Mark Resolved
                            </button>
                        @endif
                        <a href="{{ route('instructor.qna.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to Q&A
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Discussion -->
            <div class="col-lg-8">
                <!-- Original Question -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-question-circle me-1"></i>{{ $qna->title }}
                        </h6>
                        <div>
                            @if ($qna->is_resolved)
                                <span class="badge bg-success">Resolved</span>
                            @elseif($qna->is_pinned)
                                <span class="badge bg-warning">Pinned</span>
                            @else
                                <span class="badge bg-primary">Open</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                @php
                                    $profilePhoto = $qna->user->profile->profile_photo ?? null;
                                @endphp

                                @if ($profilePhoto)
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset($profilePhoto) }}" class="rounded-circle"
                                            style="width: 40px; height: 40px; object-fit: cover;">
                                    </div>
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($qna->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                @endif

                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ $qna->user->name ?? 'Unknown User' }}</h6>
                                <small class="text-muted">{{ $qna->created_at->format('F d, Y \a\t g:i A') }}</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            {!! nl2br(e($qna->content)) !!}
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="bi bi-eye me-1"></i>{{ $qna->views }} views
                                    <i class="bi bi-chat me-1 ms-3"></i>{{ $qna->replies->count() }} replies
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Replies -->
                @if ($qna->replies->count() > 0)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">
                                <i class="bi bi-chat-left-text me-1"></i>Replies ({{ $qna->replies->count() }})
                            </h6>
                        </div>
                        <div class="card-body">
                            @foreach ($qna->replies as $reply)
                                <div class="d-flex align-items-start mb-4 {{ !$loop->last ? 'border-bottom pb-4' : '' }}">
                                    <div class="flex-shrink-0">
                                        <div class="bg-{{ $reply->user_id === auth()->id() ? 'success' : 'secondary' }} text-white rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 35px; height: 35px;">
                                            {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0">
                                                {{ $reply->user->name ?? 'Unknown User' }}
                                                @if ($reply->user_id === auth()->id())
                                                    <span class="badge bg-success ms-1">Instructor</span>
                                                @endif
                                            </h6>
                                            <small
                                                class="text-muted">{{ $reply->created_at->format('M d, Y \a\t g:i A') }}</small>
                                        </div>
                                        <div>
                                            {!! nl2br(e($reply->content)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Reply Form -->
                @if (!$qna->is_resolved)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-info">
                                <i class="bi bi-reply me-1"></i>Post Reply
                            </h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('instructor.qna.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="discussion_id" value="{{ $qna->id }}">

                                <div class="mb-3">
                                    <label for="content" class="form-label">Your Reply <span
                                            class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="4"
                                        placeholder="Type your reply here..." required>{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send me-1"></i>Post Reply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Discussion Info -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">
                            <i class="bi bi-info-circle me-1"></i>Discussion Info
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Course:</strong><br>
                            <small class="text-muted">{{ $qna->course->title ?? 'N/A' }}</small>
                        </div>
                        <div class="mb-3">
                            <strong>Lesson:</strong><br>
                            <small class="text-muted">{{ $qna->lesson->title ?? 'General Discussion' }}</small>
                        </div>
                        <div class="mb-3">
                            <strong>Started by:</strong><br>
                            <small class="text-muted">{{ $qna->user->name ?? 'Unknown User' }}</small>
                        </div>
                        <div class="mb-3">
                            <strong>Created:</strong><br>
                            <small class="text-muted">{{ $qna->created_at->format('F d, Y \a\t g:i A') }}</small>
                        </div>
                        <div class="mb-3">
                            <strong>Last Activity:</strong><br>
                            <small class="text-muted">{{ $qna->updated_at->format('F d, Y \a\t g:i A') }}</small>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="bi bi-bar-chart me-1"></i>Quick Stats
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <h5 class="text-primary mb-0">{{ $qna->views }}</h5>
                                <small class="text-muted">Views</small>
                            </div>
                            <div class="col-4">
                                <h5 class="text-success mb-0">{{ $qna->replies->count() }}</h5>
                                <small class="text-muted">Replies</small>
                            </div>
                            <div class="col-4">
                                <h5 class="text-info mb-0">{{ $qna->created_at->diffForHumans() }}</h5>
                                <small class="text-muted">Age</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Mark discussion as resolved
        function markResolved(id) {
            if (confirm('Mark this discussion as resolved?')) {
                $.ajax({
                    url: `/instructor/qna/${id}`,
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        resolve: true
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error updating discussion');
                    }
                });
            }
        }
    </script>
@endpush
