@extends('frontend.layout.app')
@section('title', 'Notifications')
@section('content')
<div class="container py-4">
    <h1>Notifications</h1>
    <ul>
        @foreach($notifications as $notification)
            <li>{{ $notification->title ?? 'Notification' }} - {{ $notification->created_at->format('M d, Y H:i') }}</li>
        @endforeach
    </ul>
</div>
@endsection
