@include('frontend.layout.header2')

<main>
    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100 mx-auto">
            @include('frontend.layout.menu.dashboard-menu')

<div class="information-wrap">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Contact Information</h3>
            <p class="text-muted mb-0 small">Maintain the contact details that appear on your profile and resumes.</p>
        </div>
    </div>

    {{-- Preview when profile exists --}}
    @if(!empty($profile) && ($profile->first_name || $profile->phone || $profile->address_line_1))
    <div id="profile-preview" class="card p-4 mb-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h4 class="mb-1">{{ $profile->first_name }} {{ $profile->last_name }}</h4>
                <p class="text-muted small mb-2">
                    {{ $profile->city ?? '' }}{{ ($profile->city && $profile->country) ? ', ' : '' }}{{ $profile->country ?? '' }}
                </p>
                <div class="text-sm">
                    <div><strong>Phone:</strong> {{ $profile->phone ?? '—' }}</div>
                    <div><strong>Alternate:</strong> {{ $profile->alternate_phone ?? '—' }}</div>
                    <div><strong>LinkedIn:</strong>
                        @if($profile->linkedin_url)
                            <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer">{{ Str::limit($profile->linkedin_url, 40) }}</a>
                        @else
                            —
                        @endif
                    </div>
                    <div><strong>GitHub:</strong>
                        @if($profile->github_url)
                            <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer">{{ Str::limit($profile->github_url, 40) }}</a>
                        @else
                            —
                        @endif
                    </div>
                    <div><strong>Website:</strong>
                        @if($profile->website_url)
                            <a href="{{ $profile->website_url }}" target="_blank" rel="noopener noreferrer">{{ Str::limit($profile->website_url, 40) }}</a>
                        @else
                            —
                        @endif
                    </div>
                    <div class="mt-2"><strong>Address:</strong>
                        @if($profile->address_line_1)
                            {{ $profile->address_line_1 }}{{ $profile->address_line_2 ? ', '.$profile->address_line_2 : '' }}{{ $profile->city ? ', '.$profile->city : '' }}{{ $profile->state ? ', '.$profile->state : '' }}{{ $profile->postal_code ? ' - '.$profile->postal_code : '' }}
                        @else
                            —
                        @endif
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button id="profile-edit-btn" class="btn btn-outline-primary">Edit</button>
            </div>
        </div>
    </div>
    @endif

    {{-- Form: shown when no profile or when editing --}}
    <div id="profile-form-wrap" @if(!empty($profile) && ($profile->first_name || $profile->phone || $profile->address_line_1)) style="display:none;" @endif>
        <form id="profile-form" method="POST" action="{{ route('customer.contact.update') }}" novalidate>
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="input-label">First Name</label>
                    <input name="first_name" type="text" class="form-control" placeholder="First name"
                        value="{{ old('first_name', $profile->first_name ?? '') }}">
                    @error('first_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-first_name"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">Last Name</label>
                    <input name="last_name" type="text" class="form-control" placeholder="Last name"
                        value="{{ old('last_name', $profile->last_name ?? '') }}">
                    @error('last_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-last_name"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">Phone Number</label>
                    <input name="phone" type="text" class="form-control" placeholder="00000000000"
                        value="{{ old('phone', $profile->phone ?? '') }}">
                    @error('phone')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-phone"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">Alternate Phone</label>
                    <input name="alternate_phone" type="text" class="form-control" placeholder="Alternate phone"
                        value="{{ old('alternate_phone', $profile->alternate_phone ?? '') }}">
                    @error('alternate_phone')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-alternate_phone"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">LinkedIn URL</label>
                    <input name="linkedin_url" type="url" class="form-control" placeholder="https://..."
                        value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}">
                    @error('linkedin_url')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-linkedin_url"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">GitHub URL</label>
                    <input name="github_url" type="url" class="form-control" placeholder="https://..."
                        value="{{ old('github_url', $profile->github_url ?? '') }}">
                    @error('github_url')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-github_url"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">Personal Website</label>
                    <input name="website_url" type="url" class="form-control" placeholder="https://..."
                        value="{{ old('website_url', $profile->website_url ?? '') }}">
                    @error('website_url')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-website_url"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">Address Line 1</label>
                    <input name="address_line_1" type="text" class="form-control" placeholder="Street address"
                        value="{{ old('address_line_1', $profile->address_line_1 ?? '') }}">
                    @error('address_line_1')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-address_line_1"></div>
                </div>

                <div class="col-md-6">
                    <label class="input-label">Address Line 2</label>
                    <input name="address_line_2" type="text" class="form-control" placeholder="Apt, suite, etc. (optional)"
                        value="{{ old('address_line_2', $profile->address_line_2 ?? '') }}">
                    @error('address_line_2')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-address_line_2"></div>
                </div>

                <div class="col-md-4">
                    <label class="input-label">City</label>
                    <input name="city" type="text" class="form-control" placeholder="City"
                        value="{{ old('city', $profile->city ?? '') }}">
                    @error('city')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-city"></div>
                </div>

                <div class="col-md-4">
                    <label class="input-label">State</label>
                    <input name="state" type="text" class="form-control" placeholder="State/Region"
                        value="{{ old('state', $profile->state ?? '') }}">
                    @error('state')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-state"></div>
                </div>

                <div class="col-md-4">
                    <label class="input-label">Country</label>
                    <input name="country" type="text" class="form-control" placeholder="Country"
                        value="{{ old('country', $profile->country ?? '') }}">
                    @error('country')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-country"></div>
                </div>

                <div class="col-md-4">
                    <label class="input-label">Postal Code</label>
                    <input name="postal_code" type="text" class="form-control" placeholder="Postal code"
                        value="{{ old('postal_code', $profile->postal_code ?? '') }}">
                    @error('postal_code')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback d-none" id="error-postal_code"></div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary" id="profile-save-btn">
                    @if(empty($profile) || (!($profile->first_name || $profile->phone || $profile->address_line_1)))
                        Create Contact
                    @else
                        Save Changes
                    @endif
                </button>

                @if(!empty($profile) && ($profile->first_name || $profile->phone || $profile->address_line_1))
                    <button type="button" class="btn btn-secondary ms-2" id="profile-cancel-btn">Cancel</button>
                @endif
            </div>
        </form>
    </div>
</div>
        </div>
    </div>
</main>

<script>
    // CSRF token for AJAX
    const csrfToken = '{{ csrf_token() }}';
    const updateUrl = '{{ route('customer.contact.update') }}';

    function clearErrors() {
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.classList.add('d-none');
            el.textContent = '';
        });
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
    }

    function showValidationErrors(errors) {
        // errors is an object keyed by field name
        for (const [field, messages] of Object.entries(errors)) {
            const el = document.getElementById('error-' + field);
            const input = document.querySelector('[name="' + field + '"]');
            if (el) {
                el.textContent = Array.isArray(messages) ? messages.join(' ') : messages;
                el.classList.remove('d-none');
            }
            if (input) {
                input.classList.add('is-invalid');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('profile-form');
        const saveBtn = document.getElementById('profile-save-btn');
        const editBtn = document.getElementById('profile-edit-btn');
        const cancelBtn = document.getElementById('profile-cancel-btn');
        const preview = document.getElementById('profile-preview');
        const formWrap = document.getElementById('profile-form-wrap');

        // Toggle to edit mode
        if (editBtn) {
            editBtn.addEventListener('click', function () {
                if (preview) preview.style.display = 'none';
                if (formWrap) formWrap.style.display = 'block';
                window.scrollTo({ top: formWrap.offsetTop - 80, behavior: 'smooth' });
            });
        }

        // Cancel edit -> show preview again
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function () {
                if (formWrap) formWrap.style.display = 'none';
                if (preview) preview.style.display = 'block';
                clearErrors();
            });
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            clearErrors();
            saveBtn.disabled = true;

            const formData = new FormData(form);

            try {
                const res = await fetch(updateUrl, {
                    method: 'POST',
                    credentials: 'same-origin', // include session cookie so user stays authenticated
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                // Validation errors
                if (res.status === 422) {
                    const data = await res.json();
                    if (data && data.errors) {
                        showValidationErrors(data.errors);
                    }
                    saveBtn.disabled = false;
                    return;
                }

                // Unauthorized (session expired) — inform user and stop
                if (res.status === 401) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Session expired',
                        text: 'Your session has expired. Please log in again.',
                    });
                    saveBtn.disabled = false;
                    return;
                }

                // Other errors
                if (!res.ok) {
                    const data = await res.json().catch(() => null);
                    const msg = (data && data.message) ? data.message : 'An error occurred. Please try again.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg,
                    });
                    saveBtn.disabled = false;
                    return;
                }

                const payload = await res.json();
                Swal.fire({
                    icon: 'success',
                    title: 'Saved',
                    text: payload.message ?? 'Profile saved successfully.',
                    timer: 1200,
                    showConfirmButton: false,
                });

                // Refresh preview to reflect changes (server canonical state)
                setTimeout(() => {
                    window.location.reload();
                }, 1200);
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Unable to save profile. Please try again later.',
                });
                saveBtn.disabled = false;
            }
        });
    });
</script>

@include('frontend.layout.footer')
