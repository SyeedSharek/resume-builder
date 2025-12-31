@props([
    'title' => 'Page Title',
    'subtitle' => 'Page description',
    'icon' => 'bi-file-person',
    'actions' => [],
    'searchForm' => null,
    'gradient' => 'bg-gradient-primary',
    'minHeight' => 'min-vh-50'
])

<section class="hero-section {{ $gradient }}">
    <div class="container">
        <div class="row align-items-center {{ $minHeight }}">
            <div class="col-lg-12 mx-auto text-center">
                <div class="hero-content p-5">
                    <h1 class="display-4 fw-bold text-white mb-3">
                        <i class="bi {{ $icon }} me-3"></i>{{ $title }}
                    </h1>
                    <p class="lead text-white-50 mb-4">{{ $subtitle }}</p>
                    
                    @if(count($actions) > 0)
                    <!-- Quick Actions -->
                    <div class="hero-actions mb-5">
                        @foreach($actions as $action)
                            @if($action['type'] === 'button')
                                <button class="btn {{ $action['class'] ?? 'btn-light btn-lg' }} {{ $loop->last ? '' : 'me-3' }}" 
                                        @if(isset($action['modal'])) data-bs-toggle="modal" data-bs-target="{{ $action['modal'] }}" @endif
                                        @if(isset($action['onclick'])) onclick="{{ $action['onclick'] }}" @endif
                                        type="button">
                                    @if(isset($action['icon']))<i class="bi {{ $action['icon'] }} me-2"></i>@endif
                                    {{ $action['text'] }}
                                </button>
                            @else
                                <a href="{{ $action['url'] }}" class="btn {{ $action['class'] ?? 'btn-outline-light btn-lg' }} {{ $loop->last ? '' : 'me-3' }}">
                                    @if(isset($action['icon']))<i class="bi {{ $action['icon'] }} me-2"></i>@endif
                                    {{ $action['text'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                    @endif
                    
                    @if($searchForm)
                    <!-- Search Form -->
                    <div class="search-container">
                        <form class="search-form" method="GET" action="{{ $searchForm['action'] }}">
                            <div class="row g-3 justify-content-center">
                                @if(isset($searchForm['search']))
                                <div class="col-md-4">
                                    <div class="search-input-group">
                                        <i class="bi bi-search search-icon"></i>
                                        <input type="text" 
                                               name="search" 
                                               class="form-control search-input" 
                                               placeholder="{{ $searchForm['search']['placeholder'] ?? 'Search...' }}"
                                               value="{{ request('search') }}"
                                               autocomplete="off">
                                    </div>
                                </div>
                                @endif
                                
                                @if(isset($searchForm['filters']))
                                    @foreach($searchForm['filters'] as $filter)
                                    <div class="col-md-2">
                                        <select name="{{ $filter['name'] }}" class="form-select search-input">
                                            <option value="">{{ $filter['placeholder'] ?? 'All' }}</option>
                                            @foreach($filter['options'] as $value => $label)
                                                <option value="{{ $value }}" {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endforeach
                                @endif
                                
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-search w-100">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>