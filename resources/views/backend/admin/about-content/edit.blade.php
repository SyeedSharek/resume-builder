@extends('backend.admin.layouts.app')

@section('title', 'Edit ' . ucfirst($section) . ' Content')

@section('content')
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Edit {{ ucfirst(str_replace('_', ' ', $section)) }} Content</h1>
                    <p class="text-muted mb-0">Update content for the {{ $section }} section</p>
                </div>
                <a href="{{ route('admin.about-content.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to List
                </a>
            </div>

            <div class="card shadow">
                <form action="{{ route('admin.about-content.update', $section) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        @foreach($contents as $content)
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                {{ ucfirst(str_replace('_', ' ', $content->key)) }}
                                <span class="badge bg-info ms-2">{{ $content->type }}</span>
                            </label>
                            
                            @if($content->type === 'textarea')
                                <textarea name="contents[{{ $content->id }}][value]" 
                                          class="form-control" 
                                          rows="4" 
                                          required>{{ old('contents.'.$content->id.'.value', $content->value) }}</textarea>
                            @elseif($content->type === 'url')
                                <input type="url" 
                                       name="contents[{{ $content->id }}][value]" 
                                       class="form-control" 
                                       value="{{ old('contents.'.$content->id.'.value', $content->value) }}" 
                                       required>
                            @else
                                <input type="text" 
                                       name="contents[{{ $content->id }}][value]" 
                                       class="form-control" 
                                       value="{{ old('contents.'.$content->id.'.value', $content->value) }}" 
                                       required>
                            @endif
                            
                            @error('contents.'.$content->id.'.value')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.about-content.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Update Content
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection