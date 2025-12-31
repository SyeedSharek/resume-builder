{{-- Modern Default Profile View --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="avatar-xl bg-gradient-secondary text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px;">
                            <i class="bi bi-person" style="font-size: 2.5rem;"></i>
                        </div>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                        </span>
                    </div>
                    <h4 class="mt-3 mb-1 fw-bold">{{ $user->name }}</h4>
                    <div class="badge bg-secondary bg-gradient px-3 py-2 rounded-pill">
                        <i class="bi bi-question-circle me-1"></i> No Role Assigned
                    </div>
                </div>
                
                <div class="user-info-modern">
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Email Address</small>
                            <span class="fw-medium">{{ $user->email }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Account Status</small>
                            @if($user->email_verified_at)
                                <span class="badge bg-warning">Verified - No Role</span>
                            @else
                                <span class="badge bg-danger">Pending Setup</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center p-3 bg-light rounded">
                        <div class="icon-wrapper bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-calendar-plus"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Registered</small>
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
                    <div class="card-header bg-gradient-warning text-dark border-0">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-exclamation-triangle me-2"></i>Account Setup Required
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-warning border-0 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle me-3" style="font-size: 1.5rem;"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Role Assignment Needed</h6>
                                    <p class="mb-0">This user account requires a role assignment to access platform features and functionality.</p>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="fw-bold mb-3">Available User Roles:</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="role-option-card border rounded p-3 h-100 hover-shadow">
                                    <div class="d-flex align-items-start">
                                        <div class="role-icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                            <i class="bi bi-shield-check"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-danger mb-1">Administrator</h6>
                                            <small class="text-muted">Full system access and management capabilities</small>
                                            <ul class="list-unstyled mt-2 small">
                                                <li><i class="bi bi-check text-success me-1"></i> User management</li>
                                                <li><i class="bi bi-check text-success me-1"></i> System configuration</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Analytics & reports</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="role-option-card border rounded p-3 h-100 hover-shadow">
                                    <div class="d-flex align-items-start">
                                        <div class="role-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-primary mb-1">Customer</h6>
                                            <small class="text-muted">Job seeker with resume building access</small>
                                            <ul class="list-unstyled mt-2 small">
                                                <li><i class="bi bi-check text-success me-1"></i> Resume creation</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Job applications</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Course enrollment</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="role-option-card border rounded p-3 h-100 hover-shadow">
                                    <div class="d-flex align-items-start">
                                        <div class="role-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                            <i class="bi bi-mortarboard"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-success mb-1">Instructor</h6>
                                            <small class="text-muted">Course creator and educator</small>
                                            <ul class="list-unstyled mt-2 small">
                                                <li><i class="bi bi-check text-success me-1"></i> Course creation</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Student management</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Content publishing</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="role-option-card border rounded p-3 h-100 hover-shadow">
                                    <div class="d-flex align-items-start">
                                        <div class="role-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                            <i class="bi bi-briefcase"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-info mb-1">Vendor</h6>
                                            <small class="text-muted">Employer and recruitment partner</small>
                                            <ul class="list-unstyled mt-2 small">
                                                <li><i class="bi bi-check text-success me-1"></i> Job posting</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Candidate management</li>
                                                <li><i class="bi bi-check text-success me-1"></i> Hiring analytics</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-lightbulb text-warning me-2"></i>
                                <small class="text-muted">
                                    <strong>Next Steps:</strong> Assign an appropriate role to this user to enable platform functionality and access controls.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
}
.role-option-card {
    transition: all 0.2s ease;
    cursor: pointer;
}
.hover-shadow:hover {
    box-shadow: 0 0.25rem 0.5rem rgba(0,0,0,0.1);
    transform: translateY(-2px);
}
</style>