@extends('backend.vendor.layouts.app')

@section('title', 'Job Performance')

 

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Job Performance</h1>
      <div class="small text-muted">Analytics for your job posts</div>
    </div>
    <div>
      <form method="GET" class="d-flex">
        <input type="search" name="q" value="{{ old('q', request('q')) }}" class="form-control form-control-sm me-2" placeholder="Search jobs by title">
        <button class="btn btn-sm btn-primary">Search</button>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead class="table-light">
            <tr>
              <th>Job ID</th>
              <th>Title</th>
              <th>Views</th>
              <th>Applications</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($performance as $p)
              <tr>
                <td>{{ $p['job_id'] }}</td>
                <td>{{ $p['title'] }}</td>
                <td>{{ $p['views'] }}</td>
                <td>{{ $p['applications'] }}</td>
                <td class="text-end">
                  <a href="#" class="btn btn-sm btn-outline-primary me-1">View</a>
                  <a href="#" class="btn btn-sm btn-primary">Boost</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center py-4">No job performance data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <div class="small text-muted">Showing {{ $performance->firstItem() ?? 0 }}–{{ $performance->lastItem() ?? 0 }} of {{ $performance->total() ?? 0 }}</div>
    <div>
      {{ $performance->withQueryString()->links() }}
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
 // optional small script (debounce search, etc.)
</script>
@endpush