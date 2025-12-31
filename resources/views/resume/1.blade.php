@extends('layouts.resume')

@section('content')
<div class="container">
    @if(isset($resumeData))
        @php 
            $rawData = json_decode($resumeData, true);
            $data = [
                'personal' => [
                    'name' => $rawData['personal_info']['name'] ?? '',
                    'title' => $rawData['personal_info']['title'] ?? '',
                    'summary' => $rawData['personal_info']['summary'] ?? '',
                    'photo' => $rawData['personal_info']['profile_image'] ?? ''
                ],
                'contact' => $rawData['personal_info']['contact'] ?? [],
                'experience' => array_map(function($exp) {
                    return [
                        'position' => $exp['job_title'] ?? '',
                        'company' => $exp['company'] ?? '',
                        'start_date' => $exp['start_date'] ?? '',
                        'end_date' => $exp['end_date'] ?? '',
                        'description' => implode('. ', $exp['achievements'] ?? [])
                    ];
                }, $rawData['experience'] ?? []),
                'education' => $rawData['education'] ?? [],
                'skills' => array_merge(
                    $rawData['skills']['frontend'] ?? [],
                    $rawData['skills']['backend'] ?? [],
                    $rawData['skills']['tools'] ?? []
                ),
                'languages' => array_map(function($lang) {
                    return [
                        'name' => $lang['name'] ?? '',
                        'level' => $lang['proficiency'] ?? 0
                    ];
                }, $rawData['languages'] ?? [])
            ];
        @endphp
        
        <!-- Header Section -->
        <div class="cv-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="name">{{ $data['personal']['name'] ?? 'Your Name' }}</h1>
                    <h2 class="title">{{ $data['personal']['title'] ?? 'Your Title' }}</h2>
                    <p class="summary">{{ $data['personal']['summary'] ?? 'Your professional summary' }}</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="profile-img">
                        <img src="{{ $data['personal']['photo'] ?? 'https://placehold.co/150x150' }}" alt="Profile" class="rounded-circle">
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <!-- Experience Section -->
                @if(isset($data['experience']) && count($data['experience']) > 0)
                <section class="cv-section">
                    <h3 class="section-title">Professional Experience</h3>
                    @foreach($data['experience'] as $exp)
                    <div class="experience-item">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="job-title">{{ $exp['position'] ?? '' }}</h4>
                                <h5 class="company">{{ $exp['company'] ?? '' }}</h5>
                            </div>
                            <span class="date-range">{{ $exp['start_date'] ?? '' }} - {{ $exp['end_date'] ?? 'Present' }}</span>
                        </div>
                        @if(isset($exp['description']))
                        <p>{{ $exp['description'] }}</p>
                        @endif
                    </div>
                    @endforeach
                </section>
                @endif

                <!-- Education Section -->
                @if(isset($data['education']) && count($data['education']) > 0)
                <section class="cv-section">
                    <h3 class="section-title">Education</h3>
                    @foreach($data['education'] as $edu)
                    <div class="education-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4 class="degree">{{ $edu['degree'] ?? '' }}</h4>
                                <h5 class="institution">{{ $edu['institution'] ?? '' }}</h5>
                            </div>
                            <span class="date-range">{{ $edu['start_date'] ?? '' }} - {{ $edu['end_date'] ?? '' }}</span>
                        </div>
                    </div>
                    @endforeach
                </section>
                @endif
            </div>

            <div class="col-md-4">
                <!-- Contact Info -->
                <section class="cv-section sidebar">
                    <h3 class="section-title">Contact</h3>
                    @if(isset($data['contact']['email']))
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $data['contact']['email'] }}</span>
                    </div>
                    @endif
                    @if(isset($data['contact']['phone']))
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>{{ $data['contact']['phone'] }}</span>
                    </div>
                    @endif
                    @if(isset($data['contact']['address']))
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $data['contact']['address'] }}</span>
                    </div>
                    @endif
                    @if(isset($data['contact']['linkedin']))
                    <div class="contact-item">
                        <i class="fab fa-linkedin"></i>
                        <span>{{ $data['contact']['linkedin'] }}</span>
                    </div>
                    @endif
                </section>

                <!-- Skills Section -->
                @if(isset($data['skills']) && count($data['skills']) > 0)
                <section class="cv-section sidebar">
                    <h3 class="section-title">Skills</h3>
                    <div class="skills-list">
                        @foreach($data['skills'] as $skill)
                        <span class="skill-tag">{{ $skill['name'] ?? $skill }}</span>
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- Languages Section -->
                @if(isset($data['languages']) && count($data['languages']) > 0)
                <section class="cv-section sidebar">
                    <h3 class="section-title">Languages</h3>
                    @foreach($data['languages'] as $lang)
                    <div class="language-item">
                        <span class="language">{{ $lang['name'] ?? $lang }}</span>
                        @if(isset($lang['level']))
                        <div class="progress">
                            <div class="progress-bar" style="width: {{ $lang['level'] }}%"></div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </section>
                @endif
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <h3>No resume data available</h3>
            <p>Please provide resume data to preview.</p>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.container{background:#fff;margin:20px auto;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,0.1);padding:40px;max-width:1200px}.cv-header{border-bottom:3px solid #007bff;padding-bottom:30px;margin-bottom:30px}.name{font-size:2.5rem;font-weight:700;color:#2c3e50;margin-bottom:5px}.title{font-size:1.3rem;color:#007bff;font-weight:600;margin-bottom:15px}.summary{font-size:1rem;color:#6c757d;line-height:1.6}.profile-img img{width:120px;height:120px;object-fit:cover;border:4px solid #007bff}.cv-section{margin-bottom:35px}.section-title{font-size:1.4rem;font-weight:700;color:#2c3e50;border-bottom:2px solid #007bff;padding-bottom:8px;margin-bottom:20px}.sidebar .section-title{font-size:1.2rem;border-bottom:2px solid #e9ecef}.experience-item,.education-item{margin-bottom:25px;padding:20px;background:#f8f9fa;border-left:4px solid #007bff;border-radius:0 8px 8px 0}.job-title,.degree{font-size:1.1rem;font-weight:600;color:#2c3e50;margin-bottom:5px}.company,.institution{font-size:1rem;color:#007bff;font-weight:500;margin-bottom:10px}.date-range{background:#007bff;color:white;padding:4px 12px;border-radius:20px;font-size:0.85rem;font-weight:500}.achievements{margin-bottom:0;padding-left:20px}.achievements li{margin-bottom:8px;color:#495057}.contact-item{display:flex;align-items:center;margin-bottom:12px;padding:8px 0}.contact-item i{width:20px;color:#007bff;margin-right:12px}.skill-category{margin-bottom:20px}.skill-category h6{color:#2c3e50;font-weight:600;margin-bottom:10px}.skills-list{display:flex;flex-wrap:wrap;gap:8px}.skill-tag{background:linear-gradient(135deg,#007bff,#0056b3);color:white;padding:4px 12px;border-radius:15px;font-size:0.8rem;font-weight:500}.language-item{margin-bottom:15px}.language{font-weight:600;color:#2c3e50;font-size:0.9rem}.progress{height:6px;background:#e9ecef;border-radius:3px;margin-top:5px}.progress-bar{background:linear-gradient(90deg,#007bff,#0056b3);border-radius:3px;height:100%;transition:width 0.3s ease}@media (max-width:768px){.container{margin:10px;padding:20px}.name{font-size:2rem}.cv-header{text-align:center}.profile-img{text-align:center;margin-top:20px}.date-range{margin-top:10px}}
</style>
@endpush