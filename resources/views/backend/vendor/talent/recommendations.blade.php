@extends('backend.vendor.layouts.app')

@section('title', 'Talent Recommendations')

 

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Talent Recommendations</h1>
      <div class="small text-muted">AI-suggested matches — refine using search</div>
    </div>
    <div>
      <form method="GET" class="d-flex">
        <input type="search" name="q" value="{{ old('q', $q ?? '') }}" class="form-control form-control-sm me-2" placeholder="Search by name or skill">
        <button class="btn btn-sm btn-primary">Search</button>
      </form>
    </div>
  </div>

  <div class="row g-3">
    @forelse($recommendations as $r)
      <div class="col-12 col-md-6">
        <div class="card reco-card shadow-sm p-3">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
              <img src="{{ asset('img/proflie/p-01.png') }}" alt="" class="profile-badge">
              <div>
                <div class="fw-semibold">{{ $r['name'] }}</div>
                <div class="small text-muted">{{ $r['skill'] }}</div>
              </div>
            </div>
            <div class="text-end">
              <div class="fw-bold fs-5">{{ $r['match'] ?? 0 }}%</div>
              <div class="small text-muted">Match</div>
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-end gap-2">
            <a href="#" class="btn btn-sm btn-outline-primary">Message</a>
            <a href="#" class="btn btn-sm btn-primary">Invite</a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="card p-4 text-center">
          No recommendations found.
        </div>
      </div>
    @endforelse
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <div class="small text-muted">Showing {{ $recommendations->firstItem() ?? 0 }}–{{ $recommendations->lastItem() ?? 0 }} of {{ $recommendations->total() ?? 0 }}</div>
    <div>
      {{ $recommendations->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection