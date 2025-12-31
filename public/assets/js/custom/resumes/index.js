/*
===========================================
RESUME INDEX PAGE SCRIPTS
===========================================
*/

document.addEventListener('DOMContentLoaded', function() {
    // Load saved view preference
    const savedView = localStorage.getItem('resumeViewPreference');
    if (savedView) {
        changeView(savedView);
    }

    // Initialize bulk selection
    initializeBulkSelection();

    // Attach delete listeners
    attachDeleteListeners();

    // Handle create resume form submission
    handleCreateResumeForm();
});


/* ===========================================
   1. VIEW MANAGEMENT
   =========================================== */

function changeView(viewType) {
    const container = document.querySelector('.resumes-container .row'); // Adjusted selector
    const viewButtons = document.querySelectorAll('.view-btn');

    if (!container) return;

    // Update active button
    viewButtons.forEach(btn => btn.classList.remove('active'));
    const currentButton = document.querySelector(`[data-view="${viewType}"]`);
    if (currentButton) {
        currentButton.classList.add('active');
    }


    // Add/remove classes for grid/list view
    if (viewType === 'list') {
        container.classList.add('list-view');
        container.querySelectorAll('.col-md-6.col-lg-4').forEach(col => {
            col.classList.remove('col-md-6', 'col-lg-4');
            col.classList.add('col-12');
        });
    } else { // Grid view
        container.classList.remove('list-view');
        container.querySelectorAll('.col-12').forEach(col => {
            col.classList.remove('col-12');
            col.classList.add('col-md-6', 'col-lg-4');
        });
    }


    // Store preference
    localStorage.setItem('resumeViewPreference', viewType);
}


/* ===========================================
   2. FILTER & ACTION FUNCTIONS
   =========================================== */

function clearFilters() {
    window.location.href = RESUMES_INDEX_ROUTE;
}

function refreshPage() {
    window.location.reload();
}

function exportResumes() {
    showToast('Export functionality is not yet implemented.', 'info');
}


/* ===========================================
   3. RESUME ACTIONS (DELETE)
   =========================================== */

function attachDeleteListeners() {
    document.querySelectorAll('.delete-resume-btn').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();

            const resumeId = this.dataset.id;
            const deleteUrl = this.dataset.route;
            const resumeCard = this.closest('.col-md-6, .col-lg-4, .col-12'); // Works for grid and list

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            showToast(data.message || 'Resume deleted successfully!', 'success');
                            // Animate out and remove the card from the DOM
                            if (resumeCard) {
                                resumeCard.style.transition = 'opacity 0.5s, transform 0.5s';
                                resumeCard.style.opacity = '0';
                                resumeCard.style.transform = 'scale(0.9)';
                                setTimeout(() => {
                                    resumeCard.remove();
                                }, 500);
                            }
                        } else {
                            Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'An error occurred while deleting the resume.', 'error');
                    });
                }
            });
        });
    });
}


/* ===========================================
   4. OTHER ACTIONS (Placeholders)
   =========================================== */

function previewResume(resumeId) {
    window.open(RESUME_PREVIEW_ROUTE + '/' + resumeId, '_blank');
}

function downloadResume(resumeId) {
    window.open(RESUME_DOWNLOAD_ROUTE + '/' + resumeId, '_blank');
}


/* ===========================================
   5. BULK ACTIONS (Placeholders)
   =========================================== */

function initializeBulkSelection() {
    // Placeholder for bulk selection logic
}

function bulkActions() {
    showToast('Bulk actions are not yet implemented.', 'info');
}


/* ===========================================
   6. CREATE RESUME FORM HANDLER
   =========================================== */

function handleCreateResumeForm() {
    const form = document.getElementById('createResumeForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Creating...';
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server response:', text);
                    throw new Error(`Server error: ${response.status}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.redirect) {
                showToast(data.message, 'success');
                window.location.href = data.redirect;
            } else {
                throw new Error(data.message || 'Something went wrong');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast(error.message || 'Failed to create resume', 'error');
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
}

/* ===========================================
   7. UTILITY FUNCTIONS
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

// Auto-submit search form on input change
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');
    if (!searchForm) return;

    const searchInput = searchForm.querySelector('input[name="search"]');
    const statusSelect = searchForm.querySelector('select[name="status"]');
    const sortSelect = searchForm.querySelector('select[name="sort"]');

    let searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchForm.submit();
            }, 500);
        });
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', () => searchForm.submit());
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', () => searchForm.submit());
    }
});