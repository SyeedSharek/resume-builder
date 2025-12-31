<!-- Site Footer: Main footer section with company info, links, and legal information -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <!-- Footer Content Grid: Responsive layout -->
        <div class="row g-4">
            <!-- Company Information: Brand name and description -->
            <div class="col-lg-4 col-md-6">
                <h5 class="mb-3 text-light">{{ \App\Models\Setting::get('site_name', 'AI Resume Builder') }}</h5>
                <p class="text-light opacity-75">
                    {{ \App\Models\Setting::get('site_description', 'AI-Powered Resume Builder with Integrated Job Marketplace and Learning Management System') }}
                    A comprehensive platform combining AI-driven resume building, a job marketplace, and a learning management system to create a unified career development ecosystem.
                </p>
            </div>

            <!-- User Roles Navigation: Tailored links for different users -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="mb-3 text-light">{{ auto_lang('footer.user_roles') }}</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('page.show', 'job-seekers') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.job_seekers') }}</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'employers') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.employers') }}</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'instructors') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.instructors') }}</a></li>
                </ul>
            </div>
            
            <!-- Quick Navigation Links: Main site pages for easy access -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="mb-3 text-light">{{ auto_lang('footer.quick_links') }}</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('frontend.index') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.home') }}</a></li>
                    <li class="mb-2"><a href="{{ route('all_templates') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.templates') }}</a></li>
                    <li class="mb-2"><a href="{{ route('about_us') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.about') }}</a></li>
                    <li class="mb-2"><a href="{{ route('contact_us') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">{{ auto_lang('navigation.contact') }}</a></li>
                </ul>
            </div>

            <!-- Contact Information: Email and phone details from settings -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="mb-3 text-light">{{ auto_lang('footer.contact_info') }}</h6>
                <p class="mb-2 text-light opacity-75"><i class="bi bi-envelope me-2"></i>{{ \App\Models\Setting::get('contact_email', 'wrappernetwork@gmail.com') }}</p>
                <p class="mb-2 text-light opacity-75"><i class="bi bi-telephone me-2"></i>{{ \App\Models\Setting::get('contact_phone', '+8801340424625') }}</p>
            </div>

            <!-- Social Media Links: Dynamic social media icons and links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="mb-3 text-light">{{ auto_lang('footer.follow_us') }}</h6>
                <div class="d-flex gap-3">
                    @if(\App\Models\Setting::get('social_facebook'))
                        <a href="{{ \App\Models\Setting::get('social_facebook') }}" class="text-light fs-5" target="_blank"><i class="bi bi-facebook"></i></a>
                    @endif
                    @if(\App\Models\Setting::get('social_twitter'))
                        <a href="{{ \App\Models\Setting::get('social_twitter') }}" class="text-light fs-5" target="_blank"><i class="bi bi-twitter"></i></a>
                    @endif
                    @if(\App\Models\Setting::get('social_linkedin'))
                        <a href="{{ \App\Models\Setting::get('social_linkedin') }}" class="text-light fs-5" target="_blank"><i class="bi bi-linkedin"></i></a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer Divider -->
        <hr class="my-4 opacity-25">

        <!-- Footer Bottom: Copyright and legal links -->
        <div class="row align-items-center">
            <!-- Copyright Notice: Dynamic year and company name -->
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-light opacity-75">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'AI Resume Builder') }}. {{ auto_lang('footer.all_rights_reserved') }}</p>
            </div>

            <!-- Legal Links: Privacy policy and terms of service -->
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <a href="{{ route('page.show', 'privacy-policy') }}" class="text-light text-decoration-none opacity-75 me-3">{{ auto_lang('footer.privacy_policy') }}</a>
                <a href="{{ route('page.show', 'terms-of-service') }}" class="text-light text-decoration-none opacity-75">{{ auto_lang('footer.terms_of_service') }}</a>
            </div>
        </div>
    </div>
</footer>