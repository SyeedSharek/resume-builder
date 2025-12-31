@extends('backend.admin.layouts.app')

@section('title', 'Localization & Regional Settings')

@section('content')
<div class="container-fluid mt-5 p-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-globe me-2"></i>Localization & Regional Settings</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.localization-regional-settings.update', 1) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <h5 class="mb-3">Language Settings</h5>
                        <div class="mb-3">
                            <label for="supported_languages" class="form-label">Supported Languages</label>
                            <input type="text" class="form-control" id="supported_languages" name="supported_languages" 
                                   value="{{ $settings['supported_languages'] ?? '' }}" 
                                   placeholder="en,es,fr,de,it">
                            <small class="text-muted">Separate language codes with commas (e.g., en,es,fr)</small>
                        </div>

                        <h5 class="mb-3">Date & Time Formats</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_format" class="form-label">Date Format</label>
                                    <select class="form-select" id="date_format" name="date_format">
                                        <option value="Y-m-d" {{ ($settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                        <option value="m/d/Y" {{ ($settings['date_format'] ?? '') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                        <option value="d/m/Y" {{ ($settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                        <option value="d-m-Y" {{ ($settings['date_format'] ?? '') == 'd-m-Y' ? 'selected' : '' }}>DD-MM-YYYY</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="time_format" class="form-label">Time Format</label>
                                    <select class="form-select" id="time_format" name="time_format">
                                        <option value="24h" {{ ($settings['time_format'] ?? '') == '24h' ? 'selected' : '' }}>24 Hour (23:59)</option>
                                        <option value="12h" {{ ($settings['time_format'] ?? '') == '12h' ? 'selected' : '' }}>12 Hour (11:59 PM)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-3">Number & Currency Formats</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="number_format" class="form-label">Number Format</label>
                                    <select class="form-select" id="number_format" name="number_format">
                                        <option value="en_US" {{ ($settings['number_format'] ?? '') == 'en_US' ? 'selected' : '' }}>1,234.56 (US)</option>
                                        <option value="de_DE" {{ ($settings['number_format'] ?? '') == 'de_DE' ? 'selected' : '' }}>1.234,56 (German)</option>
                                        <option value="fr_FR" {{ ($settings['number_format'] ?? '') == 'fr_FR' ? 'selected' : '' }}>1 234,56 (French)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="currency_symbol" class="form-label">Currency Symbol</label>
                                    <input type="text" class="form-control" id="currency_symbol" name="currency_symbol" 
                                           value="{{ $settings['currency_symbol'] ?? '' }}" maxlength="5">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="currency_placement" class="form-label">Currency Symbol Placement</label>
                            <select class="form-select" id="currency_placement" name="currency_placement">
                                <option value="before" {{ ($settings['currency_placement'] ?? '') == 'before' ? 'selected' : '' }}>Before Amount ($100)</option>
                                <option value="after" {{ ($settings['currency_placement'] ?? '') == 'after' ? 'selected' : '' }}>After Amount (100$)</option>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> Changes to localization settings may require clearing the application cache 
                            and may affect existing data display formats.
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