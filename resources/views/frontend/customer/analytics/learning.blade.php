@extends('frontend.layout.app')
@section('title', 'Learning Analytics')
@section('content')
<div class="container py-4">
    <h1>Learning Analytics</h1>
    <p>Show course progress, completion rates, and skills acquired here.</p>
    <ul>
        @foreach($enrollments as $enrollment)
            <li>{{ $enrollment->course->title ?? 'N/A' }} - Status: {{ $enrollment->status }}</li>
        @endforeach
    </ul>
</div>
@endsection
