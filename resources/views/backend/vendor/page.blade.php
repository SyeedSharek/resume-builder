@extends('backend.vendor.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h1 class="mb-4">Vendor — {{ $page }}</h1>

    @if($page === 'dashboard.index')
        <div class="row">
            <div class="col-md-3">
                <div class="card p-3 mb-3">
                    <h5>Total Jobs</h5>
                    <p class="fs-4">{{ $payload['total_jobs'] ?? '-' }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 mb-3">
                    <h5>Active Candidates</h5>
                    <p class="fs-4">{{ $payload['active_candidates'] ?? '-' }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 mb-3">
                    <h5>Shortlisted</h5>
                    <p class="fs-4">{{ $payload['shortlisted'] ?? '-' }}</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-3 mb-3">
                    <h5>Open Positions</h5>
                    <p class="fs-4">{{ $payload['open_positions'] ?? '-' }}</p>
                </div>
            </div>
        </div>

    @elseif($page === 'talent.overview')
        <table class="table table-striped">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Title</th><th>Score</th></tr>
            </thead>
            <tbody>
                @foreach($payload as $c)
                    <tr>
                        <td>{{ $c['id'] }}</td>
                        <td>{{ $c['name'] }}</td>
                        <td>{{ $c['title'] }}</td>
                        <td>{{ $c['score'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($page === 'talent.funnel')
        <ul class="list-group">
            @foreach($payload as $f)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $f['stage'] }}
                    <span class="badge bg-primary rounded-pill">{{ $f['count'] }}</span>
                </li>
            @endforeach
        </ul>

    @elseif($page === 'talent.shortlist')
        <ul class="list-group">
            @foreach($payload as $s)
                <li class="list-group-item">
                    <strong>{{ $s['name'] }}</strong> — {{ $s['role'] }}
                    <div class="text-muted">{{ $s['notes'] }}</div>
                </li>
            @endforeach
        </ul>

    @elseif($page === 'talent.recommendations')
        <table class="table">
            <thead><tr><th>ID</th><th>Name</th><th>Match</th><th>Skill</th></tr></thead>
            <tbody>
                @foreach($payload as $r)
                    <tr>
                        <td>{{ $r['id'] }}</td>
                        <td>{{ $r['name'] }}</td>
                        <td>{{ $r['match'] }}%</td>
                        <td>{{ $r['skill'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($page === 'talent.performance')
        <table class="table">
            <thead><tr><th>Job ID</th><th>Title</th><th>Views</th><th>Applications</th></tr></thead>
            <tbody>
                @foreach($payload as $p)
                    <tr>
                        <td>{{ $p['job_id'] }}</td>
                        <td>{{ $p['title'] }}</td>
                        <td>{{ $p['views'] }}</td>
                        <td>{{ $p['applications'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($page === 'talent.subscription')
        <div class="row">
            @foreach($payload as $plan)
                <div class="col-md-4">
                    <div class="card mb-3 p-3">
                        <h5>{{ $plan['name'] }} — ${{ $plan['price'] }}</h5>
                        <ul>
                            @foreach($plan['features'] as $f)
                                <li>{{ $f }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>

    @elseif($page === 'settings.index')
        <table class="table">
            <tbody>
                <tr><th>Company</th><td>{{ $payload['company_name'] }}</td></tr>
                <tr><th>Email</th><td>{{ $payload['email'] }}</td></tr>
                <tr><th>Notifications</th><td>{{ $payload['notifications'] ? 'Enabled' : 'Disabled' }}</td></tr>
                <tr><th>Timezone</th><td>{{ $payload['timezone'] }}</td></tr>
            </tbody>
        </table>

    @else
        <pre>{{ print_r($payload, true) }}</pre>
    @endif
</div>
@endsection