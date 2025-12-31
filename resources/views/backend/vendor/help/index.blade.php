@extends('backend.vendor.layouts.app')

@section('title', 'Help & Support')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-gradient-primary text-white p-4 rounded-3 shadow-sm">
                <h2 class="mb-1">Help & Support</h2>
                <p class="mb-0 opacity-75">Get help and find answers to common questions</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Frequently Asked Questions</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        @foreach($helpData['faqs'] as $index => $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}">
                                    {{ $faq['question'] }}
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Video Tutorials</h5>
                </div>
                <div class="card-body">
                    @foreach($helpData['tutorials'] as $tutorial)
                    <div class="d-flex align-items-center py-2 border-bottom">
                        <i class="bi bi-play-circle text-primary fs-4 me-3"></i>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $tutorial['title'] }}</div>
                            <small class="text-muted">Duration: {{ $tutorial['duration'] }}</small>
                        </div>
                        <a href="{{ $tutorial['url'] }}" class="btn btn-sm btn-outline-primary">Watch</a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Contact Support</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-envelope text-primary me-2"></i>
                        <strong>Email:</strong><br>
                        <a href="mailto:{{ $helpData['contact']['email'] }}">{{ $helpData['contact']['email'] }}</a>
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-telephone text-success me-2"></i>
                        <strong>Phone:</strong><br>
                        {{ $helpData['contact']['phone'] }}
                    </div>
                    <div class="mb-3">
                        <i class="bi bi-clock text-info me-2"></i>
                        <strong>Hours:</strong><br>
                        {{ $helpData['contact']['hours'] }}
                    </div>
                    <button class="btn btn-primary w-100">Start Live Chat</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection