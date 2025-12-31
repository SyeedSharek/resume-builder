@extends('layouts.resume')

@section('content')
<div class="cv-container">
    <div class="row g-0">
        <!-- Left Sidebar -->
        <div class="col-lg-4 sidebar-section">
            <div class="sidebar-content">
                <!-- Profile Section -->
                <div class="profile-section text-center">
                    <div class="profile-avatar">
                        <img src="https://placehold.co/120x120" alt="Profile" class="profile-img">
                    </div>
                    <h1 class="profile-name">Sarah Johnson</h1>
                    <p class="profile-title">UX/UI Designer</p>
                </div>

                <!-- Contact Section -->
                <div class="sidebar-block">
                    <h3 class="sidebar-heading">
                        <i class="fas fa-address-card"></i>
                        Contact Info
                    </h3>
                    <div class="contact-list">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>sarah.johnson@email.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+1 (555) 987-6543</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>San Francisco, CA</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-dribbble"></i>
                            <span>dribbble.com/sarahjohnson</span>
                        </div>
                        <div class="contact-item">
                            <i class="fab fa-behance"></i>
                            <span>behance.net/sarahjohnson</span>
                        </div>
                    </div>
                </div>

                <!-- Skills Section -->
                <div class="sidebar-block">
                    <h3 class="sidebar-heading">
                        <i class="fas fa-tools"></i>
                        Skills
                    </h3>
                    <div class="skills-container">
                        <div class="skill-item">
                            <div class="skill-header">
                                <span>UI Design</span>
                                <span class="skill-percent">95%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span>UX Research</span>
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span>Figma</span>
                                <span class="skill-percent">95%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span>Adobe XD</span>
                                <span class="skill-percent">85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span>Prototyping</span>
                                <span class="skill-percent">88%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 88%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Languages -->
                <div class="sidebar-block">
                    <h3 class="sidebar-heading">
                        <i class="fas fa-globe"></i>
                        Languages
                    </h3>
                    <div class="languages-list">
                        <div class="language-item">
                            <span class="lang-name">English</span>
                            <div class="lang-dots">
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                            </div>
                        </div>
                        <div class="language-item">
                            <span class="lang-name">Spanish</span>
                            <div class="lang-dots">
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </div>
                        </div>
                        <div class="language-item">
                            <span class="lang-name">French</span>
                            <div class="lang-dots">
                                <span class="dot active"></span>
                                <span class="dot active"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interests -->
                <div class="sidebar-block">
                    <h3 class="sidebar-heading">
                        <i class="fas fa-heart"></i>
                        Interests
                    </h3>
                    <div class="interests-tags">
                        <span class="interest-tag">Photography</span>
                        <span class="interest-tag">Travel</span>
                        <span class="interest-tag">Art</span>
                        <span class="interest-tag">Music</span>
                        <span class="interest-tag">Yoga</span>
                        <span class="interest-tag">Coffee</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8 main-section">
            <div class="main-content">
                <!-- Header -->
                <div class="main-header">
                    <div class="header-decoration"></div>
                    <h2 class="main-title">Professional Summary</h2>
                    <p class="main-summary">
                        Creative and detail-oriented UX/UI Designer with 6+ years of experience creating intuitive 
                        digital experiences. Passionate about user-centered design and transforming complex problems 
                        into elegant solutions that drive business growth and user satisfaction.
                    </p>
                </div>

                <!-- Experience -->
                <section class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-briefcase"></i>
                        Work Experience
                    </h2>
                    
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <h3 class="position">Senior UX/UI Designer</h3>
                                    <span class="company">TechVision Inc.</span>
                                    <span class="timeline-date">2022 - Present</span>
                                </div>
                                <ul class="timeline-achievements">
                                    <li>Led design system implementation across 5 product lines</li>
                                    <li>Increased user engagement by 35% through redesign initiatives</li>
                                    <li>Mentored 3 junior designers and established design review processes</li>
                                </ul>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <h3 class="position">UX Designer</h3>
                                    <span class="company">Digital Craft Studio</span>
                                    <span class="timeline-date">2020 - 2022</span>
                                </div>
                                <ul class="timeline-achievements">
                                    <li>Conducted user research and usability testing for 15+ projects</li>
                                    <li>Created wireframes and prototypes for mobile and web applications</li>
                                    <li>Collaborated with development teams using Agile methodology</li>
                                </ul>
                            </div>
                        </div>

                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <h3 class="position">Junior UI Designer</h3>
                                    <span class="company">StartupHub</span>
                                    <span class="timeline-date">2018 - 2020</span>
                                </div>
                                <ul class="timeline-achievements">
                                    <li>Designed user interfaces for 20+ mobile applications</li>
                                    <li>Created brand guidelines and visual identity systems</li>
                                    <li>Participated in client presentations and design critiques</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Education -->
                <section class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-graduation-cap"></i>
                        Education
                    </h2>
                    
                    <div class="education-grid">
                        <div class="education-card">
                            <h3 class="degree">Bachelor of Fine Arts</h3>
                            <p class="institution">California Institute of Design</p>
                            <span class="edu-date">2014 - 2018</span>
                            <p class="edu-details">Major in Digital Media Design, Magna Cum Laude</p>
                        </div>
                        
                        <div class="education-card">
                            <h3 class="degree">UX Design Certificate</h3>
                            <p class="institution">Google UX Design Professional</p>
                            <span class="edu-date">2021</span>
                            <p class="edu-details">Advanced certification in user experience design</p>
                        </div>
                    </div>
                </section>

                <!-- Projects -->
                <section class="content-section">
                    <h2 class="section-title">
                        <i class="fas fa-rocket"></i>
                        Featured Projects
                    </h2>
                    
                    <div class="projects-grid">
                        <div class="project-card">
                            <div class="project-header">
                                <h3 class="project-title">FinanceApp Redesign</h3>
                                <span class="project-type">Mobile App</span>
                            </div>
                            <p class="project-desc">Complete redesign of a financial management app, focusing on improving user onboarding and transaction visualization.</p>
                            <div class="project-tags">
                                <span class="tag">User Research</span>
                                <span class="tag">Prototyping</span>
                                <span class="tag">iOS Design</span>
                            </div>
                        </div>
                        
                        <div class="project-card">
                            <div class="project-header">
                                <h3 class="project-title">E-commerce Platform</h3>
                                <span class="project-type">Web Design</span>
                            </div>
                            <p class="project-desc">Designed a comprehensive e-commerce platform with focus on conversion optimization and accessibility standards.</p>
                            <div class="project-tags">
                                <span class="tag">Web Design</span>
                                <span class="tag">A/B Testing</span>
                                <span class="tag">Accessibility</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.cv-container{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;padding:0}.sidebar-section{background:#2c3e50;color:#ecf0f1;min-height:100vh}.main-section{background:#fff;min-height:100vh}.sidebar-content{padding:2rem 1.5rem}.profile-section{margin-bottom:2rem}.profile-avatar{margin-bottom:1rem}.profile-img{width:120px;height:120px;border-radius:50%;border:4px solid #3498db;object-fit:cover}.profile-name{font-size:1.5rem;font-weight:700;margin:1rem 0 0.5rem;color:#fff}.profile-title{color:#3498db;font-size:1rem;font-weight:500;margin-bottom:0}.sidebar-block{margin-bottom:2rem;padding-bottom:1.5rem;border-bottom:1px solid #34495e}.sidebar-heading{font-size:1rem;font-weight:600;color:#3498db;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem}.sidebar-heading i{font-size:0.9rem}.contact-list .contact-item{display:flex;align-items:center;margin-bottom:0.8rem;font-size:0.85rem}.contact-item i{width:18px;color:#3498db;margin-right:0.8rem;font-size:0.8rem}.skill-item{margin-bottom:1rem}.skill-header{display:flex;justify-content:space-between;margin-bottom:0.4rem;font-size:0.85rem}.skill-percent{color:#3498db;font-weight:600}.skill-bar{height:6px;background:#34495e;border-radius:3px;overflow:hidden}.skill-progress{height:100%;background:linear-gradient(90deg,#3498db,#2980b9);border-radius:3px;transition:width 0.3s ease}.language-item{display:flex;justify-content:space-between;align-items:center;margin-bottom:0.8rem}.lang-name{font-size:0.85rem}.lang-dots{display:flex;gap:0.3rem}.dot{width:8px;height:8px;border-radius:50%;background:#34495e;transition:background 0.3s}.dot.active{background:#3498db}.interests-tags{display:flex;flex-wrap:wrap;gap:0.5rem}.interest-tag{background:#34495e;color:#ecf0f1;padding:0.3rem 0.8rem;border-radius:15px;font-size:0.75rem;border:1px solid #3498db}.main-content{padding:2rem}.main-header{margin-bottom:2rem;position:relative}.header-decoration{width:60px;height:4px;background:linear-gradient(90deg,#3498db,#2980b9);margin-bottom:1rem;border-radius:2px}.main-title{font-size:1.8rem;font-weight:700;color:#2c3e50;margin-bottom:1rem}.main-summary{font-size:1rem;color:#5d6d7e;line-height:1.7}.content-section{margin-bottom:2.5rem}.section-title{font-size:1.4rem;font-weight:700;color:#2c3e50;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.8rem}.section-title i{color:#3498db}.timeline{position:relative;padding-left:2rem}.timeline::before{content:'';position:absolute;left:0.5rem;top:0;bottom:0;width:2px;background:#3498db}.timeline-item{position:relative;margin-bottom:2rem}.timeline-marker{position:absolute;left:-2rem;top:0.5rem;width:12px;height:12px;background:#3498db;border-radius:50%;border:3px solid #fff}.timeline-content{background:#f8f9fa;padding:1.5rem;border-radius:8px;border-left:4px solid #3498db}.timeline-header{margin-bottom:1rem}.position{font-size:1.1rem;font-weight:600;color:#2c3e50;margin-bottom:0.3rem}.company{color:#3498db;font-weight:500;display:block;margin-bottom:0.5rem}.timeline-date{background:#3498db;color:#fff;padding:0.2rem 0.8rem;border-radius:12px;font-size:0.8rem;font-weight:500}.timeline-achievements{margin:0;padding-left:1.2rem}.timeline-achievements li{margin-bottom:0.5rem;color:#5d6d7e}.education-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1.5rem}.education-card{background:#f8f9fa;padding:1.5rem;border-radius:8px;border-top:4px solid #3498db}.degree{font-size:1.1rem;font-weight:600;color:#2c3e50;margin-bottom:0.5rem}.institution{color:#3498db;font-weight:500;margin-bottom:0.5rem}.edu-date{background:#3498db;color:#fff;padding:0.2rem 0.8rem;border-radius:12px;font-size:0.8rem;font-weight:500}.edu-details{color:#5d6d7e;font-size:0.9rem;margin:0.8rem 0 0}.projects-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem}.project-card{background:#f8f9fa;padding:1.5rem;border-radius:8px;border-left:4px solid #e74c3c;transition:transform 0.3s ease}.project-card:hover{transform:translateY(-2px)}.project-header{display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem}.project-title{font-size:1rem;font-weight:600;color:#2c3e50;margin-bottom:0.3rem}.project-type{background:#e74c3c;color:#fff;padding:0.2rem 0.8rem;border-radius:12px;font-size:0.75rem;font-weight:500}.project-desc{color:#5d6d7e;font-size:0.9rem;line-height:1.6;margin-bottom:1rem}.project-tags{display:flex;flex-wrap:wrap;gap:0.5rem}.tag{background:#ecf0f1;color:#2c3e50;padding:0.2rem 0.6rem;border-radius:10px;font-size:0.75rem;border:1px solid #bdc3c7}@media (max-width:991px){.cv-container{padding:1rem}.sidebar-section{min-height:auto}.main-section{min-height:auto}.sidebar-content,.main-content{padding:1.5rem}.timeline{padding-left:1.5rem}.timeline::before{left:0.3rem}.timeline-marker{left:-1.7rem}}@media (max-width:768px){.cv-container{padding:0.5rem}.sidebar-content,.main-content{padding:1rem}.projects-grid,.education-grid{grid-template-columns:1fr}.main-title{font-size:1.5rem}.profile-name{font-size:1.3rem}}
</style>
@endpush