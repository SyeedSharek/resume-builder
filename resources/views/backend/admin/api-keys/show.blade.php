@extends('backend.admin.layouts.app')

@section('title', 'API Key Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title-admin">API Key Details</h1>
                    <p class="page-subtitle-admin">View and manage API key configuration</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.api-keys.edit', $apiKey->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Key
                    </a>
                    <a href="{{ route('admin.api-keys.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h4 class="card-title-admin">
                            @php
                                $icons = [
                                    'ai' => 'bi-robot text-primary',
                                    'payment' => 'bi-credit-card text-success',
                                    'storage' => 'bi-cloud text-info',
                                    'communication' => 'bi-chat text-warning'
                                ];
                                $icon = $icons[$apiKey->service_type] ?? 'bi-gear text-secondary';
                            @endphp
                            <i class="bi {{ $icon }} me-2"></i>
                            {{ $apiKey->name }}
                        </h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Service Type</h6>
                                @php
                                    $serviceColors = ['ai' => 'primary', 'payment' => 'success', 'storage' => 'info', 'communication' => 'warning'];
                                    $serviceColor = $serviceColors[$apiKey->service_type] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $serviceColor }} fs-6">{{ ucfirst($apiKey->service_type) }}</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Status</h6>
                                <span class="badge bg-{{ $apiKey->is_active ? 'success' : 'secondary' }} fs-6">
                                    {{ $apiKey->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if($apiKey->is_fallback)
                                    <span class="badge bg-warning ms-2">Fallback</span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Provider</h6>
                                <span class="fs-6 fw-bold">{{ ucfirst($apiKey->provider) }}</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Region</h6>
                                <span class="fs-6">{{ $apiKey->region ?? 'Not specified' }}</span>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">API Key</h6>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="api-key-display" value="{{ $apiKey->api_key }}" readonly>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-key-visibility">
                                        <i class="bi bi-eye" id="eye-icon"></i>
                                    </button>
                                    <button class="btn btn-outline-primary" type="button" id="copy-key">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Click the eye icon to show/hide the key</small>
                            </div>
                        </div>

                        @if($apiKey->secret_key)
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Secret Key</h6>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="secret-key-display" value="{{ $apiKey->secret_key }}" readonly>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-secret-visibility">
                                        <i class="bi bi-eye" id="secret-eye-icon"></i>
                                    </button>
                                    <button class="btn btn-outline-primary" type="button" id="copy-secret">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Rate Limit</h6>
                                <span class="fs-5 fw-bold text-info">
                                    {{ $apiKey->rate_limit ? number_format($apiKey->rate_limit) : 'Unlimited' }}
                                </span>
                                @if($apiKey->rate_limit)
                                    <span class="text-muted">requests/hour</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Fallback Priority</h6>
                                <span class="badge bg-{{ $apiKey->is_fallback ? 'warning' : 'secondary' }}">
                                    {{ $apiKey->is_fallback ? 'Fallback Key' : 'Primary Key' }}
                                </span>
                            </div>
                        </div>

                        @if($apiKey->config && is_array($apiKey->config))
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Configuration</h6>
                                <div class="bg-light p-3 rounded">
                                    <pre class="mb-0"><code>{{ json_encode($apiKey->config, JSON_PRETTY_PRINT) }}</code></pre>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-admin">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Key Information</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="info-item mb-3">
                            <small class="text-muted">Created Date</small>
                            <div class="fw-bold">{{ $apiKey->created_at ? $apiKey->created_at->format('M d, Y H:i') : 'N/A' }}</div>
                        </div>
                        <div class="info-item mb-3">
                            <small class="text-muted">Last Updated</small>
                            <div class="fw-bold">{{ $apiKey->updated_at ? $apiKey->updated_at->format('M d, Y H:i') : 'N/A' }}</div>
                        </div>
                        <div class="info-item mb-3">
                            <small class="text-muted">Key ID</small>
                            <div class="fw-bold">#{{ $apiKey->id }}</div>
                        </div>
                    </div>
                </div>

                <div class="card card-admin mt-4">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Quick Actions</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="d-grid gap-2">
                            @if($apiKey->is_active)
                                <form method="POST" action="{{ route('admin.api-keys.bulk-action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="key_ids[]" value="{{ $apiKey->id }}">
                                    <button type="submit" class="btn btn-outline-warning w-100" onclick="return confirm('Deactivate this API key?')">
                                        <i class="bi bi-pause-circle"></i> Deactivate Key
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.api-keys.bulk-action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="activate">
                                    <input type="hidden" name="key_ids[]" value="{{ $apiKey->id }}">
                                    <button type="submit" class="btn btn-outline-success w-100" onclick="return confirm('Activate this API key?')">
                                        <i class="bi bi-play-circle"></i> Activate Key
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('admin.api-keys.edit', $apiKey->id) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit Details
                            </a>
                            
                            <form method="POST" action="{{ route('admin.api-keys.destroy', $apiKey->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure you want to delete this API key? This action cannot be undone.')">
                                    <i class="bi bi-trash"></i> Delete Key
                                </button>
                            </form>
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
    // Toggle API key visibility
    document.getElementById('toggle-key-visibility').addEventListener('click', function() {
        const input = document.getElementById('api-key-display');
        const icon = document.getElementById('eye-icon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });

    // Toggle secret key visibility
    const secretToggle = document.getElementById('toggle-secret-visibility');
    if (secretToggle) {
        secretToggle.addEventListener('click', function() {
            const input = document.getElementById('secret-key-display');
            const icon = document.getElementById('secret-eye-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        });
    }

    // Copy API key
    document.getElementById('copy-key').addEventListener('click', function() {
        const input = document.getElementById('api-key-display');
        navigator.clipboard.writeText(input.value).then(function() {
            // Show success feedback
            const icon = this.querySelector('i');
            const originalClass = icon.className;
            icon.className = 'bi bi-check';
            setTimeout(() => {
                icon.className = originalClass;
            }, 2000);
        }.bind(this));
    });

    // Copy secret key
    const copySecret = document.getElementById('copy-secret');
    if (copySecret) {
        copySecret.addEventListener('click', function() {
            const input = document.getElementById('secret-key-display');
            navigator.clipboard.writeText(input.value).then(function() {
                const icon = this.querySelector('i');
                const originalClass = icon.className;
                icon.className = 'bi bi-check';
                setTimeout(() => {
                    icon.className = originalClass;
                }, 2000);
            }.bind(this));
        });
    }
});
</script>
@endpush