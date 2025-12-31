@include('frontend.layout.header2')
<main id="main" role="main" class="pt-5">
    <div class="dashboard-area section-padding-3">
        <div class="container-fluid mlr-100">
            @include('frontend.layout.menu.dashboard-menu')

            <div class="row g-4">
                @yield('content')
            </div>
        </div>
    </div>
</main>
@include('frontend.layout.footer')