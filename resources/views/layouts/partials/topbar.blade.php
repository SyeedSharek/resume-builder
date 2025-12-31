<!-- Top Bar -->
<div class="bg-primary text-white py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <small>{{ __('topbar.Join our platform today! Choose your role') }}</small>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('register.customer') }}" class="btn btn-sm btn-outline-light">
                        {{ __('topbar.Job Seeker') }}
                    </a>
                    <a href="{{ route('register.instructor') }}" class="btn btn-sm btn-outline-light">
                        {{ __('topbar.Instructor') }}
                    </a>
                    <a href="{{ route('register.vendor') }}" class="btn btn-sm btn-outline-light">
                        {{ __('topbar.Recruiter') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Top Bar -->
