<!-- Top Registration Bar: Promotional banner visible only on desktop (hidden on mobile) -->
<div class="bg-primary text-white py-2 d-none d-md-block">
    <div class="container">
        <div class="row align-items-center">
            <!-- Call-to-action message: Encourages user registration -->
            <div class="col-md-8">
                <small>{{ auto_lang('layout.join_platform') }}</small>
            </div>
            <!-- Registration buttons: Quick access to different user role registrations -->
            <div class="col-md-4 text-end">
                <div class="d-flex gap-2 justify-content-end flex-wrap">
                    <a href="{{ route('register.customer') }}" class="btn btn-sm btn-outline-light">{{ auto_lang('layout.job_seeker') }}</a>
                    <a href="{{ route('register.instructor') }}" class="btn btn-sm btn-outline-light">{{ auto_lang('layout.instructor') }}</a>
                    <a href="{{ route('register.vendor') }}" class="btn btn-sm btn-outline-light">{{ auto_lang('layout.recruiter') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>