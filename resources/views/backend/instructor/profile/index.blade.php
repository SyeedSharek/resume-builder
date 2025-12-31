@extends('backend.instructor.layouts.app')

@section('title', 'Instructor Profile')

@push('styles')
    <style>
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            position: relative;
            overflow: hidden;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            transition: transform 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
        }

        .stat-card {
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .info-item {
            transition: all 0.3s ease;
            border-radius: 10px;
            padding: 15px;
        }

        .info-item:hover {
            background: #f8f9fc;
            transform: translateX(5px);
        }

        .social-icon {
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            transform: translateY(-3px) scale(1.1);
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4">
        <!-- Profile Header -->
        <div class="card border-0 shadow-sm mb-4 profile-header">
            <div class="card-body text-white p-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        @if ($profile && $profile->profile_photo && file_exists(public_path($profile->profile_photo)))
                            <img src="{{ asset($profile->profile_photo) }}" alt="Current Profile Photo" class="rounded-circle"
                                style="width: 80px; height: 80px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;"> <i class="bi bi-person-circle text-muted"
                                    style="font-size: 3rem;"></i> </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <h2 class="fw-bold mb-2">
                            {{ $profile ? $profile->first_name . ' ' . $profile->last_name : auth()->user()->name }}
                        </h2>
                        <p class="mb-2 fs-5 opacity-75">
                            {{ $profile->title ?? 'Professional Instructor & Course Creator' }}
                        </p>
                        <p class="mb-2 opacity-75">
                            <i class="bi bi-geo-alt me-2"></i>
                            {{ $profile ? $profile->city . ', ' . $profile->country : auth()->user()->email }}
                        </p>
                        <div class="mt-3">
                            <span class="badge bg-success bg-opacity-20 text-white me-2">
                                <i class="bi bi-check-circle me-1"></i> Active Instructor
                            </span>
                            <span class="badge bg-info bg-opacity-20 text-white">
                                <i class="bi bi-award me-1"></i> Verified
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('instructor.profile.edit', auth()->id()) }}" class="btn btn-light">
                                <i class="bi bi-pencil"></i> Edit Profile
                            </a>
                            <a href="{{ route('instructor.profile.public', auth()->id()) }}" target="_blank"
                                class="btn btn-outline-light">
                                <i class="bi bi-eye"></i> Public View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-book text-white fs-4"></i>
                        </div>
                        <h3 class="fw-bold mb-1">{{ $totalCourses ?? 0 }}</h3>

                        <p class="text-muted mb-0">Total Courses</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body text-center p-4">
                        <div class="bg-success bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-people text-white fs-4"></i>
                        </div>
                        <h3 class="fw-bold mb-1">{{ $totalStudents ?? 1247 }}</h3>
                        <p class="text-muted mb-0">Total Students</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-star text-white fs-4"></i>
                        </div>
                        <h3 class="fw-bold mb-1">{{ $averageRating ?? '4.8' }}</h3>
                        <p class="text-muted mb-0">Average Rating</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm stat-card">
                    <div class="card-body text-center p-4">
                        <div class="bg-info bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="bi bi-currency-dollar text-white fs-4"></i>
                        </div>
                        <h3 class="fw-bold mb-1">${{ number_format($totalEarnings ?? 15420) }}</h3>
                        <p class="text-muted mb-0">Total Earnings</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- About Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-person me-2"></i>About Me</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">Passionate educator with over 8 years of experience in web development
                            and online teaching. I specialize in creating engaging, practical courses that help students
                            build real-world skills.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-briefcase text-primary me-3"></i>
                                        <div>
                                            <div class="small text-muted">Specialization</div>
                                            <div class="fw-semibold">Web Development & Programming</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-clock text-success me-3"></i>
                                        <div>
                                            <div class="small text-muted">Experience</div>
                                            <div class="fw-semibold">8+ Years Teaching</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-award text-warning me-3"></i>
                                        <div>
                                            <div class="small text-muted">Certification</div>
                                            <div class="fw-semibold">Certified Laravel Expert</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-globe text-info me-3"></i>
                                        <div>
                                            <div class="small text-muted">Languages</div>
                                            <div class="fw-semibold">English, Spanish</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skills & Expertise -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-gear me-2"></i>Skills & Expertise</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach (['Laravel', 'PHP', 'JavaScript', 'Vue.js', 'MySQL', 'Docker', 'AWS', 'Git'] as $skill)
                                <div class="col-md-3 col-sm-6">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="fw-semibold">{{ $skill }}</div>
                                        <div class="small text-muted">Expert</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Recent Achievements -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-trophy me-2"></i>Recent Achievements</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="bi bi-award text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-semibold mb-1">Top Rated Instructor</h6>
                                    <p class="text-muted mb-1">Achieved 4.9+ rating across all courses</p>
                                    <small class="text-muted">2 weeks ago</small>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="bi bi-people text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-semibold mb-1">1000+ Students Milestone</h6>
                                    <p class="text-muted mb-1">Reached 1000 enrolled students</p>
                                    <small class="text-muted">1 month ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Contact Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-person-lines-fill me-2"></i>Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-envelope text-primary me-3"></i>
                                <div>
                                    <div class="small text-muted">Email</div>
                                    <div class="fw-semibold">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                        </div>
                        @if ($profile && $profile->phone)
                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-telephone text-success me-3"></i>
                                    <div>
                                        <div class="small text-muted">Phone</div>
                                        <div class="fw-semibold">{{ $profile->phone }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($profile && $profile->city && $profile->country)
                            <div class="info-item mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-alt text-info me-3"></i>
                                    <div>
                                        <div class="small text-muted">Location</div>
                                        <div class="fw-semibold">{{ $profile->city }}, {{ $profile->country }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="info-item">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock text-warning me-3"></i>
                                <div>
                                    <div class="small text-muted">Timezone</div>
                                    <div class="fw-semibold">PST (UTC-8)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-share me-2"></i>Social Profiles</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="social-icon btn btn-outline-primary rounded-circle"
                                style="width: 45px; height: 45px;">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="#" class="social-icon btn btn-outline-dark rounded-circle"
                                style="width: 45px; height: 45px;">
                                <i class="bi bi-github"></i>
                            </a>
                            <a href="#" class="social-icon btn btn-outline-info rounded-circle"
                                style="width: 45px; height: 45px;">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="#" class="social-icon btn btn-outline-success rounded-circle"
                                style="width: 45px; height: 45px;">
                                <i class="bi bi-globe"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Create Course
                            </a>
                            <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-collection"></i> Manage Courses
                            </a>
                            <a href="#" class="btn btn-outline-success">
                                <i class="bi bi-graph-up"></i> View Analytics
                            </a>
                            <a href="#" class="btn btn-outline-info">
                                <i class="bi bi-gear"></i> Settings
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profile Completion -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold"><i class="bi bi-check-circle me-2"></i>Profile Status</h5>
                            <span class="badge bg-success">85%</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-gradient" style="width: 85%;"></div>
                        </div>
                        <p class="small text-muted mb-3">Your profile is looking great! Complete the remaining sections to
                            reach 100%.</p>
                        <div class="d-grid">
                            <a href="{{ route('instructor.profile.edit', auth()->id()) }}"
                                class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i> Complete Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate progress bar
            const progressBar = document.querySelector('.progress-bar');
            if (progressBar) {
                setTimeout(() => {
                    progressBar.style.width = '85%';
                }, 500);
            }

            // Add smooth hover effects
            document.querySelectorAll('.stat-card, .social-icon').forEach(element => {
                element.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                element.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
@endpush
