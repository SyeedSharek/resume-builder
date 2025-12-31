@extends('backend.admin.layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Search Results</h1>
            @if($query)
            <p class="page-subtitle">Results for "{{ $query }}"</p>
            @endif
        </div>
    </div>
</div>

@if($query)
<div class="row g-4">
    <!-- Users Results -->
    @if(isset($results['users']) && $results['users']->count() > 0)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Users ({{ $results['users']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                @foreach($results['users'] as $user)
                <div class="search-result-item">
                    <div class="d-flex align-items-center">
                        <img src="{{ $user->profile_photo_url ?? asset('assets/images/avatar/default-avatar.webp') }}" 
                             alt="{{ $user->name }}" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $user->name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </div>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Resumes Results -->
    @if(isset($results['resumes']) && $results['resumes']->count() > 0)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Resumes ({{ $results['resumes']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                @foreach($results['resumes'] as $resume)
                <div class="search-result-item">
                    <div class="d-flex align-items-center">
                        <div class="result-icon me-3">
                            <i class="bi bi-file-earmark-text text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $resume->title }}</div>
                            <small class="text-muted">by {{ $resume->user->name ?? 'Unknown' }}</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Jobs Results -->
    @if(isset($results['jobs']) && $results['jobs']->count() > 0)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Jobs ({{ $results['jobs']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                @foreach($results['jobs'] as $job)
                <div class="search-result-item">
                    <div class="d-flex align-items-center">
                        <div class="result-icon me-3">
                            <i class="bi bi-briefcase text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $job->title }}</div>
                            <small class="text-muted">{{ Str::limit($job->description, 50) }}</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Courses Results -->
    @if(isset($results['courses']) && $results['courses']->count() > 0)
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Courses ({{ $results['courses']->count() }})</h5>
            </div>
            <div class="card-body p-0">
                @foreach($results['courses'] as $course)
                <div class="search-result-item">
                    <div class="d-flex align-items-center">
                        <div class="result-icon me-3">
                            <i class="bi bi-book text-info"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $course->title }}</div>
                            <small class="text-muted">{{ Str::limit($course->description, 50) }}</small>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@if(collect($results)->flatten()->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-search display-4 text-muted mb-3"></i>
        <h5 class="text-muted">No results found</h5>
        <p class="text-muted">Try adjusting your search terms or browse different categories.</p>
    </div>
</div>
@endif

@else
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-search display-4 text-muted mb-3"></i>
        <h5 class="text-muted">Enter a search term</h5>
        <p class="text-muted">Use the search bar above to find users, resumes, jobs, and courses.</p>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
.search-result-item {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
}
.search-result-item:last-child {
    border-bottom: none;
}
.result-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
}
</style>
@endpush