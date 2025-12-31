@extends('layouts.resume')

@section('content')
<div class="cv-wrapper">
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
                        'achievements' => $exp['achievements'] ?? []
                    ];
                }, $rawData['experience'] ?? []),
                'education' => $rawData['education'] ?? [],
                'skills' => array_merge(
                    $rawData['skills']['frontend'] ?? [],
                    $rawData['skills']['backend'] ?? [],
                    $rawData['skills']['tools'] ?? []
                ),
                'languages' => $rawData['languages'] ?? [],
                'certifications' => $rawData['certifications'] ?? []
            ];
        @endphp

        <!-- Header -->
        <header class="cv-header">
            <div class="container">
                <div class="header-content">
                    <div class="profile-section">
                        <div class="profile-image-container">
                            <div class="profile-ring"></div>
                            <img src="{{ $data['personal']['photo'] ?: 'https://placehold.co/140x140' }}" alt="Profile" class="profile-image">
                        </div>
                    </div>
                    <div class="profile-info">
                        <h1 class="profile-name">{{ $data['personal']['name'] ?: 'Your Name' }}</h1>
                        <p class="profile-role">{{ $data['personal']['title'] ?: 'Your Title' }}</p>
                        <p class="profile-description">{{ $data['personal']['summary'] ?: 'Your professional summary' }}</p>
                        
                        <div class="contact-links">
                            @if($data['contact']['email'] ?? false)
                            <a href="mailto:{{ $data['contact']['email'] }}" class="contact-link">
                                <i class="fas fa-envelope contact-icon"></i>
                                {{ $data['contact']['email'] }}
                            </a>
                            @endif
                            @if($data['contact']['phone'] ?? false)
                            <a href="tel:{{ $data['contact']['phone'] }}" class="contact-link">
                                <i class="fas fa-phone contact-icon"></i>
                                {{ $data['contact']['phone'] }}
                            </a>
                            @endif
                            @if($data['contact']['linkedin'] ?? false)
                            <a href="{{ $data['contact']['linkedin'] }}" class="contact-link">
                                <i class="fab fa-linkedin contact-icon"></i>
                                LinkedIn
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="cv-main">
            <div class="container">
                <div class="content-grid">
                    <div class="main-content">
                        <!-- Experience Section -->
                        @if(count($data['experience']) > 0)
                        <section class="section">
                            <div class="section-header">
                                <div class="section-number">01</div>
                                <h2 class="section-title">Experience</h2>
                            </div>
                            
                            <div class="experience-list">
                                @foreach($data['experience'] as $exp)
                                <div class="experience-item">
                                    <div class="experience-period">{{ $exp['start_date'] }} - {{ $exp['end_date'] ?: 'Present' }}</div>
                                    <div class="experience-content">
                                        <h3 class="experience-title">{{ $exp['position'] }}</h3>
                                        <div class="experience-company">{{ $exp['company'] }}</div>
                                        @if(count($exp['achievements']) > 0)
                                        <ul class="experience-highlights">
                                            @foreach($exp['achievements'] as $achievement)
                                            <li>{{ $achievement }}</li>
                                            @endforeach
                                        </ul>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </section>
                        @endif

                        <!-- Education Section -->
                        @if(count($data['education']) > 0)
                        <section class="section">
                            <div class="section-header">
                                <div class="section-number">02</div>
                                <h2 class="section-title">Education</h2>
                            </div>
                            
                            <div class="education-list">
                                @foreach($data['education'] as $edu)
                                <div class="education-item">
                                    <div class="education-period">{{ $edu['start_date'] ?? '' }} - {{ $edu['end_date'] ?? '' }}</div>
                                    <div class="education-content">
                                        <h3 class="education-degree">{{ $edu['degree'] ?? '' }}</h3>
                                        <div class="education-school">{{ $edu['institution'] ?? '' }}</div>
                                        @if($edu['gpa'] ?? false)
                                        <div class="education-details">GPA: {{ $edu['gpa'] }}</div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </section>
                        @endif
                    </div>

                    <div class="sidebar-content">
                        <!-- Skills Section -->
                        @if(count($data['skills']) > 0)
                        <section class="section">
                            <div class="section-header">
                                <div class="section-number">03</div>
                                <h2 class="section-title">Skills</h2>
                            </div>
                            
                            <div class="skills-grid">
                                <div class="skill-category">
                                    <div class="skill-tags">
                                        @foreach($data['skills'] as $skill)
                                        <span class="skill-tag">{{ $skill['name'] ?? $skill }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </section>
                        @endif

                        <!-- Certifications Section -->
                        @if(count($data['certifications']) > 0)
                        <section class="section">
                            <div class="section-header">
                                <div class="section-number">04</div>
                                <h2 class="section-title">Certifications</h2>
                            </div>
                            
                            <div class="certifications-list">
                                @foreach($data['certifications'] as $cert)
                                <div class="certification-item">
                                    <div>
                                        <div class="certification-name">{{ $cert['name'] ?? '' }}</div>
                                        <div class="certification-issuer">{{ $cert['issuer'] ?? '' }}</div>
                                    </div>
                                    <div class="certification-year">{{ $cert['date'] ?? '' }}</div>
                                </div>
                                @endforeach
                            </div>
                        </section>
                        @endif

                        <!-- Languages Section -->
                        @if(count($data['languages']) > 0)
                        <section class="section">
                            <div class="section-header">
                                <div class="section-number">05</div>
                                <h2 class="section-title">Languages</h2>
                            </div>
                            
                            <div class="languages-list">
                                @foreach($data['languages'] as $lang)
                                <div class="language-item">
                                    <span class="language-name">{{ $lang['name'] ?? '' }}</span>
                                    <span class="language-level">{{ $lang['level'] ?? '' }}</span>
                                </div>
                                @endforeach
                            </div>
                        </section>
                        @endif
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="cv-footer">
            <div class="container">
                <div class="footer-decoration"></div>
                <p class="footer-text">Available for new opportunities • Open to relocation</p>
            </div>
        </footer>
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
*{margin:0;padding:0;box-sizing:border-box}.cv-wrapper{font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;line-height:1.6;color:#1a1a1a;background:#fafafa;min-height:100vh}.container{max-width:1200px;margin:0 auto;padding:0 2rem}.cv-header{background:#fff;padding:4rem 0;position:relative}.cv-header::before{content:'';position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,#e5e5e5,transparent)}.header-content{display:flex;align-items:center;gap:3rem}.profile-section{flex-shrink:0}.profile-image-container{position:relative;display:inline-block}.profile-ring{position:absolute;top:-8px;left:-8px;right:-8px;bottom:-8px;border:2px solid #f0f0f0;border-radius:50%;animation:rotate 20s linear infinite}.profile-image{width:140px;height:140px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 4px 20px rgba(0,0,0,0.1)}.profile-info{flex:1}.profile-name{font-size:3rem;font-weight:300;letter-spacing:-0.02em;margin-bottom:0.5rem;color:#1a1a1a}.profile-role{font-size:1.2rem;color:#666;margin-bottom:1.5rem;font-weight:400}.profile-description{font-size:1.1rem;color:#4a4a4a;margin-bottom:2rem;max-width:500px;line-height:1.7}.contact-links{display:flex;flex-wrap:wrap;gap:1.5rem}.contact-link{display:flex;align-items:center;gap:0.5rem;text-decoration:none;color:#666;font-size:0.9rem;transition:color 0.2s ease}.contact-link:hover{color:#1a1a1a}.contact-icon{font-size:1rem}.cv-main{background:#fff;padding:4rem 0}.content-grid{display:grid;grid-template-columns:2fr 1fr;gap:4rem}.section{margin-bottom:3rem}.section-header{display:flex;align-items:center;gap:1rem;margin-bottom:2rem}.section-number{font-size:0.8rem;font-weight:600;color:#999;letter-spacing:0.1em;min-width:30px}.section-title{font-size:1.5rem;font-weight:400;color:#1a1a1a;letter-spacing:-0.01em}.experience-list,.education-list{space-y:2rem}.experience-item,.education-item{padding:1.5rem 0;border-bottom:1px solid #f0f0f0;display:flex;gap:2rem}.experience-period,.education-period{flex-shrink:0;width:120px;font-size:0.85rem;color:#999;font-weight:500;letter-spacing:0.05em}.experience-content,.education-content{flex:1}.experience-title,.education-degree{font-size:1.1rem;font-weight:600;color:#1a1a1a;margin-bottom:0.3rem}.experience-company,.education-school{color:#666;margin-bottom:1rem;font-weight:500}.education-details{color:#999;font-size:0.9rem;margin-top:0.5rem}.experience-highlights{list-style:none;space-y:0.5rem}.experience-highlights li{position:relative;padding-left:1rem;color:#4a4a4a;font-size:0.95rem}.experience-highlights li::before{content:'•';position:absolute;left:0;color:#ccc}.skills-grid{display:grid;gap:2rem}.skill-category{border-bottom:1px solid #f0f0f0;padding-bottom:1.5rem}.skill-category-title{font-size:0.9rem;font-weight:600;color:#1a1a1a;margin-bottom:1rem;letter-spacing:0.05em}.skill-tags{display:flex;flex-wrap:wrap;gap:0.5rem}.skill-tag{background:#f5f5f5;color:#4a4a4a;padding:0.4rem 0.8rem;border-radius:20px;font-size:0.8rem;font-weight:500;border:1px solid transparent;transition:all 0.2s ease}.skill-tag:hover{background:#eee;border-color:#ddd}.achievements-list{display:grid;gap:1.5rem}.achievement-item{text-align:center;padding:1.5rem;background:#f9f9f9;border-radius:8px;transition:transform 0.2s ease}.achievement-item:hover{transform:translateY(-2px)}.achievement-metric{font-size:2rem;font-weight:300;color:#1a1a1a;margin-bottom:0.5rem}.achievement-description{font-size:0.85rem;color:#666;line-height:1.5}.certifications-list,.languages-list{space-y:1rem}.certification-item,.language-item{display:flex;justify-content:space-between;align-items:center;padding:0.8rem 0;border-bottom:1px solid #f5f5f5}.certification-name,.language-name{font-weight:500;color:#1a1a1a}.certification-issuer{color:#666;font-size:0.85rem}.certification-year,.language-level{color:#999;font-size:0.8rem;font-weight:500}.cv-footer{background:#f9f9f9;padding:2rem 0;text-align:center}.footer-decoration{width:40px;height:2px;background:#ddd;margin:0 auto 1rem;border-radius:1px}.footer-text{color:#999;font-size:0.9rem}@keyframes rotate{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}@media (max-width:1024px){.content-grid{grid-template-columns:1fr;gap:2rem}.container{padding:0 1.5rem}}@media (max-width:768px){.header-content{flex-direction:column;text-align:center;gap:2rem}.profile-name{font-size:2.5rem}.contact-links{justify-content:center}.experience-item,.education-item{flex-direction:column;gap:0.5rem}.experience-period,.education-period{width:auto;margin-bottom:0.5rem}.cv-main,.cv-header{padding:2rem 0}.container{padding:0 1rem}}
</style>
@endpush