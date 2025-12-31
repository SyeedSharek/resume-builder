<div class="resume-template modern-template">
    <!-- Header -->
    <div class="resume-header">
        <div class="header-bg"></div>
        <div class="header-content p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="name mb-2">{{ $resume->first_name }} {{ $resume->last_name }}</h1>
                    <p class="title mb-3">{{ $resume->resumeExperiences->first()->job_title ?? 'Professional' }}</p>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{ $resume->email }}</span>
                        </div>
                        @if($resume->phone)
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ $resume->phone }}</span>
                        </div>
                        @endif
                        @if($resume->address)
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $resume->address }}, {{ $resume->city }}</span>
                        </div>
                        @endif
                        @if($resume->linkedin_url)
                        <div class="contact-item">
                            <i class="fab fa-linkedin"></i>
                            <span>LinkedIn Profile</span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    @if($resume->profile_image)
                    <div class="profile-image-container">
                        <img src="{{ asset($resume->profile_image) }}" class="profile-image" alt="Profile">
                    </div>
                    @else
                    <div class="profile-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="resume-body p-4">

        <!-- Summary -->
        @if($resume->summary)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-user-tie section-icon"></i>
                Professional Summary
            </h3>
            <div class="section-content">
                <p class="summary-text">{{ $resume->summary }}</p>
            </div>
        </div>
        @endif

        <!-- Experience -->
        @if($resume->resumeExperiences->count() > 0)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-briefcase section-icon"></i>
                Work Experience
            </h3>
            <div class="section-content">
                @foreach($resume->resumeExperiences as $experience)
                <div class="experience-item">
                    <div class="item-header">
                        <div class="item-main">
                            <h4 class="item-title">{{ $experience->job_title }}</h4>
                            <p class="item-subtitle">{{ $experience->company_name }}</p>
                        </div>
                        <div class="item-meta">
                            <span class="date-range">{{ $experience->start_date ? $experience->start_date->format('M Y') : '' }} - {{ $experience->is_current ? 'Present' : ($experience->end_date ? $experience->end_date->format('M Y') : '') }}</span>
                            @if($experience->location)
                            <span class="location">{{ $experience->location }}</span>
                            @endif
                        </div>
                    </div>
                    @if($experience->description)
                    <div class="item-description">
                        <p>{{ $experience->description }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Education -->
        @if($resume->resumeEducations->count() > 0)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-graduation-cap section-icon"></i>
                Education
            </h3>
            <div class="section-content">
                @foreach($resume->resumeEducations as $education)
                <div class="education-item">
                    <div class="item-header">
                        <div class="item-main">
                            <h4 class="item-title">{{ $education->degree }}</h4>
                            <p class="item-subtitle">{{ $education->institution }}</p>
                            @if($education->field_of_study)
                            <p class="field-study">{{ $education->field_of_study }}</p>
                            @endif
                        </div>
                        <div class="item-meta">
                            <span class="date-range">{{ $education->start_date ? $education->start_date->format('Y') : '' }} - {{ $education->is_current ? 'Present' : ($education->end_date ? $education->end_date->format('Y') : '') }}</span>
                            @if($education->grade)
                            <span class="grade">{{ $education->grade }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Skills -->
        @if($resume->resumeSkills->count() > 0)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-cogs section-icon"></i>
                Skills
            </h3>
            <div class="section-content">
                <div class="skills-grid">
                    @foreach($resume->resumeSkills->groupBy('category') as $category => $skills)
                    <div class="skill-category">
                        @if($category)
                        <h5 class="category-title">{{ ucfirst($category) }}</h5>
                        @endif
                        <div class="skills-list">
                            @foreach($skills as $skill)
                            <span class="skill-tag">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Projects -->
        @if($resume->resumeProjects->count() > 0)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-project-diagram section-icon"></i>
                Projects
            </h3>
            <div class="section-content">
                @foreach($resume->resumeProjects as $project)
                <div class="project-item">
                    <div class="item-header">
                        <div class="item-main">
                            <h4 class="item-title">{{ $project->title }}</h4>
                            @if($project->url)
                            <a href="{{ $project->url }}" class="project-link" target="_blank">
                                <i class="fas fa-external-link-alt"></i> View Project
                            </a>
                            @endif
                        </div>
                        <div class="item-meta">
                            <span class="date-range">{{ $project->start_date ? $project->start_date->format('M Y') : '' }} - {{ $project->is_current ? 'Present' : ($project->end_date ? $project->end_date->format('M Y') : '') }}</span>
                        </div>
                    </div>
                    @if($project->description)
                    <div class="item-description">
                        <p>{{ $project->description }}</p>
                    </div>
                    @endif
                    @if($project->technologies)
                    <div class="technologies">
                        @foreach(explode(',', $project->technologies) as $tech)
                        <span class="tech-tag">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Additional Sections -->
        @if($resume->resumeLanguages->count() > 0)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-language section-icon"></i>
                Languages
            </h3>
            <div class="section-content">
                <div class="languages-grid">
                    @foreach($resume->resumeLanguages as $language)
                    <div class="language-item">
                        <span class="language-name">{{ $language->name }}</span>
                        <span class="language-level">{{ ucfirst($language->proficiency) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if($resume->resumeCertifications->count() > 0)
        <div class="resume-section mb-4">
            <h3 class="section-title">
                <i class="fas fa-certificate section-icon"></i>
                Certifications
            </h3>
            <div class="section-content">
                @foreach($resume->resumeCertifications as $cert)
                <div class="cert-item">
                    <div class="item-header">
                        <div class="item-main">
                            <h4 class="item-title">{{ $cert->name }}</h4>
                            <p class="item-subtitle">{{ $cert->issuing_organization }}</p>
                        </div>
                        <div class="item-meta">
                            <span class="date-range">{{ $cert->issue_date ? $cert->issue_date->format('M Y') : '' }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.modern-template {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    line-height: 1.6;
    color: #2d3748;
    background: white;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

/* Header Styles */
.resume-header {
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    overflow: hidden;
}

.header-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
}

.header-content {
    position: relative;
    z-index: 1;
}

.name {
    font-size: 2.75rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.title {
    font-size: 1.25rem;
    font-weight: 500;
    opacity: 0.95;
    margin: 0;
}

.contact-info {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 1rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
}

.contact-item i {
    width: 16px;
    opacity: 0.9;
}

.profile-image-container {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid rgba(255,255,255,0.2);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-placeholder {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    opacity: 0.7;
}

/* Section Styles */
.resume-body {
    background: white;
}

.resume-section {
    margin-bottom: 2rem;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.4rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e2e8f0;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 60px;
    height: 2px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.section-icon {
    color: #667eea;
    font-size: 1.2rem;
}

.section-content {
    padding-left: 0;
}

/* Item Styles */
.experience-item, .education-item, .project-item, .cert-item {
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #f7fafc;
}

.experience-item:last-child, .education-item:last-child, .project-item:last-child, .cert-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
}

.item-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
    margin: 0 0 0.25rem 0;
}

.item-subtitle {
    font-size: 1rem;
    font-weight: 500;
    color: #4a5568;
    margin: 0;
}

.field-study {
    font-size: 0.9rem;
    color: #718096;
    margin: 0.25rem 0 0 0;
    font-style: italic;
}

.item-meta {
    text-align: right;
    flex-shrink: 0;
    margin-left: 1rem;
}

.date-range {
    display: block;
    font-size: 0.9rem;
    font-weight: 500;
    color: #667eea;
    margin-bottom: 0.25rem;
}

.location, .grade {
    display: block;
    font-size: 0.85rem;
    color: #718096;
}

.item-description {
    margin-bottom: 1rem;
}

.item-description p {
    margin: 0;
    color: #4a5568;
    line-height: 1.6;
}

.project-link {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.85rem;
    color: #667eea;
    text-decoration: none;
    margin-top: 0.25rem;
}

.project-link:hover {
    color: #764ba2;
    text-decoration: underline;
}

/* Skills Styles */
.skills-grid {
    display: grid;
    gap: 1.5rem;
}

.skill-category {
    margin-bottom: 1rem;
}

.category-title {
    font-size: 1rem;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 0.75rem;
}

.skills-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.skill-tag, .tech-tag {
    display: inline-block;
    padding: 0.375rem 0.75rem;
    background: #f7fafc;
    color: #4a5568;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.skill-tag:hover, .tech-tag:hover {
    background: #edf2f7;
    border-color: #cbd5e0;
}

.technologies {
    margin-top: 0.75rem;
}

/* Languages Styles */
.languages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.language-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: #f7fafc;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}

.language-name {
    font-weight: 500;
    color: #2d3748;
}

.language-level {
    font-size: 0.875rem;
    color: #667eea;
    font-weight: 500;
}

/* Summary Styles */
.summary-text {
    font-size: 1rem;
    line-height: 1.7;
    color: #4a5568;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .name {
        font-size: 2.25rem;
    }
    
    .item-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .item-meta {
        text-align: left;
        margin-left: 0;
        margin-top: 0.5rem;
    }
    
    .contact-info {
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .profile-image-container, .profile-placeholder {
        width: 100px;
        height: 100px;
    }
}

@media print {
    .modern-template {
        box-shadow: none;
    }
    
    .resume-header {
        background: #667eea !important;
        -webkit-print-color-adjust: exact;
        color-adjust: exact;
    }
}
</style>