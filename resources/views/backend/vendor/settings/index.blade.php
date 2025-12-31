@extends('backend.vendor.layouts.app')

@section('title', 'Vendor Settings')

@push('styles')
@once
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.form-card { max-width: 860px; }
</style>
@endonce
@endpush

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h4 mb-0">Settings</h1>
      <div class="small text-muted">Company and account settings</div>
    </div>
    <div>
      <a href="#" class="btn btn-outline-secondary btn-sm">Audit Log</a>
    </div>
  </div>

  <div class="card form-card shadow-sm">
    <div class="card-body">
      <form id="companySettingsForm" method="POST" action="{{ route('vendor.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="company_id" value="{{ $settings->id ?? '' }}">

        <div class="mb-3">
          <label for="name" class="form-label">Company Name</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ $settings->name ?? '' }}" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Contact Email</label>
          <input type="email" name="email" id="email" class="form-control" value="{{ $settings->email ?? '' }}" required>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone</label>
          <input type="text" name="phone" id="phone" class="form-control" value="{{ $settings->phone ?? '' }}">
        </div>

        <div class="mb-3">
          <label for="website" class="form-label">Website</label>
          <input type="url" name="website" id="website" class="form-control" value="{{ $settings->website ?? '' }}">
        </div>

        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" id="description" class="form-control" rows="5">{{ $settings->description ?? '' }}</textarea>
        </div>

        <div class="mb-3 row">
          <div class="col-md-6">
            <label for="industry" class="form-label">Industry</label>
            <input type="text" name="industry" id="industry" class="form-control" value="{{ $settings->industry ?? '' }}">
          </div>
          <div class="col-md-6">
            <label for="company_size" class="form-label">Company Size (Number of Employees)</label>
            <input type="number" name="company_size" id="company_size" class="form-control" value="{{ $settings->company_size ?? '' }}">
          </div>
        </div>

        <div class="mb-3">
          <label for="company_size_range" class="form-label">Company Size Range</label>
          <select name="company_size_range" id="company_size_range" class="form-select">
            <option value="">Select Range</option>
            <option value="1-10" {{ ($settings->company_size_range ?? '') === '1-10' ? 'selected' : '' }}>1-10</option>
            <option value="11-50" {{ ($settings->company_size_range ?? '') === '11-50' ? 'selected' : '' }}>11-50</option>
            <option value="51-200" {{ ($settings->company_size_range ?? '') === '51-200' ? 'selected' : '' }}>51-200</option>
            <option value="201-500" {{ ($settings->company_size_range ?? '') === '201-500' ? 'selected' : '' }}>201-500</option>
            <option value="501-1000" {{ ($settings->company_size_range ?? '') === '501-1000' ? 'selected' : '' }}>501-1000</option>
            <option value="1000+" {{ ($settings->company_size_range ?? '') === '1000+' ? 'selected' : '' }}>1000+</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="founded_year" class="form-label">Founded Year</label>
          <input type="number" name="founded_year" id="founded_year" class="form-control" value="{{ $settings->founded_year ?? '' }}" min="1900" max="{{ date('Y') }}">
        </div>

        <div class="mb-3">
          <label for="address" class="form-label">Address</label>
          <input type="text" name="address" id="address" class="form-control" value="{{ $settings->address ?? '' }}">
        </div>

        <div class="mb-3 row">
          <div class="col-md-4">
            <label for="city" class="form-label">City</label>
            <input type="text" name="city" id="city" class="form-control" value="{{ $settings->city ?? '' }}">
          </div>
          <div class="col-md-4">
            <label for="state" class="form-label">State</label>
            <input type="text" name="state" id="state" class="form-control" value="{{ $settings->state ?? '' }}">
          </div>
          <div class="col-md-4">
            <label for="postal_code" class="form-label">Postal Code</label>
            <input type="text" name="postal_code" id="postal_code" class="form-control" value="{{ $settings->postal_code ?? '' }}">
          </div>
        </div>

        <div class="mb-3">
          <label for="country" class="form-label">Country</label>
          <input type="text" name="country" id="country" class="form-control" value="{{ $settings->country ?? '' }}">
        </div>

        <div class="mb-3">
          <label for="timezone" class="form-label">Timezone</label>
          <select name="timezone" id="timezone" class="form-select">
            <option value="UTC" {{ ($settings->timezone ?? '') === 'UTC' ? 'selected' : '' }}>UTC</option>
            <option value="Asia/Dhaka" {{ ($settings->timezone ?? '') === 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka</option>
            <option value="America/New_York" {{ ($settings->timezone ?? '') === 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="logo" class="form-label">Company Logo</label>
          <input type="file" name="logo" id="logo" class="form-control">
          @if ($settings->logo)
            <img src="{{ asset('storage/' . $settings->logo) }}" alt="Company Logo" class="mt-2" style="max-width: 150px;">
          @endif
        </div>

        <div class="mb-3">
          <label for="cover_image" class="form-label">Cover Image</label>
          <input type="file" name="cover_image" id="cover_image" class="form-control">
          @if ($settings->cover_image)
            <img src="{{ asset('storage/' . $settings->cover_image) }}" alt="Cover Image" class="mt-2" style="max-width: 150px;">
          @endif
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@once
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.getElementById('companySettingsForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    // Add _method for PUT request
    formData.append('_method', 'PUT');

    fetch(form.action, {
        method: 'POST', // Use POST for FormData with _method spoofing
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.message) {
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: data.message,
            showConfirmButton: false,
            timer: 1500
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: 'Something went wrong!',
        });
      });
  });
</script>
@endonce
@endpush