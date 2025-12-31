@extends('backend.admin.layouts.app')

@section('title', 'Performance & Caching Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Performance & Caching Settings</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.performance-caching.update', 1) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <h5 class="mb-3">Cache Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cache_duration" class="form-label">Cache Duration (seconds)</label>
                                    <input type="number" class="form-control" id="cache_duration" name="cache_duration" 
                                           value="{{ $settings['cache_duration'] ?? '' }}" min="60" max="86400">
                                    <small class="text-muted">How long to cache data (60 = 1 minute, 3600 = 1 hour)</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="query_cache_enabled" 
                                               name="query_cache_enabled" value="1" 
                                               {{ ($settings['query_cache_enabled'] ?? '') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="query_cache_enabled">
                                            Enable Query Caching
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">CDN & Asset Settings</h5>
                        <div class="mb-3">
                            <label for="cdn_url" class="form-label">CDN URL</label>
                            <input type="url" class="form-control" id="cdn_url" name="cdn_url" 
                                   value="{{ $settings['cdn_url'] ?? '' }}" 
                                   placeholder="https://cdn.example.com">
                            <small class="text-muted">Content Delivery Network URL for faster asset loading</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="asset_versioning" 
                                       name="asset_versioning" value="1" 
                                       {{ ($settings['asset_versioning'] ?? '') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="asset_versioning">
                                    Enable Asset Versioning/Cache Busting
                                </label>
                                <small class="form-text text-muted d-block">Adds version numbers to CSS/JS files to prevent caching issues</small>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Changing cache settings may temporarily affect site performance. 
                            Consider clearing existing cache after making changes.
                        </div>

                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="button" class="btn btn-outline-danger" onclick="clearCache()">
                                    <i class="bi bi-trash me-2"></i>Clear Cache
                                </button>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-lg me-2"></i>Update Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearCache() {
    if (confirm('Are you sure you want to clear the cache? This may temporarily slow down the site.')) {
        fetch('/admin/cache/clear', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cache cleared successfully!');
            } else {
                alert('Error clearing cache. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing cache. Please try again.');
        });
    }
}
</script>
@endsection