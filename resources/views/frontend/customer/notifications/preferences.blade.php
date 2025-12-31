@extends('frontend.layout.app')
@section('title', 'Notification Preferences')
@section('content')
<div class="container py-4">
    <h1>Notification Preferences</h1>
    <form method="POST" action="{{ route('customer.notifications.preferences.update') }}">
        @csrf
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="email_notifications" id="email_notifications" {{ $preferences['email_notifications'] ? 'checked' : '' }}>
            <label class="form-check-label" for="email_notifications">Email Notifications</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="sms_notifications" id="sms_notifications" {{ $preferences['sms_notifications'] ? 'checked' : '' }}>
            <label class="form-check-label" for="sms_notifications">SMS Notifications</label>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Save Preferences</button>
    </form>
</div>
@endsection
