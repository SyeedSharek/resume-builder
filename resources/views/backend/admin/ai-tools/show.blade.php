@extends('backend.admin.layouts.app')

@section('title', 'AI Tool Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom/admin.css') }}">
@endpush

@section('content')
    <div class="container-fluid mt-5">
        <div class="page-header-admin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title-admin">AI Tool Details</h1>
                    <p class="page-subtitle-admin">View and manage AI tool configuration</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.ai-tools.edit', $aiTool->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Tool
                    </a>
                    <a href="{{ route('admin.ai-tools.index') }}" class="btn btn-outline-secondary">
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
                                    'text' => 'bi-file-text text-primary',
                                    'image' => 'bi-image text-success',
                                    'audio' => 'bi-music-note text-warning',
                                    'video' => 'bi-camera-video text-danger'
                                ];
                                $icon = $icons[$aiTool->category] ?? 'bi-gear text-secondary';
                            @endphp
                            <i class="bi {{ $icon }} me-2"></i>
                            {{ $aiTool->name }}
                        </h4>
                    </div>
                    <div class="card-body-admin">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Category</h6>
                                @php
                                    $categoryColors = ['text' => 'primary', 'image' => 'success', 'audio' => 'warning', 'video' => 'danger'];
                                    $categoryColor = $categoryColors[$aiTool->category] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $categoryColor }} fs-6">{{ ucfirst($aiTool->category) }}</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Status</h6>
                                <span class="badge bg-{{ $aiTool->is_active ? 'success' : 'secondary' }} fs-6">
                                    {{ $aiTool->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Provider</h6>
                                <span class="fs-6 fw-bold">{{ $aiTool->provider ?? 'Not specified' }}</span>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Slug</h6>
                                <code class="bg-light p-2 rounded">{{ $aiTool->slug }}</code>
                            </div>
                        </div>

                        @if($aiTool->description)
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Description</h6>
                                <p class="fs-6">{{ $aiTool->description }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Request Limit</h6>
                                <span class="fs-5 fw-bold text-info">
                                    {{ $aiTool->request_limit ? number_format($aiTool->request_limit) : 'Unlimited' }}
                                </span>
                                @if($aiTool->request_limit)
                                    <span class="text-muted">requests</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Cost per Request</h6>
                                <span class="fs-5 fw-bold text-success">
                                    ${{ number_format($aiTool->cost_per_request, 4) }}
                                </span>
                            </div>
                        </div>

                        @if($aiTool->role_access && is_array($aiTool->role_access))
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Role Access</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($aiTool->role_access as $role)
                                        @php
                                            $roleColors = ['admin' => 'danger', 'customer' => 'primary', 'instructor' => 'success', 'vendor' => 'info'];
                                            $roleColor = $roleColors[$role] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $roleColor }}">{{ ucfirst($role) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($aiTool->settings && is_array($aiTool->settings))
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2">Configuration Settings</h6>
                                <div class="bg-light p-3 rounded">
                                    <pre class="mb-0"><code>{{ json_encode($aiTool->settings, JSON_PRETTY_PRINT) }}</code></pre>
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
                        <h5 class="card-title-admin">Tool Information</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="info-item mb-3">
                            <small class="text-muted">Created Date</small>
                            <div class="fw-bold">{{ $aiTool->created_at ? $aiTool->created_at->format('M d, Y H:i') : 'N/A' }}</div>
                        </div>
                        <div class="info-item mb-3">
                            <small class="text-muted">Last Updated</small>
                            <div class="fw-bold">{{ $aiTool->updated_at ? $aiTool->updated_at->format('M d, Y H:i') : 'N/A' }}</div>
                        </div>
                        <div class="info-item mb-3">
                            <small class="text-muted">Tool ID</small>
                            <div class="fw-bold">#{{ $aiTool->id }}</div>
                        </div>
                    </div>
                </div>

                <div class="card card-admin mt-4">
                    <div class="card-header-admin">
                        <h5 class="card-title-admin">Quick Actions</h5>
                    </div>
                    <div class="card-body-admin">
                        <div class="d-grid gap-2">
                            @if($aiTool->is_active)
                                <form method="POST" action="{{ route('admin.ai-tools.bulk-action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="tool_ids[]" value="{{ $aiTool->id }}">
                                    <button type="submit" class="btn btn-outline-warning w-100" onclick="return confirm('Deactivate this tool?')">
                                        <i class="bi bi-pause-circle"></i> Deactivate Tool
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.ai-tools.bulk-action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="activate">
                                    <input type="hidden" name="tool_ids[]" value="{{ $aiTool->id }}">
                                    <button type="submit" class="btn btn-outline-success w-100" onclick="return confirm('Activate this tool?')">
                                        <i class="bi bi-play-circle"></i> Activate Tool
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('admin.ai-tools.edit', $aiTool->id) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit Details
                            </a>
                            
                            <form method="POST" action="{{ route('admin.ai-tools.destroy', $aiTool->id) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure you want to delete this tool? This action cannot be undone.')">
                                    <i class="bi bi-trash"></i> Delete Tool
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection