@extends('frontend.layout.app')

@section('title', 'Account Settings')

@push('styles')
    <style>
        .settings-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }

        .settings-nav {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            padding: 1rem;
            margin-bottom: 2rem;
        }

        .settings-nav .nav-link {
            color: var(--text-secondary);
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
            border: none;
        }

        .settings-nav .nav-link.active {
            background: var(--primary-color);
            color: white;
        }

        .settings-nav .nav-link:hover {
            background: var(--light-bg);
            color: var(--text-primary);
        }

        .settings-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .settings-section {
            padding: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .settings-section:last-child {
            border-bottom: none;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .section-description {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border-color);
            transition: var(--transition);
            border-radius: 24px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: var(--transition);
            border-radius: 50%;
        }

        input:checked+.toggle-slider {
            background-color: var(--primary-color);
        }

        input:checked+.toggle-slider:before {
            transform: translateX(26px);
        }

        .danger-zone {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: var(--border-radius-sm);
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .danger-zone h6 {
            color: var(--danger-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .danger-zone p {
            color: #7f1d1d;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
    </style>
@endpush

@section('content')
    <section class="settings-hero">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-5 fw-bold mb-3">Account Settings</h1>
                <p class="lead mb-0">Manage your account preferences and privacy settings</p>
            </div>
        </div>
    </section>

    <section class="settings-container">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="settings-nav">
                        <ul class="nav nav-pills flex-column" id="settingsTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active w-100 text-start" id="profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#profile" type="button" role="tab">
                                    <i class="bi bi-person me-2"></i>Profile
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link w-100 text-start" id="security-tab" data-bs-toggle="pill"
                                    data-bs-target="#security" type="button" role="tab">
                                    <i class="bi bi-shield-lock me-2"></i>Security
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link w-100 text-start" id="notifications-tab" data-bs-toggle="pill"
                                    data-bs-target="#notifications" type="button" role="tab">
                                    <i class="bi bi-bell me-2"></i>Notifications
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link w-100 text-start" id="privacy-tab" data-bs-toggle="pill"
                                    data-bs-target="#privacy" type="button" role="tab">
                                    <i class="bi bi-eye-slash me-2"></i>Privacy
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link w-100 text-start" id="preferences-tab" data-bs-toggle="pill"
                                    data-bs-target="#preferences" type="button" role="tab">
                                    <i class="bi bi-gear me-2"></i>Preferences
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="tab-content" id="settingsTabContent">
                        <!-- Profile Settings -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel">
                            <div class="settings-card">
                                <div class="settings-section">
                                    <div class="section-header">
                                        <i class="bi bi-person-circle text-primary fs-4"></i>
                                        <h3 class="section-title">Profile Information</h3>
                                    </div>
                                    <p class="section-description">Update your personal information and profile details.</p>

                                    <form id="profileForm">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" class="form-control" name="first_name"
                                                        value="{{ $user->name }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Email Address</label>
                                                    <input type="email" class="form-control" name="email"
                                                        value="{{ old('email', $user->email) }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Phone Number</label>
                                                    <input type="tel" class="form-control" name="phone"
                                                        value="{{ old('phone', $profile->phone ?? '') }}">

                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Location</label>
                                                    <input type="text" class="form-control" name="location"
                                                        value="{{ old('location', $profile->address_line_1) }}">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Bio</label>
                                                    <textarea class="form-control" name="bio" rows="3">{{ $user->bio ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-1"></i>Update Profile
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div class="tab-pane fade" id="security" role="tabpanel">
                            <div class="settings-card">
                                <div class="settings-section">
                                    <div class="section-header">
                                        <i class="bi bi-shield-check text-success fs-4"></i>
                                        <h3 class="section-title">Password & Security</h3>
                                    </div>
                                    <p class="section-description">Keep your account secure with a strong password.</p>

                                    <form id="passwordForm">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Current Password</label>
                                                    <input type="password" class="form-control" name="current_password"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">New Password</label>
                                                    <input type="password" class="form-control" name="password" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Confirm Password</label>
                                                    <input type="password" class="form-control"
                                                        name="password_confirmation" required>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-shield-lock me-1"></i>Update Password
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Notification Settings -->


                        <div class="tab-pane fade" id="notifications" role="tabpanel">
                            <div class="settings-card">
                                <div class="settings-section">
                                    <div class="section-header">
                                        <i class="bi bi-bell-fill text-info fs-4"></i>
                                        <h3 class="section-title">Notification Preferences</h3>
                                    </div>
                                    <p class="section-description">Choose how and when you want to be notified.</p>

                                    <form id="notificationForm">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <strong>Email Notifications</strong>
                                                        <div class="text-muted small">Receive notifications via email</div>
                                                    </div>
                                                    <label class="toggle-switch">
                                                        <input type="checkbox" name="email_notifications"
                                                            {{ old('email_notifications', $notificationSettings['email_notifications'] ?? true) ? 'checked' : '' }}>
                                                        <span class="toggle-slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <strong>Job Alerts</strong>
                                                        <div class="text-muted small">Get notified about new job
                                                            opportunities</div>
                                                    </div>
                                                    <label class="toggle-switch">
                                                        <input type="checkbox" name="job_alerts"
                                                            {{ old('job_alerts', $notificationSettings['job_alerts'] ?? true) ? 'checked' : '' }}>
                                                        <span class="toggle-slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <strong>Course Updates</strong>
                                                        <div class="text-muted small">Updates about your enrolled courses
                                                        </div>
                                                    </div>
                                                    <label class="toggle-switch">
                                                        <input type="checkbox" name="course_updates"
                                                            {{ old('course_updates', $notificationSettings['course_updates'] ?? true) ? 'checked' : '' }}>
                                                        <span class="toggle-slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <strong>Marketing Emails</strong>
                                                        <div class="text-muted small">Promotional content and updates</div>
                                                    </div>
                                                    <label class="toggle-switch">
                                                        <input type="checkbox" name="marketing_emails"
                                                            {{ old('marketing_emails', $notificationSettings['marketing_emails'] ?? false) ? 'checked' : '' }}>
                                                        <span class="toggle-slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-bell me-1"></i>Save Preferences
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <!-- Privacy Settings -->
                        <div class="tab-pane fade" id="privacy" role="tabpanel">
                            <div class="settings-card">
                                <div class="settings-section">
                                    <div class="section-header">
                                        <i class="bi bi-eye-slash-fill text-warning fs-4"></i>
                                        <h3 class="section-title">Privacy Settings</h3>
                                    </div>
                                    <p class="section-description">Control who can see your information and activity.</p>

                                <form id="privacyForm">
                                    <div class="mb-4">
                                        <label class="form-label">Profile Visibility</label>
                                        <select class="form-select" name="profile_visibility">
                                            <option value="public" @if(old('profile_visibility', $privacySettings['profile_visibility'] ?? 'public') == 'public') selected @endif>Public - Anyone can view</option>
                                            <option value="private" @if(old('profile_visibility', $privacySettings['profile_visibility'] ?? 'public') == 'private') selected @endif>Private - Only you can view</option>
                                            <option value="contacts" @if(old('profile_visibility', $privacySettings['profile_visibility'] ?? 'public') == 'contacts') selected @endif>Contacts - Only your connections</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Resume Visibility</label>
                                        <select class="form-select" name="resume_visibility">
                                            <option value="public" @if(old('resume_visibility', $privacySettings['resume_visibility'] ?? 'public') == 'public') selected @endif>Public - Searchable by employers</option>
                                            <option value="private" @if(old('resume_visibility', $privacySettings['resume_visibility'] ?? 'public') == 'private') selected @endif>Private - Only visible to you</option>
                                            <option value="employers" @if(old('resume_visibility', $privacySettings['resume_visibility'] ?? 'public') == 'employers') selected @endif>Employers - Only verified employers</option>
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <strong>Show Online Status</strong>
                                                    <div class="text-muted small">Let others see when you're online</div>
                                                </div>
                                                <label class="toggle-switch">
                                                    <input type="checkbox" name="show_online_status" {{ old('show_online_status', $privacySettings['show_online_status'] ?? true) ? 'checked' : '' }}>
                                                    <span class="toggle-slider"></span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <strong>Allow Messages</strong>
                                                    <div class="text-muted small">Allow others to send you messages</div>
                                                </div>
                                                <label class="toggle-switch">
                                                    <input type="checkbox" name="allow_messages" {{ old('allow_messages', $privacySettings['allow_messages'] ?? true) ? 'checked' : '' }}>
                                                    <span class="toggle-slider"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-shield-check me-1"></i>Update Privacy Settings
                                    </button>
                                </form>
                                </div>
                            </div>
                        </div>

                        <!-- General Preferences -->
                        <div class="tab-pane fade" id="preferences" role="tabpanel">
                            <div class="settings-card">
                                <div class="settings-section">
                                    <div class="section-header">
                                        <i class="bi bi-gear-fill text-secondary fs-4"></i>
                                        <h3 class="section-title">General Preferences</h3>
                                    </div>
                                    <p class="section-description">Customize your experience and interface preferences.</p>

                                    <form id="preferencesForm">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Theme</label>
                                                    <select class="form-select" name="theme">
                                                        <option value="light">Light</option>
                                                        <option value="dark">Dark</option>
                                                        <option value="auto">Auto</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Language</label>
                                                    <select class="form-select" name="language">
                                                        <option value="en">English</option>
                                                        <option value="es">Spanish</option>
                                                        <option value="fr">French</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Timezone</label>
                                                    <select class="form-select" name="timezone">
                                                        <option value="UTC">UTC</option>
                                                        <option value="America/New_York">Eastern Time</option>
                                                        <option value="America/Chicago">Central Time</option>
                                                        <option value="America/Los_Angeles">Pacific Time</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-gear me-1"></i>Save Preferences
                                        </button>
                                    </form>

                                    <div class="danger-zone">
                                        <h6><i class="bi bi-exclamation-triangle me-1"></i>Danger Zone</h6>
                                        <p>Once you delete your account, there is no going back. Please be certain.</p>
                                        <button type="button" class="btn btn-outline-danger"
                                            onclick="confirmDeleteAccount()">
                                            <i class="bi bi-trash me-1"></i>Delete Account
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle form submissions
            const forms = ['profileForm', 'passwordForm', 'notificationForm', 'privacyForm', 'preferencesForm'];

            forms.forEach(formId => {
                const form = document.getElementById(formId);
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        handleFormSubmission(this, formId);
                    });
                }
            });
        });

        function handleFormSubmission(form, formType) {
            const formData = new FormData(form);
            const submitButton = form.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.innerHTML;

            // Disable button and show spinner
            submitButton.disabled = true;
            submitButton.innerHTML =
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...`;

            clearValidationErrors(form);

            let endpoint = '';
            switch (formType) {
                case 'profileForm':
                    endpoint = '{{ route('customer.settings.profile.update') }}';
                    break;
                case 'passwordForm':
                    endpoint = '{{ route('customer.settings.password.update') }}';
                    break;
                case 'notificationForm':
                    endpoint = '{{ route('customer.settings.notifications.update') }}';
                    break;
                case 'privacyForm':
                    endpoint = '{{ route('customer.settings.privacy.update') }}';
                    break;
                case 'preferencesForm':
                    endpoint = '{{ route('customer.settings.preferences.update') }}';
                    break;
            }

            fetch(endpoint, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => {
                            if (response.status === 422 && data.errors) {
                                displayValidationErrors(data.errors, form);
                                showToast('Please check the form for errors.', 'danger');
                            } else {
                                showToast(data.message || 'An unexpected error occurred.', 'danger');
                            }
                            throw new Error('Server error');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        if (formType === 'passwordForm') {
                            form.reset();
                        }
                    } else {
                        showToast(data.message || 'An error occurred.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Submission Error:', error);
                })
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalButtonText;
                });
        }

        function clearValidationErrors(form) {
            form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        }

        function displayValidationErrors(errors, form) {
            for (const field in errors) {
                const input = form.querySelector(`[name="${field}"]`);
                if (input) {
                    input.classList.add('is-invalid');
                    const errorElement = document.createElement('div');
                    errorElement.className = 'invalid-feedback';
                    errorElement.innerText = errors[field][0];
                    // Insert after the input's parent if it's a toggle switch
                    if (input.parentNode.classList.contains('toggle-switch')) {
                        input.parentNode.parentNode.appendChild(errorElement);
                    } else {
                        input.parentNode.appendChild(errorElement);
                    }
                }
            }
        }

        function showToast(message, type = 'success') {
            // Simple fallback toast
            const toastContainer = document.getElementById('toast-container') || createToastContainer();

            const toast = document.createElement('div');
            toast.className = `alert alert-${type} alert-dismissible fade show m-3`;
            toast.role = 'alert';
            toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
            toastContainer.appendChild(toast);

            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(toast);
                bsAlert.close();
            }, 5000);
        }

        function createToastContainer() {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.style.position = 'fixed';
            container.style.top = '20px';
            container.style.right = '20px';
            container.style.zIndex = '1090';
            document.body.appendChild(container);
            return container;
        }

        function confirmDeleteAccount() {
            // This function seems complex and relies on prompts, which is not great UX.
            // For now, leaving it as is, but it should be converted to a modal.
            const password = prompt('To delete your account, please enter your password:');
            if (password === null) return; // User cancelled

            const confirmation = prompt('Type the word "DELETE" to confirm account deletion:');
            if (confirmation !== 'DELETE') {
                showToast('Account deletion cancelled.', 'info');
                return;
            }

            fetch('{{ route('customer.settings.delete.account') }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        password: password,
                        confirmation: confirmation
                    })
                })
                .then(response => response.json().then(data => ({
                    ok: response.ok,
                    data
                })))
                .then(({
                    ok,
                    data
                }) => {
                    if (ok && data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            window.location.href = data.redirect || '/';
                        }, 2000);
                    } else {
                        showToast(data.message || 'Failed to delete account.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while deleting your account.', 'danger');
                });
        }
    </script>
@endpush
