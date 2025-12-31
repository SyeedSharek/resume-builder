<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            
             
            [
                'title' => 'How It Works',
                'slug' => 'how-it-works',
                'body' => '<h1>How It Works</h1><h2>For Job Seekers</h2><h3>1. Create Your Profile</h3><p>Sign up and complete your professional profile with your experience, education, and skills. Our AI will analyze your background to provide personalized recommendations.</p><h3>2. Build Your Resume</h3><p>Use our AI-powered resume builder to create professional, ATS-optimized resumes. Choose from multiple templates and let our AI suggest improvements.</p><h3>3. Apply for Jobs</h3><p>Browse our job marketplace with intelligent matching. Apply directly to positions and track your application status in real-time.</p><h3>4. Enhance Your Skills</h3><p>Enroll in courses from our learning management system to develop new skills, earn certificates, and advance your career.</p><h2>For Employers</h2><h3>1. Post Jobs</h3><p>Create detailed job listings with requirements and company information.</p><h3>2. Review Applications</h3><p>Access qualified candidates through our intelligent matching system.</p><h3>3. Communicate</h3><p>Connect directly with candidates through our messaging system.</p><h2>For Instructors</h2><h3>1. Create Courses</h3><p>Develop comprehensive courses with lessons, quizzes, and assignments.</p><h3>2. Engage Students</h3><p>Track student progress and provide feedback on assignments.</p><h3>3. Earn Revenue</h3><p>Generate income through course sales and receive regular payouts.</p>',
                'is_published' => true,
                'meta_title' => 'How It Works - AI Resume Builder',
                'meta_description' => 'Learn how to use our platform to build resumes, find jobs, and enhance your skills with our comprehensive career development system.',
                'meta_keywords' => 'how it works, resume builder guide, job search, career development',
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'body' => '<h1>Privacy Policy</h1><p><strong>Last updated:</strong> January 2024</p><p>This Privacy Policy describes how AI Resume Builder ("we", "our", or "us") collects, uses, and protects your personal information when you use our platform.</p><h2>Information We Collect</h2><h3>Personal Information</h3><ul><li>Account information (name, email, password)</li><li>Professional information (work experience, education, skills)</li><li>Resume content and documents</li><li>Payment information (processed securely through Stripe)</li></ul><h3>Usage Information</h3><ul><li>Platform usage analytics</li><li>Job search and application data</li><li>Course progress and completion</li><li>Communication logs</li></ul><h2>How We Use Your Information</h2><ul><li>Provide and improve our services</li><li>Process payments and transactions</li><li>Send important updates and notifications</li><li>Provide customer support</li><li>Analyze platform usage for improvements</li></ul><h2>Data Protection</h2><p>We implement industry-standard security measures including SSL encryption, secure data storage, and regular security audits. We are GDPR compliant and respect your data rights.</p><h2>Data Sharing</h2><p>We do not sell your personal information. We may share data with:</p><ul><li>Service providers (payment processing, hosting)</li><li>Employers (when you apply for jobs)</li><li>Legal authorities (when required by law)</li></ul><h2>Your Rights</h2><ul><li>Access your personal data</li><li>Correct inaccurate information</li><li>Delete your account and data</li><li>Export your data</li><li>Opt-out of marketing communications</li></ul>',
                'is_published' => true,
                'meta_title' => 'Privacy Policy - AI Resume Builder',
                'meta_description' => 'Read our privacy policy to understand how we collect, use, and protect your personal information.',
                'meta_keywords' => 'privacy policy, data protection, GDPR compliance',
            ],
            [
                'title' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'body' => '<h1>Terms of Service</h1><p><strong>Last updated:</strong> January 2024</p><p>These Terms of Service govern your use of the AI Resume Builder platform and services.</p><h2>Acceptance of Terms</h2><p>By accessing and using our platform, you accept and agree to be bound by the terms and provisions of this agreement.</p><h2>User Accounts</h2><ul><li>You must provide accurate information when creating an account</li><li>You are responsible for maintaining account security</li><li>One person may not maintain multiple accounts</li><li>You must be at least 18 years old to use our services</li></ul><h2>Permitted Use</h2><ul><li>Use the platform for legitimate career development purposes</li><li>Create accurate and truthful resume content</li><li>Respect intellectual property rights</li><li>Follow community guidelines and professional conduct</li></ul><h2>Prohibited Activities</h2><ul><li>Posting false or misleading information</li><li>Attempting to hack or compromise platform security</li><li>Spamming or sending unsolicited communications</li><li>Violating any applicable laws or regulations</li></ul><h2>Payment Terms</h2><ul><li>Subscription fees are billed monthly or annually</li><li>Refunds are available within 30 days of purchase</li><li>Prices may change with 30 days notice</li></ul><h2>Intellectual Property</h2><p>You retain ownership of your resume content. We retain rights to our platform, templates, and AI technology.</p><h2>Limitation of Liability</h2><p>Our liability is limited to the amount you paid for our services. We are not responsible for job search outcomes or career results.</p>',
                'is_published' => true,
                'meta_title' => 'Terms of Service - AI Resume Builder',
                'meta_description' => 'Read our terms of service to understand the rules and regulations for using our platform.',
                'meta_keywords' => 'terms of service, user agreement, platform rules',
            ],
          [
                'title' => 'FAQ',
                'slug' => 'faq',
                'body' => '<h1>Frequently Asked Questions</h1><h2>General Questions</h2><h3>What is AI Resume Builder?</h3><p>AI Resume Builder is a comprehensive career development platform that combines AI-powered resume building, job marketplace functionality, and learning management system to help professionals advance their careers.</p><h3>How does the AI resume builder work?</h3><p>Our AI analyzes your professional information and suggests optimized content, formatting, and keywords to make your resume ATS-friendly and appealing to employers. It provides real-time suggestions for improvements.</p><h3>Is my data secure?</h3><p>Yes, we use industry-standard encryption and security measures to protect your personal information and resume data. We are GDPR compliant and follow strict data protection protocols.</p><h2>Resume Builder</h2><h3>Can I create multiple resumes?</h3><p>Yes, depending on your subscription plan, you can create multiple resumes tailored for different job applications and industries.</p><h3>What resume templates are available?</h3><p>We offer a variety of professional templates suitable for different industries and career levels, from entry-level to executive positions.</p><h3>Can I download my resume?</h3><p>Yes, you can download your resume in PDF format, and premium users can also export in Word format.</p><h2>Job Marketplace</h2><h3>How does job matching work?</h3><p>Our AI analyzes your profile, skills, and preferences to match you with relevant job opportunities. The more complete your profile, the better the matches.</p><h3>Is there a fee to apply for jobs?</h3><p>No, applying for jobs through our platform is free for all users.</p><h2>Learning Platform</h2><h3>What types of courses are available?</h3><p>We offer courses in various categories including technical skills, soft skills, industry-specific knowledge, and career development.</p><h3>Do I get certificates for completed courses?</h3><p>Yes, you receive certificates of completion for all courses, which you can add to your resume and LinkedIn profile.</p><h2>Billing & Subscriptions</h2><h3>Can I cancel my subscription anytime?</h3><p>Yes, you can cancel your subscription at any time. You\'ll continue to have access until the end of your billing period.</p><h3>Do you offer refunds?</h3><p>We offer a 30-day money-back guarantee for all subscription plans.</p>',
                'is_published' => true,
                'meta_title' => 'FAQ - AI Resume Builder',
                'meta_description' => 'Find answers to frequently asked questions about our AI resume builder, job marketplace, and learning platform.',
                'meta_keywords' => 'FAQ, frequently asked questions, help, support',
            ],
            [
                'title' => 'Help Center',
                'slug' => 'help',
                'body' => '<h1>Help Center</h1><p>Welcome to our Help Center. Find guides, tutorials, and resources to make the most of our platform.</p><h2>Getting Started</h2><ul><li><a href="#">Creating Your Account</a></li><li><a href="#">Setting Up Your Profile</a></li><li><a href="#">Platform Overview</a></li></ul><h2>Resume Builder Guides</h2><ul><li><a href="#">Building Your First Resume</a></li><li><a href="#">Using AI Suggestions</a></li><li><a href="#">Choosing the Right Template</a></li><li><a href="#">ATS Optimization Tips</a></li><li><a href="#">Downloading and Sharing</a></li></ul><h2>Job Search Help</h2><ul><li><a href="#">Searching for Jobs</a></li><li><a href="#">Applying to Positions</a></li><li><a href="#">Tracking Applications</a></li><li><a href="#">Communicating with Employers</a></li></ul><h2>Learning Platform</h2><ul><li><a href="#">Enrolling in Courses</a></li><li><a href="#">Tracking Progress</a></li><li><a href="#">Taking Assessments</a></li><li><a href="#">Earning Certificates</a></li></ul><h2>Account Management</h2><ul><li><a href="#">Managing Subscriptions</a></li><li><a href="#">Updating Payment Methods</a></li><li><a href="#">Privacy Settings</a></li><li><a href="#">Account Security</a></li></ul><h2>Troubleshooting</h2><ul><li><a href="#">Common Issues</a></li><li><a href="#">Browser Compatibility</a></li><li><a href="#">Mobile App Support</a></li></ul><p>Can\'t find what you\'re looking for? <a href="/contact-us">Contact our support team</a> for personalized assistance.</p>',
                'is_published' => true,
                'meta_title' => 'Help Center - AI Resume Builder',
                'meta_description' => 'Access our comprehensive help center with guides, tutorials, and resources for using our platform effectively.',
                'meta_keywords' => 'help center, user guides, tutorials, support documentation',
            ],
            [
                'title' => 'Success Stories',
                'slug' => 'success-stories',
                'body' => '<h1>Success Stories</h1><p>Discover how professionals have transformed their careers using our platform.</p><h2>Sarah Johnson - Software Developer</h2><blockquote>"The AI resume builder helped me optimize my resume for tech roles. I received 3x more interview calls and landed my dream job at a Fortune 500 company within 2 months."</blockquote><p><strong>Results:</strong> 300% increase in interview calls, landed senior developer role with 40% salary increase.</p><h2>Michael Chen - Marketing Manager</h2><blockquote>"The learning platform courses helped me transition from traditional marketing to digital marketing. The certificates added credibility to my applications."</blockquote><p><strong>Results:</strong> Successfully transitioned careers, completed 8 courses, earned Google Analytics certification.</p><h2>Lisa Rodriguez - Recent Graduate</h2><blockquote>"As a new graduate with limited experience, the AI suggestions helped me highlight my projects and skills effectively. I got my first job within 6 weeks of graduation."</blockquote><p><strong>Results:</strong> Landed entry-level position 6 weeks after graduation, 25% above average starting salary.</p><h2>David Thompson - Career Changer</h2><blockquote>"After 15 years in finance, I wanted to move into project management. The platform helped me identify transferable skills and relevant courses to make the transition."</blockquote><p><strong>Results:</strong> Successfully changed careers, completed PMP certification course, secured project manager role.</p><h2>Platform Statistics</h2><ul><li><strong>500,000+</strong> resumes created</li><li><strong>85%</strong> of users report increased interview calls</li><li><strong>200,000+</strong> successful job placements</li><li><strong>95%</strong> user satisfaction rate</li><li><strong>1,000+</strong> courses completed daily</li></ul>',
                'is_published' => true,
                'meta_title' => 'Success Stories - AI Resume Builder',
                'meta_description' => 'Read inspiring success stories from professionals who transformed their careers using our platform.',
                'meta_keywords' => 'success stories, testimonials, career transformation, job search success',
            ],
            [
                'title' => 'Job Seekers',
                'slug' => 'job-seekers',
                'body' => '<h1>Job Seekers</h1><p>Welcome, Job Seekers! Find the resources you need to build a standout resume, discover exciting job opportunities, and enhance your skills for career success.</p>',
                'is_published' => true,
                'meta_title' => 'Job Seekers - AI Resume Builder',
                'meta_description' => 'Find resources for job seekers, including resume building tools, job search tips, and skill development courses.',
                'meta_keywords' => 'job seekers, resume builder, job search, career resources',
            ],
            [
                'title' => 'Employers',
                'slug' => 'employers',
                'body' => '<h1>Employers</h1><p>Welcome, Employers! Find top talent, streamline your hiring process, and build a strong workforce with our comprehensive platform.</p>',
                'is_published' => true,
                'meta_title' => 'Employers - AI Resume Builder',
                'meta_description' => 'Find resources for employers, including job posting tools, candidate management features, and hiring analytics.',
                'meta_keywords' => 'employers, job posting, candidate management, hiring solutions',
            ],
            [
                'title' => 'Instructors',
                'slug' => 'instructors',
                'body' => '<h1>Instructors</h1><p>Welcome, Instructors! Share your expertise, create engaging courses, and empower learners to achieve their career goals.</p>',
                'is_published' => true,
                'meta_title' => 'Instructors - AI Resume Builder',
                'meta_description' => 'Find resources for instructors, including course creation tools, student management features, and revenue tracking.',
                'meta_keywords' => 'instructors, course creation, student management, online learning',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}