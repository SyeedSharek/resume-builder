@extends('frontend.customer.dashboard.layouts.app')

@section('title', 'Create New Resume')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header mb-4">
                <h1 class="page-title">Create New Resume </h1>
                <p class="text-muted">Choose a template and start building your professional resume</p>
            </div>
        </div>
    </div>

    <form action="{{ route('customer.resumes.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2"></i>Basic Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Resume Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" required
                                           placeholder="e.g. Software Developer Resume" value="{{ old('title') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Template</label>
                                    <select class="form-select" name="template_id">
                                        <option value="">Choose Template</option>
                                        @if(isset($templates))
                                            @foreach($templates as $template)
                                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="first_name" required
                                           value="{{ old('first_name') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="last_name" required
                                           value="{{ old('last_name') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" required
                                           value="{{ old('email', auth()->user()->email) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone"
                                           value="{{ old('phone') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template Preview -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-eye me-2"></i>Template Preview
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <div class="template-placeholder bg-light rounded p-4">
                                <i class="fas fa-file-alt text-muted fs-1 mb-3"></i>
                                <p class="text-muted">Templates will be available after creation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('customer.resume.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Resumes
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Resume
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

