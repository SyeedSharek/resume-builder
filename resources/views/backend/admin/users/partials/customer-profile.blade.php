{{-- Modern Customer Profile View --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="avatar-xl bg-gradient-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px;">
                            <i class="bi bi-person-circle" style="font-size: 2.5rem;"></i>
                        </div>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                            <i class="bi bi-star-fill"></i>
                        </span>
                    </div>
                    <h4 class="mt-3 mb-1 fw-bold">{{ $user->name }}</h4>
                    <div class="badge bg-primary bg-gradient px-3 py-2 rounded-pill">
                        <i class="bi bi-briefcase me-1"></i> Job Seeker
                    </div>
                </div>
                
                <div class="user-info-modern">
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Email Address</small>
                            <span class="fw-medium">{{ $user->email }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Account Status</small>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Active Member</span>
                            @else
                                <span class="badge bg-warning">Pending Activation</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center p-3 bg-light rounded">
                        <div class="icon-wrapper bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-calendar-plus"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Member Since</small>
                            <span class="fw-medium">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-gradient-primary text-white border-0">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-file-earmark-text me-2"></i>Resume Building
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="stats-grid">
                            <div class="stat-item text-center mb-3">
                                <div class="stat-number h2 text-primary mb-1">0</div>
                                <small class="text-muted">Resumes Created</small>
                            </div>
                            <div class="stat-item text-center mb-3">
                                <div class="stat-number h2 text-success mb-1">0</div>
                                <small class="text-muted">Downloads</small>
                            </div>
                            <div class="stat-item text-center">
                                <div class="stat-number h2 text-info mb-1">0</div>
                                <small class="text-muted">Template Views</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-gradient-success text-white border-0">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-briefcase me-2"></i>Job Applications
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="stats-grid">
                            <div class="stat-item text-center mb-3">
                                <div class="stat-number h2 text-primary mb-1">0</div>
                                <small class="text-muted">Applications Sent</small>
                            </div>
                            <div class="stat-item text-center mb-3">
                                <div class="stat-number h2 text-warning mb-1">0</div>
                                <small class="text-muted">Saved Jobs</small>
                            </div>
                            <div class="stat-item text-center">
                                <div class="stat-number h2 text-info mb-1">0</div>
                                <small class="text-muted">Job Searches</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-gradient-info text-white border-0">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-mortarboard me-2"></i>Learning Progress
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="learning-stat">
                                    <div class="stat-circle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                                        <span class="h4 mb-0">0</span>
                                    </div>
                                    <small class="text-muted">Courses Enrolled</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="learning-stat">
                                    <div class="stat-circle bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                                        <span class="h4 mb-0">0</span>
                                    </div>
                                    <small class="text-muted">Courses Completed</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="learning-stat">
                                    <div class="stat-circle bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                                        <span class="h4 mb-0">0</span>
                                    </div>
                                    <small class="text-muted">Certificates Earned</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #198754 0%, #146c43 100%);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #0dcaf0 0%, #087990 100%);
}
</style>