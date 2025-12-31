@extends('backend.admin.layouts.app')

@section('content')
    <div class="container">
        <h1>Create New Testimonial</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.testimonials.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="student_name" class="form-label">Student Name</label>
                    <input
                        type="text"
                        class="form-control @error('student_name') is-invalid @enderror"
                        id="student_name"
                        name="student_name"
                        value="{{ old('student_name') }}"
                        required
                    >
                    @error('student_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="student_email" class="form-label">Student Email</label>
                    <input
                        type="email"
                        class="form-control @error('student_email') is-invalid @enderror"
                        id="student_email"
                        name="student_email"
                        value="{{ old('student_email') }}"
                        required
                    >
                    @error('student_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="student_position" class="form-label">Student Position (optional)</label>
                    <input
                        type="text"
                        class="form-control @error('student_position') is-invalid @enderror"
                        id="student_position"
                        name="student_position"
                        value="{{ old('student_position') }}"
                    >
                    @error('student_position')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="student_company" class="form-label">Student Company (optional)</label>
                    <input
                        type="text"
                        class="form-control @error('student_company') is-invalid @enderror"
                        id="student_company"
                        name="student_company"
                        value="{{ old('student_company') }}"
                    >
                    @error('student_company')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select
                    class="form-select @error('type') is-invalid @enderror"
                    id="type"
                    name="type"
                    required
                >
                    <option value="" disabled {{ old('type') ? '' : 'selected' }}>Select type</option>
                    <option value="saas" {{ old('type') === 'saas' ? 'selected' : '' }}>SaaS Platform</option>
                    <option value="instructor" {{ old('type') === 'instructor' ? 'selected' : '' }}>Instructor</option>
                    <option value="student" {{ old('type') === 'student' ? 'selected' : '' }}>Student</option>
                    <option value="course" {{ old('type') === 'course' ? 'selected' : '' }}>Course</option>
                    <option value="recruiter_vendor" {{ old('type') === 'recruiter_vendor' ? 'selected' : '' }}>Recruiter/Vendor</option>
                    <option value="organization" {{ old('type') === 'organization' ? 'selected' : '' }}>Organization</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea
                    class="form-control @error('content') is-invalid @enderror"
                    id="content"
                    name="content"
                    rows="5"
                    required
                >{{ old('content') }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <input
                    type="number"
                    class="form-control @error('rating') is-invalid @enderror"
                    id="rating"
                    name="rating"
                    value="{{ old('rating', 5) }}"
                    min="1"
                    max="5"
                    required
                >
                @error('rating')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="is_featured"
                    name="is_featured"
                    value="1"
                    {{ old('is_featured') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="is_featured">
                    Featured
                </label>
            </div>

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="is_approved"
                    name="is_approved"
                    value="1"
                    {{ old('is_approved') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="is_approved">
                    Approved
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
