@if($applications->count() > 0)
    <div class="applications-grid">
        @foreach($applications as $application)
            <div class="application-card fade-in-up">
                <div class="application-header">
                    <div class="d-flex align-items-start">
                        <div class="company-logo">
                            {{ substr($application->jobListing->company->name ?? 'N', 0, 2) }}
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="job-title">
                                <a href="{{ route('customer.applications.show', $application->id) }}" class="text-decoration-none">
                                    {{ $application->jobListing->title ?? 'N/A' }}
                                </a>
                            </h5>
                            <div class="company-name">{{ $application->jobListing->company->name ?? 'N/A' }}</div>
                            <div class="application-meta">
                                <div class="meta-item">
                                    <i class="bi bi-calendar3"></i>
                                    <span>{{ $application->created_at->format('M d, Y') }}</span>
                                </div>
                                @if($application->resume)
                                    <div class="meta-item">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>Resume Attached</span>
                                    </div>
                                @endif
                                @if($application->cover_letter)
                                    <div class="meta-item">
                                        <i class="bi bi-envelope"></i>
                                        <span>Cover Letter</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="status-badge status-{{ $application->status }}">
                            {{ ucfirst($application->status) }}
                        </div>
                    </div>
                </div>
                
                <div class="application-footer">
                    <div class="application-actions">
                        <a href="{{ route('customer.applications.show', $application->id) }}" class="btn btn-outline-primary btn-action">
                            <i class="bi bi-eye me-1"></i>View Details
                        </a>
                        @if($application->jobListing)
                            <a href="{{ route('customer.jobs.show', $application->job_id) }}" class="btn btn-outline-info btn-action">
                                <i class="bi bi-briefcase me-1"></i>View Job
                            </a>
                        @endif
                        @if(!in_array($application->status, ['withdrawn', 'accepted']))
                            <button type="button" class="btn btn-outline-danger btn-action" onclick="withdrawApplication({{ $application->id }})">
                                <i class="bi bi-x-circle me-1"></i>Withdraw
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon">
            <i class="bi bi-file-earmark-x"></i>
        </div>
        <h6>No Applications Found</h6>
        <p>No applications match your current filters. Try adjusting your search criteria.</p>
        <button type="button" class="btn btn-outline-primary" onclick="window.applicationsManager.clearFilters()">
            <i class="bi bi-funnel me-1"></i>Clear Filters
        </button>
    </div>
@endif