<div class="modal fade" id="certificationsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Certification</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="certificationsForm">
                @csrf
                <div class="modal-body">
                    @include('components.ai-prompt-section', [
                        'type' => 'certification', 
                        'placeholder' => 'e.g., AWS Certified Solutions Architect certification from Amazon Web Services',
                        'samples' => [
                            'AWS Certified Solutions Architect from Amazon Web Services',
                            'Google Cloud Professional Developer certification',
                            'Microsoft Azure Fundamentals certification'
                        ]
                    ])
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Certification Name *</label>
                            <input type="text" class="form-control" name="name" placeholder="AWS Certified Solutions Architect" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Issuing Organization *</label>
                            <input type="text" class="form-control" name="issuing_organization" placeholder="Amazon Web Services" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Issue Date</label>
                            <input type="date" class="form-control" name="issue_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" name="expiry_date">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="never_expires" id="neverExpires">
                                <label class="form-check-label" for="neverExpires">Never expires</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Credential ID</label>
                            <input type="text" class="form-control" name="credential_id" placeholder="AWS-SAA-123456789">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Credential URL</label>
                            <input type="url" class="form-control" name="credential_url" placeholder="https://aws.amazon.com/verification">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Validates expertise in designing distributed systems on AWS. Covers compute, networking, storage, and database AWS services."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient">Save Certification</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Never expires checkbox handler
document.addEventListener('DOMContentLoaded', function() {
    const neverExpiresCheckbox = document.getElementById('neverExpires');
    if (neverExpiresCheckbox) {
        neverExpiresCheckbox.addEventListener('change', function() {
            const expiryInput = document.querySelector('#certificationsForm [name="expiry_date"]');
            if (expiryInput) {
                if (this.checked) {
                    expiryInput.disabled = true;
                    expiryInput.value = '';
                } else {
                    expiryInput.disabled = false;
                }
            }
        });
    }
});
</script>

<script src="{{ asset('js/ai-content-generator.js') }}"></script>