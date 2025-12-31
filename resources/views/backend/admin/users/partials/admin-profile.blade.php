{{-- Modern Admin Profile View --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="avatar-xl bg-gradient-danger text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px;">
                            <i class="bi bi-shield-lock" style="font-size: 2.5rem;"></i>
                        </div>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                            <i class="bi bi-check-lg"></i>
                        </span>
                    </div>
                    <h4 class="mt-3 mb-1 fw-bold">{{ $user->name }}</h4>
                    <div class="badge bg-danger bg-gradient px-3 py-2 rounded-pill">
                        <i class="bi bi-crown me-1"></i> System Administrator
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
                                <span class="badge bg-success">Verified & Active</span>
                            @else
                                <span class="badge bg-warning">Pending Verification</span>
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
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-gradient-danger text-white border-0">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-gear-fill me-2"></i>Administrative Privileges
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="privilege-section">
                            <h6 class="text-danger fw-bold mb-3">
                                <i class="bi bi-server me-2"></i>System Management
                            </h6>
                            <div class="privilege-list">
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>User Management & Control</span>
                                </div>
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Role & Permission Management</span>
                                </div>
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>System Configuration</span>
                                </div>
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Security & Access Control</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="privilege-section">
                            <h6 class="text-danger fw-bold mb-3">
                                <i class="bi bi-graph-up me-2"></i>Analytics & Reports
                            </h6>
                            <div class="privilege-list">
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Content Moderation</span>
                                </div>
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Advanced Analytics</span>
                                </div>
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Financial Reports</span>
                                </div>
                                <div class="privilege-item d-flex align-items-center mb-2 p-2 rounded hover-bg-light">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>System Health Monitoring</span>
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
.bg-gradient-danger {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}
.hover-bg-light:hover {
    background-color: #f8f9fa !important;
    transition: all 0.2s ease;
}
.avatar-xl {
    box-shadow: 0 0.5rem 1rem rgba(220, 53, 69, 0.3);
}
</style>