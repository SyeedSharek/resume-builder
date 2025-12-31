@extends('backend.instructor.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Assign Certificates</h2>
            </div>
            <div class="card-body">
                <!-- Success message -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Error messages -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-4">
                    <!-- Form section -->
                    <div class="col-lg-6">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h4 class="card-title">Create and Assign Certificate</h4>
                                <form action="{{ route('instructor.certificates.store') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Certificate Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="e.g., Certificate of Completion" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="course_id" class="form-label">Select Course</label>
                                        <select class="form-select" id="course_id" name="course_id" required>
                                            <option value="" selected disabled>-- Select a Course --</option>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="students" class="form-label">Select Student(s)</label>
                                        <select multiple class="form-select" id="students" name="students[]"
                                            style="height: 150px;" required>
                                            <!-- Students will be loaded dynamically -->
                                        </select>
                                        <div class="form-text">
                                            Hold down Ctrl (Windows) or Command (Mac) to select multiple students.
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="issuing_organization" class="form-label">Issuing Organization</label>
                                        <input type="text" class="form-control" id="issuing_organization"
                                            name="issuing_organization" placeholder="e.g., Your Institution Name" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="credential_url" class="form-label">Credential URL (Optional)</label>
                                        <input type="url" class="form-control" id="credential_url"
                                            name="credential_url" placeholder="https://example.com/certificate/123">
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"
                                            placeholder="A brief description of the certificate">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-award me-2"></i> Assign Certificate(s)
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Issued certificates table -->
                    <div class="col-lg-6">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h4 class="card-title">Recently Issued Certificates</h4>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Student</th>
                                                <th>Course</th>
                                                <th>Certificate #</th>
                                                <th>Issued At</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($certificates as $cert)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-user-graduate me-2 text-secondary"></i>
                                                            <span>{{ $cert->user->name }}</span>
                                                        </div>
                                                    </td>
                                                    <td>{{ $cert->course->title }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-light text-dark">{{ $cert->certificate_number ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="text-muted">{{ $cert->issued_at ? $cert->issued_at->format('d M, Y') : 'N/A' }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">
                                                        No certificates have been issued yet.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- jQuery for AJAX calls -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Debounce function to limit AJAX calls
            function debounce(func, delay) {
                let timeout;
                return function(...args) {
                    const context = this;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), delay);
                };
            }

            // Function to fetch students
            const fetchStudents = debounce(function() {
                const courseId = $('#course_id').val();
                const studentsSelect = $('#students');

                if (courseId) {
                    // Add loading state
                    studentsSelect.empty().append('<option disabled>Loading students...</option>');

                    $.ajax({
                        url: '/instructor/course-students/' + courseId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            studentsSelect.empty();
                            if (data.length > 0) {
                                $.each(data, function(key, student) {
                                    studentsSelect.append(
                                        `<option value="${student.id}">${student.name}</option>`
                                    );
                                });
                            } else {
                                studentsSelect.append(
                                    '<option disabled>No students enrolled in this course.</option>'
                                );
                            }
                        },
                        error: function(xhr) {
                            console.error("An error occurred:", xhr.statusText);
                            studentsSelect.empty().append(
                                '<option disabled>Failed to load students.</option>');
                        }
                    });
                } else {
                    studentsSelect.empty();
                }
            }, 300); // 300ms debounce delay

            // Event listener for course selection change
            $('#course_id').on('change', fetchStudents);
        });
    </script>
@endpush
