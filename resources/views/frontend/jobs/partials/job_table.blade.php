@if($jobs_details->count() > 0)
    <div class="jobs-grid">
        @foreach($jobs_details as $job)
            <div class="job-card" data-job-id="{{ $job->id }}">
                <!-- Job Card Header -->
                <div class="job-card-header">
                    <div class="d-flex align-items-start flex-grow-1">
                        <div class="company-logo">
                            @if($job->company->logo)
                                <img src="{{ asset('storage/' . $job->company->logo) }}" alt="{{ $job->company->name }}" class="w-100 h-100 object-fit-cover rounded">
                            @else
                                {{ substr($job->company->name, 0, 2) }}
                            @endif
                        </div>
                        <div class="job-meta">
                            <h3 class="job-title">
                                <a href="{{ route('customer.jobs.show', $job->id) }}">{{ $job->title }}</a>
                            </h3>
                            <div class="company-name">{{ $job->company->name }}</div>
                            <div class="job-location">
                                <i class="bi bi-geo-alt"></i>
                                {{ $job->location }}
                                @if($job->is_remote)
                                    <span class="badge badge-remote ms-1">Remote</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="job-actions">
                        <button type="button" 
                                class="action-btn save-job {{ isset($job_statuses[$job->id]) && $job_statuses[$job->id] == 'Saved' ? 'saved' : '' }}" 
                                data-job-id="{{ $job->id }}"
                                title="Save Job">
                            <i class="bi bi-bookmark{{ isset($job_statuses[$job->id]) && $job_statuses[$job->id] == 'Saved' ? '-fill' : '' }}"></i>
                        </button>
                        <button type="button" 
                                class="action-btn share-job" 
                                data-job-id="{{ $job->id }}"
                                title="Share Job">
                            <i class="bi bi-share"></i>
                        </button>
                    </div>
                </div>

                <!-- Job Salary -->
                @if($job->salary_min || $job->salary_max)
                    <div class="job-salary">
                        @if($job->salary_min && $job->salary_max)
                            ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}
                        @elseif($job->salary_min)
                            From ${{ number_format($job->salary_min) }}
                        @else
                            Up to ${{ number_format($job->salary_max) }}
                        @endif
                        @if($job->salary_type)
                            <span class="text-muted">/ {{ $job->salary_type }}</span>
                        @endif
                        @if($job->salary_negotiable)
                            <span class="text-muted">(Negotiable)</span>
                        @endif
                    </div>
                @endif

                <!-- Job Description -->
                <div class="job-description">
                    {{ Str::limit(strip_tags($job->description), 150) }}
                </div>

                <!-- Job Tags -->
                @if($job->required_skills)
                    <div class="job-tags">
                        @foreach(array_slice($job->required_skills, 0, 4) as $skill)
                            <span class="job-tag">{{ $skill }}</span>
                        @endforeach
                        @if(count($job->required_skills) > 4)
                            <span class="job-tag">+{{ count($job->required_skills) - 4 }} more</span>
                        @endif
                    </div>
                @endif

                <!-- Job Footer -->
                <div class="job-footer">
                    <div class="job-badges">
                        @if($job->is_featured)
                            <span class="job-badge badge-featured">Featured</span>
                        @endif
                        @if($job->is_urgent)
                            <span class="job-badge badge-urgent">Urgent</span>
                        @endif
                        <span class="job-badge" style="background: var(--secondary-color); color: white;">
                            {{ ucfirst($job->employment_type) }}
                        </span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2">
                        @if(isset($job_statuses[$job->id]))
                            <span class="job-status status-{{ strtolower(str_replace(' ', '-', $job_statuses[$job->id])) }}">
                                {{ $job_statuses[$job->id] }}
                            </span>
                        @endif
                        <span class="job-time">{{ $job->published_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $jobs_details->appends(request()->query())->links() }}
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-briefcase"></i>
        <h3>No jobs found</h3>
        <p>Try adjusting your search criteria or browse all available positions.</p>
        <a href="{{ route('customer.jobs.index') }}" class="btn btn-primary">Browse All Jobs</a>
    </div>
@endif