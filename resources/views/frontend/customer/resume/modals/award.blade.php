<div class="modal fade" id="awardsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Award</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="awardsForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'award', 
                        'placeholder' => 'e.g., Employee of the Year award from Google for outstanding performance in 2023',
                        'samples' => [
                            'Employee of the Year award from Microsoft for exceptional leadership',
                            'Best Innovation Award from Apple for developing new features',
                            'Outstanding Performance Award from Amazon for exceeding targets'
                        ]
                    ])
                    <div class="mb-3">
                        <label class="form-label">Award Title *</label>
                        <input type="text" class="form-control" name="title" placeholder="Employee of the Year" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Issuer *</label>
                        <input type="text" class="form-control" name="issuer" placeholder="Google Inc." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date Received</label>
                        <input type="date" class="form-control" name="date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Recognized for outstanding performance and leadership in delivering critical projects ahead of schedule, resulting in 25% increase in team productivity."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Award</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>