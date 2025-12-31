@extends('frontend.layout.app')

@section('title', $template->name . ' - Template Preview')

@push('styles')
<style>
.preview-container {
    background: #f8f9fa;
    min-height: 100vh;
    padding: 30px 0;
}

.template-preview {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    max-width: 400px;
    margin: 0 auto;
}

.preview-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    text-align: center;
}

.preview-content {
    padding: 40px;
    text-align: center;
}

.template-mockup {
    width: 100%;
    max-width: 600px;
    height: 800px;
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 10px;
    margin: 30px auto;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #6c757d;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
}

.btn-use-template {
    background: #667eea;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-use-template:hover {
    background: #5a6fd8;
    color: white;
    transform: translateY(-2px);
}

.btn-back {
    background: #6c757d;
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #5a6268;
    color: white;
}
</style>
@endpush

@section('content')
<div class="preview-container">
    <div class="container">
        <div class="template-preview">
            <div class="preview-header">
                <h1>{{ $template->name }}</h1>
                <p class="mb-0">{{ $template->description ?? 'Professional resume template' }}</p>
            </div>
            
            <div class="preview-content">
                <div class="template-mockup">
                    @if($template->thumbnail)
                        <img src="{{ asset($template->thumbnail) }}" alt="{{ $template->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    @else
                        <div>
                            <i class="fas fa-file-alt" style="font-size: 80px; margin-bottom: 20px;"></i>
                            <br>
                            {{ $template->name }} Preview
                        </div>
                    @endif
                </div>
                
                <div class="template-info">
                    <h4>Template Features</h4>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            ATS Friendly
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Professional Design
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Easy to Customize
                        </div>
                    </div>
                </div>
                
                <div class="action-buttons">
                    @auth
                    <a href="{{ route('customer.dashboard') }}?template={{ $template->id }}" class="btn-use-template">
                        <i class="fas fa-edit me-2"></i>Use This Template
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="btn-use-template">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Use Template
                    </a>
                    @endauth
                    
                    <a href="{{ route('all_templates') }}" class="btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Back to Templates
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection