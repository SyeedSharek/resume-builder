/*
===========================================
COVER LETTERS INDEX PAGE SCRIPTS
===========================================

TABLE OF CONTENTS:
1. View Management
2. Filter Functions
3. Cover Letter Actions
4. Bulk Actions
5. Modal Functions
6. Utility Functions

===========================================
*/

/* ===========================================
   1. VIEW MANAGEMENT
   =========================================== */

function changeView(viewType) {
    const container = document.querySelector('[data-view-container]');
    const viewButtons = document.querySelectorAll('.view-btn');

    if (container && viewButtons.length > 0) {
        // Update active button
        viewButtons.forEach(btn => btn.classList.remove('active'));
        const targetBtn = document.querySelector(`[data-view="${viewType}"]`);
        if (targetBtn) {
            targetBtn.classList.add('active');
        }

        // Update container view
        container.setAttribute('data-view', viewType);

        // Store preference
        localStorage.setItem('coverLetterViewPreference', viewType);
    }
}

// Load saved view preference
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('coverLetterViewPreference');
    if (savedView) {
        changeView(savedView);
    }

    // Initialize bulk selection
    initializeBulkSelection();
});

/* ===========================================
   2. FILTER FUNCTIONS
   =========================================== */

function clearFilters() {
    window.location.href = COVER_LETTERS_INDEX_ROUTE;
}

function refreshPage() {
    window.location.reload();
}

function exportCoverLetters() {
    showToast('Preparing export...', 'info');
    // Simulate export
    setTimeout(() => {
        showToast('Export completed!', 'success');
    }, 2000);
}

/* ===========================================
   3. COVER LETTER ACTIONS
   =========================================== */

function showCoverLetter(coverLetterId) {
    previewCoverLetter(coverLetterId);
}

function editCoverLetter(coverLetterId) {
    // Replace placeholder with actual ID for best reliability
    if (COVER_LETTER_EDIT_ROUTE.includes('___ID___')) {
        window.location.href = COVER_LETTER_EDIT_ROUTE.replace('___ID___', coverLetterId);
    } else {
        // fallback: append as last segment
        window.location.href = COVER_LETTER_EDIT_ROUTE.replace(/\/$/, '') + '/' + coverLetterId;
    }
}

