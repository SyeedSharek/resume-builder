@include('frontend.layout.header2')

<style>
.resume-builder {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}
.section-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}
.section-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}
.sidebar-nav {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.nav-item {
    border-radius: 10px;
    margin: 5px 0;
    transition: all 0.3s ease;
}
.nav-item:hover, .nav-item.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.item-card {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 15px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    position: relative;
}
.item-card:hover {
    border-color: #667eea;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
}
.drag-handle {
    cursor: move;
    color: #6c757d;
    position: absolute;
    top: 10px;
    right: 10px;
}
.btn-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 25px;
    padding: 10px 25px;
    color: white;
    transition: all 0.3s ease;
}
.btn-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    color: white;
}
.modal-content {
    border-radius: 15px;
    border: none;
}
.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px 15px 0 0;
}
.form-control {
    border-radius: 10px;
    border: 1px solid #e9ecef;
    padding: 12px 15px;
    transition: all 0.3s ease;
}
.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.empty-state {
    text-align: center;
    padding: 40px;
    color: #6c757d;
}
.progress-bar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.is-invalid {
    border-color: #dc3545;
}
.invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
}
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<main class="resume-builder py-4 mt-5">
    <div class="container">
        <!-- Progress Bar -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card section-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center">
                                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary btn-sm me-2">
                                    <i class="fas fa-arrow-left me-1"></i>Back
                                </a>
                                <h6 class="mb-0">Resume Completion</h6>
                            </div>
                            <span class="badge bg-primary" id="completion-percentage">0%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: 0%" id="completion-bar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar-nav p-3">
                    <h6 class="text-center mb-3">{{ $resume->title }}</h6>
                    <div class="nav flex-column">
                        <a href="#basic-info" class="nav-item p-2 text-decoration-none active" data-section="basic-info">
                            <i class="fas fa-user me-2"></i>Basic Information
                        </a>
                        <a href="#experience" class="nav-item p-2 text-decoration-none" data-section="experience">
                            <i class="fas fa-briefcase me-2"></i>Experience
                        </a>
                        <a href="#education" class="nav-item p-2 text-decoration-none" data-section="education">
                            <i class="fas fa-graduation-cap me-2"></i>Education
                        </a>
                        <a href="#skills" class="nav-item p-2 text-decoration-none" data-section="skills">
                            <i class="fas fa-cogs me-2"></i>Skills
                        </a>
                        <a href="#projects" class="nav-item p-2 text-decoration-none" data-section="projects">
                            <i class="fas fa-project-diagram me-2"></i>Projects
                        </a>
                        <a href="#certifications" class="nav-item p-2 text-decoration-none" data-section="certifications">
                            <i class="fas fa-certificate me-2"></i>Certifications
                        </a>
                        <a href="#languages" class="nav-item p-2 text-decoration-none" data-section="languages">
                            <i class="fas fa-language me-2"></i>Languages
                        </a>
                        <a href="#awards" class="nav-item p-2 text-decoration-none" data-section="awards">
                            <i class="fas fa-trophy me-2"></i>Awards
                        </a>
                        <a href="#references" class="nav-item p-2 text-decoration-none" data-section="references">
                            <i class="fas fa-users me-2"></i>References
                        </a>
                        <a href="#publications" class="nav-item p-2 text-decoration-none" data-section="publications">
                            <i class="fas fa-book me-2"></i>Publications
                        </a>
                        <a href="#volunteering" class="nav-item p-2 text-decoration-none" data-section="volunteering">
                            <i class="fas fa-hands-helping me-2"></i>Volunteering
                        </a>
                        <a href="#hobbies" class="nav-item p-2 text-decoration-none" data-section="hobbies">
                            <i class="fas fa-heart me-2"></i>Hobbies
                        </a>
                        <hr>
                        <a href="{{ route('customer.resumes.preview', $resume->id) }}" class="nav-item p-2 text-decoration-none text-success">
                            <i class="fas fa-eye me-2"></i>Preview Resume
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Basic Information -->
                <div id="basic-info" class="section-content">
                    <div class="card section-card mb-4">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <h5 class="mb-0"><i class="fas fa-user me-2"></i>Basic Information</h5>
                        </div>
                        <div class="card-body">
                            <form id="basicInfoForm" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name *</label>
                                        <input type="text" class="form-control" name="first_name" value="{{ $resume->first_name }}" placeholder="John" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" name="last_name" value="{{ $resume->last_name }}" placeholder="Smith" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email *</label>
                                        <input type="email" class="form-control" name="email" value="{{ $resume->email }}" placeholder="john.smith@example.com" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" class="form-control" name="phone" value="{{ $resume->phone }}" placeholder="+1 (555) 123-4567">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" value="{{ $resume->address }}" placeholder="123 Main Street, Apt 4B">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" name="city" value="{{ $resume->city }}" placeholder="New York">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Country</label>
                                        <input type="text" class="form-control" name="country" value="{{ $resume->country }}" placeholder="United States">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">LinkedIn URL</label>
                                        <input type="url" class="form-control" name="linkedin_url" value="{{ $resume->linkedin_url }}" placeholder="https://linkedin.com/in/johnsmith">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Website URL</label>
                                        <input type="url" class="form-control" name="website_url" value="{{ $resume->website_url }}" placeholder="https://johnsmith.dev">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Profile Image</label>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            @if($resume->profile_image)
                                                <img src="{{ asset($resume->profile_image) }}" alt="Profile" class="rounded-circle" width="80" height="80" style="object-fit: cover;" id="profilePreview">
                                            @else
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" width="80" height="80" style="width: 80px; height: 80px;" id="profilePreview">
                                                    <i class="fas fa-user fa-2x text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <input type="file" class="form-control" name="profile_image" accept="image/*" onchange="previewImage(this)">
                                            <small class="text-muted">Upload JPG, PNG or JPEG. Max size: 2MB</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Professional Summary</label>
                                    <textarea class="form-control" name="summary" rows="4" placeholder="Experienced software developer with 5+ years in full-stack development. Passionate about creating scalable web applications and leading cross-functional teams to deliver high-quality solutions.">{{ $resume->summary }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-gradient">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Sections -->
                @foreach(['experience', 'education', 'skills', 'projects', 'certifications', 'languages', 'awards', 'references', 'publications', 'volunteering', 'hobbies'] as $section)
                <div id="{{ $section }}" class="section-content" style="display: none;">
                    <div class="card section-card mb-4">
                        <div class="card-header bg-transparent border-0 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-{{ $section === 'experience' ? 'briefcase' : ($section === 'education' ? 'graduation-cap' : ($section === 'skills' ? 'cogs' : ($section === 'projects' ? 'project-diagram' : ($section === 'certifications' ? 'certificate' : ($section === 'languages' ? 'language' : ($section === 'awards' ? 'trophy' : ($section === 'references' ? 'users' : ($section === 'publications' ? 'book' : ($section === 'volunteering' ? 'hands-helping' : 'heart'))))))))) }} me-2"></i>
                                {{ ucfirst($section) }}
                            </h5>
                            <button class="btn btn-gradient btn-sm" onclick="openModal('{{ $section }}')">
                                <i class="fas fa-plus me-1"></i>Add {{ ucfirst(rtrim($section, 's')) }}
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="{{ $section }}List" class="sortable-list">
                                <!-- Dynamic content will be loaded here -->
                            </div>
                            <div id="{{ $section }}Empty" class="empty-state">
                                <i class="fas fa-{{ $section === 'experience' ? 'briefcase' : ($section === 'education' ? 'graduation-cap' : ($section === 'skills' ? 'cogs' : ($section === 'projects' ? 'project-diagram' : ($section === 'certifications' ? 'certificate' : ($section === 'languages' ? 'language' : ($section === 'awards' ? 'trophy' : ($section === 'references' ? 'users' : ($section === 'publications' ? 'book' : ($section === 'volunteering' ? 'hands-helping' : 'heart'))))))))) }} fa-3x mb-3 text-muted"></i>
                                <h6>No {{ $section }} added yet</h6>
                                <p>Click the "Add {{ ucfirst(rtrim($section, 's')) }}" button to get started</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</main>

<!-- Include all modals -->
@include('frontend.customer.resume.modals.experience')
@include('frontend.customer.resume.modals.education')
@include('frontend.customer.resume.modals.skill')
@include('frontend.customer.resume.modals.project')
@include('frontend.customer.resume.modals.certification')
@include('frontend.customer.resume.modals.language')
@include('frontend.customer.resume.modals.award')
@include('frontend.customer.resume.modals.reference')
@include('frontend.customer.resume.modals.publication')
@include('frontend.customer.resume.modals.volunteering')
@include('frontend.customer.resume.modals.hobby')

@include('frontend.layout.footer')

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
console.log('Script loaded');

// Simple navigation handler
function handleNavClick(event) {
    event.preventDefault();
    const section = event.currentTarget.getAttribute('data-section');
    console.log('Nav clicked:', section);
    showSection(section);
    window.location.hash = section;
}

// Add event listeners when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupNavigation);
} else {
    setupNavigation();
}

function setupNavigation() {
    console.log('Setting up navigation');
    const navItems = document.querySelectorAll('.nav-item[data-section]');
    console.log('Found nav items:', navItems.length);

    navItems.forEach(item => {
        console.log('Adding listener to:', item.getAttribute('data-section'));
        item.addEventListener('click', handleNavClick);
    });

    // Handle initial hash
    const hash = window.location.hash.substring(1);
    if (hash && document.getElementById(hash)) {
        showSection(hash);
    }
}
const resumeId = {{ $resume->id }};
let currentSection = 'basic-info';

function showSection(section) {
    console.log('showSection called with:', section);

    // Hide all sections
    const allSections = document.querySelectorAll('.section-content');
    console.log('Found sections:', allSections.length);
    allSections.forEach(el => {
        el.style.display = 'none';
        console.log('Hiding section:', el.id);
    });

    // Show selected section
    const targetSection = document.getElementById(section);
    console.log('Target section element:', targetSection);
    if (targetSection) {
        targetSection.style.display = 'block';
        console.log('Showing section:', section);
    } else {
        console.error('Section not found:', section);
    }

    // Update navigation
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    const navItem = document.querySelector(`[data-section="${section}"]`);
    console.log('Nav item found:', navItem);
    if (navItem) {
        navItem.classList.add('active');
        console.log('Added active class to nav item');
    }

    currentSection = section;

    // Load section data
    if (section !== 'basic-info') {
        console.log('Loading section data for:', section);
        loadSectionData(section);
    }

    updateProgress();
}

// Load section data
function loadSectionData(section) {
    fetch(`/customer/resume/${resumeId}/${section}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            const container = document.getElementById(`${section}List`);
            const emptyState = document.getElementById(`${section}Empty`);

            if (data.length > 0) {
                container.innerHTML = data.map(item => createItemCard(section, item)).join('');
                container.style.display = 'block';
                emptyState.style.display = 'none';
                initSortable(section);
            } else {
                container.style.display = 'none';
                emptyState.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error loading section data:', error);
            const container = document.getElementById(`${section}List`);
            const emptyState = document.getElementById(`${section}Empty`);
            container.style.display = 'none';
            emptyState.style.display = 'block';
        });
}

// Create item card
function createItemCard(section, item) {
    const templates = {
        experience: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.job_title} at ${item.company_name}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id}, 'experience')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.location || ''} | ${formatDate(item.start_date)} - ${item.is_current ? 'Present' : formatDate(item.end_date)}</p>
                <p class="mb-0">${item.description || ''}</p>
            </div>
        `,
        education: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.degree} ${item.field_of_study ? 'in ' + item.field_of_study : ''}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.institution} | ${formatDate(item.start_date)} - ${item.is_current ? 'Present' : formatDate(item.end_date)}</p>
                ${item.grade ? `<p class="mb-2"><strong>Grade:</strong> ${item.grade}</p>` : ''}
                ${item.description ? `<p class="mb-0">${item.description}</p>` : ''}
            </div>
        `,
        skills: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-primary me-2">${item.name}</span>
                        <span class="badge bg-secondary">${item.level}</span>
                        ${item.category ? `<span class="badge bg-info ms-1">${item.category}</span>` : ''}
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `,
        projects: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.title}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${formatDate(item.start_date)} - ${item.is_current ? 'Present' : formatDate(item.end_date)}</p>
                ${item.technologies ? `<p class="mb-2"><strong>Technologies:</strong> ${item.technologies}</p>` : ''}
                <p class="mb-0">${item.description || ''}</p>
            </div>
        `,
        certifications: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.name}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.issuing_organization} | ${formatDate(item.issue_date)}</p>
                ${item.description ? `<p class="mb-0">${item.description}</p>` : ''}
            </div>
        `,
        languages: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-success me-2">${item.name}</span>
                        <span class="badge bg-secondary">${item.proficiency}</span>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `,
        awards: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.title}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.issuer} | ${formatDate(item.date)}</p>
                ${item.description ? `<p class="mb-0">${item.description}</p>` : ''}
            </div>
        `,
        references: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.name}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.title || ''} ${item.company ? 'at ' + item.company : ''}</p>
                
                <p class="mb-0">${item.email || ''} ${item.phone ? '| ' + item.phone : ''}</p>
            </div>
        `,
        publications: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.title}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.publisher || ''} | ${formatDate(item.publication_date)}</p>
                ${item.description ? `<p class="mb-0">${item.description}</p>` : ''}
            </div>
        `,
        volunteering: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-1">${item.role} at ${item.organization}</h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p class="text-muted small mb-2">${item.location || ''} | ${formatDate(item.start_date)} - ${item.is_current ? 'Present' : formatDate(item.end_date)}</p>
                ${item.description ? `<p class="mb-0">${item.description}</p>` : ''}
            </div>
        `,
        hobbies: `
            <div class="item-card" data-id="${item.id}">
                <div class="drag-handle"><i class="fas fa-grip-vertical"></i></div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-warning me-2">${item.name}</span>
                        ${item.category ? `<span class="badge bg-light text-dark">${item.category}</span>` : ''}
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary" onclick="editItem('${section}', ${item.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="confirmDelete('${section}', ${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `
    };

    return templates[section] || `<div class="item-card" data-id="${item.id}">Item ${item.id}</div>`;
}

// Initialize sortable
function initSortable(section) {
    const container = document.getElementById(`${section}List`);
    if (container) {
        new Sortable(container, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function(evt) {
                updateSortOrder(section);
            }
        });
    }
}

// Update sort order
function updateSortOrder(section) {
    const items = document.querySelectorAll(`#${section}List .item-card`);
    const order = Array.from(items).map((item, index) => ({
        id: item.dataset.id,
        sort_order: index + 1
    }));

    fetch(`/customer/resume/${resumeId}/${section}/sort`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ order })
    });
}

// Modal functions
function openModal(section, id = null) {
    const modalId = section === 'awards' ? 'awardsModal' : `${section}Modal`;
    const formId = section === 'awards' ? 'awardsForm' : `${section}Form`;
    const modalElement = document.getElementById(modalId);

    if (!modalElement) {
        console.error('Modal not found:', modalId);
        showToast('Modal not found', 'danger');
        return;
    }

    const modal = new bootstrap.Modal(modalElement);

    if (id) {
        // Edit mode - populate form
        fetch(`/customer/resume/${resumeId}/${section}/${id}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                populateForm(formId, data);
                const form = document.getElementById(formId);
                if (form) {
                    form.dataset.editId = id;
                }
                const titleElement = document.querySelector(`#${modalId} .modal-title`);
                if (titleElement) {
                    titleElement.textContent = `Edit ${section.charAt(0).toUpperCase() + section.slice(1)}`;
                }
            })
            .catch(error => {
                console.error('Error loading item data:', error);
                showToast('Error loading item data', 'danger');
            });
    } else {
        // Add mode - clear form
        const form = document.getElementById(formId);
        if (form) {
            form.reset();
            delete form.dataset.editId;
            // Clear all form inputs manually
            form.querySelectorAll('input, textarea, select').forEach(input => {
                if (input.type === 'checkbox') {
                    input.checked = false;
                } else {
                    input.value = '';
                }
                // Remove validation classes
                input.classList.remove('is-invalid');
            });
            // Remove validation error messages
            form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
        }
        const titleElement = document.querySelector(`#${modalId} .modal-title`);
        if (titleElement) {
            titleElement.textContent = `Add ${section.charAt(0).toUpperCase() + section.slice(1)}`;
        }
    }

    modal.show();
}

function editItem(section, id) {
    openModal(section, id);
}

function deleteItem(section, id) {
    fetch(`/customer/resume/${resumeId}/${section}/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadSectionData(section);
            updateProgress();
            showToast(`${section.charAt(0).toUpperCase() + section.slice(1)} deleted successfully!`, 'success');
        } else {
            showToast(data.message || 'Error deleting item', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Network error occurred', 'danger');
    });
}

// Form submission
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded for forms');
    // Basic info form
    document.getElementById('basicInfoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('_method', 'PUT');
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';

        fetch(`/customer/resume/${resumeId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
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
            if (data.success) {
                showToast('Basic information updated successfully!', 'success');
                updateProgress();
            } else {
                showToast(data.message || 'Error updating basic information', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Failed to update basic information', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });

    // Generic form submission for all sections
    const sections = ['experience', 'education', 'skills', 'projects', 'certifications', 'languages', 'awards', 'references', 'publications', 'volunteering', 'hobbies'];

    sections.forEach(section => {
        const formId = section === 'awards' ? 'awardsForm' : `${section}Form`;
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const editId = this.dataset.editId;
                const url = editId ?
                    `/customer/resume/${resumeId}/${section}/${editId}` :
                    `/customer/resume/${resumeId}/${section}`;

                // Convert checkbox values to boolean
                const checkboxes = this.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        formData.set(checkbox.name, '1');
                    } else {
                        formData.set(checkbox.name, '0');
                    }
                });

                if (editId) formData.append('_method', 'PUT');

                // Prevent double submission
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn.disabled) {
                    return;
                }

                console.log('Submitting form for section:', section);
                console.log('URL:', url);
                console.log('Edit ID:', editId);

                // Clear previous validation errors
                clearValidationErrors(this);

                // Show loading state
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';

                fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error(`HTTP ${response.status}: ${text}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.errors) {
                        // Validation errors
                        displayValidationErrors(this, data.errors);
                        showToast('Please fix the validation errors', 'danger');
                    } else if (data.success) {
                        const modalId = section === 'awards' ? 'awardsModal' : `${section}Modal`;
                        const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
                        if (modal) modal.hide();
                        this.reset();
                        delete this.dataset.editId;
                        loadSectionData(section);
                        updateProgress();
                        showToast(editId ? `${section.charAt(0).toUpperCase() + section.slice(1)} updated successfully!` : `${section.charAt(0).toUpperCase() + section.slice(1)} added successfully!`, 'success');
                    } else {
                        showToast(data.message || `Error saving ${section}`, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast(`Network error occurred. Please try again.`, 'danger');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                });
            });
        }
    });

    // Initialize - check for hash first, otherwise default to basic-info
    const initialHash = window.location.hash.substring(1);
    console.log('Initial hash on DOMContentLoaded:', initialHash);
    const initialSection = initialHash && document.getElementById(initialHash) ? initialHash : 'basic-info';
    console.log('Initial section to show:', initialSection);
    showSection(initialSection);
    updateProgress();
});

// Utility functions
function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
}

function populateForm(formId, data) {
    const form = document.getElementById(formId);
    if (!form) {
        console.error('Form not found:', formId);
        return;
    }
    Object.keys(data).forEach(key => {
        const input = form.querySelector(`[name="${key}"]`);
        if (input) {
            if (input.type === 'checkbox') {
                input.checked = data[key];
            } else if (input.type === 'date' && data[key]) {
                // Format date for HTML date input (YYYY-MM-DD)
                const date = new Date(data[key]);
                input.value = date.toISOString().split('T')[0];
            } else {
                input.value = data[key] || '';
            }
        }
    });
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    toast.style.cssText = 'top: 80px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        if (toast.parentElement) toast.remove();
    }, 4000);
}

function clearValidationErrors(form) {
    // Remove error classes and messages
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
}

function displayValidationErrors(form, errors) {
    Object.keys(errors).forEach(field => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.classList.add('is-invalid');
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            errorDiv.textContent = errors[field][0];
            input.parentNode.appendChild(errorDiv);
        }
    });
}

function confirmDelete(section, id, itemName = 'item') {
    if (window.Swal) {
        Swal.fire({
            title: 'Are you sure?',
            text: `You won't be able to revert this ${itemName}!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteItem(section, id);
            }
        });
    } else {
        if (confirm(`Are you sure you want to delete this ${itemName}?`)) {
            deleteItem(section, id);
        }
    }
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profilePreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Profile" class="rounded-circle" width="80" height="80" style="object-fit: cover;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function updateProgress() {
    // Calculate completion percentage based on filled sections
    let completed = 0;
    const total = 12; // Total sections

    // Check basic info
    const basicForm = document.getElementById('basicInfoForm');
    const requiredFields = basicForm.querySelectorAll('[required]');
    let basicCompleted = true;
    requiredFields.forEach(field => {
        if (!field.value.trim()) basicCompleted = false;
    });
    if (basicCompleted) completed++;

    // Check other sections (simplified - you can make this more sophisticated)
    const sections = ['experience', 'education', 'skills', 'projects', 'certifications', 'languages', 'awards', 'references', 'publications', 'volunteering', 'hobbies'];
    sections.forEach(section => {
        const list = document.getElementById(`${section}List`);
        if (list && list.children.length > 0) completed++;
    });

    const percentage = Math.round((completed / total) * 100);
    document.getElementById('completion-percentage').textContent = `${percentage}%`;
    document.getElementById('completion-bar').style.width = `${percentage}%`;
}
</script>
