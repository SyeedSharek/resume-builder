@extends('frontend.layout.app')

@section('title', 'Find Your Dream Job')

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

        .job-search-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }

        .job-search-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .search-form {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            margin-top: 2rem;
        }

        .search-input-group {
            position: relative;
        }

        .search-input {
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1rem 1rem 1rem 3rem;
            font-size: 1rem;
            transition: var(--transition);
            width: 100%;
        }

        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }



        .search-icon {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            z-index: 3;
            width: 2rem;
            /* icon container width */
            text-align: center;
            /* icon center vertically inside its box */
            pointer-events: none;
            /* icon click event block */
        }



        .btn-search {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-search:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-search.loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .stats-section {
            background: var(--light-bg);
            padding: 2rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
            opacity: 0;
            transform: translateY(20px);
            transition: var(--transition);
        }

        .stat-item.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .filters-section {
            background: white;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .tab-item {
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--border-color);
            border-radius: 50px;
            background: white;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            opacity: 0;
            transform: translateY(10px);
        }

        .tab-item.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        .tab-item:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            text-decoration: none;
        }

        .tab-item.active {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .tab-badge {
            background: var(--danger-color);
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 50px;
            margin-left: 0.5rem;
            font-weight: 600;
        }

        .tab-item.active .tab-badge {
            background: rgba(255, 255, 255, 0.2);
        }

        .filter-controls {
            display: flex;
            justify-content: between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            gap: 1rem;
            align-items: center;
            opacity: 0;
            transform: translateY(10px);
            transition: var(--transition);
        }

        .filter-group.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        .filter-select {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 0.5rem 1rem;
            background: white;
            color: var(--text-primary);
            min-width: 150px;
        }

        .view-controls {
            display: flex;
            gap: 0.5rem;
        }

        .view-btn {
            padding: 0.5rem;
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-secondary);
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .view-btn:hover,
        .view-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .jobs-container {
            padding: 2rem 0;
        }

        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .job-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .job-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-color);
        }

        .job-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .company-logo {
            width: 50px;
            height: 50px;
            border-radius: var(--border-radius);
            background: var(--light-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--primary-color);
            flex-shrink: 0;
        }

        .job-meta {
            flex: 1;
            margin-left: 1rem;
        }

        .job-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
            line-height: 1.4;
        }

        .job-title a {
            color: inherit;
            text-decoration: none;
        }

        .job-title a:hover {
            color: var(--primary-color);
        }

        .company-name {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .job-location {
            color: var(--text-secondary);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .job-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-secondary);
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .action-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .action-btn.saved {
            background: var(--warning-color);
            color: white;
            border-color: var(--warning-color);
        }

        .job-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .job-tag {
            background: var(--light-bg);
            color: var(--text-secondary);
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .job-salary {
            font-weight: 600;
            color: var(--success-color);
            margin-bottom: 0.5rem;
        }

        .job-description {
            color: var(--text-secondary);
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .job-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .job-badges {
            display: flex;
            gap: 0.5rem;
        }

        .job-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-featured {
            background: var(--warning-color);
            color: white;
        }

        .badge-urgent {
            background: var(--danger-color);
            color: white;
        }

        .badge-remote {
            background: var(--success-color);
            color: white;
        }

        .job-status {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-applied {
            background: var(--primary-color);
            color: white;
        }

        .status-saved {
            background: var(--warning-color);
            color: white;
        }

        .status-interview {
            background: var(--success-color);
            color: white;
        }

        .status-rejected {
            background: var(--danger-color);
            color: white;
        }

        .status-offered {
            background: #8b5cf6;
            color: white;
        }

        .job-time {
            color: var(--text-secondary);
            font-size: 0.75rem;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .suggestions-container {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid var(--border-color);
            border-top: none;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            opacity: 0;
            transform: translateY(-10px);
            transition: var(--transition);
        }

        .suggestions-container.show {
            opacity: 1;
            transform: translateY(0);
        }

        .suggestion-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .suggestion-item:hover {
            background: var(--light-bg);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .toast {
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
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast-success {
            border-left: 4px solid var(--success-color);
        }

        .toast-error {
            border-left: 4px solid var(--danger-color);
        }

        .toast-content {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toast-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            margin-left: auto;
        }

        @media (max-width: 768px) {
            .job-search-hero {
                padding: 2rem 0;
            }

            .search-form {
                padding: 1rem;
            }

            .filter-tabs {
                justify-content: center;
            }

            .filter-controls {
                justify-content: center;
            }

            .jobs-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .job-card {
                padding: 1rem;
            }

            .job-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .job-meta {
                margin-left: 0;
            }

            .job-actions {
                align-self: flex-end;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="job-search-hero">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="display-4 fw-bold mb-3">Find Your Dream Job</h1>
                <p class="lead mb-4">Discover thousands of job opportunities from top companies worldwide</p>

                <form class="search-form" method="GET" action="{{ route('customer.jobs.index') }}" data-validate>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-input-group">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" name="search" class="form-control search-input"
                                    placeholder="Job title, keywords, or company" value="{{ request('search') }}"
                                    data-search="jobs" autocomplete="off">
                                <div class="suggestions-container" data-suggestions="jobs"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="search-input-group">
                                <i class="bi bi-geo-alt search-icon"></i>
                                <input type="text" name="location" class="form-control search-input"
                                    placeholder="City, state, or country" value="{{ request('location') }}"
                                    data-search="locations" autocomplete="off">
                                <div class="suggestions-container" data-suggestions="locations"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select search-input">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-search w-100">
                                <i class="bi bi-search"></i>
                                Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($totalJobs) }}</span>
                        <span class="stat-label">Total Jobs</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($featuredJobs) }}</span>
                        <span class="stat-label">Featured Jobs</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($remoteJobs) }}</span>
                        <span class="stat-label">Remote Jobs</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">{{ number_format($todayJobs) }}</span>
                        <span class="stat-label">New Today</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="filters-section">
        <div class="container">
            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="{{ route('customer.jobs.index') }}" class="tab-item {{ !request('type') ? 'active' : '' }}">
                    All Jobs
                </a>
                <a href="{{ route('customer.jobs.index', ['type' => 'saved']) }}"
                    class="tab-item {{ request('type') == 'saved' ? 'active' : '' }}">
                    Saved
                    @if ($savedCount > 0)
                        <span class="tab-badge">{{ $savedCount }}</span>
                    @endif
                </a>
                <a href="{{ route('customer.jobs.index', ['type' => 'applied']) }}"
                    class="tab-item {{ request('type') == 'applied' ? 'active' : '' }}">
                    Applied
                    @if ($appliedCount > 0)
                        <span class="tab-badge">{{ $appliedCount }}</span>
                    @endif
                </a>
                <a href="{{ route('customer.jobs.index', ['type' => 'interview']) }}"
                    class="tab-item {{ request('type') == 'interview' ? 'active' : '' }}">
                    Interviews
                    @if ($interviewedCount > 0)
                        <span class="tab-badge">{{ $interviewedCount }}</span>
                    @endif
                </a>
                <a href="{{ route('customer.jobs.index', ['type' => 'rejected']) }}"
                    class="tab-item {{ request('type') == 'rejected' ? 'active' : '' }}">
                    Rejected
                    @if ($rejectedCount > 0)
                        <span class="tab-badge">{{ $rejectedCount }}</span>
                    @endif
                </a>
                <a href="{{ route('customer.jobs.index', ['type' => 'offer']) }}"
                    class="tab-item {{ request('type') == 'offer' ? 'active' : '' }}">
                    Offers
                    @if ($offerCount > 0)
                        <span class="tab-badge">{{ $offerCount }}</span>
                    @endif
                </a>
            </div>

            <!-- Filter Controls -->
            <div class="filter-controls">
                <div class="filter-group">
                    <select name="work_type" class="filter-select" onchange="applyFilter(this)">
                        <option value="">Work Type</option>
                        <option value="remote" {{ request('work_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                        <option value="hybrid" {{ request('work_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="on-site" {{ request('work_type') == 'on-site' ? 'selected' : '' }}>On-site</option>
                    </select>

                    <select name="employment_type" class="filter-select" onchange="applyFilter(this)">
                        <option value="">Employment Type</option>
                        <option value="full-time" {{ request('employment_type') == 'full-time' ? 'selected' : '' }}>
                            Full-time</option>
                        <option value="part-time" {{ request('employment_type') == 'part-time' ? 'selected' : '' }}>
                            Part-time</option>
                        <option value="contract" {{ request('employment_type') == 'contract' ? 'selected' : '' }}>Contract
                        </option>
                        <option value="freelance" {{ request('employment_type') == 'freelance' ? 'selected' : '' }}>
                            Freelance</option>
                        <option value="internship" {{ request('employment_type') == 'internship' ? 'selected' : '' }}>
                            Internship</option>
                    </select>

                    <select name="experience_level" class="filter-select" onchange="applyFilter(this)">
                        <option value="">Experience Level</option>
                        <option value="entry" {{ request('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level
                        </option>
                        <option value="junior" {{ request('experience_level') == 'junior' ? 'selected' : '' }}>Junior
                        </option>
                        <option value="mid" {{ request('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level
                        </option>
                        <option value="senior" {{ request('experience_level') == 'senior' ? 'selected' : '' }}>Senior
                        </option>
                        <option value="lead" {{ request('experience_level') == 'lead' ? 'selected' : '' }}>Lead</option>
                        <option value="executive" {{ request('experience_level') == 'executive' ? 'selected' : '' }}>
                            Executive</option>
                    </select>

                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                        data-bs-target="#advancedFiltersModal">
                        <i class="bi bi-funnel"></i> More Filters
                    </button>

                    <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                        <i class="bi bi-x-circle"></i> Clear
                    </button>
                </div>

                <div class="filter-group">
                    <select name="sort" class="filter-select" onchange="applySort(this)">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="salary_high" {{ request('sort') == 'salary_high' ? 'selected' : '' }}>Salary: High
                            to Low</option>
                        <option value="salary_low" {{ request('sort') == 'salary_low' ? 'selected' : '' }}>Salary: Low to
                            High</option>
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured First
                        </option>
                    </select>

                    <div class="view-controls">
                        <button type="button" class="view-btn active" data-view="grid" onclick="changeView('grid')">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                        <button type="button" class="view-btn" data-view="list" onclick="changeView('list')">
                            <i class="bi bi-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jobs Container -->
    <section class="jobs-container">
        <div class="container">
            <div id="job-list" data-view-container data-view="grid">
                @if ($jobs_details->count() > 0)
                    <div class="jobs-grid">
                        @foreach ($jobs_details as $job)
                            <div class="job-card" data-job-id="{{ $job->id }}">
                                <!-- Job Card Header -->
                                <div class="job-card-header">
                                    <div class="d-flex align-items-start flex-grow-1">
                                        <div class="company-logo">
                                            @if ($job->company->logo)
                                                <img src="{{ asset('storage/' . $job->company->logo) }}"
                                                    alt="{{ $job->company->name }}"
                                                    class="w-100 h-100 object-fit-cover rounded">
                                            @else
                                                {{ substr($job->company->name, 0, 2) }}
                                            @endif
                                        </div>
                                        <div class="job-meta">
                                            <h3 class="job-title">
                                                <a
                                                    href="{{ route('customer.jobs.show', $job->id) }}">{{ $job->title }}</a>
                                            </h3>
                                            <div class="company-name">{{ $job->company->name }}</div>
                                            <div class="job-location">
                                                <i class="bi bi-geo-alt"></i>
                                                {{ $job->location }}
                                                @if ($job->is_remote)
                                                    <span class="badge badge-remote ms-1">Remote</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="job-actions">
                                        <button type="button"
                                            class="action-btn save-job {{ isset($job_statuses[$job->id]) && $job_statuses[$job->id] == 'Saved' ? 'saved' : '' }}"
                                            data-job-id="{{ $job->id }}" title="Save Job">
                                            <i
                                                class="bi bi-bookmark{{ isset($job_statuses[$job->id]) && $job_statuses[$job->id] == 'Saved' ? '-fill' : '' }}"></i>
                                        </button>
                                        <button type="button" class="action-btn share-job"
                                            data-job-id="{{ $job->id }}" title="Share Job">
                                            <i class="bi bi-share"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Job Salary -->
                                @if ($job->salary_min || $job->salary_max)
                                    <div class="job-salary">
                                        @if ($job->salary_min && $job->salary_max)
                                            ${{ number_format($job->salary_min) }} -
                                            ${{ number_format($job->salary_max) }}
                                        @elseif($job->salary_min)
                                            From ${{ number_format($job->salary_min) }}
                                        @else
                                            Up to ${{ number_format($job->salary_max) }}
                                        @endif
                                        @if ($job->salary_type)
                                            <span class="text-muted">/ {{ $job->salary_type }}</span>
                                        @endif
                                        @if ($job->salary_negotiable)
                                            <span class="text-muted">(Negotiable)</span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Job Description -->
                                <div class="job-description">
                                    {{ Str::limit(strip_tags($job->description), 150) }}
                                </div>

                                <!-- Job Tags -->
                                @if ($job->required_skills)
                                    <div class="job-tags">
                                        @foreach (array_slice($job->required_skills, 0, 4) as $skill)
                                            <span class="job-tag">{{ $skill }}</span>
                                        @endforeach
                                        @if (count($job->required_skills) > 4)
                                            <span class="job-tag">+{{ count($job->required_skills) - 4 }} more</span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Job Footer -->
                                <div class="job-footer">
                                    <div class="job-badges">
                                        @if ($job->is_featured)
                                            <span class="job-badge badge-featured">Featured</span>
                                        @endif
                                        @if ($job->is_urgent)
                                            <span class="job-badge badge-urgent">Urgent</span>
                                        @endif
                                        <span class="job-badge" style="background: var(--secondary-color); color: white;">
                                            {{ ucfirst($job->employment_type) }}
                                        </span>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        @if (isset($job_statuses[$job->id]))
                                            <span
                                                class="job-status status-{{ strtolower(str_replace(' ', '-', $job_statuses[$job->id])) }}">
                                                {{ $job_statuses[$job->id] }}
                                            </span>
                                        @endif
                                        <span class="job-time">{{ $job->published_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $jobs_details->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-briefcase"></i>
                        <h3>No jobs found</h3>
                        <p>Try adjusting your search criteria or browse all available positions.</p>
                        <a href="{{ route('customer.jobs.index') }}" class="btn btn-primary">Browse All Jobs</a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Advanced Filters Modal -->
    <div class="modal fade" id="advancedFiltersModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Advanced Filters</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="GET" action="{{ route('customer.jobs.index') }}">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Salary Range</label>
                                <div class="row g-2">
                                    <div class="col">
                                        <input type="number" name="salary_min" class="form-control" placeholder="Min"
                                            value="{{ request('salary_min') }}">
                                    </div>
                                    <div class="col">
                                        <input type="number" name="salary_max" class="form-control" placeholder="Max"
                                            value="{{ request('salary_max') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Job Type</label>
                                <select name="job_type" class="form-select">
                                    <option value="">All Types</option>
                                    @foreach ($jobTypes as $type)
                                        <option value="{{ $type->id }}"
                                            {{ request('job_type') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company Size</label>
                                <select name="company_size" class="form-select">
                                    <option value="">Any Size</option>
                                    <option value="1-10" {{ request('company_size') == '1-10' ? 'selected' : '' }}>1-10
                                        employees</option>
                                    <option value="11-50" {{ request('company_size') == '11-50' ? 'selected' : '' }}>
                                        11-50 employees</option>
                                    <option value="51-200" {{ request('company_size') == '51-200' ? 'selected' : '' }}>
                                        51-200 employees</option>
                                    <option value="201-500" {{ request('company_size') == '201-500' ? 'selected' : '' }}>
                                        201-500 employees</option>
                                    <option value="501-1000"
                                        {{ request('company_size') == '501-1000' ? 'selected' : '' }}>501-1000 employees
                                    </option>
                                    <option value="1000+" {{ request('company_size') == '1000+' ? 'selected' : '' }}>
                                        1000+ employees</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Posted Date</label>
                                <select name="posted_date" class="form-select">
                                    <option value="">Any time</option>
                                    <option value="today" {{ request('posted_date') == 'today' ? 'selected' : '' }}>Today
                                    </option>
                                    <option value="week" {{ request('posted_date') == 'week' ? 'selected' : '' }}>This
                                        week</option>
                                    <option value="month" {{ request('posted_date') == 'month' ? 'selected' : '' }}>This
                                        month</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">Clear
                            All</button>
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Job Alerts Modal -->
    <div class="modal fade" id="jobAlertsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Job Alert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="jobAlertForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alert Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keywords</label>
                            <input type="text" name="keywords" class="form-control"
                                placeholder="e.g., developer, manager">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control"
                                placeholder="e.g., New York, Remote">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Frequency</label>
                            <select name="frequency" class="form-select" required>
                                <option value="daily">Daily</option>
                                <option value="weekly" selected>Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Alert</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Job Search Manager Class
        class JobSearchManager {
            constructor() {
                this.currentFilter = 'all';
                this.currentView = 'grid';
                this.suggestions = {
                    jobs: ['Software Developer', 'Product Manager', 'Data Scientist', 'UX Designer',
                        'Marketing Manager'
                    ],
                    locations: ['New York, NY', 'San Francisco, CA', 'Remote', 'London, UK', 'Toronto, ON']
                };
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.setupAutoComplete();
                this.setupFormValidation();
                this.animateElements();
            }

            setupEventListeners() {
                // Save job buttons
                document.querySelectorAll('.save-job').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.toggleSaveJob(btn);
                    });
                });

                // Share job buttons
                document.querySelectorAll('.share-job').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.shareJob(btn.dataset.jobId);
                    });
                });




                // Search form
                const searchForm = document.querySelector('.search-form');
                if (searchForm) {
                    searchForm.addEventListener('submit', (e) => {
                        this.handleSearch(e);
                    });
                }

                // Live search
                document.querySelectorAll('[data-search]').forEach(input => {
                    let timeout;
                    input.addEventListener('input', (e) => {
                        clearTimeout(timeout);
                        timeout = setTimeout(() => {
                            this.performLiveSearch(e.target);
                        }, 300);
                    });
                });

                // Job alert form
                const alertForm = document.getElementById('jobAlertForm');
                if (alertForm) {
                    alertForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.createJobAlert(alertForm);
                    });
                }
            }



            toggleSaveJob(btn) {
                const jobId = btn.dataset.jobId;
                const isSaved = btn.classList.contains('saved');

                // Blade route placeholder
                const url = isSaved ?
                    `{{ route('customer.jobs.unsave', ':job') }}`.replace(':job', jobId) :
                    `{{ route('customer.jobs.save', ':job') }}`.replace(':job', jobId);

                const method = isSaved ? 'DELETE' : 'POST';

                btn.disabled = true;

                fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(async response => {
                        let data;
                        try {
                            data = await response.json();
                        } catch (e) {
                            throw new Error('Invalid JSON response');
                        }
                        return data;
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            if (isSaved) {
                                btn.classList.remove('saved');
                                btn.querySelector('i').classList.remove('bi-bookmark-fill');
                                btn.querySelector('i').classList.add('bi-bookmark');
                            } else {
                                btn.classList.add('saved');
                                btn.querySelector('i').classList.remove('bi-bookmark');
                                btn.querySelector('i').classList.add('bi-bookmark-fill');
                            }
                            alert(data.message); // অথবা আপনার Toast function
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.log(error);
                        alert('An error occurred. Please try again.');
                    })
                    .finally(() => {
                        btn.disabled = false;
                    });
            }



            shareJob(jobId) {
                const url = `{{ url('/customer/jobs') }}/${jobId}`;

                if (navigator.share) {
                    navigator.share({
                        title: 'Check out this job opportunity',
                        url: url
                    });
                } else {
                    navigator.clipboard.writeText(url).then(() => {
                        this.showToast('Job link copied to clipboard!', 'success');
                    });
                }
            }

            setupAutoComplete() {
                const searchFields = document.querySelectorAll('[data-search]');
                searchFields.forEach(field => {
                    const type = field.getAttribute('data-search');
                    const suggestionsContainer = document.querySelector(`[data-suggestions="${type}"]`);

                    if (suggestionsContainer && this.suggestions[type]) {
                        this.createAutoComplete(field, suggestionsContainer, this.suggestions[type]);
                    }
                });
            }

            createAutoComplete(input, container, suggestions) {
                input.addEventListener('input', (e) => {
                    const value = e.target.value.toLowerCase();

                    if (value.length < 2) {
                        this.hideSuggestions(container);
                        return;
                    }

                    const filtered = suggestions.filter(item =>
                        item.toLowerCase().includes(value)
                    ).slice(0, 5);

                    if (filtered.length > 0) {
                        this.showSuggestions(container, filtered, input);
                    } else {
                        this.hideSuggestions(container);
                    }
                });

                input.addEventListener('blur', (e) => {
                    setTimeout(() => this.hideSuggestions(container), 150);
                });
            }

            showSuggestions(container, suggestions, input) {
                container.innerHTML = suggestions.map(suggestion =>
                    `<div class="suggestion-item" data-value="${suggestion}">
                <i class="bi bi-search text-muted"></i>
                ${suggestion}
            </div>`
                ).join('');

                container.classList.add('show');

                container.querySelectorAll('.suggestion-item').forEach(item => {
                    item.addEventListener('click', (e) => {
                        input.value = e.target.getAttribute('data-value');
                        this.hideSuggestions(container);
                        input.focus();
                    });
                });
            }

            hideSuggestions(container) {
                container.classList.remove('show');
                container.innerHTML = '';
            }

            setupFormValidation() {
                const forms = document.querySelectorAll('[data-validate]');
                forms.forEach(form => {
                    form.addEventListener('submit', (e) => {
                        if (!this.validateForm(form)) {
                            e.preventDefault();
                        }
                    });
                });
            }

            validateForm(form) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        this.showFieldError(field, 'This field is required');
                        isValid = false;
                    } else {
                        this.clearFieldError(field);
                    }
                });

                return isValid;
            }

            showFieldError(field, message) {
                field.classList.add('is-invalid');

                let errorDiv = field.parentNode.querySelector('.invalid-feedback');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    field.parentNode.appendChild(errorDiv);
                }
                errorDiv.textContent = message;
            }

            clearFieldError(field) {
                field.classList.remove('is-invalid');
                const errorDiv = field.parentNode.querySelector('.invalid-feedback');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }

            handleSearch(e) {
                const submitBtn = e.target.querySelector('.btn-search');
                if (submitBtn) {
                    this.setLoadingState(submitBtn, true);
                }
            }

            performLiveSearch(input) {
                const query = input.value;
                const type = input.dataset.search;

                if (query.length < 2) return;

                fetch(`{{ route('customer.jobs.search') }}?q=${encodeURIComponent(query)}&type=${type}`)
                    .then(response => response.json())
                    .then(data => {
                        // Update suggestions based on search results
                        if (data.length > 0) {
                            const suggestions = data.map(item => item.title);
                            const container = document.querySelector(`[data-suggestions="${type}"]`);
                            if (container) {
                                this.showSuggestions(container, suggestions, input);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                    });
            }

            createJobAlert(form) {
                const formData = new FormData(form);

                fetch('{{ route('customer.jobs.alerts.create') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            this.showToast(data.message, 'success');
                            const modal = bootstrap.Modal.getInstance(document.getElementById('jobAlertsModal'));
                            if (modal) modal.hide();
                            form.reset();
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        this.showToast('An error occurred. Please try again.', 'error');
                    });
            }

            filterJobs(filter) {
                this.currentFilter = filter;
                this.updateJobsList(filter);
            }

            changeView(view) {
                this.currentView = view;
                const container = document.querySelector('[data-view-container]');
                if (container) {
                    container.setAttribute('data-view', view);
                }

                // Update view buttons
                document.querySelectorAll('.view-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                document.querySelector(`[data-view="${view}"]`).classList.add('active');
            }

            setLoadingState(button, loading) {
                if (loading) {
                    button.classList.add('loading');
                    button.disabled = true;
                    const originalText = button.innerHTML;
                    button.innerHTML = '<span class="loading-spinner"></span>';
                    button.dataset.originalText = originalText;
                } else {
                    button.classList.remove('loading');
                    button.disabled = false;
                    if (button.dataset.originalText) {
                        button.innerHTML = button.dataset.originalText;
                    }
                }
            }

            showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.innerHTML = `
            <div class="toast-content">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}"></i>
                <span>${message}</span>
                <button class="toast-close" onclick="this.parentElement.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        `;

                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.classList.add('show');
                }, 100);

                setTimeout(() => {
                    toast.remove();
                }, 5000);
            }

            animateElements() {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('fade-in');
                        }
                    });
                }, {
                    threshold: 0.1
                });

                document.querySelectorAll('.stat-item, .tab-item, .filter-group, .job-card').forEach(el => {
                    observer.observe(el);
                });
            }
        }

        // Global Functions
        function applyFilter(select) {
            const url = new URL(window.location);
            if (select.value) {
                url.searchParams.set(select.name, select.value);
            } else {
                url.searchParams.delete(select.name);
            }
            window.location.href = url.toString();
        }

        function applySort(select) {
            const url = new URL(window.location);
            url.searchParams.set('sort', select.value);
            window.location.href = url.toString();
        }

        function clearFilters() {
            window.location.href = '{{ route('customer.jobs.index') }}';
        }

        function changeView(view) {
            if (window.jobSearchManager) {
                window.jobSearchManager.changeView(view);
            }
        }

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            window.jobSearchManager = new JobSearchManager();
        });
    </script>
@endpush
