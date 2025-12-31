@extends('frontend.layout.app')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="hero-section bg-gradient-primary text-white py-5" style="background-color: #0D6EFD;">
        <div class="container">
            <div class="row align-items-center min-vh-50">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="display-4 fw-bold mb-4">Get in Touch</h1>
                        <p class="lead mb-4  text-white ">Ready to transform your career? We're here to help you succeed
                            with our AI-powered platform.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="d-flex align-items-center text-white>
                                <i class=" bi bi-check-circle-fill text-success me-2"></i>
                                <span class=" text-white">24/7 Support</span>
                            </div>
                            <div class="d-flex align-items-center  text-white">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span class=" text-white">Quick Response</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span class=" text-white">Expert Guidance</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <i class="bi bi-chat-dots display-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section py-5">
        <div class="container">
            @if(session('success'))
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            </div>
            @endif

            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-form-wrapper">
                        <div class="section-header mb-4">
                            <h2 class="h3 fw-bold text-dark mb-3">Send us a Message</h2>
                            <p class="text-muted">Fill out the form below and we'll get back to you within 24 hours.</p>
                        </div>

                        <form action="{{ route('contact_us.store') }}" method="POST" class="contact-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" placeholder="Your Name" value="{{ old('name') }}"
                                            required>
                                        <label for="name"><i class="bi bi-person me-2"></i>Your Name</label>
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            id="email" name="email" placeholder="Your Email" value="{{ old('email') }}"
                                            required>
                                        <label for="email"><i class="bi bi-envelope me-2"></i>Your Email</label>
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select @error('subject') is-invalid @enderror" id="subject"
                                            name="subject" required>
                                            <option value="">Choose a topic...</option>
                                            <option value="Resume Builder Support"
                                                {{ old('subject') == 'Resume Builder Support' ? 'selected' : '' }}>
                                                Resume Builder Support</option>
                                            <option value="Job Marketplace Inquiry"
                                                {{ old('subject') == 'Job Marketplace Inquiry' ? 'selected' : '' }}>Job
                                                Marketplace Inquiry</option>
                                            <option value="Learning Platform"
                                                {{ old('subject') == 'Learning Platform' ? 'selected' : '' }}>Learning
                                                Platform</option>
                                            <option value="Billing & Subscriptions"
                                                {{ old('subject') == 'Billing & Subscriptions' ? 'selected' : '' }}>
                                                Billing & Subscriptions</option>
                                            <option value="Technical Support"
                                                {{ old('subject') == 'Technical Support' ? 'selected' : '' }}>Technical
                                                Support</option>
                                            <option value="Partnership Opportunities"
                                                {{ old('subject') == 'Partnership Opportunities' ? 'selected' : '' }}>
                                                Partnership Opportunities</option>
                                            <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>
                                                Other</option>
                                        </select>
                                        <label for="subject"><i class="bi bi-tag me-2"></i>Subject</label>
                                        @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control @error('message') is-invalid @enderror"
                                            id="message" name="message" placeholder="Your Message" style="height: 150px"
                                            required>{{ old('message') }}</textarea>
                                        <label for="message"><i class="bi bi-chat-text me-2"></i>Your Message</label>
                                        @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3">
                                        <i class="bi bi-send me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="col-lg-4">
                    <div class="contact-info-wrapper">
                        <div class="section-header mb-4">
                            <h3 class="h4 fw-bold text-dark mb-3">Contact Information</h3>
                            <p class="text-muted">Reach out to us through any of these channels.</p>
                        </div>

                        <div class="contact-info-list">
                            <!-- Address -->
                            <div class="contact-info-item d-flex align-items-start mb-4 p-3 bg-light rounded">
                                <div class="contact-icon me-3">
                                    <div class="icon-wrapper bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                </div>
                                <div class="contact-content">
                                    <h5 class="fw-semibold mb-1">Office Address</h5>
                                    <p class="text-muted mb-0">
                                        {{ \App\Models\Setting::get('company_address', '123 Innovation Drive, Tech Valley, CA 94000') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="contact-info-item d-flex align-items-start mb-4 p-3 bg-light rounded">
                                <div class="contact-icon me-3">
                                    <div class="icon-wrapper bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                </div>
                                <div class="contact-content">
                                    <h5 class="fw-semibold mb-1">Phone Number</h5>
                                    <p class="text-muted mb-0">
                                        <a href="tel:{{ \App\Models\Setting::get('contact_phone', '+8801340424625') }}"
                                            class="text-decoration-none">
                                            {{ \App\Models\Setting::get('contact_phone', '+8801340424625') }}
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="contact-info-item d-flex align-items-start mb-4 p-3 bg-light rounded">
                                <div class="contact-icon me-3">
                                    <div class="icon-wrapper bg-info text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                </div>
                                <div class="contact-content">
                                    <h5 class="fw-semibold mb-1">Email Address</h5>
                                    <p class="text-muted mb-0">
                                        <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'wrappernetwork@gmail.com') }}"
                                            class="text-decoration-none">
                                            {{ \App\Models\Setting::get('contact_email', 'wrappernetwork@gmail.com') }}
                                        </a>
                                    </p>
                                </div>
                            </div>

                            <!-- Business Hours -->
                            <div class="contact-info-item d-flex align-items-start mb-4 p-3 bg-light rounded">
                                <div class="contact-icon me-3">
                                    <div class="icon-wrapper bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                </div>
                                <div class="contact-content">
                                    <h5 class="fw-semibold mb-1">Business Hours</h5>
                                    <p class="text-muted mb-1">Monday - Friday: 9:00 AM - 6:00 PM</p>
                                    <p class="text-muted mb-0">Saturday - Sunday: 10:00 AM - 4:00 PM</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <div class="social-links mt-4">
                            <h5 class="fw-semibold mb-3">Follow Us</h5>
                            <div class="d-flex gap-2">
                                @if(\App\Models\Setting::get('social_facebook'))
                                <a href="{{ \App\Models\Setting::get('social_facebook') }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                @endif
                                @if(\App\Models\Setting::get('social_twitter'))
                                <a href="{{ \App\Models\Setting::get('social_twitter') }}"
                                    class="btn btn-outline-info btn-sm" target="_blank">
                                    <i class="bi bi-twitter"></i>
                                </a>
                                @endif
                                @if(\App\Models\Setting::get('social_linkedin'))
                                <a href="{{ \App\Models\Setting::get('social_linkedin') }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="bi bi-linkedin"></i>
                                </a>
                                @endif
                                @if(\App\Models\Setting::get('social_instagram'))
                                <a href="{{ \App\Models\Setting::get('social_instagram') }}"
                                    class="btn btn-outline-danger btn-sm" target="_blank">
                                    <i class="bi bi-instagram"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="section-header text-center mb-5">
                        <h2 class="h3 fw-bold text-dark mb-3">Frequently Asked Questions</h2>
                        <p class="text-muted">Quick answers to common questions about our platform.</p>
                    </div>

                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                    How does the AI resume builder work?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our AI-powered resume builder analyzes your input and suggests optimized content,
                                    formatting, and keywords to help your resume pass ATS systems and impress
                                    recruiters.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    What subscription plans do you offer?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We offer flexible plans including a free tier, premium monthly, and annual
                                    subscriptions with advanced features like unlimited resumes, job matching, and
                                    learning courses.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    How can employers post jobs on your platform?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Employers can register for a recruiter account and access our job posting dashboard
                                    to create listings, manage applications, and connect with qualified candidates.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
    .hero-section {
        min-height: 60vh;
    }

    .min-vh-50 {
        min-height: 50vh;
    }

    .contact-form .form-floating>label {
        padding-left: 1rem;
    }

    .contact-form .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .contact-info-item {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .icon-wrapper {
        transition: transform 0.3s ease;
    }

    .contact-info-item:hover .icon-wrapper {
        transform: scale(1.1);
    }

    .accordion-button:not(.collapsed) {
        background-color: #667eea;
        color: white;
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    @media (max-width: 768px) {
        .hero-section {
            min-height: 40vh;
        }

        .display-4 {
            font-size: 2rem;
        }

        .contact-info-item {
            margin-bottom: 1rem;
        }

        .btn-lg {
            padding: 0.75rem 2rem;
        }
    }
</style>
@endpush