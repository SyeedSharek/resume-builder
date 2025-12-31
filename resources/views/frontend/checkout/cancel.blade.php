@extends('frontend.layout.app')

@section('title', 'Order Cancelled')
@section('description', 'Your order has been cancelled')

@push('styles')
<style>
.cancel-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
    min-height: 70vh;
    display: flex;
    align-items: center;
}

.cancel-card {
    background: white;
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    color: #333;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.cancel-icon {
    font-size: 80px;
    color: #dc3545;
    margin-bottom: 30px;
}

.cancel-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
    color: #2c3e50;
}

.cancel-message {
    font-size: 18px;
    color: #6c757d;
    margin-bottom: 40px;
    line-height: 1.6;
}

.action-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    color: white;
}

.btn-outline {
    background: transparent;
    border: 2px solid #667eea;
    color: #667eea;
    padding: 15px 30px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.help-section {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 30px;
    margin-top: 40px;
    text-align: left;
}

.help-section h4 {
    color: #2c3e50;
    margin-bottom: 20px;
}

.help-section ul {
    margin: 0;
    padding-left: 20px;
}

.help-section li {
    margin-bottom: 10px;
    color: #495057;
}
</style>
@endpush

@section('content')
<section class="cancel-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="cancel-card">
                    <div class="cancel-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    
                    <h1 class="cancel-title">Order Cancelled</h1>
                    
                    <p class="cancel-message">
                        Your order has been cancelled and no payment has been processed. 
                        You can try again anytime or contact our support team if you need assistance.
                    </p>

                    <div class="action-buttons">
                        <a href="{{ route('pricing.index') }}" class="btn-primary">
                            <i class="fas fa-redo me-2"></i>Try Again
                        </a>
                        
                        <a href="{{ route('frontend.index') }}" class="btn-outline">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                    </div>

                    <div class="help-section">
                        <h4><i class="fas fa-question-circle me-2"></i>Need Help?</h4>
                        <ul>
                            <li>Check our <a href="#" class="text-primary">FAQ section</a> for common questions</li>
                            <li>Contact our support team at <a href="mailto:support@resumebuilder.com" class="text-primary">support@resumebuilder.com</a></li>
                            <li>Call us at <a href="tel:+1234567890" class="text-primary">+1 (234) 567-890</a></li>
                            <li>Live chat is available 24/7 on our website</li>
                        </ul>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <p class="mb-0 text-muted">
                            <i class="fas fa-shield-alt me-2"></i>
                            Your data is secure and no charges were made to your account
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection