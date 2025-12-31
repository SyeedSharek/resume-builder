<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')

</head>

<body>
    @include('partials.topbar')
    @include('partials.navbar')
    @if(Auth::check())
    <div class="container">
            <div class="row">
                @include('frontend.layout.sidebar')
            </div>
        </div>
    @endif 

    @yield('content')

    @include('partials.footer')

    @include('partials.scripts')
</body>
</html>