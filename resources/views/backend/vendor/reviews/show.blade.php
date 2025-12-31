@extends('backend.vendor.layouts.app')

@section('title')
    {{ __('Review Details') }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">{{ __('Review Details') }}</h6>
                        <a href="{{ route('vendor.reviews.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to Reviews') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <h6 class="font-weight-bold">{{ __('User Information') }}</h6>
                                    <p><strong>{{ __('Name') }}:</strong> {{ $review->user->name }}</p>
                                    <p><strong>{{ __('Email') }}:</strong> {{ $review->user->email }}</p>
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <h6 class="font-weight-bold">{{ __('Company Information') }}</h6>
                                    <p><strong>{{ __('Name') }}:</strong> {{ $review->company->name }}</p>
                                    <p><strong>{{ __('Website') }}:</strong> <a href="{{ $review->company->website }}" target="_blank">{{ $review->company->website }}</a></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <h6 class="font-weight-bold">{{ __('Review Details') }}</h6>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="font-weight-bold mr-2">{{ __('Rating') }}:</span>
                                        <div class="text-warning">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $review->rating)

                                                    <i class="bi bi-star-fill text-warning"></i>
                                                @else
                                                    <i class="bi bi-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <p><strong>{{ __('Status') }}:</strong>
                                        @if ($review->status == 'active')
                                            <span class="badge badge-success">{{ __('Active') }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ __('Inactive') }}</span>
                                        @endif
                                    </p>
                                </div>
                                <hr>
                                <div>
                                    <h6 class="font-weight-bold">{{ __('Review') }}</h6>
                                    <p>{{ $review->review }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
