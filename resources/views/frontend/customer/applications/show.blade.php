@extends('frontend.layout.app')

@section('title', 'Application Details')

@push('styles')
<style>
/* Application Details Styles */
.application-detail-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.detail-container {
    padding: 2rem 0;
}

.detail-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    margin-bottom: 2rem;
}

.detail-header {
    padding: 2rem;
    border-bottom: 1px solid var(--border-color);
    background: var(--light-bg);
}

.detail-body {
    padding: 2rem;
}

.company-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.company-logo-large {
    width: 80px;
    height: 80px;
    border-radius: var(--border-radius);
    background: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    border: 2px solid var(--border-color);
}

.job-info h1 {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.job-info .company-name {
    font-size: 1.125rem;
    color: var(--text-secondary);
    margin-bottom: 0.5rem;
}

.application-status {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
}

.status-pending { background: #fef3c7; color: #92400e; }
.status-interview { background: #dbeafe; color: #1e40af; }
.status-accepted { background: #d1fae5; color: #065f46; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.status-withdrawn { background: #f3f4f6; color: #374151; }

.detail-section {
    margin-bottom: 2rem;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.info-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-secondary);
}

.info-value {
    font-size: 1rem;
    color: var(--text-primary);
    font-weight: 500;
}

.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--border-color);
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -1.5rem;
    top: 0.25rem;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--primary-color);
    border: 3px solid var(--white);
    box-shadow: 0 0 0 2px var(--primary-color);
}

.timeline-content {
    background: var(--light-bg);
    padding: 1rem;
    border-radius: var(--border-radius-sm);
    border-left: 3px solid var(--primary-color);
}