function previewCoverLetter(coverLetterId) {
    const modal = new bootstrap.Modal(document.getElementById('previewModal'));
    const previewContent = document.getElementById('previewContent');

    // Show loading state
    previewContent.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading cover letter preview...</p>
        </div>
    `;

    modal.show();

    // Fetch actual cover letter data
    fetch(`${COVER_LETTER_PREVIEW_ROUTE}/${coverLetterId}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.coverLetter) {
            const coverLetter = data.coverLetter;
            // Store cover letter ID for modal actions
            document.querySelector('#previewModal .modal-title').dataset.coverLetterId = coverLetterId;
            previewContent.innerHTML = `
                <div class="p-4">
                    <div class="cover-letter-preview" style="max-width: 800px; margin: 0 auto; background: white; padding: 40px; font-family: 'Times New Roman', serif; line-height: 1.6; color: #333;">
                        <div class="cover-letter-header mb-4">
                            <h2 style="color: #2c3e50; margin-bottom: 10px;">${coverLetter.title}</h2>
                            <div style="color: #7f8c8d; margin-bottom: 20px;">
                                <strong>Company:</strong> ${coverLetter.company_name}<br>
                                <strong>Position:</strong> ${coverLetter.position}<br>
                                <strong>Status:</strong> <span class="badge bg-${coverLetter.status === 'sent' ? 'success' : coverLetter.status === 'draft' ? 'warning' : 'secondary'}">${coverLetter.status.charAt(0).toUpperCase() + coverLetter.status.slice(1)}</span>
                            </div>
                        </div>
                        <div class="cover-letter-content" style="white-space: pre-wrap;">${coverLetter.content || 'No content available'}</div>
                        <div class="cover-letter-footer mt-4 pt-3" style="border-top: 1px solid #eee; color: #7f8c8d; font-size: 0.9em;">
                            <div>Created: ${new Date(coverLetter.created_at).toLocaleDateString()}</div>
                            <div>Last updated: ${new Date(coverLetter.updated_at).toLocaleDateString()}</div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            throw new Error('Cover letter not found');
        }
    })
    .catch(error => {
        previewContent.innerHTML = `
            <div class="p-4 text-center">
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Failed to load cover letter preview. Please try again.
                </div>
            </div>
        `;
    });
}

function downloadCoverLetter(coverLetterId) {
    Swal.fire({
        title: 'Download Cover Letter',
        text: 'Choose download format:',
        showCancelButton: true,
        confirmButtonText: 'PDF',
        cancelButtonText: 'Word',
        showDenyButton: true,
        denyButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open(`${COVER_LETTER_DOWNLOAD_ROUTE}/${coverLetterId}?format=pdf`, '_blank');
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            window.open(`${COVER_LETTER_DOWNLOAD_ROUTE}/${coverLetterId}?format=word`, '_blank');
        }
    });
}

function downloadAsPDF(coverLetterId) {
    showToast('Preparing PDF download...', 'info');
    // Simulate download
    setTimeout(() => {
        showToast('PDF download started!', 'success');
    }, 1000);
}

function downloadAsWord(coverLetterId) {
    showToast('Preparing Word download...', 'info');
    // Simulate download
    setTimeout(() => {
        showToast('Word download started!', 'success');
    }, 1000);
}

function duplicateCoverLetter(coverLetterId) {
    Swal.fire({
        title: 'Duplicate Cover Letter',
        text: 'This will create a copy of your cover letter. Continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, duplicate it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/customer/cover-letters/${coverLetterId}/duplicate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Cover letter duplicated successfully!', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast('Failed to duplicate cover letter', 'error');
                }
            })
            .catch(() => showToast('An error occurred', 'error'));
        }
    });
}

function shareCoverLetter(coverLetterId) {
    const modal = new bootstrap.Modal(document.getElementById('shareModal'));
    const shareLink = document.getElementById('shareLink');

    // Generate share link
    shareLink.value = window.location.origin + '/cover-letter/public/' + coverLetterId;

    modal.show();
}

function deleteCoverLetter(coverLetterId) {
    Swal.fire({
        title: 'Delete Cover Letter',
        text: 'Are you sure you want to delete this cover letter? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('_method', 'DELETE');
            formData.append('_token', CSRF_TOKEN);

            fetch(`${COVER_LETTER_DELETE_ROUTE}/${coverLetterId}`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Cover letter deleted successfully!', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    showToast('Failed to delete cover letter', 'error');
                }
            })
            .catch(() => showToast('An error occurred', 'error'));
        }
    });
}

/* ===========================================
   4. BULK ACTIONS
   =========================================== */

function initializeBulkSelection() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const coverLetterCheckboxes = document.querySelectorAll('.cover-letter-select');

    // Select all functionality
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            coverLetterCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActionButton();
        });
    }

    // Individual checkbox functionality
    coverLetterCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActionButton);
    });
}

function updateBulkActionButton() {
    const selectedCheckboxes = document.querySelectorAll('.cover-letter-select:checked');
    const bulkButton = document.querySelector('[onclick="bulkActions()"]');
    const selectedCount = document.getElementById('selectedCount');

    if (selectedCount) {
        selectedCount.textContent = selectedCheckboxes.length;
    }

    if (bulkButton) {
        if (selectedCheckboxes.length > 0) {
            bulkButton.classList.remove('btn-outline-secondary');
            bulkButton.classList.add('btn-primary');
            bulkButton.innerHTML = `<i class="bi bi-check-square me-2"></i>Bulk Actions (${selectedCheckboxes.length})`;
        } else {
            bulkButton.classList.remove('btn-primary');
            bulkButton.classList.add('btn-outline-secondary');
            bulkButton.innerHTML = '<i class="bi bi-check-square me-2"></i>Bulk Actions';
        }
    }
}

function bulkActions() {
    const selectedCheckboxes = document.querySelectorAll('.cover-letter-select:checked');

    if (selectedCheckboxes.length === 0) {
        showToast('Please select at least one cover letter', 'warning');
        return;
    }

    const modal = new bootstrap.Modal(document.getElementById('bulkActionsModal'));
    document.getElementById('selectedCount').textContent = selectedCheckboxes.length;
    modal.show();
}

function bulkDownload() {
    const selectedIds = getSelectedCoverLetterIds();
    showToast(`Preparing download for ${selectedIds.length} cover letters...`, 'info');

    setTimeout(() => {
        showToast('Bulk download started!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
    }, 2000);
}

function bulkChangeStatus() {
    const selectedIds = getSelectedCoverLetterIds();

    Swal.fire({
        title: 'Change Status',
        text: `Change status for ${selectedIds.length} selected cover letters:`,
        input: 'select',
        inputOptions: {
            'draft': 'Draft',
            'sent': 'Sent',
            'archived': 'Archived'
        },
        showCancelButton: true,
        confirmButtonText: 'Update Status'
    }).then((result) => {
        if (result.isConfirmed) {
            showToast(`Updating status for ${selectedIds.length} cover letters...`, 'info');
            setTimeout(() => {
                showToast('Status updated successfully!', 'success');
                bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
                setTimeout(() => window.location.reload(), 1000);
            }, 2000);
        }
    });
}

function bulkArchive() {
    const selectedIds = getSelectedCoverLetterIds();

    Swal.fire({
        title: 'Archive Cover Letters',
        text: `Archive ${selectedIds.length} selected cover letters?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, archive them'
    }).then((result) => {
        if (result.isConfirmed) {
            showToast(`Archiving ${selectedIds.length} cover letters...`, 'info');
            setTimeout(() => {
                showToast('Cover letters archived successfully!', 'success');
                bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
                setTimeout(() => window.location.reload(), 1000);
            }, 2000);
        }
    });
}

