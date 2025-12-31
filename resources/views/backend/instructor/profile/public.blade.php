<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile ? $profile->first_name . ' ' . $profile->last_name : $user->name }} - Instructor Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border: 4px solid rgba(255,255,255,0.3);
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <!-- Profile Header -->
        <div class="card border-0 shadow-sm mb-4 profile-header">
            <div class="card-body text-white p-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/' . $user->profile_photo) }}" class="profile-avatar rounded-circle" alt="Profile Photo">
                        @else
                            <div class="profile-avatar bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto">
                                <i class="bi bi-person-circle fs-1 text-white"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-10">
                        <h1 class="fw-bold mb-2">
                            {{ $profile ? $profile->first_name . ' ' . $profile->last_name : $user->name }}
                        </h1>
                        <p class="mb-2 fs-5 opacity-75">
                            {{ $profile->title ?? 'Professional Instructor & Course Creator' }}
                        </p>
                        @if($profile && $profile->city && $profile->country)
                        <p class="mb-2 opacity-75">
                            <i class="bi bi-geo-alt me-2"></i>{{ $profile->city }}, {{ $profile->country }}
                        </p>
                        @endif
                        <div class="mt-3">
                            <span class="badge bg-success bg-opacity-20 text-white me-2">
                                <i class="bi bi-check-circle me-1"></i> Active Instructor
                            </span>
                            <span class="badge bg-info bg-opacity-20 text-white">
                                <i class="bi bi-award me-1"></i> Verified
                            </span>
                        </div>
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
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-person me-2"></i>About</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            {{ $profile->summary ?? 'Passionate educator with years of experience in online teaching. Specializes in creating engaging, practical courses that help students build real-world skills.' }}
                        </p>
                    </div>
                </div>

                <!-- Skills Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-gear me-2"></i>Expertise</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach(['Web Development', 'Programming', 'Online Teaching', 'Course Creation'] as $skill)
                            <div class="col-md-6">
                                <div class="text-center p-3 bg-light rounded">
                                    <div class="fw-semibold">{{ $skill }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Contact Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-envelope me-2"></i>Contact</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-envelope text-primary me-3"></i>
                            <div>
                                <div class="small text-muted">Email</div>
                                <div class="fw-semibold">{{ $user->email }}</div>
                            </div>
                        </div>
                        @if($profile && $profile->phone)
                        <div class="d-flex align-items-center">
                            <i class="bi bi-telephone text-success me-3"></i>
                            <div>
                                <div class="small text-muted">Phone</div>
                                <div class="fw-semibold">{{ $profile->phone }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Social Links -->
                @if($profile && ($profile->linkedin_url || $profile->github_url || $profile->twitter_url || $profile->website_url))
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-semibold"><i class="bi bi-share me-2"></i>Social Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-center gap-3">
                            @if($profile->linkedin_url)
                            <a href="{{ $profile->linkedin_url }}" target="_blank" class="btn btn-outline-primary rounded-circle" style="width: 45px; height: 45px;">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            @endif
                            @if($profile->github_url)
                            <a href="{{ $profile->github_url }}" target="_blank" class="btn btn-outline-dark rounded-circle" style="width: 45px; height: 45px;">
                                <i class="bi bi-github"></i>
                            </a>
                            @endif
                            @if($profile->twitter_url)
                            <a href="{{ $profile->twitter_url }}" target="_blank" class="btn btn-outline-info rounded-circle" style="width: 45px; height: 45px;">
                                <i class="bi bi-twitter"></i>
                            </a>
                            @endif
                            @if($profile->website_url)
                            <a href="{{ $profile->website_url }}" target="_blank" class="btn btn-outline-success rounded-circle" style="width: 45px; height: 45px;">
                                <i class="bi bi-globe"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>