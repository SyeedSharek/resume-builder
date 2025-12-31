@extends('backend.vendor.layouts.app')

@section('title', 'Subscription Plans')



@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Subscription Plans</h1>
      <div class="small text-muted">Choose the plan that suits your hiring needs</div>
    </div>
    <div>
      <a href="#" class="btn btn-outline-secondary btn-sm">Billing</a>
      <a href="#" class="btn btn-primary btn-sm">Upgrade</a>
    </div>
  </div>

  <div class="row g-3">
    @foreach($plans as $plan)
    <div class="col-12 col-md-4">
      <div class="card plan-card shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="h5 fw-semibold">{{ $plan->name }}</div>
            <div class="price text-primary">${{ $plan->price }}</div>
          </div>
          <div class="text-end">
            <a href="#" class="btn btn-sm btn-outline-primary">Details</a>
          </div>
        </div>

        <p class="mt-3 mb-0">{{ $plan->description }}</p>

        <ul class="mt-3 mb-0">
          @foreach($plan['features'] as $feature)
          <li>{{ $feature }}</li>
          @endforeach
        </ul>
        <ul class="mt-3 mb-0">
          @foreach($plan->features as $feature)
          <li>{{ $feature }}</li>
          @endforeach
        </ul>

        <div class="mt-3 text-end">
          <a href="#" class="btn btn-sm btn-primary">Choose</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Optional interactions: handle choose/details events via JS if needed
</script>

@endpush