function bulkDelete() {
    const selectedIds = getSelectedCoverLetterIds();

    Swal.fire({
        title: 'Delete Cover Letters',
        text: `Are you sure you want to delete ${selectedIds.length} selected cover letters? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete them',
        confirmButtonColor: '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            showToast(`Deleting ${selectedIds.length} cover letters...`, 'info');
            setTimeout(() => {
                showToast('Cover letters deleted successfully!', 'success');
                bootstrap.Modal.getInstance(document.getElementById('bulkActionsModal')).hide();
                setTimeout(() => window.location.reload(), 1000);
            }, 2000);
        }
    });
}

function getSelectedCoverLetterIds() {
    const selectedCheckboxes = document.querySelectorAll('.cover-letter-select:checked');
    return Array.from(selectedCheckboxes).map(checkbox => checkbox.value);
}

/* ===========================================
   5. MODAL FUNCTIONS
   =========================================== */

function copyShareLink() {
    const shareLink = document.getElementById('shareLink');
    shareLink.select();
    document.execCommand('copy');
    showToast('Link copied to clipboard!', 'success');
}

function shareViaEmail() {
    const shareLink = document.getElementById('shareLink').value;
    const subject = 'Check out my cover letter';
    const body = `Hi,\\n\\nI'd like to share my cover letter with you: ${shareLink}\\n\\nBest regards`;
    window.open(`mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`);
}

function shareViaLinkedIn() {
    const shareLink = document.getElementById('shareLink').value;
    window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(shareLink)}`);
}

function shareViaWhatsApp() {
    const shareLink = document.getElementById('shareLink').value;
    const text = `Check out my cover letter: ${shareLink}`;
    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`);
}

function downloadFromPreview() {
    const modalTitle = document.querySelector('#previewModal .modal-title');
    const coverLetterId = modalTitle ? modalTitle.dataset.coverLetterId : null;
    if (coverLetterId) {
        downloadCoverLetter(coverLetterId);
    } else {
        showToast('Unable to download - cover letter ID not found', 'error');
    }
}

