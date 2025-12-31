<div class="modal fade" id="experienceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Experience</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="experienceForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'experience', 
                        'placeholder' => 'e.g., Senior Software Engineer at Google working on machine learning projects for 3 years',
                        'samples' => [
                            'Senior Software Engineer at Google for 3 years working on AI projects',
                            'Marketing Manager at Facebook managing social media campaigns',
                            'Data Analyst at Amazon analyzing customer behavior for 2 years'
                        ]
                    ])
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Job Title *</label>
                            <input type="text" class="form-control" name="job_title" placeholder="Senior Software Engineer" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name *</label>
                            <input type="text" class="form-control" name="company_name" placeholder="Google Inc." required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" placeholder="Mountain View, CA">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employment Type</label>
                            <select class="form-control" name="employment_type">
                                <option value="">Select Type</option>
                                <option value="full-time">Full-time</option>
                                <option value="part-time">Part-time</option>
                                <option value="contract">Contract</option>
                                <option value="internship">Internship</option>
                                <option value="freelance">Freelance</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date *</label>
                            <input type="date" class="form-control" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="is_current" id="currentJob">
                                <label class="form-check-label" for="currentJob">I currently work here</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Led development of scalable web applications serving 1M+ users. Architected microservices infrastructure reducing response time by 40%. Mentored 5 junior developers and implemented CI/CD pipelines."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Experience</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle current job checkbox
document.addEventListener('DOMContentLoaded', function() {
    const currentJobCheckbox = document.getElementById('currentJob');
    if (currentJobCheckbox) {
        currentJobCheckbox.addEventListener('change', function() {
            const endDateInput = document.querySelector('#experienceForm [name="end_date"]');
            if (endDateInput) {
                if (this.checked) {
                    endDateInput.disabled = true;
                    endDateInput.value = '';
                } else {
                    endDateInput.disabled = false;
                }
            }
        });
    }
});
</script>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>