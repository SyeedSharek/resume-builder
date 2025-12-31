{{-- Modern Instructor Profile View --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="avatar-xl bg-gradient-success text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 100px; height: 100px;">
                            <i class="bi bi-mortarboard" style="font-size: 2.5rem;"></i>
                        </div>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning">
                            <i class="bi bi-award-fill"></i>
                        </span>
                    </div>
                    <h4 class="mt-3 mb-1 fw-bold">{{ $user->name }}</h4>
                    <div class="badge bg-success bg-gradient px-3 py-2 rounded-pill">
                        <i class="bi bi-person-workspace me-1"></i> Course Instructor
                    </div>
                </div>
                
                <div class="user-info-modern">
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Email Address</small>
                            <span class="fw-medium">{{ $user->email }}</span>
                        </div>
                    </div>
                    
                    <div class="info-item d-flex align-items-center mb-3 p-3 bg-light rounded">
                        <div class="icon-wrapper bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Instructor Status</small>
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified Instructor</span>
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
                            <small class="text-muted d-block">Teaching Since</small>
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
                    <div class="card-header bg-gradient-success text-white border-0">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-graph-up me-2"></i>Teaching Performance
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row text-center">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="performance-card bg-primary bg-gradient text-white rounded p-3">
                                    <div class="performance-icon mb-2">
                                        <i class="bi bi-book" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="performance-number h3 mb-1">0</div>
                                    <small>Courses Created</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="performance-card bg-info bg-gradient text-white rounded p-3">
                                    <div class="performance-icon mb-2">
                                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="performance-number h3 mb-1">0</div>
                                    <small>Total Students</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="performance-card bg-warning bg-gradient text-white rounded p-3">
                                    <div class="performance-icon mb-2">
                                        <i class="bi bi-star-fill" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="performance-number h3 mb-1">0.0</div>
                                    <small>Average Rating</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="performance-card bg-success bg-gradient text-white rounded p-3">
                                    <div class="performance-icon mb-2">
                                        <i class="bi bi-currency-dollar" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="performance-number h3 mb-1">$0</div>
                                    <small>Total Earnings</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold text-success">
                            <i class="bi bi-plus-circle me-2"></i>Content Creation
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="capability-list">
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-book"></i>
                                </div>
                                <span class="fw-medium">Create & Manage Courses</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-cloud-upload"></i>
                                </div>
                                <span class="fw-medium">Upload Learning Materials</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-question-circle"></i>
                                </div>
                                <span class="fw-medium">Design Quizzes & Tests</span>
                            </div>
                            <div class="capability-item d-flex align-items-center p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-award"></i>
                                </div>
                                <span class="fw-medium">Issue Certificates</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold text-info">
                            <i class="bi bi-people me-2"></i>Student Management
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="capability-list">
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <span class="fw-medium">Track Student Progress</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-check2-square"></i>
                                </div>
                                <span class="fw-medium">Grade Assignments</span>
                            </div>
                            <div class="capability-item d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-chat-dots"></i>
                                </div>
                                <span class="fw-medium">Student Communication</span>
                            </div>
                            <div class="capability-item d-flex align-items-center p-2 rounded hover-bg-light">
                                <div class="capability-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                    <i class="bi bi-file-earmark-bar-graph"></i>
                                </div>
                                <span class="fw-medium">Generate Reports</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.performance-card {
    transition: transform 0.2s ease;
}
.performance-card:hover {
    transform: translateY(-2px);
}
.hover-bg-light:hover {
    background-color: #f8f9fa !important;
    transition: all 0.2s ease;
}
</style>