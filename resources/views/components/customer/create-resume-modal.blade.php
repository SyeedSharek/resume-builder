<!-- resources/views/components/customer/create-resume-modal.blade.php -->
<div class="modal fade" id="createResumeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-file-earmark-plus me-2"></i>Create New Resume
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createResumeForm" action="{{ route('customer.resumes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Resume Title</label>
                                <input type="text" class="form-control" name="title" required placeholder="e.g. Software Developer Resume">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Template</label>
                                <select class="form-select" name="template_id" required>
                                    <option value="">Choose Template</option>
                                    <option value="1">Modern Professional</option>
                                    <option value="2">Classic Elegant</option>
                                    <option value="3">Creative Bold</option>
                                    <option value="4">Minimalist</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" required value="{{ $profile->first_name ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" required value="{{ $profile->last_name ?? '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" required value="{{ Auth::user()->email ?? '' }}" placeholder="john.smith@example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" value="{{ $profile->phone ?? '' }}" placeholder="+1 (555) 123-4567">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Professional Summary</label>
                        <textarea class="form-control" name="summary" rows="3" placeholder="Brief overview of your professional background and career objectives..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Create Resume
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