.timeline-title {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.timeline-date {
    font-size: 0.875rem;
    color: var(--text-muted);
    margin-bottom: 0.5rem;
}

.timeline-description {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.document-preview {
    background: var(--light-bg);
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius-sm);
    padding: 1rem;
    text-align: center;
}

.document-icon {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-action {
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    border-radius: var(--border-radius-sm);
    transition: var(--transition);
}

.btn-action:hover {
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .company-info {
        flex-direction: column;
        text-align: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .detail-header,
    .detail-body {
        padding: 1.5rem;
    }
}
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="application-detail-hero">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h1 class="h3 mb-2">Application Details</h1>
                <p class="mb-0 opacity-75">View your application information and status</p>
            </div>
            <a href="{{ route('customer.applications.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Back to Applications
            </a>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="detail-container">
    <div class="container">
        <!-- Application Overview -->
        <div class="detail-card">
            <div class="detail-header">
                <div class="company-info">
                    <div class="company-logo-large">
                        {{ substr($application->jobListing->company->name ?? 'N', 0, 2) }}
                    </div>
                    <div class="job-info flex-grow-1">
                        <h1>{{ $application->jobListing->title ?? 'N/A' }}</h1>
                        <div class="company-name">{{ $application->jobListing->company->name ?? 'N/A' }}</div>
                        <div class="application-status status-{{ $application->status }}">
                            <i class="bi bi-circle-fill"></i>
                            {{ ucfirst($application->status) }}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="detail-body">
                <div class="detail-section">
                    <h3 class="section-title">
                        <i class="bi bi-info-circle"></i>
                        Application Information
                    </h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Applied Date</div>
                            <div class="info-value">{{ $application->created_at->format('F d, Y \a\t g:i A') }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Application ID</div>
                            <div class="info-value">#{{ str_pad($application->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $application->email ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value">{{ $application->phone ?? 'N/A' }}</div>
                        </div>
                        @if($application->jobListing)
                        <div class="info-item">
                            <div class="info-label">Job Type</div>
                            <div class="info-value">{{ $application->jobListing->job_type ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Location</div>
                            <div class="info-value">{{ $application->jobListing->location ?? 'N/A' }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                @if($application->cover_letter)
                <div class="detail-section">
                    <h3 class="section-title">
                        <i class="bi bi-envelope"></i>
                        Cover Letter
                    </h3>
                    <div class="bg-light p-3 rounded">
                        <p class="mb-0">{{ $application->cover_letter }}</p>
                    </div>
                </div>
                @endif

                @if($application->additional_answers && is_array($application->additional_answers))
                <div class="detail-section">
                    <h3 class="section-title">
                        <i class="bi bi-question-circle"></i>
                        Additional Questions
                    </h3>
                    <div class="info-grid">
                        @foreach($application->additional_answers as $question => $answer)
                        <div class="info-item">
                            <div class="info-label">{{ $question }}</div>
                            <div class="info-value">{{ $answer }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Documents Section -->
        <div class="detail-card">
            <div class="detail-body">
                <div class="detail-section">
                    <h3 class="section-title">
                        <i class="bi bi-file-earmark-text"></i>
                        Attached Documents
                    </h3>
                    <div class="row">
                        @if($application->resume)
                        <div class="col-md-6">
                            <div class="document-preview">
                                <div class="document-icon">
                                    <i class="bi bi-file-earmark-person"></i>
                                </div>
                                <h6>Resume</h6>
                                <p class="text-muted small mb-3">{{ $application->resume->title ?? 'Resume' }}</p>
                                <a href="{{ route('customer.resumes.preview', $application->resume->id) }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="bi bi-eye me-1"></i>View Resume
                                </a>
                            </div>
                        </div>
                        @endif
                        
                        @if($application->coverLetter)
                        <div class="col-md-6">
                            <div class="document-preview">
                                <div class="document-icon">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <h6>Cover Letter</h6>
                                <p class="text-muted small mb-3">{{ $application->coverLetter->title ?? 'Cover Letter' }}</p>
                                <a href="{{ route('customer.cover-letters.preview', $application->coverLetter->id) }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="bi bi-eye me-1"></i>View Cover Letter
                                </a>
                            </div>
                        </div>
                        @endif
                        
                        @if(!$application->resume && !$application->coverLetter)
                        <div class="col-12">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-file-earmark-x display-4 mb-3"></i>
                                <p>No documents attached to this application</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Timeline -->
        <div class="detail-card">
            <div class="detail-body">
                <div class="detail-section">
                    <h3 class="section-title">
                        <i class="bi bi-clock-history"></i>
                        Application Timeline
                    </h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <div class="timeline-title">Application Submitted</div>
                                <div class="timeline-date">{{ $application->created_at->format('F d, Y \a\t g:i A') }}</div>
                                <div class="timeline-description">Your application was successfully submitted to {{ $application->jobListing->company->name ?? 'the company' }}.</div>
                            </div>
                        </div>
                        
                        @if($application->status !== 'pending')
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <div class="timeline-title">Status Updated</div>
                                <div class="timeline-date">{{ $application->updated_at->format('F d, Y \a\t g:i A') }}</div>
                                <div class="timeline-description">
                                    Application status changed to <strong>{{ ucfirst($application->status) }}</strong>.
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        @if($application->interviews && $application->interviews->count() > 0)
                        @foreach($application->interviews as $interview)
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <div class="timeline-title">Interview Scheduled</div>
                                <div class="timeline-date">{{ $interview->scheduled_at->format('F d, Y \a\t g:i A') }}</div>
                                <div class="timeline-description">
                                    {{ $interview->type ?? 'Interview' }} scheduled with {{ $interview->interviewer_name ?? 'the hiring team' }}.
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="detail-card">
            <div class="detail-body">
                <div class="action-buttons">
                    @if($application->jobListing)
                    <a href="{{ route('customer.jobs.show', $application->job_id) }}" class="btn btn-outline-primary btn-action">
                        <i class="bi bi-briefcase me-1"></i>View Job Posting
                    </a>
                    @endif
                    
                    @if($application->resume)
                    <a href="{{ route('customer.resumes.download', $application->resume->id) }}" class="btn btn-outline-success btn-action">
                        <i class="bi bi-download me-1"></i>Download Resume
                    </a>
                    @endif
                    
                    @if(!in_array($application->status, ['withdrawn', 'accepted']))
                    <button type="button" class="btn btn-outline-danger btn-action" onclick="withdrawApplication({{ $application->id }})">
                        <i class="bi bi-x-circle me-1"></i>Withdraw Application
                    </button>
                    @endif
                    
                    <button type="button" class="btn btn-outline-info btn-action" onclick="printApplication()">
                        <i class="bi bi-printer me-1"></i>Print Details
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Print application details
window.printApplication = function() {
    window.print();
};

// Withdraw application
window.withdrawApplication = function(applicationId) {
    if (window.customerDashboard) {
        window.customerDashboard.confirmDelete('application');
        
        setTimeout(() => {
            fetch(`{{ route('customer.applications.destroy', '') }}/${applicationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (window.customerDashboard) {
                    window.customerDashboard.showToast(data.message || 'Application withdrawn successfully!', 'success');
                }
                setTimeout(() => {
                    window.location.href = '{{ route("customer.applications.index") }}';
                }, 1500);
            })
            .catch(error => {
                if (window.customerDashboard) {
                    window.customerDashboard.showToast('Failed to withdraw application. Please try again.', 'error');
                }
            });
        }, 1000);
    }
};

// Animate elements on load
document.addEventListener('DOMContentLoaded', function() {
    // Animate cards
    document.querySelectorAll('.detail-card').forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in-up');
        }, index * 200);
    });
    
    // Animate timeline items
    document.querySelectorAll('.timeline-item').forEach((item, index) => {
        setTimeout(() => {
            item.classList.add('fade-in-up');
        }, 500 + (index * 150));
    });
});
</script>
@endpush