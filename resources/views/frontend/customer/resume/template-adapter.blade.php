@php
// Template data adapter - converts resume data to template format
$first_name = $resume->first_name ?? 'John';
$last_name = $resume->last_name ?? 'Doe';
$full_name = trim($first_name . ' ' . $last_name);
$job_title = $resume->resumeExperiences->first()->job_title ?? 'Professional';
$email = $resume->email ?? 'john.doe@example.com';
$phone = $resume->phone ?? '+1-234-567-8900';
$address = $resume->address ?? '123 Main Street';
$city = $resume->city ?? 'New York';
$country = $resume->country ?? 'USA';
$website = $resume->website_url ?? 'www.johndoe.com';
$summary = $resume->summary ?? 'Experienced professional with a proven track record of success in delivering high-quality results. Passionate about innovation and continuous learning.';

// Education data
$education = $resume->resumeEducations->count() > 0 ? $resume->resumeEducations : collect([
    (object)[
        'degree' => 'Bachelor of Science',
        'institution' => 'University of Technology',
        'field_of_study' => 'Computer Science',
        'start_date' => now()->subYears(4),
        'end_date' => now()->subYears(1),
        'is_current' => false,
        'description' => 'Graduated with honors. Relevant coursework in software engineering, data structures, and algorithms.'
    ]
]);

// Experience data
$experience = $resume->resumeExperiences->count() > 0 ? $resume->resumeExperiences : collect([
    (object)[
        'job_title' => 'Senior Software Engineer',
        'company_name' => 'Tech Solutions Inc.',
        'location' => 'New York, NY',
        'start_date' => now()->subYears(2),
        'end_date' => null,
        'is_current' => true,
        'description' => 'Led development of scalable web applications serving 100,000+ users. Implemented CI/CD pipelines and mentored junior developers.'
    ]
]);

// Skills data
$skills = $resume->resumeSkills->count() > 0 ? $resume->resumeSkills->pluck('name') : collect([
    'JavaScript', 'Python', 'React', 'Node.js', 'SQL', 'AWS'
]);

// Languages data
$languages = $resume->resumeLanguages->count() > 0 ? $resume->resumeLanguages : collect([
    (object)['name' => 'English', 'proficiency' => 'native'],
    (object)['name' => 'Spanish', 'proficiency' => 'intermediate']
]);

// References data
$references = $resume->resumeReferences->count() > 0 ? $resume->resumeReferences : collect([
    (object)[
        'name' => 'Sarah Johnson',
        'title' => 'Senior Manager',
        'company' => 'Tech Solutions Inc.',
        'email' => 'sarah.johnson@techsolutions.com',
        'phone' => '+1-555-123-4567'
    ]
]);
@endphp

@include('frontend.page.html.' . $currentTemplateId)