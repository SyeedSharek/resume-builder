{{-- Modern Vendor Profile View --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="avatar-xl bg-gradient-info text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px;">
                            <i class="bi bi-building" style="font-size: 2.5rem;"></i>
                        </div>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                            <i class="bi bi-briefcase-fill"></i>
                        </span>
                    </div>
                    <h4 class="mt-3 mb-1 fw-bold">{{ $user->name }}</h4>
                    <div class="badge bg-info bg-gradient px-3 py-2 rounded-pill">
                        <i class="bi bi-building me-1"></i> Recruitment Partner
                    </div>
                </div>
                
                <div class="user-info-modern">
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Business Email</small>
                            <span class="fw-medium">{{ $user->email }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-patch-check"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Partnership Status</small>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified Partner</span>
                            @else
                                <span class="badge bg-warning">Pending Verification</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center p-3 bg-light rounded">
                        <div class="icon-wrapper bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-calendar-plus"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Partner Since</small>
                            <span class="fw-medium">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-gradient-info text-white border-0">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-bar-chart me-2"></i>Recruitment Analytics
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row text-center">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="recruitment-card bg-primary bg-gradient text-white rounded p-3 h-100">
                                    <div class="recruitment-icon mb-2">
                                        <i class="bi bi-briefcase" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="recruitment-number h3 mb-1">0</div>
                                    <small>Jobs Posted</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="recruitment-card bg-info bg-gradient text-white rounded p-3 h-100">
                                    <div class="recruitment-icon mb-2">
                                        <i class="bi bi-file-earmark-person" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="recruitment-number h3 mb-1">0</div>
                                    <small>Applications Received</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="recruitment-card bg-success bg-gradient text-white rounded p-3 h-100">
                                    <div class="recruitment-icon mb-2">
                                        <i class="bi bi-person-check" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="recruitment-number h3 mb-1">0</div>
                                    <small>Successful Hires</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="recruitment-card bg-warning bg-gradient text-white rounded p-3 h-100">
                                    <div class="recruitment-icon mb-2">
                                        <i class="bi bi-clock" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="recruitment-number h3 mb-1">0</div>
                                    <small>Active Positions</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold text-info">
                            <i class="bi bi-briefcase me-2"></i>Job Management
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="capability-list">
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                                <span class="fw-medium">Post Job Openings</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-gear"></i>
                                </div>
                                <span class="fw-medium">Manage Job Listings</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <span class="fw-medium">Schedule Interviews</span>
                            </div>
                            <div class="capability-item d-flex align-items-center p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <span class="fw-medium">Track Hiring Process</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold text-primary">
                            <i class="bi bi-people me-2"></i>Candidate Management
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="capability-list">
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-search"></i>
                                </div>
                                <span class="fw-medium">Search Talent Pool</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <span class="fw-medium">Review Resumes</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-chat-dots"></i>
                                </div>
                                <span class="fw-medium">Contact Candidates</span>
                            </div>
                            <div class="capability-item d-flex align-items-center p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-file-earmark-bar-graph"></i>
                                </div>
                                <span class="fw-medium">Generate Hiring Reports</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.recruitment-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.recruitment-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #0dcaf0 0%, #087990 100%);
}
</style>