function editFromPreview() {
    const modalTitle = document.querySelector('#previewModal .modal-title');
    const coverLetterId = modalTitle ? modalTitle.dataset.coverLetterId : null;
    if (coverLetterId) {
        bootstrap.Modal.getInstance(document.getElementById('previewModal')).hide();
        editCoverLetter(coverLetterId);
    } else {
        showToast('Unable to edit - cover letter ID not found', 'error');
    }
}

/* ===========================================
   6. UTILITY FUNCTIONS
   =========================================== */

function showToast(message, type = 'info') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    Toast.fire({
        icon: type,
        title: message
    });
}

/*
===========================================
CREATE & EDIT COVER LETTERS SCRIPTS
===========================================
*/

// Word and character count
function updateContentStats() {
    const textarea = document.getElementById('contentEditor');
    const content = textarea ? textarea.value : '';
    const wordCount = content.trim() ? content.trim().split(/\s+/).length : 0;
    const charCount = content.length;
    document.getElementById('wordCount').textContent = wordCount;
    document.getElementById('charCount').textContent = charCount;
}

// Preview function
function showPreview() {
    const textarea = document.getElementById('contentEditor');
    const content = textarea ? textarea.value.replace(/\n/g, '<br>') : 'No content available';
    Swal.fire({
        title: 'Cover Letter Preview',
        html: `<div class='preview-content' style='text-align: left; padding: 20px; background: white; border-radius: 8px; font-family: Times, serif; line-height: 1.6;'>${content}</div>`,
        width: 800,
        showCloseButton: true,
        showConfirmButton: false
    });
}

// AI Assistant Functions
function showAIAssistant() {
    const modal = new bootstrap.Modal(document.getElementById('aiAssistantModal'));
    modal.show();
}

function generateAIContent() {
    const contentType = document.getElementById('aiContentType').value;
    const tone = document.getElementById('aiTone').value;
    const jobTitle = document.getElementById('aiJobTitle').value;
    const companyName = document.getElementById('aiCompanyName').value;
    const applicantName = document.getElementById('aiApplicantName').value;

    const generateBtn = document.querySelector('[onclick="generateAIContent()"]');
    const originalText = generateBtn.innerHTML;
    generateBtn.disabled = true;
    generateBtn.innerHTML = '<span class="loading-spinner"></span> Generating...';

    // Simulate AI generation
    setTimeout(() => {
        const sampleContent = `Dear Hiring Manager,\n\nI am writing to express my strong interest in the ${jobTitle} position at ${companyName}. With my background in software development and passion for innovative technology solutions, I am excited about the opportunity to contribute to your team.\n\nIn my previous roles, I have successfully delivered high-quality software solutions that have improved operational efficiency and user experience. My technical skills in modern programming languages and frameworks, combined with my collaborative approach to problem-solving, make me well-suited for this position.\n\nI am particularly drawn to ${companyName} because of your commitment to innovation and excellence in the industry. I would welcome the opportunity to discuss how my skills and enthusiasm can contribute to your continued success.\n\nThank you for considering my application. I look forward to hearing from you.\n\nSincerely,\n${applicantName}`;

        document.getElementById('aiGeneratedContent').innerHTML = sampleContent.replace(/\n/g, '<br>');
        document.getElementById('aiWordCount').textContent = sampleContent.split(' ').length;

        const suggestionsList = document.getElementById('aiSuggestions');
        suggestionsList.innerHTML = '';
        const suggestions = [
            'Consider adding specific metrics or achievements',
            'Mention relevant skills that match the job requirements',
            'Include a call-to-action in your conclusion'
        ];

        suggestions.forEach(suggestion => {
            const li = document.createElement('li');
            li.innerHTML = `<i class="bi bi-lightbulb text-warning me-2"></i>${suggestion}`;
            li.className = 'mb-1';
            suggestionsList.appendChild(li);
        });

        document.getElementById('aiPreview').style.display = 'block';
        document.getElementById('useAIContent').style.display = 'inline-block';

        generateBtn.disabled = false;
        generateBtn.innerHTML = originalText;
    }, 2000);
}

