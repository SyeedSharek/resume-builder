<div class="modal fade" id="educationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Education</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="educationForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'education', 
                        'placeholder' => 'e.g., Bachelor of Computer Science from Stanford University with 3.8 GPA, graduated in 2020',
                        'samples' => [
                            'Bachelor of Computer Science from MIT with 3.9 GPA',
                            'Master of Business Administration from Harvard Business School',
                            'Associate Degree in Web Development from Community College'
                        ]
                    ])
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Institution *</label>
                            <input type="text" class="form-control" name="institution" placeholder="Stanford University" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Degree *</label>
                            <input type="text" class="form-control" name="degree" placeholder="e.g., Bachelor of Science" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Field of Study</label>
                            <input type="text" class="form-control" name="field_of_study" placeholder="Computer Science">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Grade/GPA</label>
                            <input type="text" class="form-control" name="grade" placeholder="3.8 GPA">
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
                                <input class="form-check-input" type="checkbox" name="is_current" id="currentStudy">
                                <label class="form-check-label" for="currentStudy">I currently study here</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" placeholder="Stanford, CA">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Relevant coursework: Data Structures, Algorithms, Machine Learning. Dean's List for 3 semesters. President of Computer Science Club."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Education</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Current study checkbox handler
document.addEventListener('DOMContentLoaded', function() {
    const currentStudyCheckbox = document.getElementById('currentStudy');
    if (currentStudyCheckbox) {
        currentStudyCheckbox.addEventListener('change', function() {
            const endDateInput = document.querySelector('#educationForm [name="end_date"]');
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