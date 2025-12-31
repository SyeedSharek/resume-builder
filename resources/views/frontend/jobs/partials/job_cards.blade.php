@if($jobs_details->count() > 0)
    <div class="jobs-grid">
        @foreach($jobs_details as $job)
            <div class="job-card mb-4" data-job-id="{{ $job->id }}">
                <div class="job-header">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h5 class="job-title mb-2">
                                <a href="{{ route('customer.jobs.show', $job->id) }}" class="text-decoration-none">
                                    {{ $job->title }}
                                </a>
                            </h5>
                            <a href="#" class="job-company text-decoration-none">
                                {{ $job->company_name }}
                            </a>
                            <div class="job-meta mt-2">
                                <div class="job-meta-item">
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $job->location ?? 'Remote' }}
                                </div>
                                <div class="job-meta-item">
                                    <i class="bi bi-briefcase"></i>
                                    {{ ucfirst($job->type ?? 'Full-time') }}
                                </div>
                                <div class="job-meta-item">
                                    <i class="bi bi-clock"></i>
                                    {{ $job->created_at->diffForHumans() }}
                                </div>
                                @if($job->experience_level)
                                    <div class="job-meta-item">
                                        <i class="bi bi-bar-chart"></i>
                                        {{ ucfirst($job->experience_level) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="job-status">
                            @php
                                $status = $job_statuses[$job->id] ?? null;
                            @endphp
                            @if($status)
                                <span class="status-badge status-{{ $status }}">{{ ucfirst($status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="job-body">
                    <p class="job-description">
                        {{ Str::limit($job->description, 200) }}
                    </p>

                    @if($job->skills)
                        <div class="job-skills">
                            @foreach(explode(',', $job->skills) as $skill)
                                <span class="skill-tag">{{ trim($skill) }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="job-footer">
                    <div class="job-salary">
                        @if($job->salary_min && $job->salary_max)
                            ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}
                        @elseif($job->salary_min)
                            From ${{ number_format($job->salary_min) }}
                        @else
                            Competitive Salary
                        @endif
                    </div>
                    <div class="job-actions">
                        @php
                            $userStatus = $job_statuses[$job->id] ?? null;
                        @endphp
                        
                        @if($userStatus === 'applied')
                            <button class="btn btn-success btn-sm" disabled>
                                <i class="bi bi-check-circle me-1"></i>Applied
                            </button>
                        @elseif($userStatus === 'saved')
                            <button class="btn btn-outline-primary btn-sm" data-job-apply="{{ $job->id }}">
                                <i class="bi bi-send me-1"></i>Apply Now
                            </button>
                            <button class="btn btn-primary btn-sm" disabled>
                                <i class="bi bi-bookmark-fill me-1"></i>Saved
                            </button>
                        @else
                            <button class="btn btn-primary btn-sm" data-job-apply="{{ $job->id }}">
                                <i class="bi bi-send me-1"></i>Apply Now
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" data-job-save="{{ $job->id }}">
                                <i class="bi bi-bookmark me-1"></i>Save
                            </button>
                        @endif
                        
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('customer.jobs.show', $job->id) }}">
                                    <i class="bi bi-eye me-2"></i>View Details</a></li>
                                <li><a class="dropdown-item" href="#" onclick="shareJob({{ $job->id }})">
                                    <i class="bi bi-share me-2"></i>Share Job</a></li>
                                <li><a class="dropdown-item" href="#" onclick="reportJob({{ $job->id }})">
                                    <i class="bi bi-flag me-2"></i>Report Job</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $jobs_details->appends(request()->query())->links() }}
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon">
            <i class="bi bi-briefcase"></i>
        </div>
        <h3 class="text-muted mb-3">No jobs found</h3>
        <p class="text-muted mb-4">
            @if(request()->hasAny(['title', 'location', 'type']))
                No jobs match your search criteria. Try adjusting your filters or search terms.
            @else
                There are no jobs available at the moment. Check back later for new opportunities.
            @endif
        </p>
        @if(request()->hasAny(['title', 'location', 'type']))
            <a href="{{ route('customer.jobs.index') }}" class="btn btn-primary">
                <i class="bi bi-arrow-clockwise me-2"></i>Clear Filters
            </a>
        @endif
    </div>
@endif

<script>
function shareJob(jobId) {
    const url = `${window.location.origin}/jobs/${jobId}`;
    if (navigator.share) {
        navigator.share({
            title: 'Check out this job opportunity',
            url: url
        });
    } else {
        navigator.clipboard.writeText(url).then(() => {
            window.customerDashboard?.showNotification('Job link copied to clipboard!');
        });
    }
}

function reportJob(jobId) {
    window.customerDashboard?.confirmAction(
        'Report Job',
        'Are you sure you want to report this job posting?',
        'Yes, report it'
    ).then(confirmed => {
        if (confirmed) {
            // Handle job reporting
            window.customerDashboard?.showNotification('Job reported successfully. We will review it shortly.');
        }
    });
}
</script>