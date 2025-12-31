<div class="modal fade" id="volunteeringModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Volunteering</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="volunteeringForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'volunteering', 
                        'placeholder' => 'e.g., Volunteer coordinator at local food bank helping 500+ families weekly for 2 years',
                        'samples' => [
                            'Volunteer coordinator at food bank helping 500+ families weekly',
                            'Teaching assistant at local community center for 2 years',
                            'Environmental cleanup volunteer organizing monthly events'
                        ]
                    ])
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role/Position *</label>
                            <input type="text" class="form-control" name="role" placeholder="Volunteer Coordinator" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Organization *</label>
                            <input type="text" class="form-control" name="organization" placeholder="Red Cross" required>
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
                                <input class="form-check-input" type="checkbox" name="is_current" id="currentVolunteering">
                                <label class="form-check-label" for="currentVolunteering">Currently volunteering</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" name="location" placeholder="San Francisco, CA">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cause</label>
                        <select class="form-control" name="cause">
                            <option value="">Select Cause</option>
                            <option value="education">Education</option>
                            <option value="environment">Environment</option>
                            <option value="health">Health</option>
                            <option value="poverty">Poverty Alleviation</option>
                            <option value="animals">Animal Welfare</option>
                            <option value="community">Community Development</option>
                            <option value="disaster">Disaster Relief</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Coordinated disaster relief efforts for 500+ families. Organized volunteer teams, managed supply distribution, and provided emotional support to affected communities. Helped raise $50,000 in donations."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Volunteering</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Current volunteering checkbox handler
document.addEventListener('DOMContentLoaded', function() {
    const currentVolunteeringCheckbox = document.getElementById('currentVolunteering');
    if (currentVolunteeringCheckbox) {
        currentVolunteeringCheckbox.addEventListener('change', function() {
            const endDateInput = document.querySelector('#volunteeringForm [name="end_date"]');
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