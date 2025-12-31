@extends('frontend.layout.app')
@section('title', 'My Profile')

@push('styles')
    <style>
        .profile-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: var(--shadow-lg);
            object-fit: cover;
            position: relative;
        }

        .avatar-upload {
            position: relative;
            display: inline-block;
        }

        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: var(--transition);
            cursor: pointer;
        }

        .avatar-upload:hover .avatar-overlay {
            opacity: 1;
        }

        .profile-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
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

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
            text-decoration: none;
            color: var(--text-primary);
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--primary-color);
            color: white;
        }

        .password-strength {
            margin-top: 0.5rem;
        }

        .strength-bar {
            height: 4px;
            background: var(--border-color);
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 0.25rem;
        }

        .strength-fill {
            height: 100%;
            transition: var(--transition);
        }

        .strength-weak {
            background: var(--danger-color);
            width: 25%;
        }

        .strength-fair {
            background: var(--warning-color);
            width: 50%;
        }

        .strength-good {
            background: var(--info-color);
            width: 75%;
        }

        .strength-strong {
            background: var(--success-color);
            width: 100%;
        }

        @media (max-width: 768px) {
            .profile-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .social-links {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
    <section class="profile-hero">
        <div class="container">
           

                <div class="avatar-upload text-center">
                    <img src="{{ $profile->profile_photo ? asset($profile->profile_photo) : 'https://via.placeholder.com/120x120/3b82f6/ffffff?text=' . substr($user->name, 0, 2) }}"
                        alt="Profile Avatar" class="profile-avatar rounded-circle" id="profileAvatar">
                    <div class="avatar-overlay" onclick="document.getElementById('avatarInput').click()">
                        <i class="bi bi-camera text-white fs-4"></i>
                    </div>
                    <input type="file" id="avatarInput" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-danger btn-sm mt-2" id="deleteAvatar"
                        style="{{ $profile->profile_photo ? '' : 'display:none;' }}">
                        Remove Avatar
                    </button>
                </div>


                <div class="col-md-9">
                    <h1 class="display-6 fw-bold mb-2">{{ $user->name }}</h1>
                    <p class="lead mb-2">{{ $user->email }}</p>
                    @if ($user->bio)
                        <p class="mb-3">{{ $user->bio }}</p>
                    @endif
                    @if ($profile->address_line_1)
                        <p class="mb-0">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $profile->address_line_1 }}
                        </p>
                    @endif

                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['resumes'] }}</div>
                            <div class="stat-label">Resumes</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['applications'] }}</div>
                            <div class="stat-label">Applications</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['enrollments'] }}</div>
                            <div class="stat-label">Enrollments</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['certificates'] }}</div>
                            <div class="stat-label">Certificates</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="profile-container">
        <div class="container">
            <form id="profileForm" method="POST" action="{{ route('customer.profile.update') }}"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="profile-card">
                    <div class="card-body p-4">
                        <!-- Personal Information -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-person"></i>
                                Personal Information
                            </h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">First Name </label>
                                        <input type="text" class="form-control" name="first_name"
                                            value="{{ old('name', $profile->first_name) }}" required>
                                        @error('first_name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name </label>
                                        <input type="text" class="form-control" name="last_name"
                                            value="{{ old('name', $profile->last_name) }}" required>
                                        @error('last_name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ old('email', $user->email) }}" required>
                                        @error('email')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" name="phone"
                                            value="{{ old('phone', $profile->phone) }}">
                                        @error('phone')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location"
                                            value="{{ old('location', $profile->address_line_1) }}"
                                            placeholder="City, Country">
                                        @error('address_line_1')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Bio</label>
                                        <textarea class="form-control" name="bio" rows="3" placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                                        <div class="form-text">Maximum 1000 characters</div>
                                        @error('bio')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-link-45deg"></i>
                                Social Links
                            </h3>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Twitter</label>
                                        <input type="url" class="form-control" name="twitter_url"
                                            value="{{ old('twitter_url', $profile->twitter_url) }}"
                                            placeholder="https://yourwebsite.com">
                                        @error('twitter_url')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">LinkedIn</label>
                                        <input type="url" class="form-control" name="linkedin_url"
                                            value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                                            placeholder="https://linkedin.com/in/username">
                                        @error('linkedin_url')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">GitHub</label>
                                        <input type="url" class="form-control" name="github_url"
                                            value="{{ old('github_url', $profile->github_url) }}"
                                            placeholder="https://github.com/username">
                                        @error('github_url')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            @if ($profile->twitter_url || $profile->linkedin_url || $profile->github_url)
                                <div class="social-links">
                                    @if ($profile->twitter_url)
                                        <a href="{{ $profile->twitter_url }}" target="_blank" class="social-link">
                                            <i class="bi bi-globe"></i>
                                            Twitter
                                        </a>
                                    @endif
                                    @if ($profile->linkedin_url)
                                        <a href="{{ $profile->linkedin_url }}" target="_blank" class="social-link">
                                            <i class="bi bi-linkedin"></i>
                                            LinkedIn
                                        </a>
                                    @endif
                                    @if ($profile->github_url)
                                        <a href="{{ $user->github_url }}" target="_blank" class="social-link">
                                            <i class="bi bi-github"></i>
                                            GitHub
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Password Change -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="bi bi-shield-lock"></i>
                                Change Password
                            </h3>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Current Password</label>
                                        <input type="password" class="form-control" name="current_password"
                                            id="currentPassword">
                                        @error('current_password')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">New Password</label>
                                        <input type="password" class="form-control" name="password" id="newPassword">
                                        <div class="password-strength" id="passwordStrength" style="display: none;">
                                            <div class="strength-bar">
                                                <div class="strength-fill" id="strengthFill"></div>
                                            </div>
                                            <small class="text-muted" id="strengthText"></small>
                                        </div>
                                        @error('password')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" name="password_confirmation"
                                            id="confirmPassword">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Update Profile
                            </button>
                            <button type="button" class="btn btn-outline-success" id="exportData">
                                <i class="bi bi-download me-1"></i>Export Data
                            </button>
                            <button type="button" class="btn btn-outline-danger" id="deleteAvatar"
                                style="display: {{ $user->avatar ? 'inline-block' : 'none' }};">
                                <i class="bi bi-trash me-1"></i>Remove Avatar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Avatar upload
            const avatarInput = document.getElementById('avatarInput');
            const profileAvatar = document.getElementById('profileAvatar');
            const deleteAvatarBtn = document.getElementById('deleteAvatar');

            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;

                const formData = new FormData();
                formData.append('profile_photo', file);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute(
                    'content'));

                fetch('/customer/profile/avatar', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.avatar_url) {
                            profileAvatar.src = data.avatar_url;
                            deleteAvatarBtn.style.display = 'inline-block';
                        }
                        if (window.customerDashboard) {
                            window.customerDashboard.showToast(data.message, 'success');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        if (window.customerDashboard) {
                            window.customerDashboard.showToast('Failed to upload avatar', 'error');
                        }
                    });
            });

            // Delete Avatar
            deleteAvatarBtn.addEventListener('click', function() {
                fetch('/customer/profile/avatar/delete', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        profileAvatar.src = 'https://via.placeholder.com/120x120/3b82f6/ffffff?text=' +
                            profileAvatar.alt.substr(0, 2);
                        deleteAvatarBtn.style.display = 'none';
                        if (window.customerDashboard) {
                            window.customerDashboard.showToast(data.message, 'success');
                        }
                    })
                    .catch(error => {
                        console.error(error);
                    });
            });


            // Password strength checker
            const newPassword = document.getElementById('newPassword');
            const passwordStrength = document.getElementById('passwordStrength');
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');

            newPassword.addEventListener('input', function() {
                const password = this.value;

                if (password.length === 0) {
                    passwordStrength.style.display = 'none';
                    return;
                }

                passwordStrength.style.display = 'block';

                let strength = 0;
                let text = '';

                if (password.length >= 8) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                strengthFill.className = 'strength-fill';

                switch (strength) {
                    case 0:
                    case 1:
                        strengthFill.classList.add('strength-weak');
                        text = 'Weak';
                        break;
                    case 2:
                        strengthFill.classList.add('strength-fair');
                        text = 'Fair';
                        break;
                    case 3:
                    case 4:
                        strengthFill.classList.add('strength-good');
                        text = 'Good';
                        break;
                    case 5:
                        strengthFill.classList.add('strength-strong');
                        text = 'Strong';
                        break;
                }

                strengthText.textContent = text;
            });

            // Export data
            const exportBtn = document.getElementById('exportData');
            if (exportBtn) {
                exportBtn.addEventListener('click', async function() {
                    try {
                        const response = await fetch('/customer/profile/export');
                        const result = await response.json();

                        const blob = new Blob([JSON.stringify(result.data, null, 2)], {
                            type: 'application/json'
                        });
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = result.filename;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);

                        if (window.customerDashboard) {
                            window.customerDashboard.showToast('Profile data exported successfully!',
                                'success');
                        }
                    } catch (error) {
                        console.error('Export error:', error);
                        if (window.customerDashboard) {
                            window.customerDashboard.showToast('Export failed. Please try again.',
                                'error');
                        }
                    }
                });
            }

            // Form submission
            const profileForm = document.getElementById('profileForm');
            profileForm.addEventListener('submit', function(e) {
                if (window.customerDashboard) {
                    window.customerDashboard.showLoading(this);
                }
            });
        });
    </script>
@endpush
