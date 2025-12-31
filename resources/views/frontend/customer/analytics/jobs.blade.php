@extends('frontend.layout.app')
@section('title', 'Job Analytics')
@section('content')
<div class="container py-4">
    <h1>Job Analytics</h1>
    <p>Show job application stats, status distribution, and trends here.</p>
    <ul>
        @foreach($applications as $application)
            <li>{{ $application->job->title ?? 'N/A' }} - Status: {{ $application->status }}</li>
        @endforeach
    </ul>
</div>
@endsection
