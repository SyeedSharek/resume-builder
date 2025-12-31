<!DOCTYPE html>
<html>
<head>
    <title>{{ ($resume->first_name ?? '') . ' ' . ($resume->last_name ?? '') }} - Resume Preview | talent-Hub</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-panel { background: #f8f9fa; border-right: 1px solid #dee2e6; min-height: 100vh; }
        .template-option {
            cursor: pointer;
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 10px;
            transition: box-shadow 0.3s, border-color 0.3s, background 0.3s;
            box-shadow: 0 2px 8px rgba(13,110,253,0.05);
            position: relative;
            background: #fff;
            display: inline-block;

        }
        .template-option:hover {
            border-color: #0d6efd;
            background: #e7f3ff;
            box-shadow: 0 4px 16px rgba(13,110,253,0.12);
        }
        .template-option.active {
            border-color: #198754;
            background: linear-gradient(90deg, #e7f3ff 60%, #d1f7e7 100%);
            box-shadow: 0 6px 24px rgba(25,135,84,0.18);
        }
        .template-option.active::after {
            content: '\2714';
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.2rem;
            color: #198754;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 4px rgba(25,135,84,0.12);
            padding: 2px 6px;
            z-index: 2;
            animation: popIn 0.3s;
        }
        @keyframes popIn {
            0% { transform: scale(0.5); opacity: 0; }
            80% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        .preview-wrapper { background: #e9ecef; min-height: calc(100vh - 60px); padding: 20px; display: flex; justify-content: center; align-items: flex-start; }
        .resume-paper { background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.1); border-radius: 8px; max-width: 800px; width: 100%; transition: transform 0.3s ease; }
        .preview-toolbar { background: white; border-bottom: 1px solid #dee2e6; }
        .sidebar-content { position: sticky; top: 0; }
        .stats-grid .stat-item { display: flex; justify-content: between; align-items: center; }
        .score-circle { width: 120px; height: 120px; border: 8px solid #28a745; border-radius: 50%; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto; }
        .desktop-view .resume-paper { max-width: 800px; }
        .tablet-view .resume-paper { max-width: 600px; }
        .mobile-view .resume-paper { max-width: 400px; }
        @media print { .sidebar-panel, .navbar, .preview-toolbar { display: none !important; } .main-content { width: 100% !important; } .preview-wrapper { padding: 0; background: white; } }
    </style>
</head>
<body class="bg-light">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <div class="navbar-brand">
                <i class="fas fa-file-alt me-2"></i>Resume Preview
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="zoom-controls me-3">
                    <button class="btn btn-outline-light btn-sm" onclick="zoomOut()">
                        <i class="fas fa-search-minus"></i>
                    </button>
                    <span class="text-light mx-2" id="zoom-level">100%</span>
                    <button class="btn btn-outline-light btn-sm" onclick="zoomIn()">
                        <i class="fas fa-search-plus"></i>
                    </button>
                </div>
                <button class="btn btn-outline-light btn-sm" onclick="toggleFullscreen()">
                    <i class="fas fa-expand"></i>
                </button>
                <a href="{{ route('customer.resumes.edit', $resume->id) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-lg-3 sidebar-panel" id="sidebar">
                <div class="sidebar-content p-4">
                    <!-- Template Selector -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-palette me-2"></i>Templates</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-2">
                                @foreach($templates as $template)
                                <div class="col-4 p-2">
                                    <a href="{{ route('customer.resumes.preview', ['id' => $resume->id, 'templateId' => $template->id]) }}"
                                     class="template-option {{ $currentTemplateId == $template->id ? 'active' : '' }}"
                                     data-template-id="{{ $template->id }}">
                                        <div class="template-preview">
                                            <img src="https://placehold.co/150x200/f8f9fa/6c757d?text={{ $template->name }}"
                                                 class="img-fluid rounded" alt="Template {{ $template->name }}">
                                        </div>
                                        <p class="text-center mt-2 small mb-0">{{ $template->name ?? 'Template ' . $template->id }}</p>
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="fas fa-tools me-2"></i>Actions</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary btn-sm" onclick="downloadPDF()">
                                    <i class="fas fa-file-pdf me-2"></i>Download PDF
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i>Print Resume
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="shareResume()">
                                    <i class="fas fa-share-alt me-2"></i>Share Resume
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="analyzeResume()">
                                    <i class="fas fa-chart-line me-2"></i>ATS Analysis
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Resume Stats -->
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Resume Stats</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="stats-grid">
                                <div class="stat-item mb-2">
                                    <small class="text-muted">Completion</small>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: 85%"></div>
                                    </div>
                                    <small class="text-success">85%</small>
                                </div>
                                <div class="stat-item mb-2">
                                    <small class="text-muted">Sections: <strong>6</strong></small>
                                </div>
                                <div class="stat-item mb-2">
                                    <small class="text-muted">Word Count: <strong>350</strong></small>
                                </div>
                                <div class="stat-item">
                                    <small class="text-muted">Last Updated: <strong>{{ $resume->updated_at->diffForHumans() }}</strong></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 main-content">
                <div class="preview-container">
                    <div class="preview-toolbar">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-white border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <button class="btn btn-outline-secondary btn-sm" onclick="toggleSidebar()">
                                    <i class="fas fa-bars"></i>
                                </button>
                                <div class="view-modes">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-outline-primary btn-sm active" onclick="setViewMode('desktop')">
                                            <i class="fas fa-desktop"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm" onclick="setViewMode('tablet')">
                                            <i class="fas fa-tablet-alt"></i>
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm" onclick="setViewMode('mobile')">
                                            <i class="fas fa-mobile-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-success">Live Preview</span>
                                <button class="btn btn-outline-secondary btn-sm" onclick="refreshPreview()">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="preview-wrapper desktop-view" id="preview-wrapper">
                        <div class="resume-paper" id="resume-preview">
                            @include('frontend.customer.resume.templates.' . $currentTemplateId)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Share Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-share-alt me-2"></i>Share Resume</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Public Share URL</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="shareUrl" value="{{ route('resume.share', $resume->share_token) }}" readonly>
                            <button class="btn btn-outline-secondary" onclick="copyToClipboard()">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" onclick="shareViaEmail()">
                            <i class="fas fa-envelope me-1"></i>Email
                        </button>
                        <button class="btn btn-info" onclick="shareViaLinkedIn()">
                            <i class="fab fa-linkedin me-1"></i>LinkedIn
                        </button>
                        <button class="btn btn-success" onclick="shareViaWhatsApp()">
                            <i class="fab fa-whatsapp me-1"></i>WhatsApp
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ATS Analysis Modal -->
    <div class="modal fade" id="atsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-chart-line me-2"></i>ATS Analysis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Analyzing...</span>
                        </div>
                        <p class="mt-2">Analyzing your resume for ATS compatibility...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    let currentZoom = 100;
    let isFullscreen = false;

    // Template switching
    document.querySelectorAll('.template-option').forEach(option => {
        option.addEventListener('click', function() {
            const templateId = this.dataset.templateId;

            // Update active state
            document.querySelectorAll('.template-option').forEach(opt => {
                opt.classList.remove('active');
            });
            this.classList.add('active');

            // Load new template content dynamically
            const previewContainer = document.getElementById('resume-preview');
            previewContainer.innerHTML = '<div class="text-center p-4"><div class="spinner-border" role="status"></div><p class="mt-2">Loading template...</p></div>';

            // Update URL without page reload
            window.history.pushState({}, '', `{{ route('customer.resumes.preview', ['id' => $resume->id, 'templateId' => '']) }}${templateId}`);
            const URL = `{{ route('customer.resumes.template', ['id' => $resume->id, 'templateId' => 'TEMPLATE_ID']) }}`.replace('TEMPLATE_ID', templateId);
            // Fetch only template content
            fetch(URL, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Template not found');
                return response.text();
            })
            .then(html => {
                previewContainer.innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading template:', error);
                previewContainer.innerHTML = '<div class="text-center p-4 text-danger"><i class="fas fa-exclamation-triangle"></i><p class="mt-2">Failed to load template</p></div>';
                showToast('Failed to load template', 'danger');
            });
        });
    });

    // Zoom functions
    function zoomIn() {
        if (currentZoom < 200) {
            currentZoom += 25;
            updateZoom();
        }
    }

    function zoomOut() {
        if (currentZoom > 50) {
            currentZoom -= 25;
            updateZoom();
        }
    }

    function updateZoom() {
        const preview = document.getElementById('resume-preview');
        preview.style.transform = `scale(${currentZoom / 100})`;
        preview.style.transformOrigin = 'top center';
        document.getElementById('zoom-level').textContent = currentZoom + '%';
    }

    // Fullscreen toggle
    function toggleFullscreen() {
        const sidebar = document.getElementById('sidebar');
        const navbar = document.querySelector('.navbar');

        if (!isFullscreen) {
            sidebar.style.display = 'none';
            navbar.style.display = 'none';
            document.body.style.overflow = 'hidden';
            isFullscreen = true;
        } else {
            sidebar.style.display = 'block';
            navbar.style.display = 'block';
            document.body.style.overflow = 'auto';
            isFullscreen = false;
        }
    }

    // Sidebar toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('d-none');
    }

    // View mode switching
    function setViewMode(mode) {
        const wrapper = document.getElementById('preview-wrapper');
        const buttons = document.querySelectorAll('.view-modes .btn');

        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        wrapper.className = 'preview-wrapper ' + mode + '-view';
    }

    // Download PDF
    function downloadPDF() {
        window.open(`{{ route('customer.resumes.download', ['id' => $resume->id, 'format' => 'pdf']) }}`, '_blank');
    }

    // Share functions
    function shareResume() {
        const modal = new bootstrap.Modal(document.getElementById('shareModal'));
        modal.show();
    }

    function copyToClipboard() {
        const shareUrl = document.getElementById('shareUrl');
        shareUrl.select();
        document.execCommand('copy');
        showToast('URL copied to clipboard!', 'success');
    }

    function shareViaEmail() {
        const subject = encodeURIComponent('Check out my resume');
        const body = encodeURIComponent(`Hi,\n\nI'd like to share my resume with you: {{ route('resume.share', $resume->share_token) }}\n\nBest regards,\n{{ $resume->first_name }} {{ $resume->last_name }}`);
        window.open(`mailto:?subject=${subject}&body=${body}`);
    }

    function shareViaLinkedIn() {
        const url = encodeURIComponent('{{ route('resume.share', $resume->share_token) }}');
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`);
    }

    function shareViaWhatsApp() {
        const text = encodeURIComponent(`Check out my resume: {{ route('resume.share', $resume->share_token) }}`);
        window.open(`https://wa.me/?text=${text}`);
    }

    // ATS Analysis
    function analyzeResume() {
        const modal = new bootstrap.Modal(document.getElementById('atsModal'));
        modal.show();

        // Simulate analysis
        setTimeout(() => {
            const modalBody = document.querySelector('#atsModal .modal-body');
            modalBody.innerHTML = `
                <div class="ats-results">
                    <div class="text-center mb-4">
                        <div class="score-circle">
                            <h2 class="text-success">85/100</h2>
                            <p class="text-muted">ATS Score</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-success">✓ Strengths</h6>
                            <ul class="list-unstyled">
                                <li>• Clear section headers</li>
                                <li>• Standard formatting</li>
                                <li>• Relevant keywords</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-warning">⚠ Improvements</h6>
                            <ul class="list-unstyled">
                                <li>• Add more industry keywords</li>
                                <li>• Include skills section</li>
                                <li>• Optimize job descriptions</li>
                            </ul>
                        </div>
                    </div>
                </div>
            `;
        }, 2000);
    }

    function refreshPreview() {
        location.reload();
    }

    // Toast notification
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `position-fixed top-0 end-0 p-3`;
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="toast align-items-center text-white bg-${type} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;

        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast.querySelector('.toast'));
        bsToast.show();

        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch(e.key) {
                case 'p':
                    e.preventDefault();
                    window.print();
                    break;
                case '=':
                case '+':
                    e.preventDefault();
                    zoomIn();
                    break;
                case '-':
                    e.preventDefault();
                    zoomOut();
                    break;
            }
        }
        if (e.key === 'F11') {
            e.preventDefault();
            toggleFullscreen();
        }
    });
    </script>
</body>
</html>
