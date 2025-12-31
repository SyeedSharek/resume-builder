@extends('backend.vendor.layouts.app')

@section('title', 'Candidate Shortlist')

@push('styles')
@once
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .profile-badge {
    width: 44px;
    height: 44px;
    object-fit: cover;
    border-radius: 50%;
  }

  .kpi-card {
    min-height: 110px;
  }

  .shortlist-table td,
  .shortlist-table th {
    vertical-align: middle;
  }

  .filter-row {
    gap: .5rem;
  }

  @media (max-width:767px) {
    .filter-row {
      flex-direction: column;
      align-items: stretch;
    }

    .actions-col {
      text-align: left !important;
    }
  }
</style>
@endonce
@endpush


@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Candidate Shortlist</h1>
      <div class="small text-muted">Manage shortlisted candidates and filter by stage</div>
    </div>
    <div>
      <a href="#" class="btn btn-outline-secondary btn-sm">Export</a>
      <a href="#" class="btn btn-primary btn-sm">New Pipeline</a>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <form method="GET" class="row g-2 align-items-center">
        <div class="col-md-4 col-12">
          <input type="search" name="q" value="{{ old('q', $q ?? '') }}" class="form-control form-control-sm"
            placeholder="Search candidates, roles or location" aria-label="Search candidates">
        </div>
        <div class="col-md-3 col-6">
          <select name="stage" class="form-select form-select-sm" aria-label="Filter by stage">
            <option value="">All stages</option>
            <option value="applied" {{ (isset($stage) && $stage==='applied') ? 'selected' : '' }}>Applied
            </option>
            <option value="shortlisted" {{ (isset($stage) && $stage==='shortlisted') ? 'selected' : '' }}>
              Shortlisted</option>
            <option value="interview" {{ (isset($stage) && $stage==='interview') ? 'selected' : '' }}>
              Interview</option>
          </select>
        </div>
        <div class="col-md-3 col-6 d-flex gap-2">
          <button class="btn btn-sm btn-primary">Filter</button>
          <a href="{{ url('vendor/talent/shortlist') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
      </form>
    </div>
  </div>

  <section class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive" role="region" aria-label="Candidate shortlist">
        <table class="table table-hover shortlist-table mb-0">
          <thead class="table-light">
            <tr>
              <th>Candidate</th>
              <th>Stage</th>
              <th>Role</th>
              <th>Location</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($shortlist as $s)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="{{ asset('img/proflie/p-01.png') }}" alt="" class="profile-badge">
                  <div>
                    <div class="fw-semibold">{{ $s['name'] }}</div>
                    <div class="small text-muted">ID: {{ $s['id'] }}</div>
                  </div>
                </div>
              </td>
              <td>
                @php
                $badge = 'secondary';
                if(($s['stage'] ?? '') === 'shortlisted') $badge = 'success';
                if(($s['stage'] ?? '') === 'applied') $badge = 'warning text-dark';
                if(($s['stage'] ?? '') === 'interview') $badge = 'info text-dark';
                @endphp
                <div class="badge bg-{{ explode(' ', $badge)[0] }}">{{ ucfirst($s['stage'] ?? '—') }}
                </div>
              </td>
              <td>{{ $s['role'] ?? '-' }}</td>
              <td>{{ $s['location'] ?? '-' }}</td>
              <td class="text-end actions-col">
                <a href="#" class="btn btn-sm btn-outline-primary me-1">Message</a>
                <a href="#" class="btn btn-sm btn-primary">Move</a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-4">No candidates found.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <div class="small text-muted">Showing {{ $shortlist->firstItem() ?? 0 }}–{{ $shortlist->lastItem() ?? 0 }} of
      {{ $shortlist->total() ?? 0 }}
    </div>
    <div>
      {{ $shortlist->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Additional JS if needed (e.g., debounce search, responsive tweaks)
</script>
@endpush