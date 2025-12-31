<div class="modal fade" id="languagesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Language</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="languagesForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'language', 
                        'placeholder' => 'e.g., Fluent in Spanish with DELE B2 certification, native English speaker',
                        'samples' => [
                            'Fluent Spanish with DELE B2 certification',
                            'Native English speaker with business proficiency',
                            'Intermediate French learned through 4 years of study'
                        ]
                    ])
                    <div class="mb-3">
                        <label class="form-label">Language *</label>
                        <input type="text" class="form-control" name="name" required placeholder="English">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Proficiency Level *</label>
                        <select class="form-control" name="proficiency" required>
                            <option value="">Select Level</option>
                            <option value="native">Native</option>
                            <option value="fluent">Fluent</option>
                            <option value="advanced">Advanced</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="beginner">Beginner</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Certification</label>
                        <input type="text" class="form-control" name="certification" placeholder="TOEFL iBT 110/120">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Language</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>

