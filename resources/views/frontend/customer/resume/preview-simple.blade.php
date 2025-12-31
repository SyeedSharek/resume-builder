<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', ($resume->first_name ?? '') . ' ' . ($resume->last_name ?? '') . ' - Resume | talent-Hub')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Arial', sans-serif; }
        .resume-container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .section-title { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px; margin-bottom: 15px; }
        .contact-info { font-size: 14px; color: #666; }
        .job-title { font-weight: bold; color: #2c3e50; }
        .company { color: #7f8c8d; }
        .date { color: #3498db; font-size: 14px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="resume-container">
        <!-- Header -->
        <div class="text-center mb-4">
            <h1>{{ $resume->first_name }} {{ $resume->last_name }}</h1>
            <div class="contact-info">
                {{ $resume->email }}
                @if($resume->phone) | {{ $resume->phone }} @endif
                @if($resume->address) | {{ $resume->address }} @endif
            </div>
        </div>

        <!-- Summary -->
        @if($resume->summary)
        <div class="mb-4">
            <h3 class="section-title">Professional Summary</h3>
            <p>{{ $resume->summary }}</p>
        </div>
        @endif

        <!-- Experience -->
        @if($resume->resumeExperiences && $resume->resumeExperiences->count() > 0)
        <div class="mb-4">
            <h3 class="section-title">Work Experience</h3>
            @foreach($resume->resumeExperiences as $exp)
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="job-title">{{ $exp->job_title }}</div>
                        <div class="company">{{ $exp->company_name }}</div>
                    </div>
                    <div class="date">
                        {{ $exp->start_date ? date('M Y', strtotime($exp->start_date)) : '' }} - 
                        {{ $exp->is_current ? 'Present' : ($exp->end_date ? date('M Y', strtotime($exp->end_date)) : '') }}
                    </div>
                </div>
                @if($exp->description)
                <p class="mt-2">{{ $exp->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <!-- Education -->
        @if($resume->resumeEducations && $resume->resumeEducations->count() > 0)
        <div class="mb-4">
            <h3 class="section-title">Education</h3>
            @foreach($resume->resumeEducations as $edu)
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="job-title">{{ $edu->degree }}</div>
                        <div class="company">{{ $edu->institution }}</div>
                    </div>
                    <div class="date">
                        {{ $edu->start_date ? date('Y', strtotime($edu->start_date)) : '' }} - 
                        {{ $edu->is_current ? 'Present' : ($edu->end_date ? date('Y', strtotime($edu->end_date)) : '') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Skills -->
        @if($resume->resumeSkills && $resume->resumeSkills->count() > 0)
        <div class="mb-4">
            <h3 class="section-title">Skills</h3>
            <div>
                @foreach($resume->resumeSkills as $skill)
                <span class="badge bg-primary me-2 mb-1">{{ $skill->name }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="no-print mt-4 text-center">
            <a href="{{ route('customer.resume.edit', $resume->id) }}" class="btn btn-primary me-2">Edit Resume</a>
            <button onclick="window.print()" class="btn btn-success">Print/Save PDF</button>
        </div>
    </div>
</body>
</html>