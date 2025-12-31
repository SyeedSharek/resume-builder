@extends('frontend.layout.app')

@section('title', 'AI-Powered Career Platform - Build, Learn, Hire')

@push('styles')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --light-bg: #f8fafc;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px -3px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
        }

        .hero-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
            opacity: 0.4;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #ffffff 0%, #f0f8ff 50%, #e6f3ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            position: relative;
        }

        .hero-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #f093fb, #f5576c);
            border-radius: 2px;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            opacity: 0.95;
            margin-bottom: 3rem;
            line-height: 1.7;
            font-weight: 300;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .user-type-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin: 4rem 0;
        }

        .user-type-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .user-type-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .user-type-card:hover::before {
            left: 100%;
        }

        .user-type-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(255, 255, 255, 0.5);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .user-type-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 2rem;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .user-type-icon::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(135deg, #fff, #f0f8ff);
            border-radius: 50%;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .user-type-card:hover .user-type-icon::before {
            opacity: 0.3;
        }

        .user-type-card:hover .user-type-icon {
            transform: scale(1.1) rotate(5deg);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.4), rgba(255, 255, 255, 0.2));
        }

        .user-type-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .user-type-description {
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .btn-primary-gradient {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(240, 147, 251, 0.4);
        }

        .btn-primary-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary-gradient:hover::before {
            left: 100%;
        }

        .btn-primary-gradient:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(240, 147, 251, 0.6);
            color: white;
        }

        .features-section {
            padding: 5rem 0;
            background: var(--light-bg);
        }

        .feature-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 2.5rem;
            text-align: center;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 1.5rem;
            background: var(--success-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .feature-description {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .stats-section {
            padding: 5rem 0;
            background: var(--dark-gradient);
            color: white;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            display: block;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .testimonial-section {
            padding: 5rem 0;
            background: white;
        }

        .testimonial-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            transition: var(--transition);
        }

        .testimonial-card:hover {
            box-shadow: var(--shadow-lg);
        }

        .testimonial-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 1rem;
            object-fit: cover;
        }

        .testimonial-info h5 {
            margin: 0;
            color: var(--text-primary);
            font-weight: 600;
        }

        .testimonial-info small {
            color: var(--text-secondary);
        }

        .testimonial-content {
            color: var(--text-secondary);
            line-height: 1.6;
            font-style: italic;
        }

        .pricing-section {
            padding: 5rem 0;
            background: var(--light-bg);
        }

        .pricing-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 2.5rem;
            text-align: center;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            height: 100%;
            position: relative;
        }

        .pricing-card.featured {
            border: 2px solid #667eea;
            transform: scale(1.05);
        }

        .pricing-card.featured::before {
            content: 'Most Popular';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--secondary-gradient);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .pricing-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-5px);
        }

        .price-tag {
            margin-bottom: 2rem;
        }

        .price-tag h2 {
            font-size: 3rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
        }

        .price-tag span {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .plan-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 2rem;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }

        .features-list li {
            padding: 0.75rem 0;
            display: flex;
            align-items: center;
            color: var(--text-secondary);
        }

        .features-list li i {
            margin-right: 0.75rem;
            width: 20px;
        }

        .features-list li i.fa-check {
            color: #10b981;
        }

        .features-list li i.fa-times {
            color: #ef4444;
        }

        .cta-section {
            padding: 5rem 0;
            background: var(--primary-gradient);
            color: white;
            text-align: center;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .section-subtitle {
            font-size: 1.25rem;
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .user-type-cards {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .pricing-card.featured {
                transform: none;
            }

            .pricing-card.featured:hover {
                transform: translateY(-5px);
            }
        }

        @media (max-width: 992px) and (min-width: 769px) {
            .user-type-cards {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.5rem;
            }

            .user-type-card {
                padding: 2rem;
            }

            .user-type-title {
                font-size: 1.4rem;
            }

            .user-type-description {
                font-size: 0.9rem;
            }
        }

        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .scroll-animate.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-1 {
            transition-delay: 0.1s;
        }

        .delay-2 {
            transition-delay: 0.2s;
        }

        .delay-3 {
            transition-delay: 0.3s;
        }

        .delay-4 {
            transition-delay: 0.4s;
        }

        .showcase-section {
            padding: 5rem 0;
            background: white;
        }

        .showcase-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            height: 100%;
        }

        .showcase-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .template-preview {
            width: 100%;
            height: 200px;
            background: var(--light-bg);
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .course-image {
            width: 100%;
            height: 150px;
            background: var(--success-gradient);
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .job-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .company-logo {
            width: 50px;
            height: 50px;
            background: var(--light-bg);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .recruiter-logo {
            width: 80px;
            height: 80px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
        }

        .job-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .course-price {
            font-weight: 600;
            color: var(--primary-color);
        }

        .recruiter-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .recruiter-stat {
            text-align: center;
        }

        .recruiter-stat-number {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--primary-color);
            display: block;
        }

        .recruiter-stat-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .hero-visual-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 400px;
        }

        .hero-main-image {
            max-width: 500px;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.2));
            animation: float 6s ease-in-out infinite;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.6;
        }

        .shape-1 {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            top: 10%;
            left: 10%;
            animation: float 4s ease-in-out infinite;
        }

        .shape-2 {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            top: 20%;
            right: 15%;
            animation: float 5s ease-in-out infinite reverse;
        }

        .shape-3 {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            bottom: 15%;
            left: 20%;
            animation: float 7s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .user-type-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff, #f0f8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .user-type-description {
            opacity: 0.95;
            line-height: 1.7;
            margin-bottom: 2rem;
            font-size: 1rem;
            font-weight: 300;
        }


        .template-preview {
            width: 100%;
            height: 200px;
            /* height fix করো, card design অনুযায়ী */
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f9f9f9;
            /* optional, placeholder background */
            border-radius: 8px;
        }

        .template-preview img.template-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            /* ছবিকে container-এর ভেতরে ফিট করবে */
        }


        .course-image {
    position: relative;
    width: 100%;
    height: 200px; /* card height fix */
    overflow: hidden;
    border-radius: 8px;
    background: #f9f9f9;
    display: flex;
    align-items: center;
    justify-content: center;
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* cover = crop করবে, contain = ফিট করবে */
}

