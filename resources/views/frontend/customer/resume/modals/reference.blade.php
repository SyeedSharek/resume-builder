<div class="modal fade" id="referencesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Reference</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="referencesForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'reference', 
                        'placeholder' => 'e.g., Sarah Johnson, my former supervisor at Google, Senior Engineering Manager',
                        'samples' => [
                            'Sarah Johnson, former supervisor at Google, Senior Manager',
                            'Mike Chen, colleague at Microsoft, Lead Developer',
                            'Dr. Lisa Wang, professor at Stanford University'
                        ]
                    ])
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" placeholder="Sarah Johnson" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Job Title</label>
                            <input type="text" class="form-control" name="title" placeholder="Senior Engineering Manager">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" name="company" placeholder="Google Inc.">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Relationship</label>
                            <select class="form-control" name="relationship">
                                <option value="">Select Relationship</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="colleague">Colleague</option>
                                <option value="client">Client</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="sarah.johnson@google.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" placeholder="+1 (555) 987-6543">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Sarah was my direct supervisor for 2 years. She can speak to my technical skills, leadership abilities, and project management experience."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Reference</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>

