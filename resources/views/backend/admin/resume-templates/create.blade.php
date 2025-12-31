@extends('backend.admin.layouts.app')

@section('title', 'Create Resume Template')

@section('content')
<div class="container-fluid mt-5 p-0">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row gap-4 justify-content-between align-items-center mb-4">
                <div class="text-center text-md-start">
                    <h1 class="h3 mb-0 text-gray-800">Create Resume Template</h1>
                    <p class="text-muted mb-0">Add a new resume template to your platform</p>
                </div>
                <a href="{{ route('admin.resumes.template.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Templates
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Template Information</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.resumes.template.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="name" class="form-label">Template Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select class="form-select @error('category_id') is-invalid @enderror" 
                                                id="category_id" name="category_id">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="price" class="form-label">Price ($)</label>
                                        <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', 0) }}" min="0" step="0.01">
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="thumbnail" class="form-label">Thumbnail Image</label>
                                        <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" 
                                               id="thumbnail" name="thumbnail" accept="image/*">
                                        <small class="form-text text-muted">Recommended size: 300x400px</small>
                                        @error('thumbnail')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="file_path" class="form-label">Template File</label>
                                        <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
                                               id="file_path" name="file_path" accept=".html,.zip">
                                        <small class="form-text text-muted">Upload HTML or ZIP file</small>
                                        @error('file_path')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_premium" 
                                                   name="is_premium" {{ old('is_premium') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_premium">
                                                Premium Template
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_active" 
                                                   name="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Active Status
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.resumes.template.index') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle me-2"></i>Create Template
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Preview</h6>
                        </div>
                        <div class="card-body text-center">
                            <div id="thumbnailPreview" class="mb-3" style="display: none;">
                                <img id="previewImage" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                            <div id="placeholderPreview" class="bg-light rounded d-flex align-items-center justify-content-center" 
                                 style="height: 300px;">
                                <div class="text-center">
                                    <i class="bi bi-image display-4 text-muted"></i>
                                    <p class="text-muted mt-2">Upload thumbnail to see preview</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mt-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Guidelines</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Use descriptive template names
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Thumbnail should be 300x400px
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Template files should be HTML or ZIP
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Set appropriate pricing for premium templates
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('thumbnail').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('thumbnailPreview').style.display = 'block';
            document.getElementById('placeholderPreview').style.display = 'none';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('thumbnailPreview').style.display = 'none';
        document.getElementById('placeholderPreview').style.display = 'flex';
    }
});

document.getElementById('is_premium').addEventListener('change', function() {
    const priceField = document.getElementById('price');
    if (this.checked) {
        priceField.required = true;
        priceField.min = '0.01';
    } else {
        priceField.required = false;
        priceField.min = '0';
        priceField.value = '0';
    }
});
</script>
@endpush
@endsection