.course-image .play-icon {
    position: absolute;
    font-size: 3rem;
    color: white;
    opacity: 0.8;
}
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="hero-content">
                        <h1 class="hero-title scroll-animate">
                            {{ $landingPageContent['hero']['title'] ?? 'Build Your Future with AI-Powered Career Tools' }}
                        </h1>
                        <p class="hero-subtitle scroll-animate delay-1">
                            {{ $landingPageContent['hero']['subtitle'] ?? 'Whether you\'re building your career, teaching others, or finding talent - our platform has everything you need to succeed in today\'s competitive market.' }}
                        </p>



                        <div class="user-type-cards">
                            <div class="user-type-card scroll-animate delay-2" onclick="scrollToSignup('customer')">
                                <div class="user-type-icon">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <h3 class="user-type-title">Job Seekers</h3>
                                <p class="user-type-description">Create professional resumes, cover letters, and find your
                                    dream job with AI assistance</p>
                                <a href="{{ route('register.customer') }}" class="btn-primary-gradient">Start Building</a>
                            </div>

                            <div class="user-type-card scroll-animate delay-3" onclick="scrollToSignup('instructor')">
                                <div class="user-type-icon">
                                    <i class="bi bi-easel"></i>
                                </div>
                                <h3 class="user-type-title">Instructors</h3>
                                <p class="user-type-description">Share your expertise, create courses, and earn money
                                    teaching career skills</p>
                                <a href="{{ route('register.instructor') }}" class="btn-primary-gradient">Start Teaching</a>
                            </div>

                            <div class="user-type-card scroll-animate delay-4" onclick="scrollToSignup('vendor')">
                                <div class="user-type-icon">
                                    <i class="bi bi-buildings"></i>
                                </div>
                                <h3 class="user-type-title">Recruiters</h3>
                                <p class="user-type-description">Post jobs, find qualified candidates, and streamline your
                                    hiring process</p>
                                <a href="{{ route('register.vendor') }}" class="btn-primary-gradient">Start Hiring</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title scroll-animate">
                {{ $landingPageContent['features']['title'] ?? 'Powerful Features for Everyone' }}</h2>
            <p class="section-subtitle scroll-animate delay-1">
                {{ $landingPageContent['features']['subtitle'] ?? 'Our comprehensive platform provides tools and resources for every stage of your career journey' }}
            </p>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card scroll-animate delay-1">
                        <div class="feature-icon">
                            <i class="bi bi-robot"></i>
                        </div>
                        <h3 class="feature-title">AI-Powered Resume Builder</h3>
                        <p class="feature-description">Create professional resumes in minutes with our intelligent AI that
                            suggests content based on your experience and target role.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card scroll-animate delay-2">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h3 class="feature-title">Smart Job Matching</h3>
                        <p class="feature-description">Find jobs that perfectly match your skills and preferences with our
                            advanced matching algorithm.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card scroll-animate delay-3">
                        <div class="feature-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <h3 class="feature-title">Skill Development</h3>
                        <p class="feature-description">Access courses from industry experts to upskill and stay competitive
                            in your field.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card scroll-animate delay-1">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h3 class="feature-title">Career Analytics</h3>
                        <p class="feature-description">Track your job applications, interview success rate, and career
                            progress with detailed analytics.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card scroll-animate delay-2">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 class="feature-title">Talent Pool Access</h3>
                        <p class="feature-description">Recruiters get access to a curated pool of qualified candidates with
                            verified skills and experience.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card scroll-animate delay-3">
                        <div class="feature-icon">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <h3 class="feature-title">Monetize Expertise</h3>
                        <p class="feature-description">Instructors can create and sell courses, earning passive income while
                            helping others grow their careers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Templates Section -->
    <section class="showcase-section">
        <div class="container">
            <h2 class="section-title scroll-animate">Professional Resume Templates </h2>
            <p class="section-subtitle scroll-animate delay-1">
                Choose from our collection of ATS-friendly, professionally designed templates
            </p>

            <div class="row">
                @foreach ($latestTemplates as $index => $template)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="showcase-card scroll-animate delay-{{ $index + 1 }}">

                            <div class="template-preview">
                                <img src="{{ asset($template->thumbnail) }}" alt="{{ $template->name }}"
                                    class="img-fluid template-img">
                            </div>

                            <h4 class="card-title">{{ $template->name }}</h4>
                            <p class="text-muted">{{ $template->category ?? 'Professional' }}</p>
                            <a href="{{ route('all_templates') }}" class="btn-outline-primary">Use Template</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('all_templates') }}" class="btn-primary-gradient">View All Templates</a>
            </div>
        </div>
    </section>

    <!-- Latest Courses Section -->
    <section class="showcase-section" style="background: var(--light-bg);">
        <div class="container">
            <h2 class="section-title scroll-animate">Featured Courses</h2>
            <p class="section-subtitle scroll-animate delay-1">
                Learn from industry experts and advance your career with our top-rated courses
            </p>

            <div class="row">
                @foreach ($latestCourses as $index => $course)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="showcase-card scroll-animate delay-{{ $index + 1 }}">
                            <div class="course-image">
                                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}"
                                    class="img-fluid">
                                <i class="bi bi-play-circle play-icon"></i> {{-- যদি overlay icon রাখতে চাও --}}
                            </div>
                            <h4 class="card-title">{{ $course->title }}</h4>
                            <div class="course-meta">
                                <span>By {{ $course->instructor_name }}</span>
                                <span class="course-price">${{ $course->price ?? 'Free' }}</span>
                            </div>
                            <p class="text-muted">{{ Str::limit($course->description, 80) }}</p>
                            <a href="{{ route('courses.show', $course->id) }}" class="btn-outline-primary">Enroll Now</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('courses.index') }}" class="btn-primary-gradient">Browse All Courses</a>
            </div>
        </div>
    </section>

    <!-- Latest Jobs Section -->
    <section class="showcase-section">
        <div class="container">
            <h2 class="section-title scroll-animate">Latest Job Opportunities</h2>
            <p class="section-subtitle scroll-animate delay-1">
                Discover exciting career opportunities from top companies
            </p>

            <div class="row">
                @foreach ($latestJobs as $index => $job)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="showcase-card scroll-animate delay-{{ $index + 1 }}">
                            <div class="job-header">
                                <div class="company-logo">
                                    {{ substr($job->company_name, 0, 2) }}
                                </div>
                                <div>
                                    <h4 class="card-title mb-1">{{ $job->title }}</h4>
                                    <p class="text-muted mb-0">{{ $job->company_name }}</p>
                                </div>
                            </div>
                            <div class="job-meta">
                                <span><i class="bi bi-geo-alt"></i> {{ $job->location }}</span>
                                <span><i class="bi bi-clock"></i> {{ $job->employment_type }}</span>
                            </div>
                            @if ($job->salary_min)
                                <p class="text-success mb-2">
                                    ${{ number_format($job->salary_min) }}{{ $job->salary_max ? ' - $' . number_format($job->salary_max) : '+' }}
                                </p>
                            @endif
                            <a href="{{ route('customer.jobs.show', $job->id) }}" class="btn-outline-primary">View
                                Job</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('customer.jobs.index') }}" class="btn-primary-gradient">Browse All Jobs</a>
            </div>
        </div>
    </section>

    <!-- Top Recruiters Section -->
    <section class="showcase-section" style="background: var(--light-bg);">
        <div class="container">
            <h2 class="section-title scroll-animate">Top Recruiters</h2>
            <p class="section-subtitle scroll-animate delay-1">
                Join thousands of professionals hired by leading companies
            </p>

            <div class="row">
                @foreach ($topRecruiters as $index => $recruiter)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="showcase-card scroll-animate delay-{{ $index + 1 }}" style="text-align: center;">
                            <div class="recruiter-logo">
                                {{ substr($recruiter->name, 0, 2) }}
                            </div>
                            <h4 class="card-title">{{ $recruiter->name }}</h4>
                            <p class="text-muted">{{ $recruiter->industry ?? 'Technology' }}</p>
                            <div class="recruiter-stats">
                                <div class="recruiter-stat">
                                    <span class="recruiter-stat-number">{{ $recruiter->job_count }}</span>
                                    <div class="recruiter-stat-label">Open Jobs</div>
                                </div>
                                <div class="recruiter-stat">
                                    <span class="recruiter-stat-number">{{ $recruiter->company_size ?? '100+' }}</span>
                                    <div class="recruiter-stat-label">Employees</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('register.vendor') }}" class="btn-primary-gradient">Join as Recruiter</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item scroll-animate">
                        <span class="stat-number" data-count="{{ $stats['active_users'] }}">0</span>
                        <div class="stat-label">Active Users</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item scroll-animate delay-1">
                        <span class="stat-number" data-count="{{ $stats['resumes_created'] }}">0</span>
                        <div class="stat-label">Resumes Created</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item scroll-animate delay-2">
                        <span class="stat-number" data-count="{{ $stats['jobs_posted'] }}">0</span>
                        <div class="stat-label">Jobs Posted</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item scroll-animate delay-3">
                        <span class="stat-number" data-count="{{ $stats['courses_available'] }}">0</span>
                        <div class="stat-label">Courses Available</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonial-section">
        <div class="container">
            <h2 class="section-title scroll-animate">
                {{ $landingPageContent['testimonials']['title'] ?? 'What Our Users Say' }}</h2>
            <p class="section-subtitle scroll-animate delay-1">
                {{ $landingPageContent['testimonials']['subtitle'] ?? 'Join thousands of satisfied users who have transformed their careers with our platform' }}
            </p>

            {{-- <div class="row">
                @foreach ($testimonials->take(3) as $index => $testimonial)
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-card scroll-animate delay-{{ $index + 1 }}">
                            <div class="testimonial-header">
                                <img src="{{ asset($testimonial->avatar) }}" alt="{{ $testimonial->name }}"
                                    class="testimonial-avatar">
                                <div class="testimonial-info">
                                    <h5>{{ $testimonial->name }}</h5>
                                    <small>{{ $testimonial->title }}{{ $testimonial->company ? ' at ' . $testimonial->company : '' }}</small>
                                </div>
                            </div>
                            <div class="testimonial-content">
                                "{{ $testimonial->content }}"
                            </div>
                        </div>
                    </div>
                @endforeach
            </div> --}}



        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <div class="container">
            <h2 class="section-title scroll-animate">{{ $landingPageContent['pricing']['title'] ?? 'Choose Your Plan' }}
            </h2>
            <p class="section-subtitle scroll-animate delay-1">
                {{ $landingPageContent['pricing']['subtitle'] ?? 'Flexible pricing options for individuals and businesses' }}
            </p>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card scroll-animate delay-1">
                        <div class="price-tag">
                            <h2>Free</h2><span>/forever</span>
                        </div>
                        <h3 class="plan-name">Starter Plan</h3>
                        <ul class="features-list">
                            <li><i class="bi bi-check-lg text-success"></i> 3 Resume templates</li>
                            <li><i class="bi bi-check-lg text-success"></i> Basic AI suggestions</li>
                            <li><i class="bi bi-check-lg text-success"></i> 5 Job applications</li>
                            <li><i class="bi bi-x-lg text-danger"></i> Premium templates</li>
                            <li><i class="bi bi-x-lg text-danger"></i> Advanced analytics</li>
                            <li><i class="bi bi-x-lg text-danger"></i> Priority support</li>
                        </ul>
                        <a href="{{ route('register.customer') }}" class="btn-primary-gradient">Get Started</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card featured scroll-animate delay-2">
                        <div class="price-tag">
                            <h2>$12</h2><span>/month</span>
                        </div>
                        <h3 class="plan-name">Professional Plan</h3>
                        <ul class="features-list">
                            <li><i class="bi bi-check-lg text-success"></i> Unlimited resumes & cover letters</li>
                            <li><i class="bi bi-check-lg text-success"></i> All premium templates</li>
                            <li><i class="bi bi-check-lg text-success"></i> Advanced AI features</li>
                            <li><i class="bi bi-check-lg text-success"></i> Unlimited job applications</li>
                            <li><i class="bi bi-check-lg text-success"></i> Career analytics</li>
                            <li><i class="bi bi-check-lg text-success"></i> Email support</li>
                        </ul>
                        <a href="{{ route('pricing.index') }}" class="btn-primary-gradient">Start Free Trial</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="pricing-card scroll-animate delay-3">
                        <div class="price-tag">
                            <h2>$99</h2><span>/month</span>
                        </div>
                        <h3 class="plan-name">Enterprise Plan</h3>
                        <ul class="features-list">
                            <li><i class="bi bi-check-lg text-success"></i> Everything in Professional</li>
                            <li><i class="bi bi-check-lg text-success"></i> Team collaboration</li>
                            <li><i class="bi bi-check-lg text-success"></i> Bulk job posting</li>
                            <li><i class="bi bi-check-lg text-success"></i> Advanced candidate filtering</li>
                            <li><i class="bi bi-check-lg text-success"></i> Custom branding</li>
                            <li><i class="bi bi-check-lg text-success"></i> Priority support</li>
                        </ul>
                        <a href="{{ route('pricing.index') }}" class="btn-primary-gradient">Contact Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="cta-title scroll-animate">
                        {{ $landingPageContent['cta']['title'] ?? 'Ready to Transform Your Career?' }}</h2>
                    <p class="cta-subtitle scroll-animate delay-1">
                        {{ $landingPageContent['cta']['subtitle'] ?? 'Join thousands of professionals who are already using our platform to achieve their career goals' }}
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('register.customer') }}"
                            class="btn-primary-gradient me-3 scroll-animate delay-2">Get Started Free</a>
                        <a href="{{ route('about_us') }}" class="btn btn-outline-light scroll-animate delay-3">Learn
                            More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-animate').forEach(el => {
            observer.observe(el);
        });

        // Counter animation
        function animateCounter(element) {
            const target = parseInt(element.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;

            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current).toLocaleString();
            }, 16);
        }

        // Animate counters when they come into view
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target.querySelector('.stat-number');
                    if (counter && !counter.classList.contains('animated')) {
                        counter.classList.add('animated');
                        animateCounter(counter);
                    }
                }
            });
        }, {
            threshold: 0.5
        });

        document.querySelectorAll('.stat-item').forEach(el => {
            counterObserver.observe(el);
        });

        // Smooth scroll for user type cards
        function scrollToSignup(userType) {
            // Add smooth scroll behavior or redirect logic here
            console.log('Scrolling to signup for:', userType);
        }

        // Add loading states for buttons
        document.querySelectorAll('.btn-primary-gradient').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.href && !this.href.includes('#')) {
                    this.innerHTML = '<i class="bi bi-arrow-repeat me-2"></i>Loading...';
                    this.style.pointerEvents = 'none';
                }
            });
        });
    </script>
@endpush
