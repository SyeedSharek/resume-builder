@props([
  'title' => '',
  'value' => '',
  'subtitle' => null,
  'trend' => null,
  'id' => null,
  'btnText' => null,
  'btnHref' => '#'
])

<article {{ $attributes->merge(['class' => 'card kpi-card shadow-sm']) }} role="region" @if($id) id="{{ $id }}" @endif aria-labelledby="{{ $id ? $id . '-title' : '' }}">
  <div class="card-body">
    <div id="{{ $id ? $id . '-title' : null }}" class="small text-muted">{{ $title }}</div>
    <div class="d-flex align-items-center justify-content-between">
      <div>
        <div class="h4 fw-bold">{{ $value }}</div>
        @if($subtitle)
          <div class="small text-muted">{{ $subtitle }}</div>
        @endif
      </div>
      @if($trend)
        <div class="text-end">
          <div class="small {{ $trend['class'] ?? 'text-muted' }}">
            @if(!empty($trend['icon']))<i class="{{ $trend['icon'] }} me-1" aria-hidden="true"></i>@endif
            {!! $trend['label'] !!}
          </div>
          @if(!empty($trend['spark']))<div class="sparkline" aria-hidden="true">{!! $trend['spark'] !!}</div>@endif
        </div>
      @endif
    </div>

    @if($btnText)
      <div class="mt-2">
        <a href="{{ $btnHref }}" class="btn btn-sm btn-outline-primary">{{ $btnText }}</a>
      </div>
    @endif
  </div>
</article>