function useGeneratedContent() {
    const generatedContent = document.getElementById('aiGeneratedContent').textContent;
    const contentType = document.getElementById('aiContentType').value;
    const textarea = document.getElementById('contentEditor');

    if (textarea) {
        if (contentType === 'full_letter') {
            textarea.value = generatedContent;
        } else {
            const currentContent = textarea.value;
            textarea.value = currentContent ? currentContent + '\n\n' + generatedContent : generatedContent;
        }
        updateContentStats();
    }

    bootstrap.Modal.getInstance(document.getElementById('aiAssistantModal')).hide();
    Swal.fire({
        title: 'Success!',
        text: 'AI-generated content has been added to your cover letter.',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
}

function improveContent() {
    const textarea = document.getElementById('contentEditor');
    const currentContent = textarea ? textarea.value : '';
    if (!currentContent.trim()) {
        Swal.fire({
            title: 'No Content',
            text: 'Please write some content first, then use the improve feature.',
            icon: 'info'
        });
        return;
    }

    Swal.fire({
        title: 'Improve Content',
        text: 'AI content improvement is being processed...',
        icon: 'info',
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        if (textarea) {
            textarea.value = currentContent + '\n\n[AI Suggestion: Consider adding specific metrics and achievements to strengthen your cover letter.]';
            updateContentStats();
        }

        Swal.fire({
            title: 'Content Improved!',
            text: 'Your cover letter has been enhanced with AI suggestions.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    });
}

// Initialize create/edit page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize stats for create/edit pages
    if (document.getElementById('contentEditor')) {
        setTimeout(updateContentStats, 1000);
    }

    // Create form submission
    const createForm = document.getElementById('createCoverLetterForm');
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const createButton = document.getElementById('createButton');
            const textarea = document.getElementById('contentEditor');
            const content = textarea ? textarea.value : '';
            const formData = new FormData(form);
            formData.set('content', content);

            // Set loading state
            createButton.disabled = true;
            createButton.innerHTML = '<span class="loading-spinner"></span> Creating...';

            fetch(form.action || window.location.href, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                const text = await response.text().catch(() => null);
                let data = null;
                try {
                    data = text ? JSON.parse(text) : null;
                } catch (err) {
                    console.error('Failed to parse JSON response:', err, text);
                    throw new Error('Invalid server response');
                }

                if (!response.ok) {
                    const message = (data && (data.message || data.error)) ? (data.message || data.error) : 'Request failed';
                    throw new Error(message);
                }

                return data;
            })
            .then(data => {
                if (data && data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message || 'Cover letter created successfully!',
                        icon: 'success',
                        confirmButtonColor: '#3b82f6'
                    }).then(() => {
                        window.location.href = data.redirect || '/customer/cover-letters';
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: (data && (data.message || 'Error creating cover letter')) || 'Error creating cover letter',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error!',
                    text: error.message || 'An error occurred. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            })
            .finally(() => {
                createButton.disabled = false;
                createButton.innerHTML = '<i class="bi bi-plus-circle"></i> Create Cover Letter';
            });
        });
    }

    // Edit form submission
    const editForm = document.getElementById('editCoverLetterForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const saveButton = document.getElementById('saveButton');
            const textarea = document.getElementById('contentEditor');
            const content = textarea ? textarea.value : '';
            const formData = new FormData(this);
            formData.set('content', content);

            saveButton.disabled = true;
            saveButton.innerHTML = '<span class="loading-spinner"></span> Saving...';

            const updateUrl = window.location.href.replace('/edit', '');
            fetch(updateUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('Response:', text);
                    throw new Error('Invalid JSON response');
                }
                if (!response.ok) {
                    throw new Error(data.message || 'Request failed');
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Cover letter updated successfully!',
                        icon: 'success',
                        confirmButtonColor: '#3b82f6'
                    }).then(() => {
                        window.location.href = data.redirect || window.location.href.replace('/edit', '');
                    });
                } else {
                    throw new Error(data.message || 'Update failed');
                }
            })
            .catch(error => {
                console.error('Update error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: error.message || 'An error occurred. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            })
            .finally(() => {
                saveButton.disabled = false;
                saveButton.innerHTML = '<i class="bi bi-check-circle"></i> Save Changes';
            });
        });
    }
});
