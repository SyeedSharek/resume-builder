<div class="modal fade" id="skillsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Skill</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="skillsForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'skill', 
                        'placeholder' => 'e.g., Advanced JavaScript developer with 5 years experience in React and Node.js',
                        'samples' => [
                            'Advanced JavaScript with 5 years React and Node.js experience',
                            'Expert Python developer with machine learning expertise',
                            'Intermediate graphic design using Adobe Creative Suite'
                        ]
                    ])
                    <div class="mb-3">
                        <label class="form-label">Skill Name *</label>
                        <input type="text" class="form-control" name="name" required placeholder="JavaScript">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Proficiency Level *</label>
                        <select class="form-control" name="level" required>
                            <option value="">Select Level</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-control" name="category">
                            <option value="">Select Category</option>
                            <option value="technical">Technical</option>
                            <option value="soft">Soft Skills</option>
                            <option value="language">Language</option>
                            <option value="tools">Tools & Software</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Years of Experience</label>
                        <input type="number" class="form-control" name="years_experience" min="0" max="50" placeholder="5">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Skill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>

