<div class="modal fade" id="hobbiesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Hobby</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="hobbiesForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'hobby', 
                        'placeholder' => 'e.g., Photography hobby with 5+ years experience, won local contests and exhibited work',
                        'samples' => [
                            'Photography with 5 years experience and local contest wins',
                            'Playing guitar and performing at local venues',
                            'Marathon running with 10+ completed races'
                        ]
                    ])
                    <div class="mb-3">
                        <label class="form-label">Hobby/Interest *</label>
                        <input type="text" class="form-control" name="name" required placeholder="Photography">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-control" name="category">
                            <option value="">Select Category</option>
                            <option value="sports">Sports & Fitness</option>
                            <option value="arts">Arts & Crafts</option>
                            <option value="music">Music</option>
                            <option value="technology">Technology</option>
                            <option value="travel">Travel</option>
                            <option value="reading">Reading & Learning</option>
                            <option value="cooking">Cooking</option>
                            <option value="gaming">Gaming</option>
                            <option value="outdoor">Outdoor Activities</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Passionate landscape photographer with 5+ years experience. Exhibited work in local galleries and won 3 photography contests."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Hobby</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>

