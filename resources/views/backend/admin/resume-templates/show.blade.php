@extends('backend.admin.layouts.app')

@section('title', 'Resume Template Details')

@section('content')
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">{{ $template->name }}</h1>
                    <p class="text-muted mb-0">Resume template details and information</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.resumes.template.edit', $template) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Edit Template
                    </a>
                    <a href="{{ route('admin.resumes.template.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Templates
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Template Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Template Name</label>
                                    <p class="h5">{{ $template->name }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Category</label>
                                    <p>
                                        @if($template->category)
                                            <span class="badge bg-info fs-6">{{ $template->category->name }}</span>
                                        @else
                                            <span class="text-muted">Uncategorized</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Type</label>
                                    <p>
                                        @if($template->is_premium)
                                            <span class="badge bg-warning text-dark fs-6">
                                                <i class="bi bi-star-fill me-1"></i>Premium Template
                                            </span>
                                        @else
                                            <span class="badge bg-success fs-6">
                                                <i class="bi bi-check-circle me-1"></i>Free Template
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Price</label>
                                    <p class="h5">
                                        @if($template->is_premium)
                                            <span class="text-success">${{ number_format($template->price, 2) }}</span>
                                        @else
                                            <span class="text-success">Free</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Status</label>
                                    <p>
                                        @if($template->is_active)
                                            <span class="badge bg-success fs-6">Active</span>
                                        @else
                                            <span class="badge bg-secondary fs-6">Inactive</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Slug</label>
                                    <p><code>{{ $template->slug }}</code></p>
                                </div>
                            </div>

                            @if($template->description)
                                <div class="mb-3">
                                    <label class="form-label text-muted">Description</label>
                                    <p>{{ $template->description }}</p>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Created Date</label>
                                    <p>{{ $template->created_at->format('F d, Y \a\t g:i A') }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Last Updated</label>
                                    <p>{{ $template->updated_at->format('F d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($template->file_path)
                        <div class="card shadow">
                            <div class="card-header bg-white py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Template File</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-file-earmark-code display-6 text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">{{ basename($template->file_path) }}</h6>
                                            <small class="text-muted">
                                                Uploaded: {{ $template->updated_at->format('M d, Y') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ Storage::url($template->file_path) }}"
                                           class="btn btn-outline-primary" download>
                                            <i class="bi bi-download me-2"></i>Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Template Preview</h6>
                        </div>
                        <div class="card-body text-center">
                            @if($template->thumbnail)

                                 <img src="{{ asset($template->thumbnail) }}"
                                     alt="{{ $template->name }}"
                                     class="img-fluid rounded shadow-sm"
                                     style="max-height: 400px;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="height: 400px;">
                                    <div class="text-center">
                                        <i class="bi bi-image display-1 text-muted"></i>
                                        <p class="text-muted mt-3">No preview available</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card shadow mt-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.resumes.template.edit', $template) }}"
                                   class="btn btn-primary">
                                    <i class="bi bi-pencil me-2"></i>Edit Template
                                </a>

                                @if($template->is_active)
                                    <form action="{{ route('admin.resumes.template.update', $template) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $template->name }}">
                                        <input type="hidden" name="description" value="{{ $template->description }}">
                                        <input type="hidden" name="price" value="{{ $template->price }}">
                                        <input type="hidden" name="category_id" value="{{ $template->category_id }}">
                                        @if($template->is_premium)
                                            <input type="hidden" name="is_premium" value="1">
                                        @endif
                                        <button type="submit" class="btn btn-warning w-100">
                                            <i class="bi bi-pause-circle me-2"></i>Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.resumes.template.update', $template) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $template->name }}">
                                        <input type="hidden" name="description" value="{{ $template->description }}">
                                        <input type="hidden" name="price" value="{{ $template->price }}">
                                        <input type="hidden" name="category_id" value="{{ $template->category_id }}">
                                        <input type="hidden" name="is_active" value="1">
                                        @if($template->is_premium)
                                            <input type="hidden" name="is_premium" value="1">
                                        @endif
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-play-circle me-2"></i>Activate
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.resumes.template.destroy', $template) }}"
                                      method="POST" onsubmit="return confirm('Are you sure you want to delete this template?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="bi bi-trash me-2"></i>Delete Template
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mt-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Statistics</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-primary mb-1">0</h4>
                                        <small class="text-muted">Downloads</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success mb-1">0</h4>
                                    <small class="text-muted">Uses</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
