<div class="modal fade" id="publicationsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Publication</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="publicationsForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'publication', 
                        'placeholder' => 'e.g., Research paper on Machine Learning published in IEEE journal with 3 co-authors',
                        'samples' => [
                            'Machine Learning research paper published in IEEE journal',
                            'Article on web development published in tech magazine',
                            'Book chapter on data science for academic publication'
                        ]
                    ])
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" class="form-control" name="title" placeholder="Machine Learning Approaches to Natural Language Processing" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publisher</label>
                            <input type="text" class="form-control" name="publisher" placeholder="IEEE Transactions on AI">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Publication Date</label>
                            <input type="date" class="form-control" name="publication_date">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">URL</label>
                            <input type="url" class="form-control" name="url" placeholder="https://ieeexplore.ieee.org/document/123456">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">DOI</label>
                            <input type="text" class="form-control" name="doi" placeholder="10.1109/TAI.2023.123456">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Authors</label>
                        <input type="text" class="form-control" name="authors" placeholder="John Smith, Jane Doe, Michael Brown">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="This paper presents novel machine learning techniques for improving natural language understanding, achieving 15% better accuracy than existing methods."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Publication</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>

