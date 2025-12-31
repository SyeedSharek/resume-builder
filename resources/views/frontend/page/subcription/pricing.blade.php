{{--
    Standard Plan Pricing Page
    Monthly billing option with professional layout and features
    Includes pricing card, features list, and trust indicators
--}}
@extends('frontend.layout.app')

@section('title', auto_lang('pricing.standard_plan_title'))
@section('description', auto_lang('pricing.standard_plan_description'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/custom/pricing.css') }}">
<style>
    .toggle-button-active {
        border-color: red !important;
    }
</style>
@endpush

@section('content')
<main>
    {{-- Banner Section --}}
    <section class="banner-section section-bg-1 padding-top-bottom-160">
        <div class="container">
            <div class="row">
                <div class="section-heading mx-w-550">
                    <h2 class="scroll-animate delay-1" data-anim="fade-in-up">{{ auto_lang('pricing.standard_plan') }}
                    </h2>
                    <p class="scroll-animate delay-2" data-anim="fade-in-up">
                        {{ auto_lang('pricing.trial_period_text') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing Details Section --}}
    <section class="build-cv-area section-padding">
        <div class="container">
            <div class="row">
                {{-- Pricing Card --}}
                <div class="col-md-4">
                    <form method="POST" action="{{ route('payment.review') }}" class="pricing-form">
                        @csrf
                        <div class="pricing-container scroll-animate delay-1" data-anim="fade-in-up">
                            <div class="pricing-header">
                                <h3 class="pricing-title">{{ auto_lang('pricing.standard') }}</h3>
                                <div class="save-badge">{{ auto_lang('pricing.save_monthly') }}</div>
                            </div>
                            <div class="pricing-body">
                                <div class="price-details">
                                    <h2>{{ auto_lang('pricing.monthly_price') }}</h2>
                                    <div class="price-period">{{ auto_lang('pricing.per_month') }} •
                                        {{ auto_lang('pricing.billed_monthly') }}
                                    </div>
                                    <p>{{ auto_lang('pricing.standard_description') }}</p>
                                </div>

                                {{-- Billing Toggle --}}
                                <div class="billing-options">
                                    <a href="{{ url('/pricing') }}"
                                        class="toggle-button {{ request()->routeIs('pricing') ? 'toggle-button-active' : 'toggle-button-inactive' }}">
                                        {{ auto_lang('pricing.monthly') }}
                                    </a>
                                    <a href="{{ route('yearly_pricing') }}"
                                        class="toggle-button {{ request()->routeIs('yearly_pricing') ? 'toggle-button-active' : 'toggle-button-inactive' }}">
                                        {{ auto_lang('pricing.yearly') }}
                                    </a>
                                </div>

                                {{-- CTA Button --}}
                                <button type="submit" class="add-to-cart-button">
                                    <i class="fas fa-shopping-cart cart-icon"></i>
                                    {{ auto_lang('pricing.add_to_cart') }}
                                </button>

                                {{-- Money Back Guarantee --}}
                                <div class="guarantee-badge">
                                    <div class="guarantee-title">{{ auto_lang('pricing.money_back_guarantee') }}</div>
                                    <div class="guarantee-text">{{ auto_lang('pricing.guarantee_description') }}</div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Content Section --}}
                <div class="col-md-8 pricing-content">
                    {{-- Features Section --}}
                    <div class="content-section">
                        <h2 class="scroll-animate" data-anim="fade-in-up">{{ auto_lang('pricing.features') }}</h2>
                        <p class="scroll-animate" data-anim="fade-in-up">{{ auto_lang('pricing.standard_description') }}
                        </p>

                        <ul class="features-list scroll-animate" data-anim="fade-in-up">
                            @foreach(auto_lang('pricing.standard_features') as $feature)
                            <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Why Choose Us Section --}}
                    <div class="content-section">
                        <h2 class="scroll-animate" data-anim="fade-in-up">{{ auto_lang('pricing.why_choose_us') }}</h2>
                        <p class="scroll-animate" data-anim="fade-in-up">
                            {{ auto_lang('pricing.why_choose_description') }}
                        </p>

                        {{-- Benefits Grid --}}
                        <div class="benefits-grid scroll-animate" data-anim="fade-in-up">
                            @foreach(auto_lang('pricing.benefits') as $benefit)
                            <div class="benefit-item">
                                <i class="fas fa-check-circle benefit-icon"></i>
                                <span class="benefit-text">{{ $benefit }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Trust Indicators --}}
                    <div class="trust-indicators scroll-animate" data-anim="fade-in-up">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="trust-item">
                                    <span class="trust-number">50K+</span>
                                    <div class="trust-text">{{ auto_lang('pricing.trusted_by') }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="trust-item">
                                    <span class="trust-number">95%</span>
                                    <div class="trust-text">{{ auto_lang('pricing.success_rate') }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="trust-item">
                                    <span class="trust-number">100%</span>
                                    <div class="trust-text">{{ auto_lang('pricing.ats_compatible') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection