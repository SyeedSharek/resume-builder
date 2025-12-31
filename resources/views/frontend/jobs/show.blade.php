@extends('frontend.layout.app')

@section('title', $job->title . ' - ' . $job->company->name)

@push('styles')
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
            --border-radius: 8px;
        }

        .job-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
        }

        .job-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .job-header-content {
            position: relative;
            z-index: 2;
        }

        .company-logo-large {
            width: 80px;
            height: 80px;
            border-radius: var(--border-radius);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .job-title-large {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .job-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 1rem;
        }

        .job-meta-large {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        .meta-item i {
            font-size: 1.25rem;
            opacity: 0.8;
        }

        .job-actions-large {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-apply {
            background: white;
            color: var(--primary-color);
            border: 2px solid white;
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-apply:hover {
            background: transparent;
            color: white;
            transform: translateY(-2px);
        }

        .btn-save {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 1rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
        }

        .btn-save:hover,
        .btn-save.saved {
            background: var(--warning-color);
            border-color: var(--warning-color);
            color: white;
        }

        .btn-share {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 1rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
        }

        .btn-share:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .job-content {
            padding: 3rem 0;
        }

        .content-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: var(--primary-color);
        }

        .job-description {
            line-height: 1.7;
            color: var(--text-primary);
        }

        .job-description h1,
        .job-description h2,
        .job-description h3,
        .job-description h4,
        .job-description h5,
        .job-description h6 {
            color: var(--text-primary);
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .job-description ul,
        .job-description ol {
            margin-bottom: 1.5rem;
            padding-left: 2rem;
        }

        .job-description li {
            margin-bottom: 0.5rem;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 0.75rem;
        }

        .skill-tag {
            background: var(--light-bg);
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            text-align: center;
            font-weight: 500;
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .skill-tag:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .skill-tag.required {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: var(--light-bg);
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .company-info {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            position: sticky;
            top: 2rem;
        }

        .company-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .company-logo-sidebar {
            width: 100px;
            height: 100px;
            border-radius: var(--border-radius);
            background: var(--light-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--primary-color);
            font-size: 2rem;
            margin: 0 auto 1rem;
        }

        .company-name-large {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .company-industry {
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .company-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-box {
            text-align: center;
            padding: 1rem;
            background: var(--light-bg);
            border-radius: var(--border-radius);
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .company-description {
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .company-links {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .company-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 0.75rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .company-link:hover {
            background: var(--light-bg);
            color: var(--primary-color);
        }

        .similar-jobs {
            margin-top: 3rem;
        }

        .similar-jobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .similar-job-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            transition: var(--transition);
        }

        .similar-job-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-color);
        }

        .similar-job-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .similar-job-title a {
            color: inherit;
            text-decoration: none;
        }

        .similar-job-title a:hover {
            color: var(--primary-color);
        }

        .similar-job-company {
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }

        .similar-job-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .application-status {
            background: var(--light-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .status-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }

        .status-applied .status-icon {
            background: var(--primary-color);
            color: white;
        }

        .status-interview .status-icon {
            background: var(--success-color);
            color: white;
        }

        .status-rejected .status-icon {
            background: var(--danger-color);
            color: white;
        }

        .status-offered .status-icon {
            background: #8b5cf6;
            color: white;
        }

        .status-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .status-description {
            color: var(--text-secondary);
        }

        .breadcrumb-custom {
            background: var(--light-bg);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .breadcrumb-custom .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-custom .breadcrumb-item a {
            color: var(--text-secondary);
            text-decoration: none;
        }

        .breadcrumb-custom .breadcrumb-item a:hover {
            color: var(--primary-color);
        }

        .breadcrumb-custom .breadcrumb-item.active {
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .job-header {
                padding: 2rem 0;
            }

            .job-title-large {
                font-size: 2rem;
            }

            .job-meta-large {
                flex-direction: column;
                gap: 1rem;
            }

            .job-actions-large {
                flex-direction: column;
            }

            .btn-apply {
                justify-content: center;
            }

            .content-section {
                padding: 1.5rem;
            }

            .company-info {
                position: static;
                margin-top: 2rem;
            }

            .skills-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .similar-jobs-grid {
                grid-template-columns: 1fr;
            }
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .loading-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .loading-spinner-large {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .resume-options {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            background: var(--light-bg);
        }

        .modal-lg {
            max-width: 800px;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .is-invalid {
            border-color: var(--danger-color);
        }

        .invalid-feedback {
            display: block;
            color: var(--danger-color);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            font-weight: 500;
            cursor: pointer;
        }

        #resumeSelectContainer,
        #resumeUploadContainer,
        #coverLetterSelectContainer,
        #coverLetterTextContainer {
            transition: var(--transition);
            margin-left: 1.5rem;
        }
    </style>
@endpush

@section('content')
    <!-- Breadcrumb -->
    <section class="breadcrumb-custom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.jobs.index') }}">Jobs</a></li>
                    <li class="breadcrumb-item"><a
                            href="{{ route('customer.jobs.index', ['category' => $job->jobCategory->id]) }}">{{ $job->jobCategory->name }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $job->title }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Job Header -->
    <section class="job-header">
        <div class="container">
            <div class="job-header-content">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="company-logo-large">
                            @if ($job->company->logo)
                                <img src="{{ asset('storage/' . $job->company->logo) }}" alt="{{ $job->company->name }}"
                                    class="w-100 h-100 object-fit-cover rounded">
                            @else
                                {{ substr($job->company->name, 0, 2) }}
                            @endif
                        </div>

                        <h1 class="job-title-large">{{ $job->title }}</h1>
                        <div class="job-subtitle">{{ $job->company->name }}</div>

                        <div class="job-meta-large">
                            <div class="meta-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ $job->location }}</span>
                                @if ($job->is_remote)
                                    <span class="badge bg-success ms-1">Remote</span>
                                @endif
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-briefcase"></i>
                                <span>{{ ucfirst($job->employment_type) }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-clock"></i>
                                <span>{{ $job->published_at->diffForHumans() }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="bi bi-eye"></i>
                                <span>{{ number_format($job->views) }} views</span>
                            </div>
                        </div>

                        @if ($job->salary_min || $job->salary_max)
                            <div class="meta-item mb-3">
                                <i class="bi bi-currency-dollar"></i>
                                <span style="font-size: 1.25rem; font-weight: 600;">
                                    @if ($job->salary_min && $job->salary_max)
                                        ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}
                                    @elseif($job->salary_min)
                                        From ${{ number_format($job->salary_min) }}
                                    @else
                                        Up to ${{ number_format($job->salary_max) }}
                                    @endif
                                    @if ($job->salary_type)
                                        / {{ $job->salary_type }}
                                    @endif
                                    @if ($job->salary_negotiable)
                                        <small>(Negotiable)</small>
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <!-- Application Status -->
                        @if ($application)
                            <div class="application-status status-{{ $application->status }}">
                                <div class="status-icon">
                                    @switch($application->status)
                                        @case('applied')
                                            <i class="bi bi-check-circle"></i>
                                        @break

                                        @case('interviewed')
                                            <i class="bi bi-person-video2"></i>
                                        @break

                                        @case('rejected')
                                            <i class="bi bi-x-circle"></i>
                                        @break

                                        @case('offer')
                                            <i class="bi bi-trophy"></i>
                                        @break
                                    @endswitch
                                </div>
                                <div class="status-title">
                                    @switch($application->status)
                                        @case('applied')
                                            Application Submitted
                                        @break

                                        @case('interviewed')
                                            Interview Scheduled
                                        @break

                                        @case('rejected')
                                            Application Rejected
                                        @break

                                        @case('offer')
                                            Job Offer Received
                                        @break
                                    @endswitch
                                </div>
                                <div class="status-description">
                                    Applied on {{ $application->created_at->format('M d, Y') }}
                                </div>
                            </div>
                        @else
                            <div class="job-actions-large">
                                <button type="button" class="btn btn-apply" data-bs-toggle="modal"
                                    data-bs-target="#applyModal">
                                    <i class="bi bi-send"></i>
                                    Apply Now
                                </button>
                                <button type="button" class="btn btn-save {{ $isSaved ? 'saved' : '' }}" id="saveBtn"
                                    data-job-id="{{ $job->id }}">
                                    <i class="bi bi-bookmark{{ $isSaved ? '-fill' : '' }}"></i>
                                </button>
                                <button type="button" class="btn btn-share" id="shareBtn"
                                    data-job-id="{{ $job->id }}">
                                    <i class="bi bi-share"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Content -->
    <section class="job-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Job Description -->
                    <div class="content-section">
                        <h2 class="section-title">
                            <i class="bi bi-file-text"></i>
                            Job Description
                        </h2>
                        <div class="job-description">
                            {!! nl2br(e($job->description)) !!}
                        </div>
                    </div>

                    <!-- Requirements -->
                    @if ($job->requirements)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-list-check"></i>
                                Requirements
                            </h2>
                            <div class="job-description">
                                {!! nl2br(e($job->requirements)) !!}
                            </div>
                        </div>
                    @endif

                    <!-- Responsibilities -->
                    @if ($job->responsibilities)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-person-workspace"></i>
                                Responsibilities
                            </h2>
                            <div class="job-description">
                                {!! nl2br(e($job->responsibilities)) !!}
                            </div>
                        </div>
                    @endif

                    <!-- Required Skills -->
                    @if ($job->required_skills)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-gear"></i>
                                Required Skills
                            </h2>
                            <div class="skills-grid">
                                @foreach ($job->required_skills as $skill)
                                    <div class="skill-tag required">{{ $skill }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Preferred Skills -->
                    @if ($job->preferred_skills)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-plus-circle"></i>
                                Preferred Skills
                            </h2>
                            <div class="skills-grid">
                                @foreach ($job->preferred_skills as $skill)
                                    <div class="skill-tag">{{ $skill }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Benefits -->
                    @if ($job->benefits)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-gift"></i>
                                Benefits & Perks
                            </h2>
                            <div class="benefits-grid">
                                @foreach ($job->benefits as $benefit)
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="bi bi-check"></i>
                                        </div>
                                        <span>{{ $benefit }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Application Instructions -->
                    @if ($job->application_instructions)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-info-circle"></i>
                                Application Instructions
                            </h2>
                            <div class="job-description">
                                {!! nl2br(e($job->application_instructions)) !!}
                            </div>
                        </div>
                    @endif

                    <!-- Company Jobs -->
                    @if ($companyJobs->count() > 0)
                        <div class="content-section">
                            <h2 class="section-title">
                                <i class="bi bi-building"></i>
                                More Jobs from {{ $job->company->name }}
                            </h2>
                            <div class="similar-jobs-grid">
                                @foreach ($companyJobs as $companyJob)
                                    <div class="similar-job-card">
                                        <h3 class="similar-job-title">
                                            <a
                                                href="{{ route('customer.jobs.show', $companyJob->id) }}">{{ $companyJob->title }}</a>
                                        </h3>
                                        <div class="similar-job-company">{{ $companyJob->jobCategory->name }}</div>
                                        <div class="similar-job-meta">
                                            <span>{{ $companyJob->location }}</span>
                                            <span>{{ $companyJob->published_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>



                <div class="col-lg-4">
                    <!-- Company Info -->
                    <div class="company-info card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <div class="company-header text-center mb-4">
                                <div class="company-logo-sidebar mx-auto mb-3">
                                    @if ($job->company->logo)
                                        <img src="{{ asset('storage/' . $job->company->logo) }}"
                                            alt="{{ $job->company->name }}" class="w-100 h-100 object-fit-cover rounded">
                                    @else
                                        <div
                                            class="logo-placeholder bg-primary text-white rounded d-flex align-items-center justify-content-center fs-4 fw-bold">
                                            {{ substr($job->company->name, 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <h3 class="company-name-large fw-bold text-dark mb-2">{{ $job->company->name }}</h3>
                                @if ($job->company->industry)
                                    <div class="company-industry badge bg-light text-dark fs-6">
                                        {{ $job->company->industry }}</div>
                                @endif
                            </div>

                            <div class="company-stats d-flex justify-content-around text-center mb-4 p-3 bg-light rounded">
                                <div class="stat-box">
                                    <span
                                        class="stat-number fw-bold text-primary d-block fs-5">{{ $job->company->job_count }}</span>
                                    <span class="stat-label text-muted small">Open Jobs</span>
                                </div>
                                <div class="stat-box">
                                    <span
                                        class="stat-number fw-bold text-primary d-block fs-5">{{ $job->company->company_size_range ?? 'N/A' }}</span>
                                    <span class="stat-label text-muted small">Employees</span>
                                </div>
                            </div>

                            @if ($job->company->description)
                                <div class="company-description mb-4">
                                    <p class="text-muted lh-base mb-0" style="font-size: 0.9rem;">
                                        {{ Str::limit($job->company->description, 200) }}
                                    </p>
                                </div>
                            @endif

                            <div class="company-links">
                                @if ($job->company->website)
                                    <a href="{{ $job->company->website }}" target="_blank"
                                        class="company-link d-flex align-items-center text-decoration-none text-primary mb-3 p-2 rounded hover-bg">
                                        <i class="bi bi-globe me-3 fs-5"></i>
                                        <span class="fw-medium">Visit Website</span>
                                    </a>
                                @endif
                                @if ($job->company->city)
                                    <div class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded">
                                        <i class="bi bi-geo-alt me-3 fs-5"></i>
                                        <span
                                            class="fw-medium">{{ $job->company->city }}{{ $job->company->country ? ', ' . $job->company->country : '' }}</span>
                                    </div>
                                @endif
                                @if ($job->company->founded_year)
                                    <div class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded">
                                        <i class="bi bi-calendar me-3 fs-5"></i>
                                        <span class="fw-medium">Founded in {{ $job->company->founded_year }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Job Details -->
                    <div class="content-section card shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="section-title fw-bold text-dark mb-4 d-flex align-items-center">
                                <i class="bi bi-info-circle text-primary me-2"></i>
                                Job Details
                            </h3>
                            <div class="company-links">
                                <div class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded hover-bg">
                                    <i class="bi bi-briefcase me-3 fs-5"></i>
                                    <span class="fw-medium">{{ ucfirst($job->employment_type) }}</span>
                                </div>
                                <div class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded hover-bg">
                                    <i class="bi bi-laptop me-3 fs-5"></i>
                                    <span class="fw-medium">{{ ucfirst($job->work_type) }}</span>
                                </div>
                                <div class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded hover-bg">
                                    <i class="bi bi-bar-chart me-3 fs-5"></i>
                                    <span class="fw-medium">{{ ucfirst($job->experience_level) }} Level</span>
                                </div>
                                @if ($job->min_experience_years)
                                    <div
                                        class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded hover-bg">
                                        <i class="bi bi-clock-history me-3 fs-5"></i>
                                        <span
                                            class="fw-medium">{{ $job->min_experience_years }}{{ $job->max_experience_years ? '-' . $job->max_experience_years : '+' }}
                                            years experience</span>
                                    </div>
                                @endif
                                @if ($job->positions_available > 1)
                                    <div
                                        class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded hover-bg">
                                        <i class="bi bi-people me-3 fs-5"></i>
                                        <span class="fw-medium">{{ $job->positions_available }} positions available</span>
                                    </div>
                                @endif
                                @if ($job->deadline)
                                    <div
                                        class="company-link d-flex align-items-center text-muted mb-3 p-2 rounded hover-bg bg-warning bg-opacity-10">
                                        <i class="bi bi-calendar-event me-3 fs-5 text-warning"></i>
                                        <span class="fw-medium text-dark">Apply by
                                            {{ $job->deadline->format('M d, Y') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Similar Jobs -->
            @if ($similarJobs->count() > 0)
                <div class="similar-jobs">
                    <h2 class="section-title">
                        <i class="bi bi-search"></i>
                        Similar Jobs
                    </h2>
                    <div class="similar-jobs-grid">
                        @foreach ($similarJobs as $similarJob)
                            <div class="similar-job-card">
                                <h3 class="similar-job-title">
                                    <a
                                        href="{{ route('customer.jobs.show', $similarJob->id) }}">{{ $similarJob->title }}</a>
                                </h3>
                                <div class="similar-job-company">{{ $similarJob->company->name }} •
                                    {{ $similarJob->jobCategory->name }}</div>
                                <div class="similar-job-meta">
                                    <span>{{ $similarJob->location }}</span>
                                    <span>{{ $similarJob->published_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Job Application Modal -->
    <div class="modal fade" id="applyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Apply for {{ $job->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="jobApplicationForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="job_id" value="{{ $job->id }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control"
                                        value="{{ auth()->user()->name ?? '' }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ auth()->user()->email ?? '' }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Resume Selection -->
                        <div class="mb-3">
                            <label class="form-label">Resume <span class="text-danger">*</span></label>
                            <div class="resume-options">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="resume_option"
                                            id="existingResume" value="existing">
                                        <label class="form-check-label" for="existingResume">
                                            Choose from existing resumes
                                        </label>
                                    </div>
                                    <div id="resumeSelectContainer" class="mt-2" style="display: none;">
                                        <select name="resume_id" class="form-select" id="resumeSelect">
                                            <option value="">Loading resumes...</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="resume_option"
                                            id="uploadResume" value="upload">
                                        <label class="form-check-label" for="uploadResume">
                                            Upload new resume
                                        </label>
                                    </div>
                                    <div id="resumeUploadContainer" class="mt-2" style="display: none;">
                                        <input type="file" name="resume_file" class="form-control"
                                            accept=".pdf,.doc,.docx" id="resumeFile">
                                        <div class="form-text">Accepted formats: PDF, DOC, DOCX (Max: 5MB)</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cover Letter -->
                        <div class="mb-3">
                            <label class="form-label">Cover Letter</label>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="cover_letter_option"
                                        id="existingCoverLetter" value="existing">
                                    <label class="form-check-label" for="existingCoverLetter">
                                        Choose from existing cover letters
                                    </label>
                                </div>
                                <div id="coverLetterSelectContainer" class="mt-2" style="display: none;">
                                    <select name="cover_letter_id" class="form-select" id="coverLetterSelect">
                                        <option value="">Loading cover letters...</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="cover_letter_option"
                                        id="writeCoverLetter" value="write" checked>
                                    <label class="form-check-label" for="writeCoverLetter">
                                        Write new cover letter
                                    </label>
                                </div>
                                <div id="coverLetterTextContainer" class="mt-2">
                                    <textarea name="cover_letter_text" class="form-control" rows="5"
                                        placeholder="Write a brief cover letter explaining why you're interested in this position..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Questions -->
                        @if ($job->application_questions)
                            <div class="mb-3">
                                <h6>Additional Questions</h6>
                                @foreach ($job->application_questions as $index => $question)
                                    <div class="mb-3">
                                        <label class="form-label">{{ $question }}</label>
                                        <textarea name="additional_answers[{{ $index }}]" class="form-control" rows="3"></textarea>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Terms -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="terms_accepted" id="termsCheck"
                                required>
                            <label class="form-check-label" for="termsCheck">
                                I agree to the terms and conditions and privacy policy
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="submitApplication">
                            <i class="bi bi-send"></i>
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner-large"></div>
    </div>
@endsection

@push('scripts')
    <script>
        class JobDetailManager {
            constructor() {
                this.jobId = {{ $job->id }};
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.setupJobApplicationForm();
            }

            setupEventListeners() {
                // Apply button
                const applyBtn = document.getElementById('applyBtn');
                if (applyBtn) {
                    applyBtn.addEventListener('click', () => {
                        this.applyForJob();
                    });
                }

                // Save button
                const saveBtn = document.getElementById('saveBtn');
                if (saveBtn) {
                    saveBtn.addEventListener('click', () => {
                        this.toggleSaveJob();
                    });
                }

                // Share button
                const shareBtn = document.getElementById('shareBtn');
                if (shareBtn) {
                    shareBtn.addEventListener('click', () => {
                        this.shareJob();
                    });
                }
            }

            setupJobApplicationForm() {
                const form = document.getElementById('jobApplicationForm');
                if (form) {
                    form.addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.submitJobApplication(form);
                    });
                }

                this.setupResumeOptions();
                this.setupCoverLetterOptions();
                this.loadUserResumes();
                this.loadUserCoverLetters();
            }

            setupResumeOptions() {
                const existingResumeRadio = document.getElementById('existingResume');
                const uploadResumeRadio = document.getElementById('uploadResume');
                const resumeSelectContainer = document.getElementById('resumeSelectContainer');
                const resumeUploadContainer = document.getElementById('resumeUploadContainer');

                existingResumeRadio?.addEventListener('change', () => {
                    if (existingResumeRadio.checked) {
                        resumeSelectContainer.style.display = 'block';
                        resumeUploadContainer.style.display = 'none';
                    }
                });

                uploadResumeRadio?.addEventListener('change', () => {
                    if (uploadResumeRadio.checked) {
                        resumeSelectContainer.style.display = 'none';
                        resumeUploadContainer.style.display = 'block';
                    }
                });
            }

            setupCoverLetterOptions() {
                const existingCoverLetterRadio = document.getElementById('existingCoverLetter');
                const writeCoverLetterRadio = document.getElementById('writeCoverLetter');
                const coverLetterSelectContainer = document.getElementById('coverLetterSelectContainer');
                const coverLetterTextContainer = document.getElementById('coverLetterTextContainer');

                existingCoverLetterRadio?.addEventListener('change', () => {
                    if (existingCoverLetterRadio.checked) {
                        coverLetterSelectContainer.style.display = 'block';
                        coverLetterTextContainer.style.display = 'none';
                    }
                });

                writeCoverLetterRadio?.addEventListener('change', () => {
                    if (writeCoverLetterRadio.checked) {
                        coverLetterSelectContainer.style.display = 'none';
                        coverLetterTextContainer.style.display = 'block';
                    }
                });
            }

            loadUserResumes() {
                fetch('/customer/resumes/api')
                    .then(response => response.json())
                    .then(data => {
                        const resumeSelect = document.getElementById('resumeSelect');
                        const existingResumeRadio = document.getElementById('existingResume');

                        if (data.length > 0) {
                            resumeSelect.innerHTML = '<option value="">Select a resume</option>';
                            data.forEach(resume => {
                                resumeSelect.innerHTML +=
                                    `<option value="${resume.id}">${resume.title || 'Resume ' + resume.id}</option>`;
                            });
                            existingResumeRadio.disabled = false;
                            existingResumeRadio.checked = true;
                            document.getElementById('resumeSelectContainer').style.display = 'block';
                        } else {
                            resumeSelect.innerHTML = '<option value="">No resumes found</option>';
                            existingResumeRadio.disabled = true;
                            document.getElementById('uploadResume').checked = true;
                            document.getElementById('resumeUploadContainer').style.display = 'block';
                        }
                    })
                    .catch(() => {
                        document.getElementById('resumeSelect').innerHTML =
                            '<option value="">Error loading resumes</option>';
                        document.getElementById('existingResume').disabled = true;
                        document.getElementById('uploadResume').checked = true;
                        document.getElementById('resumeUploadContainer').style.display = 'block';
                    });
            }

            loadUserCoverLetters() {
                fetch('/customer/cover-letters/api')
                    .then(response => response.json())
                    .then(data => {
                        const coverLetterSelect = document.getElementById('coverLetterSelect');
                        const existingCoverLetterRadio = document.getElementById('existingCoverLetter');

                        if (data.length > 0) {
                            coverLetterSelect.innerHTML = '<option value="">Select a cover letter</option>';
                            data.forEach(coverLetter => {
                                coverLetterSelect.innerHTML +=
                                    `<option value="${coverLetter.id}">${coverLetter.title || 'Cover Letter ' + coverLetter.id}</option>`;
                            });
                            existingCoverLetterRadio.disabled = false;
                        } else {
                            coverLetterSelect.innerHTML = '<option value="">No cover letters found</option>';
                            existingCoverLetterRadio.disabled = true;
                        }
                    })
                    .catch(() => {
                        document.getElementById('coverLetterSelect').innerHTML =
                            '<option value="">Error loading cover letters</option>';
                        document.getElementById('existingCoverLetter').disabled = true;
                    });
            }

            submitJobApplication(form) {
                const formData = new FormData(form);
                const submitBtn = document.getElementById('submitApplication');

                this.clearValidationErrors(form); // Clear previous errors

                // Basic client-side validation for resume selection
                const resumeOption = document.querySelector('input[name="resume_option"]:checked')?.value;
                const resumeSelect = document.getElementById('resumeSelect');
                const resumeFile = document.getElementById('resumeFile');

                if (!resumeOption) {
                    this.showToast('Please select a resume option (existing or upload).', 'error');
                    return;
                }

                if (resumeOption === 'existing' && !resumeSelect.value) {
                    this.showToast('Please select an existing resume.', 'error');
                    return;
                }

                if (resumeOption === 'upload' && (!resumeFile.files || resumeFile.files.length === 0)) {
                    this.showToast('Please upload a new resume file.', 'error');
                    return;
                }

                this.setButtonLoading(submitBtn, true);

                fetch(`/customer/jobs/${this.jobId}/apply`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            // If response is not OK, it might be a validation error or other server error
                            return response.json().then(err => {
                                throw err;
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            this.showToast(data.message, 'success');
                            const modal = bootstrap.Modal.getInstance(document.getElementById('applyModal'));
                            if (modal) modal.hide();
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Application submission error:', error);
                        if (error.errors) {
                            this.displayValidationErrors(form, error.errors);
                            this.showToast('Please correct the errors in the form.', 'error');
                        } else if (error.message) {
                            this.showToast(error.message, 'error');
                        } else {
                            this.showToast('An unexpected error occurred. Please try again.', 'error');
                        }
                    })
                    .finally(() => {
                        this.setButtonLoading(submitBtn, false);
                    });
            }

            clearValidationErrors(form) {
                form.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                form.querySelectorAll('.invalid-feedback').forEach(el => {
                    el.remove();
                });
            }

            displayValidationErrors(form, errors) {
                for (const field in errors) {
                    const input = form.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        const feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback';
                        feedback.textContent = errors[field][0];
                        input.parentNode.appendChild(feedback);
                    } else {
                        // Handle errors for radio buttons or other complex fields
                        const radioGroup = form.querySelector(`input[name="${field}_option"]`);
                        if (radioGroup) {
                            radioGroup.closest('.resume-options, .cover-letter-options')?.classList.add('is-invalid');
                            const feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            feedback.textContent = errors[field][0];
                            radioGroup.closest('.resume-options, .cover-letter-options')?.appendChild(feedback);
                        }
                    }
                }
            }

            toggleSaveJob() {
                const saveBtn = document.getElementById('saveBtn');
                const isSaved = saveBtn.classList.contains('saved');
                const url = isSaved ?
                    `{{ route('customer.jobs.unsave', '') }}/${this.jobId}` :
                    `{{ route('customer.jobs.save', '') }}/${this.jobId}`;
                const method = isSaved ? 'DELETE' : 'POST';

                this.setButtonLoading(saveBtn, true);

                fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            if (isSaved) {
                                saveBtn.classList.remove('saved');
                                saveBtn.querySelector('i').classList.remove('bi-bookmark-fill');
                                saveBtn.querySelector('i').classList.add('bi-bookmark');
                            } else {
                                saveBtn.classList.add('saved');
                                saveBtn.querySelector('i').classList.remove('bi-bookmark');
                                saveBtn.querySelector('i').classList.add('bi-bookmark-fill');
                            }
                            this.showToast(data.message, 'success');
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        this.showToast('An error occurred. Please try again.', 'error');
                    })
                    .finally(() => {
                        this.setButtonLoading(saveBtn, false);
                    });
            }

            shareJob() {
                const url = window.location.href;
                const title = `{{ $job->title }} at {{ $job->company->name }}`;

                if (navigator.share) {
                    navigator.share({
                        title: title,
                        text: 'Check out this job opportunity',
                        url: url
                    });
                } else {
                    navigator.clipboard.writeText(url).then(() => {
                        this.showToast('Job link copied to clipboard!', 'success');
                    });
                }
            }

            showLoading() {
                document.getElementById('loadingOverlay').classList.add('show');
            }

            hideLoading() {
                document.getElementById('loadingOverlay').classList.remove('show');
            }

            setButtonLoading(button, loading) {
                if (loading) {
                    button.disabled = true;
                    button.style.opacity = '0.7';
                } else {
                    button.disabled = false;
                    button.style.opacity = '1';
                }
            }

            showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1rem;
            box-shadow: var(--shadow-lg);
            z-index: 9999;
            transform: translateX(100%);
            transition: var(--transition);
            border-left: 4px solid ${type === 'success' ? 'var(--success-color)' : 'var(--danger-color)'};
        `;

                toast.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}" style="color: ${type === 'success' ? 'var(--success-color)' : 'var(--danger-color)'}"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; color: var(--text-secondary); cursor: pointer; margin-left: auto;">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        `;

                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.style.transform = 'translateX(0)';
                }, 100);

                setTimeout(() => {
                    toast.remove();
                }, 5000);
            }
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            new JobDetailManager();
        });
    </script>
@endpush
