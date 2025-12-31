@extends('frontend.layout.app')

@section('title', 'Create New Cover Letter')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/custom/cover-letters/common.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom/cover-letters/index.css') }}">
@endpush

@section('content')
<!-- Breadcrumb -->
<section class="breadcrumb-custom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('customer.cover-letters.index') }}">Cover Letters</a></li>
                <li class="breadcrumb-item active">Create New</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Create Header -->
<section class="create-header">
    <div class="container">
        <div class="header-content text-center">
            <h1 class="display-5 fw-bold mb-3">Create New Cover Letter</h1>
            <p class="lead mb-0">Write a compelling cover letter for your job applications</p>
        </div>
    </div>
</section>

<!-- Create Content -->
<section class="create-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-section">
                    <form id="createCoverLetterForm" action="{{ route('customer.cover-letters.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" required
                                           placeholder="e.g., Software Developer Cover Letter">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="draft" selected>Draft</option>
                                        <option value="sent">Sent</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control" required
                                           placeholder="e.g., Google Inc.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Position <span class="text-danger">*</span></label>
                                    <input type="text" name="position" class="form-control" required
                                           placeholder="e.g., Senior Software Developer">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Content <span class="text-danger">*</span></label>
                                <div class="ai-tools">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="showAIAssistant()">
                                        <i class="bi bi-magic"></i> AI Assistant
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showPreview()">
                                        <i class="bi bi-eye"></i> Preview
                                    </button>
                                </div>
                            </div>
                            <x-forms.tinymce-editor
                                name="content"
                                id="contentEditor"
                                placeholder="Write your cover letter content here..."
                                required />
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="form-text">Write a compelling cover letter that highlights your qualifications and interest in the position.</div>
                                <div class="content-stats">
                                    <small class="text-muted">
                                        <span id="wordCount">0</span> words |
                                        <span id="charCount">0</span> characters
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('customer.cover-letters.index') }}" class="btn-cancel">
                                <i class="bi bi-x-circle"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn-create" id="createButton">
                                <i class="bi bi-plus-circle"></i>
                                Create Cover Letter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<!-- AI Assistant Modal -->
<div class="modal fade" id="aiAssistantModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-magic me-2"></i>AI Cover Letter Assistant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Content Type</label>
                            <select id="aiContentType" class="form-select">
                                <option value="full_letter">Full Cover Letter</option>
                                <option value="introduction">Introduction Paragraph</option>
                                <option value="body">Body Paragraph</option>
                                <option value="conclusion">Conclusion Paragraph</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tone</label>
                            <select id="aiTone" class="form-select">
                                <option value="professional">Professional</option>
                                <option value="enthusiastic">Enthusiastic</option>
                                <option value="confident">Confident</option>
                                <option value="friendly">Friendly</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Job Title</label>
                            <input type="text" id="aiJobTitle" class="form-control" placeholder="e.g., Software Developer">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" id="aiCompanyName" class="form-control" placeholder="e.g., Google Inc.">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" id="aiApplicantName" class="form-control" value="{{ auth()->user()->name }}" placeholder="Your full name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div id="aiPreview" style="display: none;">
                            <h6>Generated Content:</h6>
                            <div class="border rounded p-3 mb-3" style="max-height: 200px; overflow-y: auto;">
                                <div id="aiGeneratedContent"></div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Word count: <span id="aiWordCount">0</span></small>
                            </div>
                            <div>
                                <h6>Suggestions:</h6>
                                <ul id="aiSuggestions" class="list-unstyled"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="generateAIContent()">
                    <i class="bi bi-magic"></i> Generate Content
                </button>
                <button type="button" class="btn btn-success" id="useAIContent" onclick="useGeneratedContent()" style="display: none;">
                    <i class="bi bi-check"></i> Use This Content
                </button>
            </div>
        </div>
    </div>
</div>

<x-head.tinymce-config
    selector="#contentEditor"
    :height="350"
    on-keyup="updateContentStats()" />

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/custom/cover-letters/index.js') }}"></script>
@endpush
