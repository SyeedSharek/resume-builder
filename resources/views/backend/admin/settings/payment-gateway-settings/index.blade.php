@extends('backend.admin.layouts.app')

@section('title', 'Payment Gateway Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-credit-card-fill me-2"></i>Payment Gateway Settings</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.payment-gateway-settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_currency" class="form-label">Payment Currency</label>
                                    <select class="form-select" id="payment_currency" name="payment_currency">
                                        <option value="USD" {{ ($settings['payment_currency'] ?? '') == 'USD' ? 'selected' : '' }}>USD</option>
                                        <option value="EUR" {{ ($settings['payment_currency'] ?? '') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                        <option value="GBP" {{ ($settings['payment_currency'] ?? '') == 'GBP' ? 'selected' : '' }}>GBP</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_gateway" class="form-label">Payment Gateway</label>
                                    <select class="form-select" id="payment_gateway" name="payment_gateway">
                                        <option value="stripe" {{ ($settings['payment_gateway'] ?? '') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                        <option value="paypal" {{ ($settings['payment_gateway'] ?? '') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">Stripe Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stripe_public_key" class="form-label">Stripe Public Key</label>
                                    <input type="text" class="form-control" id="stripe_public_key" name="stripe_public_key" 
                                           value="{{ $settings['stripe_public_key'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stripe_secret_key" class="form-label">Stripe Secret Key</label>
                                    <input type="password" class="form-control" id="stripe_secret_key" name="stripe_secret_key" 
                                           value="{{ $settings['stripe_secret_key'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">PayPal Settings</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="paypal_client_id" class="form-label">PayPal Client ID</label>
                                    <input type="text" class="form-control" id="paypal_client_id" name="paypal_client_id" 
                                           value="{{ $settings['paypal_client_id'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="paypal_client_secret" class="form-label">PayPal Client Secret</label>
                                    <input type="password" class="form-control" id="paypal_client_secret" name="paypal_client_secret" 
                                           value="{{ $settings['paypal_client_secret'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                                    <input type="number" class="form-control" id="tax_rate" name="tax_rate" 
                                           value="{{ $settings['tax_rate'] ?? '' }}" step="0.01" min="0" max="100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="invoice_prefix" class="form-label">Invoice Prefix</label>
                                    <input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix" 
                                           value="{{ $settings['invoice_prefix'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_mode" class="form-label">Payment Mode</label>
                            <select class="form-select" id="payment_mode" name="payment_mode">
                                <option value="sandbox" {{ ($settings['payment_mode'] ?? '') == 'sandbox' ? 'selected' : '' }}>Sandbox (Test)</option>
                                <option value="live" {{ ($settings['payment_mode'] ?? '') == 'live' ? 'selected' : '' }}>Live (Production)</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection