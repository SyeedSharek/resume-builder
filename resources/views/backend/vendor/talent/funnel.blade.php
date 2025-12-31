@extends('backend.vendor.layouts.app')

@section('title', 'Recruitment Funnel')

 

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Recruitment Funnel</h1>
      <div class="small text-muted">Conversion by stage — click a stage to filter shortlist</div>
    </div>
    <div>
      <a href="{{ url('vendor/talent/shortlist') }}" class="btn btn-outline-secondary btn-sm">View Shortlist</a>
    </div>
  </div>

  <section class="card funnel-card shadow-sm">
    <div class="card-body">
      <div class="row">
        <div class="col-lg-8">
          <div class="ratio ratio-16x9">
            <canvas id="funnelChart" aria-label="Recruitment funnel chart" role="img"></canvas>
          </div>
          <div class="mt-3 small text-muted">Use chart or legend to filter candidates.</div>
        </div>

        <aside class="col-lg-4">
          <div class="mb-2 fw-semibold">Stages</div>
          <div class="funnel-legend">
            @foreach($funnel as $st)
              <div class="p-2 border rounded funnel-stage" data-stage="{{ \Illuminate\Support\Str::slug($st['stage']) }}">
                <div class="small text-muted">{{ $st['stage'] }}</div>
                <div class="fw-bold fs-6">{{ $st['count'] }}</div>
              </div>
            @endforeach
          </div>
        </aside>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const labels = @json(array_column($funnel, 'stage'));
  const data = @json(array_column($funnel, 'count'));
  const colors = ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1'];

  const ctx = document.getElementById('funnelChart').getContext('2d');
  const chart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Count',
        data,
        backgroundColor: colors.slice(0, data.length),
        borderRadius: 6,
      }]
    },
    options: {
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      onClick(evt, elements) {
        if (!elements.length) return;
        const idx = elements[0].index;
        const stage = labels[idx];
        // navigate to shortlist with stage filter (slugified)
        const slug = stage.toLowerCase().replace(/\s+/g,'-');
        window.location.href = '{{ url("vendor/talent/shortlist") }}?stage=' + slug;
      }
    }
  });

  // legend click
  document.querySelectorAll('.funnel-stage').forEach(el => {
    el.addEventListener('click', () => {
      const stage = el.getAttribute('data-stage');
      window.location.href = '{{ url("vendor/talent/shortlist") }}?stage=' + stage;
    });
  });
});
</script>
@endpush
