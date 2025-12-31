<footer class="app-footer bg-white border-top py-3">
    <div class="container-fluid d-flex justify-content-between small">
        <div class="text-muted">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</div>
        <div>
            <span class="me-3">Version {{ config('app.version', '1.0') }}</span>
            <a href="{{ url('/') }}" class="text-decoration-none">Visit site</a>
        </div>
    </div>
</footer>