<div class="modal fade" id="projectsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Project</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="projectsForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'project', 
                        'placeholder' => 'e.g., E-commerce website built with React and Node.js serving 10,000+ users with payment integration',
                        'samples' => [
                            'E-commerce website with React and Node.js serving 10k users',
                            'Mobile app built with Flutter for task management',
                            'Machine learning model for predicting customer behavior'
                        ]
                    ])
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Project Title *</label>
                            <input type="text" class="form-control" name="title" placeholder="E-commerce Website with React & Node.js" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status">
                                <option value="completed">Completed</option>
                                <option value="in-progress">In Progress</option>
                                <option value="planned">Planned</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="is_current" id="currentProject">
                                <label class="form-check-label" for="currentProject">Currently working on this</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Project URL</label>
                            <input type="url" class="form-control" name="url" placeholder="https://myproject.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Repository URL</label>
                            <input type="url" class="form-control" name="repository_url" placeholder="https://github.com/username/project">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Technologies Used</label>
                        <input type="text" class="form-control" name="technologies" placeholder="React, Node.js, MongoDB, Express, JWT, Stripe API">
                        <small class="form-text text-muted">Separate multiple technologies with commas</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="4" required placeholder="Developed a full-stack e-commerce platform serving 10,000+ users. Implemented secure payment processing, real-time inventory management, and responsive design. Led a team of 3 developers and achieved 99.9% uptime."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Current project checkbox handler
document.addEventListener('DOMContentLoaded', function() {
    const currentProjectCheckbox = document.getElementById('currentProject');
    if (currentProjectCheckbox) {
        currentProjectCheckbox.addEventListener('change', function() {
            const endDateInput = document.querySelector('#projectsForm [name="end_date"]');
            if (this.checked) {
                endDateInput.disabled = true;
                endDateInput.value = '';
            } else {
                endDateInput.disabled = false;
            }
        });
    }
});
</script>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>