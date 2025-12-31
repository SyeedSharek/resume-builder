@extends('backend.vendor.layouts.app')

@section('title', 'Talent Overview')



@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Talent — Overview</h1>
      <div class="small text-muted">Browse candidates, search and filter</div>
    </div>
    <div>
      <a href="#" class="btn btn-outline-secondary btn-sm">Post Job</a>
      <a href="#" class="btn btn-primary btn-sm">Invite Candidates</a>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <form method="GET" class="row g-2 align-items-center">
        <div class="col-auto search-bar">
          <input type="search" name="q" value="{{ old('q', $q ?? '') }}" class="form-control form-control-sm"
            placeholder="Search by name, title or location" aria-label="Search candidates">
        </div>
        <div class="col-auto">
          <button class="btn btn-sm btn-primary">Search</button>
          <a href="{{ url('vendor/talent') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0 ">
          <thead class="table-light">
            <tr>
              <th>Candidate</th>
              <th>Match</th>
              <th>Title</th>
              <th>Location</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($candidates as $c)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ asset('img/proflie/p-01.png') }}" alt="" class="profile-badge">
                  <div>
                    <div class="fw-semibold">{{ $c['name'] }}</div>
                    <div class="small text-muted">{{ $c['id'] }}</div>
                  </div>
                </div>
              </td>
              <td>
                <div class="badge bg-success">{{ ($c['score'] ?? 0) . '%' }}</div>
              </td>
              <td>{{ $c['title'] ?? '-' }}</td>
              <td>{{ $c['location'] ?? '-' }}</td>
              <td class="text-end">
                <a href="#" class="btn btn-sm btn-outline-primary me-1">View</a>
                <a href="#" class="btn btn-sm btn-primary">Invite</a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-4">
                No candidates found.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <div class="small text-muted">Showing {{ $candidates->firstItem() ?? 0 }}–{{ $candidates->lastItem() ?? 0 }} of
      {{ $candidates->total() ?? 0 }}
    </div>
    <div>
      {{ $candidates->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection

@push('scripts')

@endpush