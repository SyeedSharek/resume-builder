@extends('frontend.layout.app')

@section('title', 'Purchase Successful')

@push('styles')
    <style>
        .success-hero {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 3rem;
        }

        .success-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-top: -3rem;
            position: relative;
            z-index: 10;
        }

        .course-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
            margin-bottom: 2rem;
        }

        .course-thumb {
            width: 80px;
            height: 60px;
            border-radius: var(--border-radius-sm);
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }

        .next-steps {
            background: var(--light-bg);
            padding: 2rem;
            border-radius: var(--border-radius-sm);
            margin-top: 2rem;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .step-item:last-child {
            margin-bottom: 0;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('content')
    <section class="success-hero">
        <div class="container">
            <div class="success-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h1 class="display-4 fw-bold mb-3">Purchase Successful!</h1>
            <p class="lead mb-0">Congratulations! You've successfully enrolled in the course.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="success-card p-4">
                        <h3 class="text-center mb-4">Order Confirmation</h3>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <strong>Order Number:</strong><br>
                                <span class="text-muted">{{ $order->order_number }}</span>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <strong>Purchase Date:</strong><br>
                                <span class="text-muted">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                        </div>

                        @foreach ($order->items as $item)
                            @if ($item->course)
                                <div class="course-info">
                                    <div class="course-thumb me-3"
                                        style="width: 80px; height: 80px; overflow: hidden; border-radius: 8px;">
                                        @if ($item->course->thumbnail)
                                            <img src="{{ asset($item->course->thumbnail) }}"
                                                alt="{{ $item->course->title }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <i class="bi bi-play-circle fs-3"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1">{{ $item->course->title }}</h5>
                                        <p class="text-muted mb-0">
                                            {{ $item->course->instructor->name ?? 'Unknown Instructor' }}</p>
                                    </div>
                                    <div class="text-end">
                                        <div class="h5 mb-0">${{ number_format($item->price, 2) }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>${{ number_format($order->total_amount + $order->discount_amount, 2) }}</span>
                                    </div>
                                    @if ($order->discount_amount > 0)
                                        <div class="d-flex justify-content-between mb-2 text-success">
                                            <span>Discount:</span>
                                            <span>-${{ number_format($order->discount_amount, 2) }}</span>
                                        </div>
                                    @endif
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax:</span>
                                        <span>${{ number_format($order->tax_amount, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2">
                                        <span>Total:</span>
                                        <span>${{ number_format($order->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            @if ($order->items->first() && $order->items->first()->course)
                                <a href="{{ route('customer.learning.study', $order->items->first()->course->id) }}"
                                    class="btn btn-primary btn-lg me-3">
                                    <i class="bi bi-play-circle me-2"></i>
                                    Start Learning Now
                                </a>
                            @endif
                            <a href="{{ route('customer.enrollments.index') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-book me-2"></i>
                                View My Courses
                            </a>
                        </div>

                        <div class="next-steps">
                            <h5 class="mb-3">What's Next?</h5>

                            <div class="step-item">
                                <div class="step-number">1</div>
                                <div>
                                    <h6 class="mb-1">Start Learning</h6>
                                    <p class="text-muted mb-0">Access your course content immediately and begin your
                                        learning journey.</p>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-number">2</div>
                                <div>
                                    <h6 class="mb-1">Track Progress</h6>
                                    <p class="text-muted mb-0">Monitor your learning progress and complete lessons at your
                                        own pace.</p>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-number">3</div>
                                <div>
                                    <h6 class="mb-1">Earn Certificate</h6>
                                    <p class="text-muted mb-0">Complete the course to receive your certificate of
                                        completion.</p>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <p class="text-muted">
                                <i class="bi bi-envelope me-1"></i>
                                A confirmation email has been sent to your registered email address.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
